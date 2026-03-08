<!-- ══ VIEW: REPORTING ══ -->
<div class="view" id="view-reporting">
  <div class="content-pad">
    <div class="report-header-card">
      <div class="rhc-text">
        <div class="rhc-title" style="font-family:'Playfair Display',serif;font-size:32px;font-weight:700;color:#fff;letter-spacing:-0.01em;margin-bottom:8px">Reporting & <em style="font-style:italic;color:var(--accent)">Valorisation</em></div>
        <div class="rhc-sub" style="font-size:14px;color:rgba(255,255,255,0.6)">Pitch deck athlète · Analytics portefeuille · ROI SSM</div>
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
        <div style="font-family:'Playfair Display',serif;font-size:20px;font-weight:700;margin-bottom:16px;color:var(--ink)">Pitch Deck <em style="font-style:italic;color:var(--primary)">Athlète</em></div>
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
        <div style="font-family:'Playfair Display',serif;font-size:20px;font-weight:700;margin-bottom:16px;color:var(--ink)">Analytics <em style="font-style:italic;color:var(--primary)">portefeuille</em></div>
        <div style="display:flex;flex-direction:column;gap:10px" id="portfolioAnalytics"></div>
      </div>
    </div>
  </div>
</div>