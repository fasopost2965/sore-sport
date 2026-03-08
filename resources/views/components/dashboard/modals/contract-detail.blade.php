<!-- CONTRACT DETAIL MODAL -->
<div class="modal-overlay" id="contractDetailModal">
  <div class="modal" style="max-width:720px">
    <div class="modal-head">
      <div class="modal-title" id="contractModalTitle">Nouveau <em>Contrat</em></div>
      <button class="modal-close" onclick="closeModal('contractDetailModal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-row">
        <div class="f-group">
          <label class="f-label">Type de contrat</label>
          <select class="f-sel" id="cType">
            <option value="representation">Représentation athlète</option>
            <option value="employment">Contrat sportif (Club)</option>
            <option value="sponsoring">Sponsoring / Image</option>
            <option value="intermediary">Accord intermédiaire</option>
            <option value="avenant">Avenant</option>
          </select>
        </div>
        <div class="f-group">
          <label class="f-label">Référence</label>
          <input class="f-in" id="cRef" placeholder="SSM-CTR-2026-001" value="SSM-CTR-2026-007">
        </div>
      </div>
      <div class="form-row three">
        <div class="f-group">
          <label class="f-label">Partie A (Athlète / Agent)</label>
          <select class="f-sel">
            <option>Karim Mendez</option><option>Thomas Girard</option><option>SSM (Marc Leroy)</option>
          </select>
        </div>
        <div class="f-group">
          <label class="f-label">Partie B (Club / Partenaire)</label>
          <select class="f-sel">
            <option>Lyon FC</option><option>OM Club</option><option>Nike France</option><option>PSG Academy</option>
          </select>
        </div>
        <div class="f-group">
          <label class="f-label">Juridiction</label>
          <select class="f-sel">
            <option>France — FFF</option><option>International — FIFA</option><option>UEFA</option><option>UK — FA</option>
          </select>
        </div>
      </div>
      <div class="form-row three">
        <div class="f-group">
          <label class="f-label">Date de signature</label>
          <input class="f-in" type="date" value="2026-03-07">
        </div>
        <div class="f-group">
          <label class="f-label">Date de début</label>
          <input class="f-in" type="date" value="2026-07-01">
        </div>
        <div class="f-group">
          <label class="f-label">Date de fin</label>
          <input class="f-in" type="date" id="cEndDate" value="2028-06-30">
        </div>
      </div>
      <div class="form-row">
        <div class="f-group">
          <label class="f-label">Valeur totale du contrat (€)</label>
          <input class="f-in" type="number" placeholder="0" value="3600000">
        </div>
        <div class="f-group">
          <label class="f-label">Commission agent (%)</label>
          <input class="f-in" type="number" min="0" max="3" step="0.1" value="3" placeholder="Max 3% FIFA">
        </div>
      </div>
      <div class="form-row one">
        <div class="f-group">
          <label class="f-label">Clauses spéciales</label>
          <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:4px" id="clauseSelector">
            <label style="display:flex;align-items:center;gap:5px;cursor:pointer;font-size:12.5px"><input type="checkbox" checked> Clause libératoire</label>
            <label style="display:flex;align-items:center;gap:5px;cursor:pointer;font-size:12.5px"><input type="checkbox"> Option de renouvellement</label>
            <label style="display:flex;align-items:center;gap:5px;cursor:pointer;font-size:12.5px"><input type="checkbox" checked> Prime à la signature</label>
            <label style="display:flex;align-items:center;gap:5px;cursor:pointer;font-size:12.5px"><input type="checkbox"> Prime au titre</label>
            <label style="display:flex;align-items:center;gap:5px;cursor:pointer;font-size:12.5px"><input type="checkbox"> Clause de sortie hiver</label>
            <label style="display:flex;align-items:center;gap:5px;cursor:pointer;font-size:12.5px"><input type="checkbox"> Droits à l'image inclus</label>
            <label style="display:flex;align-items:center;gap:5px;cursor:pointer;font-size:12.5px"><input type="checkbox" checked> Arbitrage FIFA</label>
          </div>
        </div>
      </div>
      <div class="form-row">
        <div class="f-group">
          <label class="f-label">Alerte avant expiration</label>
          <select class="f-sel">
            <option>90 jours avant</option><option>60 jours avant</option><option>30 jours avant</option><option>6 mois avant</option>
          </select>
        </div>
        <div class="f-group">
          <label class="f-label">Statut signature</label>
          <select class="f-sel">
            <option>Brouillon</option><option>Envoyé pour signature</option><option>Signé — Partie A</option><option>Signé — Toutes parties</option>
          </select>
        </div>
      </div>
      <div class="f-group form-row one" style="margin-bottom:0">
        <label class="f-label">Notes & commentaires internes</label>
        <textarea class="f-ta" placeholder="Notes de négociation, historique des versions, conditions particulières…"></textarea>
      </div>
    </div>
    <div class="modal-footer">
      <div style="display:flex;gap:8px">
        <button class="btn btn-danger btn-sm" onclick="closeModal('contractDetailModal')">Annuler</button>
        <button class="btn btn-outline btn-sm">💾 Brouillon</button>
      </div>
      <div style="display:flex;gap:8px">
        <button class="btn btn-outline btn-sm" onclick="toast('📄 Contrat exporté en PDF','info')">📄 Export PDF</button>
        <button class="btn btn-success btn-sm" onclick="toast('✉️ Envoyé pour signature électronique','success')">✍️ Envoyer signature</button>
        <button class="btn btn-primary btn-sm" onclick="saveContract()">✅ Enregistrer</button>
      </div>
    </div>
  </div>
</div>

<!-- ══ VIEW: TRANSFERS ══ -->
<div class="view" id="view-transfers">
  <div class="content-pad">
    <div class="section-head">
      <div>
        <div class="section-title">Transferts <em>FIFA</em></div>
        <div class="section-sub">Dossiers de transfert · CIT · Conformité réglementaire internationale</div>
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
        <div class="mb-title">Mercato Estival 2026</div>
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