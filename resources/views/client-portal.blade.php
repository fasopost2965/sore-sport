<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portail Muti-Profils — Sore Sport</title>
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600&display=swap" rel="stylesheet">
  
  <style>
    :root {
      --primary: #1a6fc4;
      --accent: #e07c00;
      --ink: #0f1117;
      --ink-mid: #4a5568;
      --ink-2: #1e2330;
      --bg: #f7f6f4;
      --white: #ffffff;
      --border: #e2e6ec;
      --success: #16a34a;
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: var(--bg);
      color: var(--ink);
      display: flex;
      height: 100vh;
      overflow: hidden;
      -webkit-font-smoothing: antialiased;
    }

    /* Sidebar */
    .sidebar {
      width: 260px;
      background: var(--ink-2);
      color: var(--white);
      display: flex;
      flex-direction: column;
      padding: 32px 24px;
      flex-shrink: 0;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 50px;
    }
    .brand-icon {
      font-size: 24px;
    }
    .brand-text {
      font-family: 'Space Grotesk', sans-serif;
      font-weight: 700;
      letter-spacing: 0.1em;
      font-size: 14px;
      text-transform: uppercase;
    }
    .brand-text span {
      display: block;
      font-size: 10px;
      color: rgba(255,255,255,0.5);
      letter-spacing: 0.2em;
    }

    .nav-label {
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      color: rgba(255,255,255,0.4);
      margin: 24px 0 12px 12px;
      font-weight: 600;
    }
    
    .nav-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px;
      border-radius: 10px;
      color: rgba(255,255,255,0.7);
      text-decoration: none;
      font-size: 14px;
      font-weight: 500;
      transition: all 0.2s;
      cursor: pointer;
      margin-bottom: 4px;
    }
    .nav-item:hover, .nav-item.active {
      background: rgba(255,255,255,0.08);
      color: var(--white);
    }
    .nav-item.active {
      background: var(--primary);
    }
    
    .badge {
      margin-left: auto;
      background: var(--accent);
      color: var(--white);
      font-size: 10px;
      font-weight: 700;
      padding: 2px 6px;
      border-radius: 12px;
    }

    /* Main Area */
    .main {
      flex: 1;
      display: flex;
      flex-direction: column;
      overflow-y: auto;
    }

    /* Topbar */
    .topbar {
      height: 80px;
      padding: 0 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1px solid var(--border);
      background: rgba(247,246,244,0.8);
      backdrop-filter: blur(12px);
      position: sticky;
      top: 0;
      z-index: 10;
    }

    .top-user {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    
    .top-user-info div:first-child {
      font-weight: 600;
      font-size: 14px;
    }
    .top-user-info div:last-child {
      font-size: 12px;
      color: var(--ink-mid);
    }
    .avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--ink), var(--ink-mid));
      color: var(--white);
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Space Grotesk', sans-serif;
      font-weight: 700;
    }

    /* Content */
    .content {
      padding: 40px;
      max-width: 1200px;
      margin: 0 auto;
      width: 100%;
    }

    .header-section {
      margin-bottom: 40px;
    }
    .greeting {
      font-family: 'Playfair Display', serif;
      font-size: 40px;
      font-weight: 700;
      color: var(--ink);
      line-height: 1.2;
    }
    .greeting em {
      font-style: italic;
      color: var(--primary);
    }
    .subtitle {
      font-size: 16px;
      color: var(--ink-mid);
      margin-top: 8px;
    }

    /* Grid Layout */
    .bento {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
    }

    .card {
      background: var(--white);
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 32px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.02);
      position: relative;
      overflow: hidden;
    }
    
    .card.span-2 { grid-column: span 2; }
    
    .card-title {
      font-family: 'Space Grotesk', sans-serif;
      font-size: 13px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--ink-mid);
      margin-bottom: 24px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    /* Progress Pipeline */
    .pipeline-wrapper {
      position: relative;
      padding-top: 20px;
    }
    
    .progress-bar {
      height: 6px;
      background: var(--bg);
      border-radius: 6px;
      margin-bottom: 30px;
      position: relative;
    }
    .progress-fill {
      position: absolute;
      top: 0; left: 0;
      height: 100%;
      background: linear-gradient(90deg, var(--primary), #38bdf8);
      border-radius: 6px;
      transition: width 0.5s ease-in-out;
    }
    
    .stages {
      display: flex;
      justify-content: space-between;
      position: relative;
    }
    
    .stage {
      text-align: center;
      width: 20%;
      position: relative;
    }
    
    .stage::before {
      content: '';
      position: absolute;
      top: -33px;
      left: 50%;
      transform: translateX(-50%);
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background: var(--bg);
      border: 2px solid var(--border);
      z-index: 2;
    }
    
    .stage.done::before {
      background: var(--primary);
      border-color: var(--primary);
    }
    .stage.active::before {
      background: var(--white);
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(10,111,194,0.2);
    }
    
    .stage-label {
      font-size: 13px;
      font-weight: 600;
      color: var(--ink-mid);
    }
    .stage.active .stage-label {
      color: var(--primary);
      font-weight: 700;
    }

    /* Action List */
    .action-item {
      display: flex;
      align-items: flex-start;
      gap: 16px;
      padding: 16px;
      background: var(--bg);
      border-radius: 12px;
      margin-bottom: 12px;
      border: 1px solid transparent;
      transition: all 0.2s;
    }
    .action-item:hover {
      border-color: var(--primary);
      background: var(--white);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(10,111,194,0.08);
    }
    .action-icon {
      width: 32px;
      height: 32px;
      border-radius: 8px;
      background: rgba(224,124,0,0.1);
      color: var(--accent);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      flex-shrink: 0;
    }
    .btn-sm {
      background: var(--ink);
      color: var(--white);
      border: none;
      padding: 8px 16px;
      border-radius: 6px;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
    }
    .btn-sm.primary { background: var(--primary); }

    /* Agent Card */
    .agent-card {
      background: var(--ink);
      color: var(--white);
      border: none;
    }
    .agent-card .card-title { color: rgba(255,255,255,0.5); }
    .agent-profile {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
    }
    .agent-av {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      background: url('https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&q=80&w=200') center/cover;
      margin-bottom: 16px;
      border: 3px solid rgba(255,255,255,0.1);
    }

    .test-switcher {
      padding: 8px 16px;
      border-radius: 8px;
      border: 1px solid var(--border);
      background: var(--bg);
      font-family: var(--font-sans);
      font-weight: 600;
      color: var(--primary);
      cursor: pointer;
      outline: none;
    }

  </style>
</head>
<body>

  <!-- SIDEBAR (Client Version) -->
  <aside class="sidebar" id="appSidebar">
    <div class="brand">
      <div class="brand-icon">⚡</div>
      <div class="brand-text">SORE SPORT<span id="brandSub">Portail Client</span></div>
    </div>
    
    <nav id="navItems">
      <div class="nav-label" id="navGroup1">Mon Dossier</div>
      <a href="#" class="nav-item active">📊 Synthèse & Avancement</a>
      <a href="#" class="nav-item" id="navLink1">📜 Mes Contrats <span class="badge">1</span></a>
      <a href="#" class="nav-item" id="navLink2">💶 Factures & Devis</a>
      
      <div class="nav-label" id="navGroup2">Ressources</div>
      <a href="#" class="nav-item">📁 Coffre-fort (Docs)</a>
      <a href="#" class="nav-item" id="navLink3">🏥 Bilan Médical</a>
      <a href="#" class="nav-item">💬 Messagerie Directe</a>
    </nav>
  </aside>

  <!-- MAIN AREA -->
  <main class="main">
    
    <header class="topbar">
      <!-- Mocker Switcher pour la Démo -->
      <div style="display:flex; align-items:center; gap:12px;">
        <span style="font-size:12px;color:var(--ink-mid);font-weight:600;text-transform:uppercase;">🧪 Changer de vue :</span>
        <select class="test-switcher" id="profileSwitcher" onchange="switchProfile(this.value)">
          <option value="athlete">👱‍♂️ Vue Athlète (Client)</option>
          <option value="club">🏟️ Vue Club (Partenaire)</option>
          <option value="sponsor">👟 Vue Sponsor (Marque)</option>
        </select>
      </div>

      <div class="top-user">
        <div style="font-size:20px; cursor:pointer;">🔔<span style="display:inline-block;width:8px;height:8px;background:var(--accent);border-radius:50%;margin-left:-8px;margin-top:-10px;vertical-align:top;"></span></div>
        <div class="avatar" id="topAvatar">TG</div>
        <div class="top-user-info">
          <div id="topName">Thomas Girard</div>
          <div id="topRole">Athlète Pro</div>
        </div>
      </div>
    </header>

    <div class="content">
      
      <div class="header-section">
        <h1 class="greeting">Bonjour, <em id="greetName">Thomas</em></h1>
        <p class="subtitle">Heureux de vous revoir. Voici <span id="greetText">l'état d'avancement de votre dossier à ce jour.</span></p>
      </div>

      <div class="bento">
        
        <!-- MODULE 1: PIPELINE STATUS -->
        <div class="card span-2">
          <div class="card-title">📍 Statut actuel : <span id="pipeStatus" style="color:var(--primary);margin-left:6px;">Négociation en cours (Lyon FC)</span></div>
          
          <div class="pipeline-wrapper">
            <div class="progress-bar">
              <div class="progress-fill" id="pipeFill" style="width:50%"></div>
            </div>
            
            <div class="stages" id="pipeStages">
              <!-- Dynamically filled -->
            </div>
          </div>
        </div>

        <!-- MODULE 2: AGENT CARD -->
        <div class="card agent-card">
          <div class="card-title">🛡️ Votre Référent Dédié</div>
          <div class="agent-profile">
            <div class="agent-av"></div>
            <div class="agent-name" id="agentName">Marc Leroy</div>
            <div class="agent-role" id="agentRole">Agent FIFA certifié FFF</div>
            
            <button class="agent-btn" onclick="alert('Ouverture messagerie')">✉️ Lui envoyer un message</button>
            <button class="agent-btn" style="background:var(--primary); border:none;" onclick="alert('Réservation Calendly')">📅 Planifier un appel (15m)</button>
          </div>
        </div>

        <!-- MODULE 3: ACTION REQUIRED -->
        <div class="card span-2">
          <div class="card-title" style="color:var(--accent);">⚠️ Actions requises de votre part</div>
          
          <div id="actionList">
             <!-- Dynamically filled -->
          </div>

        </div>

        <!-- MODULE 4: RECENT INVOICES -->
        <div class="card">
          <div class="card-title">💶 Dernières transactions</div>
          
          <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--border); padding-bottom:12px; margin-bottom:12px;">
            <div>
              <div style="font-weight:600; font-size:14px;" id="invName">Acompte dossier initial</div>
              <div style="font-size:12px; color:var(--ink-mid);">Facture SSM-2026-003</div>
            </div>
            <div style="text-align:right;">
                <div style="font-family:'Space Grotesk',sans-serif; font-weight:700;" id="invTotal">2 450 €</div>
                <div style="font-size:10px; background:var(--success); color:var(--white); padding:2px 6px; border-radius:4px; display:inline-block; text-transform:uppercase;">Payé</div>
            </div>
          </div>

          <div style="text-align:center; padding-top:10px;">
              <a href="#" style="color:var(--primary); font-size:13px; font-weight:600; text-decoration:none;">Historique complet →</a>
          </div>
        </div>

      </div>
    </div>
  </main>

  <script>
    const DB = {
      athlete: {
        rawName: "Thomas Girard",
        firstName: "Thomas",
        role: "Athlète Pro (Football)",
        avatar: "TG",
        greet: "l'avancement de votre dossier de transfert exclusif.",
        pipeStatus: "Négociations (Lyon FC)",
        stages: ["Prise de contact", "Audit Stratégie", "Négociations", "Avenant", "Signature"],
        activeStage: 2, // 0-indexed
        agentName: "Marc Leroy",
        agentRole: "Agent de Joueurs FFF",
        actions: [
          { icon: "✍️", color: "var(--accent)", title: "Signature Mandat Exclusif", desc: "Autorisation obligatoire pour entamer les négociations officielles.", btn: "Signer DocuSign", btnClass: "btn-sm primary" },
          { icon: "🆔", color: "var(--primary)", title: "Pièce d'identité", desc: "Passeport requis pour homologation LFP.", btn: "Uploader", btnClass: "btn-sm" }
        ],
        nav: { group1: "Mon Dossier", link1: "📜 Mes Contrats", link2: "💶 Mes Revenus", group2: "Performances", link3: "🏥 Bilan Médical & Data" }
      },

      club: {
        rawName: "Olympique Lyonnais",
        firstName: "Direction Sportive",
        role: "Club & Partenaire Institutionnel",
        avatar: "OL",
        greet: "le suivi de vos acquisitions et litiges juridiques.",
        pipeStatus: "Validation Juridique (Achat T. Girard)",
        stages: ["Ciblage Besoin", "Vérifications FIFA", "Audit Contrat", "Validation CA"],
        activeStage: 2,
        agentName: "Sophie Martin",
        agentRole: "Consultante Juridique & Sportive",
        actions: [
          { icon: "⚖️", color: "var(--accent)", title: "Retour Audit Légal", desc: "Clôture de la période d'examen de la jurisprudence FIFPRO.", btn: "Valider en CA", btnClass: "btn-sm primary" },
          { icon: "💶", color: "var(--primary)", title: "Paiement Commission (SSM-003)", desc: "En attente de votre règlement sous 15 jours.", btn: "Payer (Stripe)", btnClass: "btn-sm" }
        ],
        nav: { group1: "Mandats & Procédures", link1: "📜 Mandats de recherche", link2: "💶 Factures fournisseurs", group2: "Dossiers", link3: "⚖️ Suivi Litiges FIFA" }
      },

      sponsor: {
        rawName: "Nike France",
        firstName: "Marketing (Nike)",
        role: "Sponsor & Équipementier",
        avatar: "NF",
        greet: "l'activation de la campagne de Droits d'Image.",
        pipeStatus: "Planification Shooting (K. Mendez)",
        stages: ["Casting Athlètes", "Contrat Média", "Shooting / Production", "Validation Assets"],
        activeStage: 1,
        agentName: "Marc Leroy",
        agentRole: "Manager Image & Droits",
        actions: [
          { icon: "📸", color: "var(--primary)", title: "Besoins Techniques Vidéo", desc: "Merci d'uploader le brief créatif de la nouvelle chaussure.", btn: "Uploader Brief", btnClass: "btn-sm primary" }
        ],
        nav: { group1: "Campagnes", link1: "🎬 Suivi Droits & Media", link2: "💶 Facturation & RoI", group2: "Assets", link3: "🖼️ Banque d'Images" }
      }
    };

    function switchProfile(type) {
        const d = DB[type];
        
        // Header
        document.getElementById('topAvatar').innerHTML = d.avatar;
        document.getElementById('topName').innerHTML = d.rawName;
        document.getElementById('topRole').innerHTML = d.role;
        document.getElementById('greetName').innerHTML = d.firstName;
        document.getElementById('greetText').innerHTML = d.greet;
        
        // Agent
        document.getElementById('agentName').innerHTML = d.agentName;
        document.getElementById('agentRole').innerHTML = d.agentRole;

        // Pipeline
        document.getElementById('pipeStatus').innerHTML = d.pipeStatus;
        const fillPrc = (d.activeStage / (d.stages.length - 1)) * 100;
        document.getElementById('pipeFill').style.width = fillPrc + '%';
        
        let pipeHTML = '';
        d.stages.forEach((st, idx) => {
            let clz = idx < d.activeStage ? 'done' : (idx === d.activeStage ? 'active' : '');
            pipeHTML += `
            <div class="stage ${clz}" style="width:${100/d.stages.length}%">
                <div class="stage-label">${st}</div>
            </div>`;
        });
        document.getElementById('pipeStages').innerHTML = pipeHTML;

        // Actions
        let actHTML = '';
        d.actions.forEach(a => {
            const bg = (a.btnClass.includes('primary')) ? 'rgba(224,124,0,0.1)' : 'rgba(10,111,194,0.1)';
            actHTML += `
            <div class="action-item">
                <div class="action-icon" style="background:${bg}; color:${a.color};">${a.icon}</div>
                <div style="flex:1;">
                    <div style="font-weight:600; font-size:14px; margin-bottom:4px;">${a.title}</div>
                    <div style="font-size:12px; color:var(--ink-mid);">${a.desc}</div>
                </div>
                <button class="${a.btnClass}">${a.btn}</button>
            </div>`;
        });
        document.getElementById('actionList').innerHTML = actHTML;

        // Nav
        document.getElementById('navGroup1').innerHTML = d.nav.group1;
        document.getElementById('navLink1').innerHTML = d.nav.link1;
        document.getElementById('navLink2').innerHTML = d.nav.link2;
        document.getElementById('navGroup2').innerHTML = d.nav.group2;
        document.getElementById('navLink3').innerHTML = d.nav.link3;
    }

    // Init
    switchProfile('athlete');
  </script>

</body>
</html>
