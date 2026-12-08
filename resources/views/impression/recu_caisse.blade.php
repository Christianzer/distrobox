@php
    $types = ['ver' => 'Versement', 'ent' => 'Entrée de caisse', 'sor' => 'Sortie de caisse'];
    $categories = ['SC' => 'Commercial', 'SP' => 'Superviseur', 'SA' => 'Super Admin', 'FO' => 'Fournisseur',
                   'CL' => 'Client', 'GE' => 'Gérant', 'DM' => 'Client DMG'];
    $type = $types[$paiement->type_mouvement] ?? $paiement->type_mouvement;
    $sortie = $paiement->type_mouvement === 'sor';
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu {{ $numero }}</title>
    <style>
        @page { margin: 22px 28px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10.5px; color: #1f2937; }
        table { width: 100%; border-collapse: collapse; }
        .head td { vertical-align: middle; }
        .brand { font-size: 17px; font-weight: bold; color: #0b4a8f; letter-spacing: .5px; }
        .muted { color: #6b7280; }
        .title { font-size: 15px; font-weight: bold; color: #0a1f3d; text-align: right; }
        .badge { display: inline-block; padding: 3px 9px; border-radius: 9px; font-size: 9.5px; font-weight: bold;
                 background: {{ $sortie ? '#fdecea' : '#e7f6ec' }}; color: {{ $sortie ? '#b42318' : '#067647' }}; }
        .rule { border-top: 2px solid #0b4a8f; margin: 10px 0 12px; }
        .grid td { padding: 6px 8px; border-bottom: 1px solid #e5e7eb; }
        .grid td.l { width: 32%; color: #6b7280; }
        .amount { margin-top: 12px; background: #f3f5f9; border-left: 4px solid #0b4a8f; padding: 10px 12px; }
        .amount .v { font-size: 20px; font-weight: bold; color: #0a1f3d; }
        .amount .w { font-style: italic; color: #374151; margin-top: 3px; }
        .sign td { width: 50%; padding-top: 18px; vertical-align: top; }
        .sign .box { border-top: 1px solid #9ca3af; margin-top: 38px; padding-top: 4px; color: #6b7280; }
        .foot { margin-top: 12px; font-size: 8.5px; color: #9ca3af; text-align: center; }
    </style>
</head>
<body>
<table class="head">
    <tr>
        <td style="width:62px"><img src="{{ $logo }}" style="width:54px;height:54px" alt="Distribox"></td>
        <td>
            <div class="brand">DISTRIBOX</div>
            <div class="muted">Entrepôt {{ $paiement->entrepot ?? '—' }}</div>
        </td>
        <td class="title">
            REÇU DE CAISSE<br>
            <span class="muted" style="font-size:10.5px;font-weight:normal">N° {{ $numero }}</span><br>
            <span class="badge">{{ $type }}</span>
        </td>
    </tr>
</table>
<div class="rule"></div>

<table class="grid">
    <tr><td class="l">Date de l'opération</td><td>{{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y') }}</td></tr>
    <tr><td class="l">Compte</td><td><strong>{{ $paiement->personnel ?? '—' }}</strong>
            @if(isset($categories[$paiement->groupe])) ({{ $categories[$paiement->groupe] }}) @endif</td></tr>
    @if($paiement->telephone)
        <tr><td class="l">Téléphone</td><td>{{ $paiement->telephone }}</td></tr>
    @endif
    <tr><td class="l">Motif</td><td>{{ $paiement->type_mouvement === 'ver' ? 'Versement' : ($paiement->description ?: '—') }}</td></tr>
</table>

<div class="amount">
    <div class="muted">{{ $sortie ? 'Montant remis' : 'Montant reçu' }}</div>
    <div class="v">{{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</div>
    <div class="w">Arrêté à la somme de {{ convertirMontantEnLettres((int) $paiement->montant) }}.</div>
</div>

<table class="sign">
    <tr>
        <td style="padding-right:20px"><div class="box">Signature du caissier</div></td>
        <td style="padding-left:20px"><div class="box">Signature {{ $sortie ? 'du bénéficiaire' : 'du déposant' }}</div></td>
    </tr>
</table>

<div class="foot">Édité le {{ now()->format('d/m/Y à H:i') }} par {{ auth()->user()->personnel }} — Distribox</div>
</body>
</html>
