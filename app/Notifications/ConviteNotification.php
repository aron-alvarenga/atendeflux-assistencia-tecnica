<?php

namespace App\Notifications;

use App\Models\Convite;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ConviteNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly Convite $convite,
        public readonly string $token,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $loja = $this->convite->loja->nome;
        $quem = $this->convite->convidadoPor?->name;

        return (new MailMessage)
            ->subject("Convite para a equipe da {$loja}")
            ->greeting('Olá!')
            ->line($quem
                ? "{$quem} convidou você para a equipe da {$loja} no ".config('app.name').'.'
                : "Você foi convidado para a equipe da {$loja} no ".config('app.name').'.')
            ->line('Papel: '.$this->convite->papel->label().'.')
            ->action('Aceitar convite', route('convites.aceitar', $this->token))
            ->line('Este convite expira em '.Convite::VALIDADE_EM_DIAS.' dias.')
            ->line('Se você não esperava este convite, pode ignorar este e-mail.');
    }
}
