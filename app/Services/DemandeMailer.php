<?php

namespace App\Services;

use App\Mail\DemandeNotificationMail;
use App\Models\DemandePersonnel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class DemandeMailer
{
    /**
     * Envoie un e-mail pour une demande de congé ou une autorisation d'absence.
     * Un échec SMTP est journalisé et n'interrompt pas le traitement.
     */
    public static function envoyer(
        DemandePersonnel $demande,
        iterable $destinataires,
        string $titre,
        string $contenu,
        ?string $actionUrl = null,
        ?string $actionLabel = null,
    ): void {
        foreach ($destinataires as $user) {
            if (empty($user?->email)) {
                continue;
            }

            try {
                Mail::to($user->email)->send(
                    new DemandeNotificationMail($demande, $titre, $contenu, $actionUrl, $actionLabel)
                );
            } catch (\Throwable $e) {
                Log::error("Échec d'envoi d'e-mail à {$user->email} pour la demande {$demande->reference} : {$e->getMessage()}");
            }
        }
    }
}
