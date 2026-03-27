<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class SubmissionNotification extends Notification
{
    public function __construct(
        protected string $title,
        protected string $body,
        protected string $icon = 'heroicon-o-bell',
        protected string $iconColor = 'primary',
        protected ?string $url = null,
    ) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        // This format is what Filament expects to read in its notification bell
        return [
            'title' => $this->title,
            'body'  => $this->body,
            'icon'  => $this->icon,
            'iconColor' => $this->iconColor,
            'actions' => $this->url ? [
                [
                    'name'  => 'ver',
                    'label' => 'Ver',
                    'url'   => $this->url,
                    'shouldOpenUrlInNewTab' => false,
                    'color' => null,
                    'icon'  => null,
                    'iconPosition' => 'before',
                    'size'  => 'sm',
                    'isOutlined' => false,
                    'isDisabled' => false,
                    'extra'  => [],
                    'shouldClose' => false,
                ],
            ] : [],
            'status' => 'success',
            'duration' => 'persistent',
            'format' => 'filament',
        ];
    }
}
