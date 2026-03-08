<!-- ══ ADD USER MODAL ══ -->
<div class="modal-overlay" id="addUserModal">
  <div class="modal" style="max-width:580px">
    <div class="modal-head">
      <div class="modal-title">Nouvel <em>Utilisateur</em></div>
      <button class="modal-close" onclick="closeModal('addUserModal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-row">
        <div class="f-group"><label class="f-label">Prénom</label><input class="f-in" placeholder="Jean"></div>
        <div class="f-group"><label class="f-label">Nom</label><input class="f-in" placeholder="Dupont"></div>
      </div>
      <div class="form-row one">
        <div class="f-group"><label class="f-label">Email</label><input class="f-in" type="email" placeholder="jean.dupont@ssm.fr"></div>
      </div>
      <div class="form-row">
        <div class="f-group">
          <label class="f-label">Type / Rôle</label>
          <select class="f-sel" id="newUserRole" onchange="updateLevelOptions()">
            <option value="admin">Admin SSM</option>
            <option value="agent">Agent Sportif</option>
            <option value="athlete">Athlète</option>
            <option value="club">Club</option>
            <option value="partner">Partenaire</option>
            <option value="prospect">Prospect</option>
          </select>
        </div>
        <div class="f-group">
          <label class="f-label">Niveau d'accès</label>
          <select class="f-sel" id="newUserLevel">
            <option>Super Admin</option><option>Admin</option><option>Lecture seule</option>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="f-group"><label class="f-label">Téléphone</label><input class="f-in" placeholder="+33 6 XX XX XX XX"></div>
        <div class="f-group">
          <label class="f-label">Statut</label>
          <select class="f-sel"><option>Actif</option><option>En attente</option><option>Inactif</option></select>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline btn-sm" onclick="closeModal('addUserModal')">Annuler</button>
      <button class="btn btn-primary" onclick="addUser()">✅ Créer l'utilisateur</button>
    </div>
  </div>
</div>

<!-- ══ VIEW: CONTRACTS ══ -->
<div class="view" id="view-contracts">
  <div class="content-pad">
    <div class="section-head">
      <div>
        <div class="section-title">Gestion des <em>Contrats</em></div>
        <div class="section-sub">Suivi des accords, avenants, clauses et alertes d'expiration</div>
      </div>
      <div style="display:flex;gap:8px">
        <button class="btn btn-outline" onclick="openContractModal('avenant')">+ Avenant</button>
        <button class="btn btn-primary" onclick="openContractModal('new')">+ Nouveau contrat</button>
      </div>
    </div>

    <!-- Alerts -->
    <div id="contractAlerts"></div>

    <!-- Stats row -->
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px" id="contractStats"></div>

    <!-- Tabs -->
    <div class="billing-tabs" style="margin-bottom:20px">
      <button class="btab active" onclick="switchContractTab('all',this)">Tous</button>
      <button class="btab" onclick="switchContractTab('active',this)">Actifs</button>
      <button class="btab" onclick="switchContractTab('expiring',this)">Expirent bientôt</button>
      <button class="btab" onclick="switchContractTab('expired',this)">Expirés</button>
      <button class="btab" onclick="switchContractTab('draft',this)">Brouillons</button>
    </div>

    <div class="contract-grid" id="contractGrid"></div>
  </div>
</div>