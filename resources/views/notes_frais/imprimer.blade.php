<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Note de frais — {{ $mission->reference }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            font-size: 11pt;
            color: #000;
            background: white;
        }

        /* ══ EN-TÊTE ══ */
        .letterhead {
            text-align: center;
            padding: 5mm 12mm 0;
        }
        .letterhead img {
            max-height: 80px;
            display: block;
            margin: 0 auto;
        }
        .orange-rule {
            border: none;
            border-top: 6.5px solid #e87722;
            margin: 4px 12mm 4px;
        }
        .contact-info {
            text-align: left;
            padding: 0 12mm 4mm;
            font-size: 8pt;
            line-height: 1.45;
            color: #222;
        }

        /* ══ CONTENU ══ */
        .page {
            padding: 3mm 12mm 25mm;
        }

        /* ── Titre ── */
        .doc-title {
            text-align: center;
            border: 1px solid #000;
            padding: 6px 10px 4px;
            margin-bottom: 0;
        }
        .doc-title h1 { font-size: 13pt; font-weight: bold; }
        .doc-title p  { font-size: 9.5pt; font-style: italic; }

        /* ── Info row ── */
        .info-row {
            display: flex;
            border: 1px solid #000;
            border-top: none;
        }
        .info-cell {
            flex: 1;
            padding: 6px 8px;
            font-size: 10.5pt;
        }
        .info-cell:first-child { border-right: 1px solid #000; }
        .info-cell .label { font-weight: bold; color: #c05000; }
        .info-cell .val {
            border-bottom: 1px dotted #c05000;
            display: inline-block;
            min-width: 55%;
            min-height: 1em;
            padding-left: 4px;
        }

        /* ── Activité ── */
        .activite-row {
            border: 1px solid #000;
            border-top: none;
            padding: 4px 8px 8px;
            font-size: 10.5pt;
        }
        .activite-row .label { font-weight: bold; color: #c05000; }
        .activite-lines { margin-top: 2px; }
        .dot-line {
            border-bottom: 1px dotted #c05000;
            height: 1.4em;
            margin-bottom: 3px;
        }

        /* ── Tableau ── */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10.5pt;
        }
        table th {
            font-weight: bold;
            text-align: center;
            border: 1px solid #000;
            padding: 5px 6px;
            vertical-align: middle;
        }
        table td {
            border: 1px solid #000;
            padding: 6px 6px;
            vertical-align: top;
        }
        .td-libelle { min-height: 2.2em; }
        .td-right   { text-align: right; white-space: nowrap; }
        .td-center  { text-align: center; }
        .tfoot-row td { font-weight: bold; }
        .tfoot-row.reste { font-size: 11pt; }

        /* ── Justifié / Reversement ── */
        .footer-rows {
            width: 100%;
            border-collapse: collapse;
            font-size: 10.5pt;
        }
        .footer-rows td {
            border: 1px solid #000;
            border-top: none;
            padding: 5px 8px;
        }
        .footer-rows .label { font-weight: bold; }
        .footer-rows .val {
            border-bottom: 1px dotted #000;
            display: inline-block;
            min-width: 55%;
            min-height: 1em;
            padding-left: 4px;
        }

        /* ══ PIED DE PAGE FIXE ══ */
        .page-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 0 12mm 6mm;
        }
        .footer-rule {
            border: none;
            border-top: 4px solid #e87722;
            margin-bottom: 3px;
        }
        .footer-content {
            display: flex;
            justify-content: space-between;
            font-size: 8pt;
            font-weight: bold;
            color: #222;
        }

        @media print {
            body { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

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

        <div class="no-print" style="text-align:right; margin-bottom:10px;">
            <button onclick="window.print()"
                    style="background:#ea580c;color:#fff;border:none;padding:7px 18px;border-radius:5px;cursor:pointer;font-size:11px;font-weight:600;">
                Imprimer
            </button>
        </div>

        {{-- Titre --}}
        <div class="doc-title">
            <h1>Note de frais Mission</h1>
            <p>(joindre pièces justificatives)</p>
        </div>

        {{-- Nom & Date --}}
        <div class="info-row">
            <div class="info-cell">
                <span class="label">Nom &amp; Prénom :</span>
                <span class="val">{{ $mission->demandeur->nom_complet }}</span>
            </div>
            <div class="info-cell">
                <span class="label">Date :</span>
                <span class="val">{{ $noteFrais->date_note->format('d/m/Y') }}</span>
            </div>
        </div>

        {{-- Activité --}}
        <div class="activite-row">
            <div class="label">Activité</div>
            <div class="activite-lines">
                <div class="dot-line" style="padding-left:4px;">{{ $mission->titre }}</div>
                <div class="dot-line"></div>
                <div class="dot-line"></div>
            </div>
        </div>

        {{-- Tableau des dépenses --}}
        @php
            $totalJustifie = $noteFrais->lignes->sum('montant');
            $avanceRecue   = (float) $noteFrais->avance_recue;
            $reste         = $avanceRecue - $totalJustifie;
        @endphp

        <table>
            <thead>
                <tr>
                    <th style="width:38%">Libellé des dépenses</th>
                    <th style="width:16%">Montant</th>
                    <th style="width:24%">Type de pièce<br>justificative</th>
                    <th style="width:22%">Observation</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($noteFrais->lignes as $ligne)
                    <tr>
                        <td class="td-libelle">{{ $ligne->libelle }}</td>
                        <td class="td-right">{{ $ligne->montant ? number_format($ligne->montant, 0, ',', ' ') : '' }}</td>
                        <td class="td-center">{{ $ligne->type_piece_justificative ?? '' }}</td>
                        <td>{{ $ligne->observation ?? '' }}</td>
                    </tr>
                @endforeach
                @for ($i = $noteFrais->lignes->count(); $i < 6; $i++)
                    <tr>
                        <td class="td-libelle">&nbsp;</td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                @endfor
            </tbody>
            <tfoot>
                <tr class="tfoot-row">
                    <td><strong>TOTAL</strong></td>
                    <td class="td-right"><strong>{{ number_format($totalJustifie, 0, ',', ' ') }}</strong></td>
                    <td colspan="2"></td>
                </tr>
                <tr class="tfoot-row">
                    <td>avance reçue</td>
                    <td class="td-right">{{ number_format($avanceRecue, 0, ',', ' ') }}</td>
                    <td colspan="2"></td>
                </tr>
                <tr class="tfoot-row reste">
                    <td><strong>{{ $reste >= 0 ? 'Reste à reverser' : 'Reste à percevoir' }}</strong></td>
                    <td class="td-right"><strong>{{ number_format(abs($reste), 0, ',', ' ') }}</strong></td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>

        {{-- Justifié le / Reversement --}}
        <table class="footer-rows">
            <tr>
                <td style="width:50%">
                    <span class="label">Justifié le :</span>
                    <span class="val">{{ $noteFrais->justifie_le?->format('d/m/Y') ?? '' }}</span>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="label">Reversement fait le :</span>
                    <span class="val">{{ $noteFrais->reversement_fait_le?->format('d/m/Y') ?? '' }}</span>
                </td>
            </tr>
        </table>

    </div>

    {{-- ════ PIED DE PAGE ════ --}}
    <div class="page-footer">
        <hr class="footer-rule">
        <div class="footer-content">
            <span>Compte UBA N°01248. 401140001108 68</span>
            <span>AUXFIN BURKINA FASO SASU</span>
        </div>
    </div>

    <script>window.onload = function () { window.print(); }</script>

</body>
</html>
