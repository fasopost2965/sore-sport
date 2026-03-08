<!-- ══ VIEW: BILLING ══ -->
  <div class="view" id="view-billing">
    <div class="content-pad">
      <div class="section-head">
        <div>
          <div class="section-title" style="font-family:'Playfair Display',serif;font-size:32px;font-weight:700;color:var(--ink);letter-spacing:-0.01em">Facturation & <em style="font-style:italic;color:var(--primary)">Devis</em></div>
          <div class="section-sub" style="font-size:14px;color:var(--ink-mid);margin-top:6px">Créez, éditez et convertissez vos documents financiers</div>
        </div>
        <div style="display:flex;gap:8px">
          <button class="btn btn-outline" onclick="openNewQuote()">+ Nouveau devis</button>
          <button class="btn btn-primary" onclick="openNewInvoice()">+ Nouvelle facture</button>
        </div>
      </div>
      <div class="billing-tabs">
        <button class="btab active" onclick="switchBillingTab('all',this)">Tout</button>
        <button class="btab" onclick="switchBillingTab('invoice',this)">Factures</button>
        <button class="btab" onclick="switchBillingTab('quote',this)">Devis</button>
        <button class="btab" onclick="switchBillingTab('draft',this)">Brouillons</button>
      </div>
      <div class="inv-grid" id="invoiceGrid"></div>
    </div>
  </div>
</div>

<!-- ══════════════════════ INVOICE EDITOR MODAL ══════════════════════ -->
<div class="modal-overlay" id="invoiceModal">
  <div class="modal">
    <div class="modal-head">
      <div class="modal-title" id="modalTitle" style="font-family:'Playfair Display',serif;font-size:24px;font-weight:700">Nouvelle <em style="font-style:italic;color:var(--primary)">Facture</em></div>
      <button class="modal-close" onclick="closeModal('invoiceModal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-row">
        <div class="f-group">
          <label class="f-label">Type de document</label>
          <select class="f-sel" id="docType" onchange="updateDocType()">
            <option value="invoice">Facture</option>
            <option value="quote">Devis</option>
            <option value="draft">Brouillon</option>
          </select>
        </div>
        <div class="f-group">
          <label class="f-label">Numéro</label>
          <input class="f-in" id="docNum" placeholder="SSM-2026-001" value="SSM-2026-009">
        </div>
      </div>
      <div class="form-row">
        <div class="f-group">
          <label class="f-label">Client / Destinataire</label>
          <select class="f-sel" id="docClient">
            <option>Lyon FC</option>
            <option>Karim Mendez</option>
            <option>Nike France</option>
            <option>Marseille OM</option>
            <option>PSG Academy</option>
          </select>
        </div>
        <div class="f-group">
          <label class="f-label">Date d'émission</label>
          <input class="f-in" type="date" id="docDate" value="2026-03-07">
        </div>
      </div>
      <div class="form-row">
        <div class="f-group">
          <label class="f-label">Date d'échéance / validité</label>
          <input class="f-in" type="date" id="docDue" value="2026-04-07">
        </div>
        <div class="f-group">
          <label class="f-label">Devise</label>
          <select class="f-sel" id="docCurrency">
            <option value="EUR">€ EUR</option>
            <option value="USD">$ USD</option>
            <option value="GBP">£ GBP</option>
          </select>
        </div>
      </div>
      <div class="f-group form-row one" style="margin-bottom:16px">
        <label class="f-label">Objet / Description</label>
        <input class="f-in" id="docDesc" placeholder="Commission transfert Karim Mendez — Lyon FC">
      </div>
      <div class="divider"></div>
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
        <div style="font-size:13px;font-weight:700;color:var(--ink)">Lignes de facturation</div>
        <button class="btn btn-outline btn-sm" onclick="addLineItem()">+ Ajouter ligne</button>
      </div>
      <table class="line-items" id="lineItemsTable">
        <colgroup><col style="width:40%"><col style="width:12%"><col style="width:15%"><col style="width:12%"><col style="width:15%"><col style="width:6%"></colgroup>
        <thead><tr><th>Description</th><th>Qté</th><th>Prix unitaire</th><th>TVA %</th><th>Total HT</th><th></th></tr></thead>
        <tbody id="lineItemsBody"></tbody>
      </table>
      <div class="inv-totals" id="invTotals"></div>
      <div class="divider"></div>
      <div class="form-row">
        <div class="f-group">
          <label class="f-label">Conditions de paiement</label>
          <select class="f-sel">
            <option>30 jours net</option><option>15 jours</option><option>Comptant</option><option>À réception</option>
          </select>
        </div>
        <div class="f-group">
          <label class="f-label">Mode de paiement</label>
          <select class="f-sel">
            <option>Virement bancaire</option><option>Chèque</option><option>Carte bancaire</option>
          </select>
        </div>
      </div>
      <div class="f-group form-row one" style="margin-bottom:0">
        <label class="f-label">Notes internes</label>
        <textarea class="f-ta" placeholder="Mentions légales, conditions particulières..."></textarea>
      </div>
    </div>
    <div class="modal-footer">
      <div style="display:flex;gap:8px">
        <button class="btn btn-danger btn-sm" onclick="closeModal('invoiceModal')">Annuler</button>
        <button class="btn btn-outline btn-sm" onclick="saveDraft()">💾 Brouillon</button>
      </div>
      <div style="display:flex;gap:8px">
        <button class="btn btn-outline btn-sm" onclick="previewPDF()">👁 Aperçu PDF</button>
        <button class="btn btn-success btn-sm" onclick="convertQuoteToInvoice()">🔄 Convertir en facture</button>
        <button class="btn btn-primary btn-sm" onclick="saveAndGenerate()">📄 Générer & Envoyer</button>
      </div>
    </div>
  </div>
</div>

<!-- ══ CONVERT PROSPECT MODAL ══ -->
<div class="modal-overlay" id="convertModal">
  <div class="modal" style="max-width:560px">
    <div class="modal-head">
      <div class="modal-title" style="font-family:'Playfair Display',serif;font-size:24px;font-weight:700">Convertir <em style="font-style:italic;color:var(--primary)">Prospect</em></div>
      <button class="modal-close" onclick="closeModal('convertModal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="f-group" style="margin-bottom:16px">
        <label class="f-label">Prospect à convertir</label>
        <select class="f-sel">
          <option>Thomas Girard — Attaquant U21</option>
          <option>FC Angers — Club D2</option>
          <option>SportX Agency — Partenaire potentiel</option>
        </select>
      </div>
      <div class="convert-options">
        <div class="convert-opt selected" onclick="selectConvert(this)">
          <div class="co-icon">🏅</div>
          <div class="co-label">Client Athlète</div>
          <div class="co-desc">Joueur professionnel sous représentation SSM</div>
        </div>
        <div class="convert-opt" onclick="selectConvert(this)">
          <div class="co-icon">🏟️</div>
          <div class="co-label">Client Club</div>
          <div class="co-desc">Club partenaire pour recrutement</div>
        </div>
        <div class="convert-opt" onclick="selectConvert(this)">
          <div class="co-icon">🤝</div>
          <div class="co-label">Partenaire</div>
          <div class="co-desc">Sponsor, équipementier, média</div>
        </div>
        <div class="convert-opt" onclick="selectConvert(this)">
          <div class="co-icon">⚖️</div>
          <div class="co-label">Prestataire</div>
          <div class="co-desc">Avocat, médecin, consultant</div>
        </div>
      </div>
      <div class="form-row">
        <div class="f-group">
          <label class="f-label">Responsable SSM</label>
          <select class="f-sel"><option>Marc Leroy — Agent Principal</option><option>Sofia Martins — Agent</option></select>
        </div>
        <div class="f-group">
          <label class="f-label">Valeur du deal estimée</label>
          <input class="f-in" placeholder="Ex: 250 000 €">
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline btn-sm" onclick="closeModal('convertModal')">Annuler</button>
      <button class="btn btn-primary" onclick="doConvert()">✅ Convertir & Créer profil</button>
    </div>
  </div>
</div>

<!-- ══ ADD USER MODAL ══ -->
<div class="modal-overlay" id="addUserModal">
  <div class="modal" style="max-width:580px">
    <div class="modal-head">
      <div class="modal-title" style="font-family:'Playfair Display',serif;font-size:24px;font-weight:700">Nouvel <em style="font-style:italic;color:var(--primary)">Utilisateur</em></div>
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