<?php

namespace App\Mail;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ActivityNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Activity $activity,
        public User $recipient
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Новое действие в компании: ' . strip_tags($this->activity->description),
        );
    }

    public function content(): Content
    {
        $labels = [
            'task_created'   => 'Создание задачи',
            'task_assigned'  => 'Назначение задачи',
            'task_completed' => 'Завершение задачи',
            'task_updated'   => 'Обновление задачи',
            'task_deleted'   => 'Удаление задачи',
            'task_rejected'  => 'Отклонение задачи',
            'user_invited'   => 'Приглашение сотрудника',
            'user_joined'    => 'Новый сотрудник',
            'user_left'      => 'Выход из компании',
            'user_removed'   => 'Удаление сотрудника',
            'file_uploaded'  => 'Загрузка файла',
            'file_deleted'   => 'Удаление файла',
            'comment_added'  => 'Новый комментарий',
        ];

        return new Content(
            view: 'emails.activity-notification',
            with: [
                'recipientName' => $this->recipient->name,
                'companyName'   => $this->activity->company?->name ?? 'Ваша компания',
                'actorName'     => $this->activity->user?->name ?? 'Система',
                'actionLabel'   => $labels[$this->activity->action] ?? 'Действие в системе',
                'createdAt'     => $this->activity->created_at->format('d.m.Y H:i'),
                'feedUrl'       => route('activity.index'),
            ]
        );
    }
}
