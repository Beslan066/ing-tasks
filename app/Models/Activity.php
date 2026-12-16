<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

class Activity extends Model
{
    protected $table = 'activity_log';

    protected $fillable = [
        'user_id',
        'company_id',
        'subject_type',
        'subject_id',
        'action',
        'description',
        'properties',
        'old_values',
        'new_values'
    ];

    protected $casts = [
        'properties' => 'array',
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime'
    ];

    // === СВЯЗИ ===

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    // === СКОПЫ ===

    public function scopeForCompany($query, $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeOfType($query, $action)
    {
        return $query->where('action', $action);
    }

    public function scopeRecent($query, $limit = 50)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }

    // === МЕТОДЫ ===

    /**
     * Получить иконку для события
     */
    protected function iconMeta(): array
        {
            return match($this->action) {
                'task_created'         => ['sky',     'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z'],
                'task_assigned'        => ['violet',  'M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z'],
                'task_completed'       => ['emerald', 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                'task_updated'         => ['amber',   'M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10'],
                'task_deleted'         => ['rose',    'M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0'],
                'task_rejected'        => ['rose',    'M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                'user_invited'         => ['indigo',  'M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75'],
                'user_joined'          => ['emerald', 'M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM3 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 019.374 21c-2.331 0-4.512-.645-6.374-1.766z'],
                'user_left'            => ['slate',   'M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9'],
                'user_removed'         => ['rose',    'M22 10.5h-6m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z'],
                'invitation_cancelled' => ['slate',   'M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636'],
                'file_uploaded'        => ['sky',     'M18.375 12.739l-7.693 7.693a4.5 4.5 0 01-6.364-6.364l10.94-10.94A3 3 0 1119.5 7.372L8.552 18.32m.009-.01l-.01.01m5.699-9.941l-7.81 7.81a1.5 1.5 0 002.112 2.13'],
                'file_deleted'         => ['rose',    'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m6.75 12H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z'],
                'comment_added'        => ['violet',  'M8.625 9.75a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z'],
                default                => ['slate',   'M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0'],
            };
        }

    public function getIcon(): string
    {
        [, $path] = $this->iconMeta();

        return '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">'
            . '<path stroke-linecap="round" stroke-linejoin="round" d="' . $path . '"/></svg>';
    }

    public function getColorClass(bool $glass = false): string
    {
        [$tone] = $this->iconMeta();

        $tones = [
            'sky'     => ['bg-sky-50 text-sky-600 ring-sky-100',             'bg-sky-400/20 text-sky-200 ring-sky-300/30'],
            'violet'  => ['bg-violet-50 text-violet-600 ring-violet-100',    'bg-violet-400/20 text-violet-200 ring-violet-300/30'],
            'emerald' => ['bg-emerald-50 text-emerald-600 ring-emerald-100', 'bg-emerald-400/20 text-emerald-200 ring-emerald-300/30'],
            'amber'   => ['bg-amber-50 text-amber-600 ring-amber-100',       'bg-amber-400/20 text-amber-200 ring-amber-300/30'],
            'rose'    => ['bg-rose-50 text-rose-600 ring-rose-100',          'bg-rose-400/20 text-rose-200 ring-rose-300/30'],
            'indigo'  => ['bg-indigo-50 text-indigo-600 ring-indigo-100',    'bg-indigo-400/20 text-indigo-200 ring-indigo-300/30'],
            'slate'   => ['bg-slate-100 text-slate-500 ring-slate-200',      'bg-white/15 text-white/80 ring-white/20'],
        ];

        return $tones[$tone][$glass ? 1 : 0];
    }

    /**
     * Форматированная дата
     */
    public function getFormattedDate(): string
    {
        $now = Carbon::now();
        $created = $this->created_at;

        if ($created->diffInMinutes($now) < 1) {
            return 'Только что';
        }

        if ($created->diffInHours($now) < 24) {
            return $created->diffForHumans();
        }

        if ($created->diffInDays($now) < 7) {
            return $created->format('l, H:i');
        }

        return $created->format('d.m.Y H:i');
    }

        protected static function booted(): void
    {
        static::created(function (Activity $activity) {
            try {
                $company = $activity->company;

                if (!$company || $company->license_type !== 'premium') {
                    return;
                }

                $recipients = $company->users()
                    ->where('is_active', true)
                    ->where('activity_email_notifications', true)
                    ->get()
                    ->filter(fn (User $user) => $user->isManager());

                foreach ($recipients as $recipient) {
                    \Illuminate\Support\Facades\Mail::to($recipient->email)
                        ->send(new \App\Mail\ActivityNotificationMail($activity, $recipient));
                }
            } catch (\Throwable $e) {
                \Log::error('ActivityMail failed: ' . $e->getMessage());
            }
        });
    }

}
