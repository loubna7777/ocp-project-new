<?php

namespace App\Notifications;

use App\Models\Operation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class NewOperationNotification extends Notification
{
    use Queueable;

    public $operation;

    public function __construct(Operation $operation)
    {
        $this->operation = $operation;
    }

    public function via($notifiable)
    {
        return ['database']; 
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => 'Nouvelle opération production créée',
            'operation_id' => $this->operation->id,
            'agent' => $this->operation->nom_agent_prod . ' ' . $this->operation->prenom_agent_prod,
            'time' => $this->operation->heure_controle,
        ];
    }
}