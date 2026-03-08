<!-- ══ VIEW: SIGNATURE ══ -->
<div class="view" id="view-signature">
  <div class="content-pad">
    <div class="section-head">
      <div>
        <div class="section-title" style="font-family:'Playfair Display',serif;font-size:32px;font-weight:700;color:var(--ink);letter-spacing:-0.01em">Signatures <em style="font-style:italic;color:var(--primary)">Électroniques</em></div>
        <div class="section-sub" style="font-size:14px;color:var(--ink-mid);margin-top:6px">Suivi en temps réel · Envoi · Relance · Archivage légal</div>
      </div>
      <div style="display:flex;gap:8px">
        <button class="btn btn-outline" onclick="toast('📤 Relances envoyées aux signataires en attente','info')">📤 Relancer tout</button>
        <button class="btn btn-primary" onclick="openModal('sendSignModal')">+ Envoyer pour signature</button>
      </div>
    </div>

    <!-- Hero KPIs -->
    <div class="sig-hero">
      <div class="sig-hero-text">
        <div class="sig-hero-title" style="font-family:'Playfair Display',serif;font-size:32px;font-weight:700;color:#fff;margin-bottom:8px">Flow de <em style="font-style:italic;color:var(--accent)">signature</em></div>
        <div class="sig-hero-sub" style="font-size:14px;color:rgba(255,255,255,0.6)">Mars 2026 · 100% sécurisé eIDAS · Horodatage certifié</div>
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