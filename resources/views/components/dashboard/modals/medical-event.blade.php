<!-- MEDICAL EVENT MODAL -->
<div class="modal-overlay" id="medEventModal">
  <div class="modal" style="max-width:540px">
    <div class="modal-head"><div class="modal-title">Événement <em>Médical</em></div><button class="modal-close" onclick="closeModal('medEventModal')">✕</button></div>
    <div class="modal-body">
      <div class="form-row"><div class="f-group"><label class="f-label">Athlète</label><select class="f-sel"><option>Karim Mendez</option><option>Thomas Girard</option></select></div><div class="f-group"><label class="f-label">Type</label><select class="f-sel"><option>Blessure</option><option>Visite médicale transfert</option><option>Test physique</option><option>Contrôle périodique</option></select></div></div>
      <div class="form-row"><div class="f-group"><label class="f-label">Zone corporelle</label><input class="f-in" placeholder="Ex: Cheville gauche"></div><div class="f-group"><label class="f-label">Sévérité</label><select class="f-sel"><option>Légère (0–7 jours)</option><option>Modérée (1–4 semaines)</option><option>Grave (1–3 mois)</option><option>Critique (3+ mois)</option></select></div></div>
      <div class="form-row"><div class="f-group"><label class="f-label">Date début</label><input class="f-in" type="date"></div><div class="f-group"><label class="f-label">Retour estimé</label><input class="f-in" type="date"></div></div>
      <div class="f-group form-row one" style="margin-bottom:0"><label class="f-label">Diagnostic & protocole de soin</label><textarea class="f-ta" placeholder="Diagnostic médical, traitement prescrit, protocole de rééducation…"></textarea></div>
    </div>
    <div class="modal-footer"><button class="btn btn-outline btn-sm" onclick="closeModal('medEventModal')">Annuler</button><button class="btn btn-primary" onclick="closeModal('medEventModal');toast('✅ Événement médical enregistré','success')">Enregistrer</button></div>
  </div>
</div>

<!-- ══ VIEW: MESSAGING ══ -->
<div class="view" id="view-messages">
  <div style="padding:24px 32px 0;display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
    <div><div class="section-title" style="font-family:'Playfair Display',serif;font-size:28px;font-weight:600">Messagerie <em style="font-style:italic;color:var(--primary)">Sécurisée</em></div><div class="section-sub">Communications chiffrées internes — remplace WhatsApp</div></div>
    <button class="btn btn-primary" onclick="toast('💬 Nouvelle conversation créée','success')">+ Nouvelle conversation</button>
  </div>
  <div style="padding:0 32px 28px;flex:1;display:flex;flex-direction:column">
    <div class="msg-layout" id="msgLayout"></div>
  </div>
</div>

<!-- ══ VIEW: REPORTING ══ -->
<div class="view" id="view-reporting">
  <div class="content-pad">
    <div class="report-header-card">
      <div class="rhc-text">
        <div class="rhc-title">Reporting & <em>Valorisation</em></div>
        <div class="rhc-sub">Pitch deck athlète · Analytics portefeuille · ROI SSM</div>
      </div>
      <div class="rhc-actions">
        <button class="btn-ghost" onclick="toast('📊 Export Excel en cours…','info')">📊 Excel</button>
        <button class="btn-white" onclick="toast('📄 Pitch deck PDF généré','success')">📄 Pitch Deck PDF</button>
      </div>
    </div>
    <!-- Athlete selector -->
    <div class="athlete-selector" id="reportAthleteSelector"></div>
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;margin-bottom:24px">
      <!-- Valuation -->
      <div class="valuation-card">
        <div class="card-bar blue"></div>
        <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--ink-mid);margin-bottom:8px">Valeur marchande estimée</div>
        <div class="val-number">€ 8.2M</div>
        <div class="val-evolution"><span class="val-delta">↑ +1.2M en 6 mois</span><span style="font-size:11px;color:var(--ink-mid)">Source : Transfermarkt + SSM</span></div>
        <div class="val-chart" id="valChart"></div>
        <div style="display:flex;justify-content:space-between;margin-top:4px"><span style="font-size:9.5px;color:var(--ink-mid)">Sep</span><span style="font-size:9.5px;color:var(--ink-mid)">Fév</span></div>
      </div>
      <!-- KPI Radar -->
      <div class="card" style="border-radius:14px">
        <div style="font-family:'Playfair Display',serif;font-size:15px;font-weight:600;margin-bottom:14px">Profil de <em style="font-style:italic;color:var(--primary)">performance</em></div>
        <div class="kpi-radar" id="kpiRadar"></div>
      </div>
      <!-- ROI SSM -->
      <div class="card" style="border-radius:14px">
        <div style="font-family:'Playfair Display',serif;font-size:15px;font-weight:600;margin-bottom:14px">ROI <em style="font-style:italic;color:var(--accent)">SSM</em></div>
        <div style="display:flex;flex-direction:column;gap:12px" id="roiStats"></div>
      </div>
    </div>
    <!-- Pitch deck preview -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
      <div class="pitch-deck">
        <div style="font-family:'Playfair Display',serif;font-size:17px;font-weight:600;margin-bottom:14px">Pitch Deck <em style="font-style:italic;color:var(--primary)">Athlète</em></div>
        <div class="pd-preview" onclick="toast('📄 Pitch deck ouvert en aperçu','info')">
          <div style="position:absolute;top:16px;left:16px;font-family:\'Space Grotesk\',sans-serif;font-size:10px;font-weight:600;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.1em">SSM · Confidentiel</div>
          <div class="pd-preview-title">Karim Mendez</div>
          <div class="pd-preview-sub">Profil complet · Mars 2026</div>
          <div style="position:absolute;bottom:16px;right:16px;font-size:28px;opacity:.3">⚽</div>
        </div>
        <div style="display:flex;gap:8px">
          <button class="btn btn-outline btn-sm" style="flex:1" onclick="toast('✏️ Édition du pitch deck','info')">✏️ Éditer</button>
          <button class="btn btn-primary btn-sm" style="flex:1" onclick="toast('📤 Pitch deck envoyé aux clubs ciblés','success')">📤 Envoyer clubs</button>
        </div>
      </div>
      <div class="card" style="border-radius:14px">
        <div style="font-family:'Playfair Display',serif;font-size:17px;font-weight:600;margin-bottom:14px">Analytics <em style="font-style:italic;color:var(--primary)">portefeuille</em></div>
        <div style="display:flex;flex-direction:column;gap:10px" id="portfolioAnalytics"></div>
      </div>
    </div>
  </div>
</div>

<!-- ══ VIEW: SIGNATURE ══ -->
<div class="view" id="view-signature">
  <div class="content-pad">
    <div class="section-head">
      <div>
        <div class="section-title">Signatures <em>Électroniques</em></div>
        <div class="section-sub">Suivi en temps réel · Envoi · Relance · Archivage légal</div>
      </div>
      <div style="display:flex;gap:8px">
        <button class="btn btn-outline" onclick="toast('📤 Relances envoyées aux signataires en attente','info')">📤 Relancer tout</button>
        <button class="btn btn-primary" onclick="openModal('sendSignModal')">+ Envoyer pour signature</button>
      </div>
    </div>

    <!-- Hero KPIs -->
    <div class="sig-hero">
      <div class="sig-hero-text">
        <div class="sig-hero-title">Flow de <em>signature</em></div>
        <div class="sig-hero-sub">Mars 2026 · 100% sécurisé eIDAS · Horodatage certifié</div>
      </div>
      <div class="sig-hero-kpis">
        <div class="shk"><div class="shk-val">8</div><div class="shk-lbl">Total envoyés</div></div>
        <div class="shk"><div class="shk-val" style="color:#fbbf24">3</div><div class="shk-lbl">En attente</div></div>
        <div class="shk"><div class="shk-val" style="color:#4ade80">4</div><div class="shk-lbl">Signés</div></div>
        <div class="shk"><div class="shk-val" style="color:#f87171">1</div><div class="shk-lbl">Refusé</div></div>
      </div>
    </div>

    <!-- Pipeline étapes -->
    <div class="sig-pipeline">
      <div class="sig-step" onclick="filterSigs('draft',this)">
        <div class="sig-step-arrow">›</div>
        <span class="sig-step-icon">📝</span>
        <div class="sig-step-label">Brouillons</div>
        <div class="sig-step-count" style="color:var(--ink-mid)">2</div>
        <div style="font-size:10px;color:var(--ink-mid);margin-top:2px">À préparer</div>
      </div>
      <div class="sig-step active-step" onclick="filterSigs('pending',this)">
        <div class="sig-step-arrow">›</div>
        <span class="sig-step-icon">📨</span>
        <div class="sig-step-label">Envoyés</div>
        <div class="sig-step-count" style="color:var(--accent)">3</div>
        <div style="font-size:10px;color:var(--ink-mid);margin-top:2px">En attente</div>
      </div>
      <div class="sig-step" onclick="filterSigs('partial',this)">
        <div class="sig-step-arrow">›</div>
        <span class="sig-step-icon">✍️</span>
        <div class="sig-step-label">Partiels</div>
        <div class="sig-step-count" style="color:var(--primary)">1</div>
        <div style="font-size:10px;color:var(--ink-mid);margin-top:2px">1/2 signé</div>
      </div>
      <div class="sig-step" onclick="filterSigs('complete',this)">
        <span class="sig-step-icon">✅</span>
        <div class="sig-step-label">Complétés</div>
        <div class="sig-step-count" style="color:#22c55e">4</div>
        <div style="font-size:10px;color:var(--ink-mid);margin-top:2px">Archivés</div>
      </div>
    </div>

    <!-- Documents list -->
    <div style="display:grid;grid-template-columns:1fr 320px;gap:20px">
      <div>
        <div style="font-family:'Playfair Display',serif;font-size:17px;font-weight:600;margin-bottom:14px">Documents <em style="font-style:italic;color:var(--primary)">en cours</em></div>
        <div id="sigDocsList"></div>
      </div>

      <!-- Activity feed -->
      <div>
        <div class="card" style="border-radius:14px">
          <div style="font-family:'Playfair Display',serif;font-size:15px;font-weight:600;margin-bottom:14px">Activité <em style="font-style:italic;color:var(--accent)">récente</em></div>
          <div id="sigActivity"></div>
        </div>
        <div class="card" style="border-radius:14px;margin-top:14px">
          <div style="font-family:'Playfair Display',serif;font-size:15px;font-weight:600;margin-bottom:12px">Signer <em style="font-style:italic;color:var(--primary)">maintenant</em></div>
          <p style="font-size:12.5px;color:var(--ink-mid);margin-bottom:12px">Contrat de représentation — Karim Mendez × Lyon FC attend votre signature.</p>
          <!-- Progress steps -->
          <div class="sig-progress-steps">
            <div class="sps-item done"><div class="sps-dot done">✓</div><div class="sps-label">Préparation</div></div>
            <div class="sps-item done"><div class="sps-dot done">✓</div><div class="sps-label">Envoyé</div></div>
            <div class="sps-item"><div class="sps-dot current">3</div><div class="sps-label">Votre signature</div></div>
            <div class="sps-item"><div class="sps-dot">4</div><div class="sps-label">Archivage</div></div>
          </div>
          <button class="btn btn-primary" style="width:100%;margin-top:4px" onclick="openModal('signPadModal')">✍️ Apposer ma signature</button>
        </div>
      </div>
    </div>
  </div>
</div>