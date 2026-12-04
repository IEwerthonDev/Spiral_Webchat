<?php

namespace App\Events\Chat;

use App\Models\Mensagem;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EnviarMensagem implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Mensagem $mensagem, public int $notificacaoContato)
    {
    }

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('user.' . $this->notificacaoContato);
    }

    public function broadcastAs(): string
    {
        return 'EnviarMensagem';
    }

    public function broadcastWith(): array
    {
        return ['mensagem' => $this->mensagem];
    }
}
