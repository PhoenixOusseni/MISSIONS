<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>{{ $titre }}</title>
<style>
    body { font-family: Arial, Helvetica, sans-serif; background: #f4f4f5; margin: 0; padding: 0; }
    .wrapper { max-width: 560px; margin: 0 auto; padding: 24px 16px; }
    .card { background: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; }
    .header { background: #ea580c; color: #ffffff; padding: 20px 24px; font-size: 17px; font-weight: bold; }
    .body { padding: 24px; color: #1e293b; font-size: 14px; line-height: 1.6; }
    .body h2 { font-size: 16px; margin: 0 0 12px; color: #1e293b; }
    .meta { background: #f8fafc; border-radius: 8px; padding: 12px 16px; margin: 16px 0; font-size: 13px; color: #475569; }
    .meta strong { color: #ea580c; }
    .btn { display: inline-block; margin-top: 16px; background: #ea580c; color: #ffffff !important; text-decoration: none; padding: 10px 22px; border-radius: 8px; font-weight: 600; font-size: 14px; }
    .footer { text-align: center; font-size: 11px; color: #94a3b8; padding: 16px; }
</style>
</head>
<body>
<div class="wrapper">
    <div class="card">
        <div class="header">AUXFIN Burkina Faso — Congés et absences</div>
        <div class="body">
            <h2>{{ $titre }}</h2>
            <p>{{ $contenu }}</p>
            <div class="meta">
                <strong>{{ $demande->reference }}</strong><br>
                {{ $demande->demandeur->nom_complet }}
                @if($demande->libelleTypeConge())
                    — {{ $demande->libelleTypeConge() }}
                @elseif($demande->type === 'absence')
                    — Autorisation d'absence
                @endif
                <br>
                Du {{ $demande->date_debut->format('d/m/Y') }} au {{ $demande->date_fin->format('d/m/Y') }}
                ({{ $demande->duree_libelle }})
            </div>
            @if ($actionUrl)
                <a href="{{ $actionUrl }}" class="btn">{{ $actionLabel ?? 'Voir la demande' }}</a>
            @endif
        </div>
    </div>
    <div class="footer">Ceci est un message automatique, merci de ne pas y répondre.</div>
</div>
</body>
</html>
