<!-- ══ VIEW: TRANSFERS ══ -->
<div class="view" id="view-transfers">
  <div class="content-pad">
    <div class="section-head">
      <div>
        <div class="section-title" style="font-family:'Playfair Display',serif;font-size:32px;font-weight:700;color:var(--ink);letter-spacing:-0.01em">Transferts <em style="font-style:italic;color:var(--primary)">FIFA</em></div>
        <div class="section-sub" style="font-size:14px;color:var(--ink-mid);margin-top:6px">Dossiers de transfert · CIT · Conformité réglementaire internationale</div>
      </div>
      <div style="display:flex;gap:8px">
        <button class="btn btn-outline" onclick="toast('🌐 Synchronisation FIFA Connect…','info')">🔄 Sync FIFA</button>
        <button class="btn btn-primary" onclick="openTransferModal()">+ Nouveau dossier</button>
      </div>
    </div>

    <!-- Mercato countdown -->
    <div class="mercato-banner">
      <div class="mb-icon">⚽</div>
      <div class="mb-text">
        <div class="mb-title" style="font-family:'Playfair Display',serif;font-size:24px;font-weight:700;color:#fff;margin-bottom:4px">Mercato Estival <em style="font-style:italic;opacity:0.9">2026</em></div>
        <div class="mb-sub">Fenêtre ouverte du 1er Juillet → 31 Août 2026 · Planifiez vos dossiers en avance</div>
      </div>
      <div class="mb-countdown" id="mercatoCountdown"></div>
    </div>

    <!-- Transfer pipeline -->
    <div class="transfer-pipeline" id="transferPipeline"></div>

    <!-- FIFA Compliance -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px">
      <div class="card" style="border-radius:14px">
        <div style="font-family:'Playfair Display',serif;font-size:17px;font-weight:600;margin-bottom:14px">Conformité <em style="font-style:italic;color:var(--primary)">FIFA</em></div>
        <div class="compliance-list" id="complianceList"></div>
      </div>
      <div class="card" style="border-radius:14px">
        <div style="font-family:'Playfair Display',serif;font-size:17px;font-weight:600;margin-bottom:14px">Statistiques <em style="font-style:italic;color:var(--accent)">mercato</em></div>
        <div id="transferStats"></div>
      </div>
    </div>

    <!-- Transfer cards -->
    <div style="font-family:'Playfair Display',serif;font-size:17px;font-weight:600;margin-bottom:14px">Dossiers <em style="font-style:italic;color:var(--primary)">actifs</em></div>
    <div id="transferCards"></div>
  </div>
</div>

<!-- TRANSFER DETAIL MODAL -->
<div class="modal-overlay" id="transferModal">
  <div class="modal" style="max-width:760px">
    <div class="modal-head">
      <div class="modal-title" style="font-family:'Playfair Display',serif;font-size:24px;font-weight:700">Nouveau dossier de <em style="font-style:italic;color:var(--primary)">Transfert</em></div>
      <button class="modal-close" onclick="closeModal('transferModal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-row">
        <div class="f-group">
          <label class="f-label">Athlète</label>
          <select class="f-sel">
            <option>Karim Mendez — Attaquant</option><option>Thomas Girard — Milieu</option>
          </select>
        </div>
        <div class="f-group">
          <label class="f-label">Type de mouvement</label>
          <select class="f-sel">
            <option>Transfert définitif</option><option>Prêt avec option d'achat</option><option>Prêt simple</option><option>Joueur libre (contrat expiré)</option><option>Échange</option>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="f-group">
          <label class="f-label">Club cédant</label>
          <input class="f-in" placeholder="Ex: Olympique de Marseille">
        </div>
        <div class="f-group">
          <label class="f-label">Club acquéreur</label>
          <input class="f-in" placeholder="Ex: Lyon FC">
        </div>
      </div>
      <div class="form-row three">
        <div class="f-group">
          <label class="f-label">Indemnité de transfert (€)</label>
          <input class="f-in" type="number" placeholder="0">
        </div>
        <div class="f-group">
          <label class="f-label">% de solidarité FIFA</label>
          <input class="f-in" type="number" value="5" placeholder="5%">
        </div>
        <div class="f-group">
          <label class="f-label">Intéressement formation (%)</label>
          <input class="f-in" type="number" placeholder="Clubs formateurs">
        </div>
      </div>
      <div class="form-row">
        <div class="f-group">
          <label class="f-label">Date de signature</label>
          <input class="f-in" type="date">
        </div>
        <div class="f-group">
          <label class="f-label">Date de prise d'effet</label>
          <input class="f-in" type="date">
        </div>
      </div>
      <div style="background:var(--bg);border-radius:12px;padding:16px;margin-bottom:16px">
        <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--ink-mid);margin-bottom:12px">Documents CIT requis</div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
          <label style="display:flex;align-items:center;gap:6px;font-size:12.5px;cursor:pointer"><input type="checkbox" checked> Certificat International de Transfert (CIT)</label>
          <label style="display:flex;align-items:center;gap:6px;font-size:12.5px;cursor:pointer"><input type="checkbox" checked> Accord entre clubs signé</label>
          <label style="display:flex;align-items:center;gap:6px;font-size:12.5px;cursor:pointer"><input type="checkbox"> Contrat joueur nouveau club</label>
          <label style="display:flex;align-items:center;gap:6px;font-size:12.5px;cursor:pointer"><input type="checkbox"> Déclaration de représentation FIFA</label>
          <label style="display:flex;align-items:center;gap:6px;font-size:12.5px;cursor:pointer"><input type="checkbox"> Passeport / Visa (si international)</label>
          <label style="display:flex;align-items:center;gap:6px;font-size:12.5px;cursor:pointer"><input type="checkbox"> Certificat médical validé</label>
          <label style="display:flex;align-items:center;gap:6px;font-size:12.5px;cursor:pointer"><input type="checkbox"> Déclaration flux financiers FIFA Connect</label>
          <label style="display:flex;align-items:center;gap:6px;font-size:12.5px;cursor:pointer"><input type="checkbox"> Autorisation fédération nationale</label>
        </div>
      </div>
      <div class="f-group form-row one" style="margin-bottom:0">
        <label class="f-label">Notes internes & historique de négociation</label>
        <textarea class="f-ta" placeholder="Conditions particulières, contacts clubs, historique des discussions…"></textarea>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline btn-sm" onclick="closeModal('transferModal')">Annuler</button>
      <div style="display:flex;gap:8px">
        <button class="btn btn-outline btn-sm" onclick="toast('📋 CIT généré et prêt à soumettre','info')">📋 Générer CIT</button>
        <button class="btn btn-success btn-sm" onclick="toast('🌐 Soumis sur FIFA Connect','success')">🌐 Soumettre FIFA</button>
        <button class="btn btn-primary btn-sm" onclick="saveTransfer()">✅ Créer dossier</button>
      </div>
    </div>
  </div>
</div>