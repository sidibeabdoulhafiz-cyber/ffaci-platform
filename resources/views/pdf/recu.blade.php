{{-- Registration receipt as a PDF (dompdf: plain HTML + inline CSS, no Tailwind). --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Reçu {{ $participant->numero_inscription }}</title>
    <style>
        @page { margin: 28px 34px; }
        body { font-family: DejaVu Sans, sans-serif; color: #1E1433; font-size: 12px; }
        .bandeau { height: 8px; background: #592678; }
        .entete { margin-top: 18px; }
        .entete td { vertical-align: middle; }
        .titre-doc { font-size: 10px; letter-spacing: 2px; text-transform: uppercase; color: #20a1dc; }
        h1 { font-size: 18px; color: #592678; margin: 6px 0 0; line-height: 1.3; }
        .ticket { margin-top: 22px; border: 2px dashed #27a955; border-radius: 10px; padding: 16px; text-align: center; background: #f1fbf4; }
        .ticket .libelle { font-size: 10px; letter-spacing: 2px; text-transform: uppercase; color: #555; }
        .ticket .code { font-size: 26px; font-weight: bold; letter-spacing: 2px; margin-top: 6px; }
        table.infos { width: 100%; margin-top: 22px; border-collapse: collapse; }
        table.infos td { padding: 8px 0; border-bottom: 1px solid #eee; }
        table.infos td.cle { color: #666; width: 34%; }
        table.infos td.valeur { font-weight: bold; }
        .note { margin-top: 20px; padding: 12px; background: #f6f3fa; border-radius: 8px; }
        .pied { margin-top: 26px; font-size: 9px; color: #888; text-align: center; }
    </style>
</head>
<body>
    <div class="bandeau"></div>
    <table class="entete" width="100%">
        <tr>
            <td width="80"><img src="{{ $logo }}" width="70" alt=""></td>
            <td>
                <div class="titre-doc">Reçu d'inscription</div>
                <h1>{{ $participant->edition?->nom }} édition des Foulées des Forces Armées de Côte d'Ivoire</h1>
            </td>
        </tr>
    </table>

    <div class="ticket">
        <div class="libelle">Code d'inscription</div>
        <div class="code">{{ $participant->numero_inscription }}</div>
    </div>

    <table class="infos">
        <tr><td class="cle">Participant</td><td class="valeur">{{ $participant->prenom }} {{ $participant->nom }}</td></tr>
        <tr><td class="cle">Parcours</td><td class="valeur">{{ $participant->parcours?->nom }}</td></tr>
        @if ($participant->edition?->date_debut)
            <tr><td class="cle">Date</td><td class="valeur">{{ $participant->edition->date_debut->translatedFormat('d F Y') }}@if ($participant->edition->horaires), {{ $participant->edition->horaires }}@endif</td></tr>
        @endif
        @if ($participant->edition?->lieu)
            <tr><td class="cle">Lieu</td><td class="valeur">{{ $participant->edition->lieu }}</td></tr>
        @endif
        <tr><td class="cle">Inscrit le</td><td class="valeur">{{ $participant->created_at->translatedFormat('d F Y à H\hi') }}</td></tr>
    </table>

    <div class="note">Présentez ce reçu, ou simplement votre code, lors du retrait de votre languette.</div>

    <div class="pied">{{ $site->nom_plateforme }} · {{ preg_replace('#^https?://#', '', config('app.url')) }}</div>
</body>
</html>
