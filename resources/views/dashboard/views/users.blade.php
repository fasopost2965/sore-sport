<!-- ══ VIEW: USERS ══ -->
  <div class="view" id="view-users">
    <div class="content-pad">
      <div class="section-head">
        <div>
          <div class="section-title" style="font-family:'Playfair Display',serif;font-size:32px;font-weight:700;color:var(--ink);letter-spacing:-0.01em">Utilisateurs & <em style="font-style:italic;color:var(--primary)">Rôles</em></div>
          <div class="section-sub" style="font-size:14px;color:var(--ink-mid);margin-top:6px">Gérez les accès, niveaux et types de comptes</div>
        </div>
        <button class="btn btn-primary" onclick="openAddUser()">+ Ajouter utilisateur</button>
      </div>
      <div style="display:flex;gap:10px;margin-bottom:20px;flex-wrap:wrap">
        <div id="roleStats"></div>
      </div>
      <div class="filter-bar">
        <div class="search-box">
          <span>🔍</span>
          <input type="text" placeholder="Rechercher un utilisateur..." oninput="filterUsers(this.value)">
        </div>
        <select class="filter-select" onchange="filterByRole(this.value)">
          <option value="">Tous les rôles</option>
          <option value="admin">Admin</option>
          <option value="agent">Agent</option>
          <option value="athlete">Athlète</option>
          <option value="club">Club</option>
          <option value="partner">Partenaire</option>
          <option value="prospect">Prospect</option>
        </select>
        <select class="filter-select">
          <option>Tous les statuts</option>
          <option>Actif</option>
          <option>Inactif</option>
          <option>En attente</option>
        </select>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Utilisateur</th>
              <th>Rôle / Type</th>
              <th>Niveau</th>
              <th>Statut</th>
              <th>Dernier accès</th>
              <th style="text-align:right">Actions</th>
            </tr>
          </thead>
          <tbody id="usersTableBody"></tbody>
        </table>
      </div>
    </div>
  </div>