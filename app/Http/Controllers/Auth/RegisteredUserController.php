<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserOnlineSession;
use App\Models\UserSession;
use App\Traits\DeviceInfoTrait;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    use DeviceInfoTrait;

    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        ]);

        $avatarPath = null;

        if ($request->hasFile('avatar')) {
            $avatar = $request->file('avatar');
            $avatarName = time() . '_' . uniqid() . '.' . $avatar->getClientOriginalExtension();
            $avatarPath = $avatar->storeAs('avatars', $avatarName, 's3');
            $this->createThumbnail($avatar, $avatarName);
        }


        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'avatar' => $avatarPath,
        ]);



        // Создаем UserSession (подробная сессия)
        $deviceInfo = $this->getDeviceInfo($request);
        $geoInfo = $this->getGeolocation($request->ip());
        $fingerprint = $this->generateFingerprint($request);

        try {
            $session = UserSession::create([
                'user_id' => $user->id,
                'ip_address' => $request->ip(),
                'user_agent' => $deviceInfo['user_agent'],
                'device_type' => $deviceInfo['device_type'],
                'browser' => $deviceInfo['browser'],
                'os' => $deviceInfo['os'],
                'country' => $geoInfo['country'],
                'city' => $geoInfo['city'],
                'latitude' => $geoInfo['latitude'],
                'longitude' => $geoInfo['longitude'],
                'address' => $geoInfo['address'],
                'device_fingerprint' => $fingerprint,
                'last_activity' => now(),
                'is_current' => true,
            ]);

            session()->put('user_session_id', $session->id);

        } catch (\Exception $e) {
            \Log::error('Failed to create UserSession: ' . $e->getMessage());
        }

        // Создаем UserOnlineSession
        try {
            UserOnlineSession::create([
                'user_id' => $user->id,
                'login_at' => now(),
                'session_id' => session()->getId(),
                'date' => now()->toDateString(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'last_activity_at' => now(),
            ]);

        } catch (\Exception $e) {
            \Log::error('Failed to create UserOnlineSession: ' . $e->getMessage());
        }

        event(new Registered($user));
        Auth::login($user);

        return redirect(route('welcome', absolute: false));
    }

    private function createThumbnail($avatar, $avatarName): void
{
    $originalPath = $avatar->getRealPath();
    $imageInfo = getimagesize($originalPath);
    if (!$imageInfo) {
        return;
    }

    [$width, $height] = $imageInfo;
    $mime = $imageInfo['mime'];

    $sourceImage = match ($mime) {
        'image/jpeg' => imagecreatefromjpeg($originalPath),
        'image/png'  => imagecreatefrompng($originalPath),
        'image/gif'  => imagecreatefromgif($originalPath),
        'image/webp' => imagecreatefromwebp($originalPath),
        default      => null,
    };

    if (!$sourceImage) {
        return;
    }

    $thumbWidth = 100;
    $thumbHeight = 100;
    $thumbnail = imagecreatetruecolor($thumbWidth, $thumbHeight);

    if (in_array($mime, ['image/png', 'image/gif', 'image/webp'])) {
        imagealphablending($thumbnail, false);
        imagesavealpha($thumbnail, true);
        $transparent = imagecolorallocatealpha($thumbnail, 255, 255, 255, 127);
        imagefilledrectangle($thumbnail, 0, 0, $thumbWidth, $thumbHeight, $transparent);
    }

    imagecopyresampled($thumbnail, $sourceImage, 0, 0, 0, 0, $thumbWidth, $thumbHeight, $width, $height);

    ob_start();
    match ($mime) {
        'image/jpeg' => imagejpeg($thumbnail, null, 90),
        'image/png'  => imagepng($thumbnail, null, 9),
        'image/gif'  => imagegif($thumbnail),
        'image/webp' => imagewebp($thumbnail, null, 90),
    };
    $blob = ob_get_clean();

    Storage::disk('s3')->put('avatars/thumbnails/' . $avatarName, $blob);

    imagedestroy($sourceImage);
    imagedestroy($thumbnail);
}

}
