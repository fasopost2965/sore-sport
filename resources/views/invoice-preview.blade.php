<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prévisualisation - {{ $id }} - Sore Sport</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #0a6fc2;
            --ink: #0f1117;
            --ink-mid: #4a5568;
            --bg: #f7f6f4;
            --border: #e2e6ec;
            --font-serif: 'Playfair Display', serif;
            --font-sans: 'Plus Jakarta Sans', sans-serif;
            --font-mono: 'Space Grotesk', sans-serif;
        }

        body {
            background-color: #e8edf5;
            font-family: var(--font-sans);
            color: var(--ink);
            display: flex;
            justify-content: center;
            padding: 40px 20px;
            margin: 0;
            -webkit-font-smoothing: antialiased;
        }

        .paper {
            background: #ffffff;
            width: 100%;
            max-width: 800px;
            min-height: 1131px; /* A4 aspect ratio approx */
            padding: 60px 80px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.06);
            border-radius: 8px; /* Slight rounding to avoid brutal edges */
            position: relative;
        }

        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--primary);
            color: #fff;
            border: none;
            padding: 12px 24px;
            font-weight: 600;
            font-family: var(--font-sans);
            font-size: 14px;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(10,111,194,0.3);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        @media print {
            body { padding: 0; background: #fff; }
            .paper { box-shadow: none; padding: 0; margin: 0; max-width: 100%; border-radius: 0; }
            .print-btn { display: none; }
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 60px;
            border-bottom: 2px solid var(--ink);
            padding-bottom: 30px;
        }

        .brand-name {
            font-family: var(--font-mono);
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 0.1em;
            color: var(--ink);
        }

        .doc-title {
            font-family: var(--font-serif);
            font-size: 40px;
            font-weight: 700;
            color: var(--ink);
            margin: 0 0 10px 0;
            text-align: right;
        }

        .doc-meta {
            text-align: right;
            font-size: 13px;
            color: var(--ink-mid);
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .doc-meta strong {
            color: var(--ink);
            font-family: var(--font-mono);
        }

        .addresses {
            display: flex;
            justify-content: space-between;
            margin-bottom: 50px;
        }

        .address-block {
            width: 45%;
        }

        .address-title {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--ink-mid);
            font-weight: 700;
            margin-bottom: 12px;
        }

        .address-text {
            font-size: 14px;
            line-height: 1.6;
            color: var(--ink);
        }
        
        .address-text strong {
            font-size: 16px;
            display: block;
            margin-bottom: 4px;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }

        .invoice-table th {
            text-align: left;
            padding: 12px 10px;
            background: var(--bg);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--ink-mid);
            border-bottom: 2px solid var(--border);
        }
        
        .invoice-table th.right, .invoice-table td.right {
            text-align: right;
        }
        .invoice-table th.center, .invoice-table td.center {
            text-align: center;
        }

        .invoice-table td {
            padding: 16px 10px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
            color: var(--ink);
        }

        .totals {
            width: 350px;
            margin-left: auto;
        }

        .tot-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            font-size: 14px;
            color: var(--ink-mid);
        }

        .tot-row.grand {
            border-top: 2px solid var(--ink);
            margin-top: 10px;
            padding-top: 15px;
            font-weight: 700;
            color: var(--ink);
            font-size: 20px;
            font-family: var(--font-mono);
        }

        .tot-row.grand span:last-child {
            color: var(--primary);
        }

        .footer {
            margin-top: 80px;
            padding-top: 30px;
            border-top: 1px solid var(--border);
            font-size: 11px;
            color: var(--ink-mid);
            text-align: center;
            line-height: 1.6;
        }

        /* Watermark */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-family: var(--font-serif);
            font-size: 120px;
            font-weight: 700;
            color: rgba(10, 111, 194, 0.03);
            pointer-events: none;
            white-space: nowrap;
            z-index: 0;
        }
    </style>
</head>
<body>

    <button class="print-btn" onclick="window.print()">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M6 9V2h12v7"></path><path d="M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"></path><path d="M6 14h12v8H6z"></path></svg>
        Imprimer / Sauvegarder
    </button>

    <div class="paper">
        <div class="watermark">SORE SPORT MGT.</div>

        <div class="header">
            <div>
                <div class="brand-name">⚡ SORE SPORT</div>
                <div style="margin-top: 8px; font-size: 13px; color: var(--ink-mid);">Management & Représentation Sportive</div>
            </div>
            <div>
                <h1 class="doc-title">{{ str_contains(strtolower($id), 'dev') ? 'DEVIS' : 'FACTURE' }}</h1>
                <div class="doc-meta">
                    <div>Document N° : <strong>{{ $id }}</strong></div>
                    <div>Date d'émission : <strong>{{ date('d / m / Y') }}</strong></div>
                    @if(!str_contains(strtolower($id), 'dev'))
                    <div>Date d'échéance : <strong>{{ date('d / m / Y', strtotime('+30 days')) }}</strong></div>
                    @endif
                </div>
            </div>
        </div>

        <div class="addresses">
            <div class="address-block">
                <div class="address-title">Émetteur</div>
                <div class="address-text">
                    <strong>Sore Sport Management</strong>
                    123 Avenue des Champs-Élysées<br>
                    75008 Paris, France<br>
                    contact@sore-sports.com<br>
                    N° TVA : FR 12 345678901
                </div>
            </div>
            <div class="address-block" style="background: var(--bg); padding: 20px; border-radius: 8px;">
                <div class="address-title">Facturé à</div>
                <div class="address-text">
                    <strong>Client Partenaire</strong>
                    (Adresses & Société dynamiques)<br>
                    (Récupérées depuis la base lors de l'export)
                </div>
            </div>
        </div>

        <table class="invoice-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="center" width="10%">Qté</th>
                    <th class="right" width="20%">Prix Unitaire HT</th>
                    <th class="center" width="10%">TVA</th>
                    <th class="right" width="20%">Total HT</th>
                </tr>
            </thead>
            <tbody>
                <!-- Exemple de données dynamiques injectables -->
                <tr>
                    <td>Commission agent / Représentation sportive exclusive</td>
                    <td class="center">1</td>
                    <td class="right">85 000,00 €</td>
                    <td class="center">20%</td>
                    <td class="right">85 000,00 €</td>
                </tr>
                <tr>
                    <td>Frais de gestion dossier et consulting stratégique</td>
                    <td class="center">1</td>
                    <td class="right">2 500,00 €</td>
                    <td class="center">20%</td>
                    <td class="right">2 500,00 €</td>
                </tr>
            </tbody>
        </table>

        <div class="totals">
            <div class="tot-row">
                <span>Total HT</span>
                <span style="font-family: var(--font-mono); color: var(--ink)">87 500,00 €</span>
            </div>
            <div class="tot-row">
                <span>TVA (20%)</span>
                <span style="font-family: var(--font-mono); color: var(--ink)">17 500,00 €</span>
            </div>
            <div class="tot-row grand">
                <span>Net à payer TTC</span>
                <span>105 000,00 €</span>
            </div>
        </div>

        <div class="footer">
            Conditions de paiement : Le règlement est attendu sous 30 jours nets. En cas de retard, des pénalités de retard légales (taux BCE + 10 points) et une indemnité de recouvrement de 40€ seront appliqués.<br>
            Sore Sport Management SAS au capital de 50 000€ - RCS Paris 123 456 789
        </div>
    </div>
</body>
</html>
