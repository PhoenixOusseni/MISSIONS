<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MissionNotification extends Model
{
    protected $table = 'mission_notifications';

    protected $fillable = [
        'user_id',
        'mission_id',
        'titre',
        'message',
        'lien',
        'type',
        'lu',
        'lu_at',
    ];

    protected function casts(): array
    {
        return [
            'lu'     => 'boolean',
            'lu_at'  => 'datetime',
        ];
    }

    // -------------------------------------------------------------------------
    // Relations
    // -------------------------------------------------------------------------

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    public function marquerLue(): void
    {
        if (! $this->lu) {
            $this->update(['lu' => true, 'lu_at' => now()]);
        }
    }

    // Crée une notification pour un utilisateur donné
    public static function envoyer(
        int    $userId,
        int    $missionId,
        string $titre,
        string $message,
        string $type = 'info'
    ): self {
        return static::create(compact('userId', 'missionId', 'titre', 'message', 'type') + [
            'user_id'    => $userId,
            'mission_id' => $missionId,
        ]);
    }
}
