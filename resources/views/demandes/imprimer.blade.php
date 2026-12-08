<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Formulaire {{ $demande->reference }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        @page { size: A4 portrait; margin: 10mm; }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11pt;
            color: #000;
            background: #fff;
        }

        .sheet { width: 190mm; margin: 0 auto; }

        .logo { display: block; height: 22mm; margin: 0 auto 4mm; }

        h1 {
            text-align: center;
            font-size: 12.5pt;
            font-weight: 700;
            text-decoration: underline;
            letter-spacing: 0.2px;
            margin-bottom: 7mm;
        }

        .row { display: flex; align-items: flex-end; gap: 2mm; margin-bottom: 3.2mm; }
        .lbl { font-weight: 700; white-space: nowrap; }
        .fill {
            flex: 1;
            border-bottom: 1px solid #000;
            min-height: 5.5mm;
            padding: 0 1.5mm 0.4mm;
        }
        .fill.short { flex: 0 0 18mm; text-align: center; }
        .motif {
            display: block;
            border-bottom: 1px solid #000;
            min-height: 16mm;
            margin: 1mm 0 5mm;
            padding: 1mm 1.5mm;
            white-space: pre-wrap;
        }

        .types { display: flex; gap: 6mm; margin: 4mm 0 5mm; }
        .types .lbl { width: 34mm; padding-top: 0.5mm; }
        .type-cols { display: flex; gap: 18mm; flex: 1; }
        .type-cols div { line-height: 1.45; }
        .box {
            display: inline-block;
            width: 3.6mm;
            height: 3.6mm;
            border: 1.4px solid #000;
            text-align: center;
            line-height: 3.2mm;
            font-size: 9pt;
            font-weight: 700;
            margin-right: 1.5mm;
            vertical-align: -0.3mm;
        }

        .periode { display: flex; align-items: flex-end; gap: 2.5mm; margin: 5mm 0 6mm; }
        .periode .sep { width: 0; height: 7mm; border-left: 1.5px solid #000; margin: 0 2mm; }

        .sign { display: flex; align-items: flex-end; gap: 4mm; margin-bottom: 3mm; }
        .sign .grow { flex: 1; }
        .sign .date { flex: 0 0 55mm; }

        .rule { border: none; border-top: 2.5px solid #000; margin: 4mm 0; }

        .avis { display: flex; align-items: center; margin-bottom: 3mm; }
        .avis .choices { margin-left: auto; display: flex; gap: 16mm; }
        .choice { display: flex; flex-direction: column; align-items: center; gap: 1mm; font-size: 11pt; }
        .choice .box { margin: 0; }

        .admin {
            background: #d9edf7;
            border: 1px solid #b7d4e8;
            padding: 3mm 4mm 3.5mm;
            margin-top: 3mm;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .admin h2 {
            font-size: 11pt;
            text-decoration: underline;
            margin-bottom: 2mm;
        }
        .admin .line { margin-bottom: 1.4mm; }
        .squares { display: flex; flex-direction: column; gap: 1.2mm; margin: 1.5mm 0 2mm 8mm; }
        .sq-row { display: flex; align-items: center; gap: 3mm; }
        .sq {
            width: 28mm;
            height: 6mm;
            border: 1.4px solid #000;
            background: #fff;
            text-align: center;
            line-height: 6mm;
            font-weight: 700;
        }

        .toolbar {
            width: 190mm;
            margin: 0 auto 4mm;
            text-align: right;
        }
        .toolbar button {
            background: #ea580c;
            color: #fff;
            border: 0;
            border-radius: 6px;
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        @media print {
            .toolbar { display: none; }
            body { background: #fff; }
        }
    </style>
</head>
<body>
@php
    $case = $demande->caseFormulaire();
    $coche = fn (string $cle) => $case === $cle ? '✓' : '';
    $datePiece = ($demande->submitted_at ?? $demande->created_at);
    $du = $demande->date_debut->format('d/m/Y');
    $au = $demande->date_fin->format('d/m/Y');
    if ($demande->heure_debut && $demande->heure_fin) {
        $du .= ' '.substr((string) $demande->heure_debut, 0, 5);
        $au .= ' '.substr((string) $demande->heure_fin, 0, 5);
    }
    $accordee = $demande->statut === 'approuvee';
    $refusee = $demande->statut === 'rejetee';
@endphp

<div class="toolbar">
    <button type="button" onclick="window.print()">Télécharger / Imprimer</button>
</div>

<div class="sheet">
    <img class="logo" src="{{ asset('images/auxfin-bf.png') }}" alt="AUXFIN BURKINA FASO">

    <h1>FORMULAIRE D'AUTORISATION D'ABSENCE ET DE DEMANDE DE CONGE</h1>

    <div class="row">
        <span class="lbl">Nom et Prénom :</span>
        <span class="fill">{{ $demande->demandeur->nom_complet }}</span>
    </div>
    <div class="row">
        <span class="lbl">Titre :</span>
        <span class="fill">{{ $demande->demandeur->poste }}</span>
    </div>

    <div class="types">
        <span class="lbl">Type de congé :</span>
        <div class="type-cols">
            <div>
                <div><span class="box">{{ $coche('annuel') }}</span> Congé annuel</div>
                <div><span class="box">{{ $coche('permission') }}</span> Permission<br>exceptionnelle</div>
                <div><span class="box">{{ $coche('maladie') }}</span> Maladie</div>
            </div>
            <div>
                <div><span class="box">{{ $coche('recuperation') }}</span> Récupération</div>
                <div><span class="box">{{ $coche('sans_solde') }}</span> Congé sans solde</div>
                <div><span class="box">{{ $coche('absence') }}</span> Autorisation<br>d'absence</div>
            </div>
        </div>
    </div>

    <div class="lbl">Motif :</div>
    <div class="motif">{{ $demande->motif }}</div>

    <div class="periode">
        <span class="lbl">Période:</span>
        <span>Du</span>
        <span class="fill" style="text-align:center;">{{ $du }}</span>
        <span>au</span>
        <span class="fill" style="text-align:center;">{{ $au }}</span>
        <span class="sep"></span>
        <span class="lbl">Soit:</span>
        <span class="fill short">{{ $demande->jours_calendaires }}</span>
        <span>jours</span>
    </div>

    <div class="sign">
        <div class="grow row" style="margin:0;">
            <span class="lbl">Signature du demandeur :</span>
            <span class="fill">{{ $demande->demandeur->nom_complet }}</span>
        </div>
        <div class="date row" style="margin:0;">
            <span class="lbl">Date:</span>
            <span class="fill">{{ $datePiece?->format('d/m/Y') }}</span>
        </div>
    </div>
    <div class="row">
        <span class="lbl">Intérim sera assuré par :</span>
        <span class="fill"></span>
    </div>

    <div class="avis">
        <span class="lbl">Avis du superviseur hiérarchique :</span>
        <div class="choices">
            <div class="choice">Favorable <span class="box"></span></div>
            <div class="choice">Défavorable <span class="box"></span></div>
        </div>
    </div>
    <div class="row">
        <span>Commentaires : RAS</span>
        <span class="fill"></span>
    </div>
    <div class="sign">
        <div class="grow row" style="margin:0;">
            <span>Signature du superviseur direct :</span>
            <span class="fill"></span>
        </div>
        <div class="date row" style="margin:0;">
            <span class="lbl">Date:</span>
            <span class="fill"></span>
        </div>
    </div>

    <hr class="rule">

    <div class="avis">
        <span class="lbl">Décision du Directeur Général de Auxfin Burkina:</span>
        <div class="choices">
            <div class="choice">Accordé <span class="box">{{ $accordee ? '✓' : '' }}</span></div>
            <div class="choice">Refusé <span class="box">{{ $refusee ? '✓' : '' }}</span></div>
        </div>
    </div>
    <div class="row">
        <span>Commentaires :</span>
        <span class="fill">{{ $demande->commentaire_decision }}</span>
    </div>
    <div class="sign">
        <div class="grow row" style="margin:0;">
            <span>Signature Du Directeur Général Auxfin Burkina :</span>
            <span class="fill"></span>
        </div>
        <div class="date row" style="margin:0;">
            <span>Date:</span>
            <span class="fill">
                @if($demande->decided_at)
                    {{ $demande->decided_at->format('d/m/Y') }}
                @else
                    &nbsp;&nbsp;&nbsp;/&nbsp;&nbsp;&nbsp;/ {{ now()->year }}
                @endif
            </span>
        </div>
    </div>

    <div class="admin">
        <h2>Observations de l'Administration :</h2>
        <div class="line"><strong>Période du contrat :</strong>
            &nbsp; du: &nbsp;&nbsp;&nbsp;/&nbsp;&nbsp;&nbsp;/ 202&nbsp;&nbsp;
            &nbsp; au: &nbsp;&nbsp;&nbsp;/&nbsp;&nbsp;&nbsp;/ 202&nbsp;&nbsp;
        </div>
        <div class="squares">
            <div class="sq-row">Solde des congés à la date de la demande: <span class="sq"></span> Ouvrés</div>
            <div class="sq-row">Nombre de jours demandés: <span class="sq">{{ $demande->jours_ouvres }}</span> Ouvrés</div>
            <div class="sq-row">Nouveau solde : <span class="sq"></span> Ouvrés</div>
        </div>
        <div class="row" style="margin:0;">
            <span>Visa de l'Administration (nom, signature et date) :</span>
            <span class="fill">
                @if($demande->decideur)
                    {{ $accordee ? 'Accordé' : 'Refusé' }} — {{ $demande->decideur->nom_complet }} — {{ $demande->decided_at?->format('d/m/Y') }}
                    @if($demande->commentaire_decision)
                        — {{ $demande->commentaire_decision }}
                    @endif
                @endif
            </span>
        </div>
    </div>
</div>
</body>
</html>
