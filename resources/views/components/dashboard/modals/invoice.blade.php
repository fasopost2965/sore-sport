<!-- ══════════════════════ INVOICE EDITOR MODAL ══════════════════════ -->
<div class="modal-overlay" id="invoiceModal">
  <div class="modal">
    <div class="modal-head">
      <div class="modal-title" id="modalTitle">Nouvelle <em>Facture</em></div>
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