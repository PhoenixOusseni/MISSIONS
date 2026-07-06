<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ordre de Mission {{ $ordre->numero_ordre }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        @page {
            size: A4 portrait;
            margin: 0;
        }

        html,
        body {
            width: 210mm;
            height: 297mm;
            font-family: 'Times New Roman', serif;
            font-size: 11pt;
            color: #000;
            background: white;
            overflow: hidden;
        }

        /* ── Wrapper pleine page ── */
        .sheet {
            width: 210mm;
            height: 297mm;
            display: flex;
            flex-direction: column;
            padding: 0;
        }

        /* ══ EN-TÊTE ══ */
        .letterhead {
            text-align: center;
            padding: 5mm 18mm 0;
        }

        .letterhead img {
            max-height: 80px;
            display: block;
            margin: 0 auto;
        }

        .orange-rule {
            border: none;
            border-top: 6px solid #e87722;
            margin: 4px 18mm 3px;
        }

        .contact-info {
            padding: 0 18mm 3mm;
            font-size: 7pt;
            line-height: 1.4;
            color: #222;
        }

        /* ══ CONTENU ══ */
        .page {
            flex: 1;
            padding: 3mm 18mm 2mm;
        }

        .doc-title {
            text-align: center;
            margin-bottom: 6mm;
        }

        .doc-title h1 {
            font-size: 13pt;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .doc-title .order-num {
            font-size: 11pt;
            font-weight: bold;
            margin-top: 2px;
        }

        .member-line {
            margin-bottom: 6px;
            font-size: 11pt;
        }

        .member-line .fill {
            border-bottom: 1px dotted #000;
            display: inline-block;
            width: 83%;
            min-height: 1em;
        }

        .members {
            margin-bottom: 5mm;
        }

        .field-line {
            margin-bottom: 5mm;
            font-size: 11pt;
        }

        .field-line .label {
            font-weight: bold;
        }

        .field-line .fill {
            border-bottom: 1px dotted #000;
            display: inline-block;
            min-width: 58%;
            min-height: 1em;
            padding-left: 4px;
        }

        .thanks {
            margin: 5mm 0 8mm;
            font-size: 11pt;
        }

        .signature-area {
            text-align: right;
            font-size: 11pt;
        }

        .signature-area .fait {
            margin-bottom: 8mm;
        }

        .signature-area .title {
            font-weight: bold;
            margin-bottom: 14mm;
        }

        .signature-area .name {
            font-weight: bold;
        }

        /* ══ PIED DE PAGE ══ */
        .page-footer {
            padding: 0 18mm 5mm;
            margin-top: auto;
        }

        .footer-rule {
            border: none;
            border-top: 4px solid #e87722;
            margin-bottom: 3px;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            font-size: 7.5pt;
            font-weight: bold;
            color: #222;
        }

        @media print {
            body {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <div class="sheet">

        {{-- ════ EN-TÊTE ════ --}}
        <div class="letterhead">
            <img src="{{ asset('images/auxfin-bf.png') }}" alt="AUXFIN BURKINA FASO">
        </div>
        <hr class="orange-rule">
        <div class="contact-info">
            02 BP 5098 Ouagadougou 02<br>
            Tel :(+226) 25 47 54 54<br>
            Email : auxfin.burkinafaso@auxfin.com<br>
            Quartier Ouaga 2000,<br>
            Ouagadougou Burkina Faso<br>
            RCCM N°BF-OUA-01-2023-B17-06956<br>
            N°IFU:00204160D<br>
            DCI-Ouaga 8
        </div>

        {{-- ════ CONTENU ════ --}}
        <div class="page">

            <div class="no-print" style="text-align:right; margin-bottom:8px;">
                <button onclick="window.print()"
                    style="background:#ea580c;color:#fff;border:none;padding:6px 16px;border-radius:5px;cursor:pointer;font-size:11px;font-weight:600;">
                    Imprimer
                </button>
            </div>

            <div class="doc-title" style="margin: 8mm;">
                <h1>Ordre de Mission</h1>
                <div class="order-num">N° {{ $ordre->numero_ordre }}</div>
            </div>

            <div class="members">
                @php
                    $demandeurLigne =
                        $mission->demandeur->nom_complet .
                        ($mission->demandeur->poste ? ' — ' . $mission->demandeur->poste : '');

                    if ($ordre->equipe && count($ordre->equipe)) {
                        $equipeReste = collect($ordre->equipe)->map(
                            fn($m) => trim(($m['prenom'] ?? '') . ' ' . ($m['nom'] ?? '')) .
                                (!empty($m['poste']) ? ' — ' . $m['poste'] : ''),
                        );
                    } elseif ($mission->membres->count()) {
                        $equipeReste = $mission->membres->map(
                            fn($m) => $m->nom_affichage . ($m->role_dans_mission ? ' — ' . $m->role_dans_mission : ''),
                        );
                    } else {
                        $equipeReste = collect();
                    }
                    $lignes = collect([$demandeurLigne])->merge($equipeReste);
                @endphp
                @for ($i = 0; $i < max(4, $lignes->count()); $i++)
                    <div class="member-line">Mr./Mme <span class="fill">{{ $lignes->get($i, '') }}</span></div>
                @endfor
            </div>

            <br><br>

            <div class="field-line">
                <span class="label">Lieu de la mission :</span>
                <span
                    class="fill">{{ trim(($mission->zone_intervention ?? '') . ($mission->lieu_precis ? ' — ' . $mission->lieu_precis : '')) }}</span>
            </div>

            <div class="field-line">
                <span class="label">Objet de la mission :</span>
                <span class="fill">{{ $mission->titre }}</span>
            </div>

            <br><br>

            <div class="field-line">
                <span class="label">Date de départ :</span>
                <span class="fill">{{ $mission->date_debut->format('d/m/Y') }}</span>
            </div>

            <div class="field-line">
                <span class="label">Date de retour :</span>
                <span class="fill">{{ $mission->date_fin->format('d/m/Y') }}</span>
            </div>

            <div class="field-line">
                <span class="label">Immatriculation Véhicule :</span>
                <span class="fill">{{ $ordre->numero_vehicule ?? '' }}</span>
            </div>

            <div class="field-line">
                <span class="label">Conduit par :</span>
                <span class="fill">{{ $ordre->chauffeur ?? '' }}</span>
            </div>

            <p class="thanks">Nous vous remercions de leur faciliter l'accomplissement de cette mission.</p>

            <div class="signature-area" style="margin-top: 70px;">
                <p class="fait">Fait à Ouagadougou, le {{ $ordre->date_emission->format('d/m/Y') }}</p>
                <br>
                <p class="title">Directeur Général</p>
                <br><br><br>
                <p class="name">{{ $mission->approbateurDG->nom_complet ?? '' }}</p>
            </div>

        </div>

        {{-- ════ PIED DE PAGE ════ --}}
        <div class="page-footer">
            <hr class="footer-rule">
            <div class="footer-content">
                <span>Compte UBA N°01248. 401140001108 68</span>
                <span>AUXFIN BURKINA FASO SASU</span>
            </div>
        </div>

    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>

</html>
