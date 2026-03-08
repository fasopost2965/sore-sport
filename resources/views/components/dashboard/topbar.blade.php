<header class="topbar">
    <button onclick="document.getElementById('sidebar').classList.toggle('open')" class="icon-btn" style="display:none;margin-right:4px" id="menuBtn">☰</button>
    <div class="topbar-title" id="topbarTitle">Tableau de <em>bord</em></div>
    <div class="t-actions">
      <div class="icon-btn" title="Chronomètre & Pointage" onclick="toggleTimer()" id="topTimerBtn" style="width:auto; padding:0 12px; gap:8px; font-family:'Space Grotesk',sans-serif; font-size:14px; font-weight:700; color:var(--primary);">
          <span id="topTimerIcon">▶</span> <span id="topTimerDisplay">00:00</span>
      </div>
      <div class="icon-btn" title="Notifications">🔔<span class="dot"></span></div>
      <div class="icon-btn" title="Rechercher globale">🔍</div>
      <button class="btn btn-primary" onclick="openNewInvoice()">+ Nouveau document</button>
    </div>
  </header>