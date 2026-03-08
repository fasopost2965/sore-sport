<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sore Sport - Dashboard Premium (Draft)</title>
    
    <!-- Polices requises par le Brief: Playfair Display, Plus Jakarta Sans, Space Grotesk -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600&display=swap" rel="stylesheet">
    
    <style>
        /* --- VARIABLES DU BRIEF --- */
        :root {
            --primary: #0a6fc2;       /* Bleu institutionnel */
            --primary-dark: #0554a0;  /* Bleu hover */
            --accent: #e07c00;        /* Orange accent */
            
            --blue-pale: #e8f2fb;
            --orange-pale: #fff4e6;
            
            --bg: #f7f6f4;            /* Fond off-white général */
            --white: #ffffff;         /* Cartes Bento */
            
            --ink: #0f1117;           /* Textes forts / Titres */
            --ink-2: #1e2330;         /* Dark mode hints / Sidebar */
            --ink-mid: #4a5568;       /* Textes courants */
            --border: #e2e6ec;        /* Bordures élégantes */
            
            --font-serif: 'Playfair Display', serif;
            --font-sans: 'Plus Jakarta Sans', sans-serif;
            --font-mono: 'Space Grotesk', sans-serif;
        }

        /* --- RESET & LAYOUT GLOBAL --- */
        body, html {
            margin: 0;
            padding: 0;
            font-family: var(--font-sans);
            background-color: var(--bg);
            color: var(--ink-mid);
            height: 100vh;
            overflow: hidden;
            -webkit-font-smoothing: antialiased;
        }

        .dashboard-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            height: 100vh;
        }

        /* --- SIDEBAR (INK-2 Premium) --- */
        .sidebar {
            background-color: var(--ink-2);
            color: rgba(255,255,255,0.7);
            border-right: 1px solid rgba(255,255,255,0.05);
            display: flex;
            flex-direction: column;
            padding: 32px 24px;
        }

        .brand {
            font-family: var(--font-mono);
            font-weight: 600;
            font-size: 1.25rem;
            color: var(--white);
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 48px;
            letter-spacing: 0.05em;
        }
        .brand-icon {
            width: 32px;
            height: 32px;
            background: var(--primary);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 16px;
        }

        .nav-menu {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .nav-item {
            padding: 12px 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .nav-item:hover {
            background-color: rgba(255,255,255,0.05);
            color: var(--white);
        }
        .nav-item.active {
            color: var(--white);
            border-left: 3px solid var(--primary);
            background: linear-gradient(90deg, rgba(10,111,194,0.15) 0%, transparent 100%);
        }

        .badge {
            background: var(--accent);
            color: var(--white);
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 0.75rem;
            margin-left: auto;
        }

        .sidebar-footer {
            margin-top: auto;
            font-size: 0.8rem;
            color: rgba(255,255,255,0.4);
            padding-top: 24px;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        /* --- MAIN CONTENT & HEADER --- */
        .main-content {
            padding: 48px 56px;
            overflow-y: auto;
        }

        .greeting-header {
            margin-bottom: 48px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        /* Playfair Display monumental */
        .greeting-title {
            font-family: var(--font-serif);
            font-size: 3rem;
            font-weight: 600;
            color: var(--ink);
            margin: 0 0 8px 0;
            letter-spacing: -0.02em;
        }
        .greeting-title i {
            color: var(--primary);
            font-style: italic;
        }
        .greeting-sub {
            font-size: 1.1rem;
            color: var(--ink-mid);
            margin: 0;
        }

        /* Profile Pill (Glassmorphism / Clean) */
        .profile-pill {
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--white);
            padding: 8px 16px 8px 8px;
            border-radius: 50px;
            border: 1px solid var(--border);
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
            cursor: pointer;
            transition: box-shadow 0.3s ease;
        }
        .profile-pill:hover {
            box-shadow: 0 6px 15px rgba(0,0,0,0.05);
        }
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--blue-pale);
            border: 2px solid var(--white);
            background-size: cover;
            background-position: center;
        }
        .profile-name {
            font-weight: 600;
            color: var(--ink);
            font-size: 0.95rem;
        }

        /* --- BENTO GRID SYSTEM --- */
        .bento-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-auto-rows: minmax(140px, auto);
            gap: 24px;
        }

        .bento-card {
            background: var(--white);
            border-radius: 16px;
            padding: 28px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 20px rgba(15, 17, 23, 0.03);
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.4s ease;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        /* Hover Elevation demandée dans le brief */
        .bento-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(10, 111, 194, 0.08);
        }

        /* Petite barre de couleur (Micro-UI Brief) */
        .card-top-bar {
            position: absolute;
            top: 0; left: 0;
            height: 4px;
            width: 36px;
            background: var(--primary);
            transition: width 0.4s ease;
        }
        .bento-card:hover .card-top-bar {
            width: 100%;
        }
        .card-top-bar.orange { background: var(--accent); }

        .card-title {
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--ink-mid);
            margin: 0 0 16px 0;
        }

        /* Grid specific sizing */
        .cell-large { grid-column: span 2; grid-row: span 2; }
        .cell-wide { grid-column: span 2; grid-row: span 1; }
        .cell-tall { grid-column: span 1; grid-row: span 2; }

        /* Typography for Numbers (Playfair Serif) */
        .stat-value {
            font-family: var(--font-serif);
            font-size: 3.8rem;
            font-weight: 700;
            color: var(--ink);
            line-height: 1;
            margin: auto 0;
        }
        .stat-value.accent { color: var(--accent); }

        /* Bouton Primaire Brief */
        .btn-blue {
            background: var(--primary);
            color: var(--white);
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-family: var(--font-sans);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            cursor: pointer;
            transition: all 0.3s ease;
            width: fit-content;
        }
        .btn-blue:hover {
            background: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(10,111,194,0.4);
        }
        
        .btn-outline {
            background: transparent;
            color: var(--ink);
            border: 1px solid var(--border);
            padding: 12px 24px;
            border-radius: 8px;
            font-family: var(--font-sans);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-outline:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--blue-pale);
        }

        /* Liste Design / Notifications */
        .list-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 0;
            border-bottom: 1px solid var(--border);
            transition: background 0.2s;
        }
        .list-item:last-child { border-bottom: none; }
        .list-item:hover { background-color: rgba(0,0,0,0.01); }
        .li-title { font-weight: 600; color: var(--ink); font-size: 0.95rem; }
        .li-sub { font-size: 0.85rem; color: var(--ink-mid); margin-top:2px; }
        
        .status-badge {
            background: var(--blue-pale);
            color: var(--primary);
            padding: 4px 10px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 0.75rem;
        }

        /* Card Stack preview concept */
        .card-stack-preview {
            position: relative;
            height: 140px;
            margin-top: auto;
        }
        .stack-item {
            position: absolute;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px;
            width: 80%;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: all 0.4s ease;
        }
        .stack-item:nth-child(1) { z-index: 3; bottom: 0; left: 0; }
        .stack-item:nth-child(2) { z-index: 2; bottom: 10px; left: 10px; transform: scale(0.95); opacity: 0.8; }
        .stack-item:nth-child(3) { z-index: 1; bottom: 20px; left: 20px; transform: scale(0.9); opacity: 0.5; }
        .bento-card:hover .stack-item:nth-child(2) { left: 40px; opacity:1; }
        .bento-card:hover .stack-item:nth-child(3) { left: 80px; opacity:0.8; }

    </style>
</head>
<body>

<div class="dashboard-layout">
    
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">⚡</div>
            Sore Sport
        </div>
        <ul class="nav-menu">
            <li class="nav-item active">Vue d'ensemble</li>
            <li class="nav-item">Profil Athlète</li>
            <li class="nav-item">Candidatures & Vidéos</li>
            <li class="nav-item">Contrats</li>
            <li class="nav-item">Messagerie <span class="badge">2</span></li>
        </ul>
        <div class="sidebar-footer">
            &copy; 2026 Sore Sport Management.<br>Agent sportif enregistré F.F.F
        </div>
    </aside>

    <!-- CONTENT -->
    <main class="main-content">
        
        <!-- HEADER -->
        <header class="greeting-header">
            <div>
                <h1 class="greeting-title">Bienvenue, <i>Alexandre</i>.</h1>
                <p class="greeting-sub">Voici un résumé exclusif de vos opportunités et de vos performances.</p>
            </div>
            
            <div class="profile-pill">
                <div class="avatar" style="background-image: url('https://images.unsplash.com/photo-1544161515-4ab6ce6db874?ixlib=rb-1.2.1&auto=format&fit=crop&w=150&q=80');"></div>
                <span class="profile-name">Alexandre D.</span>
                <span style="color:var(--border);">▼</span>
            </div>
        </header>

        <!-- BENTO GRID -->
        <section class="bento-grid">
            
            <!-- STAT 1: Valorisation (Serif monumental) -->
            <div class="bento-card">
                <div class="card-top-bar"></div>
                <h3 class="card-title">Valeur Estimée</h3>
                <div class="stat-value">2.4<span style="font-size:1.5rem; color:var(--ink-mid);">M €</span></div>
                <p style="font-size: 0.85rem; color: #22c55e; font-weight: 600; margin-bottom:0;">+ 12% cette saison</p>
            </div>

            <!-- STAT 2: Offres -->
            <div class="bento-card">
                <div class="card-top-bar orange"></div>
                <h3 class="card-title">Offres Proposées</h3>
                <div class="stat-value accent">3</div>
                <div style="margin-top:auto">
                    <button class="btn-blue" style="padding: 10px 16px; font-size: 0.8rem;">Consulter</button>
                </div>
            </div>

            <!-- TALL CELL : Dossiers -->
            <div class="bento-card cell-tall">
                <div class="card-top-bar"></div>
                <h3 class="card-title">Dernières Activités</h3>
                
                <div style="display:flex; flex-direction:column; gap:8px;">
                    <div class="list-item">
                        <div>
                            <div class="li-title">Club de Ligue 2 🇫🇷</div>
                            <div class="li-sub">Intérêt prononcé. Contact agent.</div>
                        </div>
                        <div class="status-badge">Nouveau</div>
                    </div>
                    
                    <div class="list-item">
                        <div>
                            <div class="li-title">Mise à jour vidéo CV</div>
                            <div class="li-sub">Par Sore Studio</div>
                        </div>
                        <div class="status-badge" style="background:var(--bg); color:var(--ink-mid);">Terminé</div>
                    </div>
                    
                    <div class="list-item">
                        <div>
                            <div class="li-title">Entretien Visio (Club Espagnol)</div>
                            <div class="li-sub">Demain, 14h00 CET</div>
                        </div>
                        <div class="status-badge" style="background: var(--orange-pale); color:var(--accent);">À venir</div>
                    </div>
                </div>
            </div>

            <!-- WIDE CELL: Agent info -->
            <div class="bento-card cell-wide" style="background: linear-gradient(135deg, var(--white) 0%, var(--blue-pale) 100%);">
                <div class="card-top-bar"></div>
                <h3 class="card-title">Votre Agent Référent</h3>
                
                <div style="display:flex; align-items:center; gap: 24px; margin-top:12px;">
                    <div class="avatar" style="width: 72px; height: 72px; background-image: url('https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-1.2.1&auto=format&fit=crop&w=250&q=80');"></div>
                    <div>
                        <h4 style="margin:0 0 6px 0; font-size:1.3rem; color:var(--ink); font-family:var(--font-serif);">Marc Leroy</h4>
                        <p style="margin:0; font-size:0.95rem; color:var(--ink-mid);">Agent F.F.F licencié, Expert Marché Européen</p>
                    </div>
                    
                    <div style="margin-left:auto; display:flex; gap:12px;">
                        <button class="btn-outline">Prendre RDV</button>
                        <button class="btn-blue">Message</button>
                    </div>
                </div>
            </div>

            <!-- WIDE CELL: Card Stack Demo -->
            <div class="bento-card cell-wide">
                <div class="card-top-bar orange"></div>
                <h3 class="card-title">Documents & Contrats (Drag Concept)</h3>
                
                <div class="card-stack-preview">
                    <div class="stack-item">
                        <strong>Contrat Sponsoring 2026/2027</strong><br>
                        <span style="font-size:0.8rem; color:var(--ink-mid);">En attente de signature - 30/06/2026</span>
                    </div>
                    <div class="stack-item">Facture Sore Management #202</div>
                    <div class="stack-item">Synthèse médicale Q1</div>
                </div>
            </div>

        </section>

    </main>
</div>

</body>
</html>
