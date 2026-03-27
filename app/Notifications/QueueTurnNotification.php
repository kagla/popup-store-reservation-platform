<?php
namespace App\Notifications;
use App\Models\WaitingQueue;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class QueueTurnNotification extends Notification
{
    use Queueable;

    public function __construct(public WaitingQueue $queue) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('대기 순번이 도래했습니다!')
            ->greeting("안녕하세요, {$notifiable->name}님!")
            ->line("{$this->queue->popupStore->name}의 대기 순번이 도래했습니다.")
            ->line('30분 이내에 예약을 완료해주세요.')
            ->action('지금 예약하기', route('stores.show', $this->queue->popup_store_id))
            ->line('시간이 초과되면 다음 대기자에게 기회가 넘어갑니다.');
    }
}
