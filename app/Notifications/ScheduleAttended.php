<?php

namespace App\Notifications;

use App\Models\Schedule;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ScheduleAttended extends Notification
{
    use Queueable;

    public Schedule $schedule;
    public string $userName;

    public function __construct(Schedule $schedule, string $userName)
    {
        $this->schedule = $schedule;
        $this->userName = $userName;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'schedule_id' => $this->schedule->id,
            'judul' => $this->schedule->judul,
            'tanggal' => $this->schedule->tanggal->format('Y-m-d'),
            'user_name' => $this->userName,
            'message' => "{$this->userName} mengikuti kegiatan: {$this->schedule->judul}",
        ];
    }
}
