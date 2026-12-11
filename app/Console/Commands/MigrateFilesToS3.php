<?php

namespace App\Console\Commands;

use App\Models\File;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class MigrateFilesToS3 extends Command
{
    protected $signature = 'files:migrate-to-s3 {--delete-local : Удалить локальные копии после успешного переноса}';
    protected $description = 'Переносит локальные файлы и аватарки с диска public в S3';

    public function handle()
    {
        // 1. Перенос файлов из таблицы files
        $files = File::where('disk', 'public')->orWhereNull('disk')->get();
        $this->info("Найдено файлов для переноса: {$files->count()}");

        foreach ($files as $file) {
            $path = $file->path ?? $file->file_path;

            if (!$path || !Storage::disk('public')->exists($path)) {
                $this->warn("Пропущен (нет на диске): ID {$file->id} — {$path}");
                continue;
            }

            try {
                // Читаем потоком, чтобы не забить оперативную память на больших файлах
                $stream = Storage::disk('public')->readStream($path);
                Storage::disk('s3')->put($path, $stream);

                if (is_resource($stream)) {
                    fclose($stream);
                }

                $file->update(['disk' => 's3']);

                if ($this->option('delete-local')) {
                    Storage::disk('public')->delete($path);
                }

                $this->line("Перенесён файл ID {$file->id}: {$path}");
            } catch (\Throwable $e) {
                $this->error("Ошибка переноса ID {$file->id}: " . $e->getMessage());
            }
        }

        // 2. Перенос аватарок пользователей
        $users = User::whereNotNull('avatar')->where('avatar', '!=', '')->get();
        $this->info("Найдено аватарок для переноса: {$users->count()}");

        foreach ($users as $user) {
            if (Storage::disk('public')->exists($user->avatar)) {
                try {
                    $stream = Storage::disk('public')->readStream($user->avatar);
                    Storage::disk('s3')->put($user->avatar, $stream);

                    if (is_resource($stream)) {
                        fclose($stream);
                    }

                    // Переносим миниатюру, если она есть
                    $thumbPath = 'avatars/thumbnails/' . basename($user->avatar);
                    if (Storage::disk('public')->exists($thumbPath)) {
                        $thumbStream = Storage::disk('public')->readStream($thumbPath);
                        Storage::disk('s3')->put($thumbPath, $thumbStream);
                        if (is_resource($thumbStream)) {
                            fclose($thumbStream);
                        }
                    }

                    if ($this->option('delete-local')) {
                        Storage::disk('public')->delete([$user->avatar, $thumbPath]);
                    }

                    $this->line("Перенесён аватар пользователя ID {$user->id}");
                } catch (\Throwable $e) {
                    $this->error("Ошибка переноса аватара ID {$user->id}: " . $e->getMessage());
                }
            }
        }

        $this->info('Миграция завершена!');
    }
}
