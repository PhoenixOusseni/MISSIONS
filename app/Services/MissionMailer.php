<?php

namespace App\Services;

use App\Mail\MissionNotificationMail;
use App\Models\Mission;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MissionMailer
{
    /**
     * Envoie un e-mail de notification à chaque destinataire. Les échecs SMTP
     * sont journalisés et n'interrompent jamais le workflow appelant.
     */
    public static function envoyer(
        Mission $mission,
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
                    new MissionNotificationMail($mission, $titre, $contenu, $actionUrl, $actionLabel)
                );
            } catch (\Throwable $e) {
                Log::error("Échec d'envoi d'e-mail à {$user->email} pour la mission {$mission->reference} : {$e->getMessage()}");
            }
        }
    }
}
