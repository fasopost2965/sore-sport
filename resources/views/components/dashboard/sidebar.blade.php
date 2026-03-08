<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <div class="logo-mark">
      <div class="logo-icon">⚡</div>
      <div>
        <div>SSM</div>
        <div class="logo-sub">Sport Management</div>
      </div>
    </div>
  </div>

  <div class="user-badge">
    <div class="u-avatar" style="background:linear-gradient(135deg,#0a6fc2,#38bdf8)">A</div>
    <div class="u-info">
      <div class="u-name">Admin SSM</div>
      <div class="u-role">Super Admin</div>
      <span class="role-pill rp-admin">Admin</span>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-label">Principal</div>
    <a class="nav-item active" onclick="showView('dashboard',this)">
      <span class="nav-icon">◉</span> Tableau de bord
    </a>
    <a class="nav-item" onclick="showView('kanban',this)">
      <span class="nav-icon">📋</span> Kanban & Projets
      <span class="nav-badge">8</span>
    </a>
    <div class="nav-sep"></div>
    <div class="nav-label">CRM & Utilisateurs</div>
    <a class="nav-item" onclick="showView('users',this)">
      <span class="nav-icon">👥</span> Utilisateurs & Rôles
    </a>
    <a class="nav-item" onclick="showView('pipeline',this)">
      <span class="nav-icon">🎯</span> Pipeline CRM
      <span class="nav-badge">3</span>
    </a>
    <div class="nav-sep"></div>
    <div class="nav-label">Contrats & Transferts</div>
    <a class="nav-item" onclick="showView('signature',this)">
      <span class="nav-icon">✍️</span> Signatures
      <span class="nav-badge" style="background:#e07c00">3</span>
    </a>
    <a class="nav-item" onclick="showView('contracts',this)">
      <span class="nav-icon">📜</span> Gestion Contrats
      <span class="nav-badge" style="background:#ef4444">2</span>
    </a>
    <a class="nav-item" onclick="showView('transfers',this)">
      <span class="nav-icon">🌍</span> Transferts FIFA
      <span class="nav-badge">5</span>
    </a>
    <div class="nav-sep"></div>
    <div class="nav-label">Finance</div>
    <a class="nav-item" onclick="showView('billing',this)">
      <span class="nav-icon">💶</span> Facturation & Devis
    </a>
    <a class="nav-item" onclick="showView('billing',this)">
      <span class="nav-icon">📊</span> Rapports financiers
    </a>
    <div class="nav-sep"></div>
    <div class="nav-label">Athlète & Image</div>
    <a class="nav-item" onclick="showView('image',this)">
      <span class="nav-icon">🖼️</span> Image & Sponsoring
    </a>
    <a class="nav-item" onclick="showView('medical',this)">
      <span class="nav-icon">🏥</span> Suivi Médical
      <span class="nav-badge" style="background:#ef4444">1</span>
    </a>
    <a class="nav-item" onclick="showView('reporting',this)">
      <span class="nav-icon">📊</span> Reporting & Valorisation
    </a>
    <div class="nav-sep"></div>
    <div class="nav-label">Productivité</div>
    <a class="nav-item" onclick="showView('timesheet',this)">
      <span class="nav-icon">⏱️</span> Temps & Présence
    </a>
    <div class="nav-sep"></div>
    <div class="nav-label">Communication</div>
    <a class="nav-item" onclick="showView('messages',this)">
      <span class="nav-icon">💬</span> Messagerie Sécurisée
      <span class="nav-badge">7</span>
    </a>
    <a class="nav-item">
      <span class="nav-icon">📁</span> Documents
    </a>
  </nav>

  <div class="sidebar-footer">
    <a class="nav-item" style="color:rgba(255,255,255,.3)"><span class="nav-icon">⚙️</span> Paramètres</a>
    <a class="nav-item" style="color:rgba(255,255,255,.3)"><span class="nav-icon">↩</span> Déconnexion</a>
  </div>
</aside>