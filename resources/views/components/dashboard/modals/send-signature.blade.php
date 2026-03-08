<!-- ══ SEND FOR SIGNATURE MODAL ══ -->
<div class="modal-overlay" id="sendSignModal">
  <div class="modal" style="max-width:600px">
    <div class="modal-head">
      <div class="modal-title">Envoyer pour <em>Signature</em></div>
      <button class="modal-close" onclick="closeModal('sendSignModal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-row one"><div class="f-group"><label class="f-label">Document à signer</label>
        <select class="f-sel"><option>Contrat de représentation — Karim Mendez</option><option>Avenant contrat — Thomas Girard</option><option>Contrat sponsoring Nike</option></select>
      </div></div>
      <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--ink-mid);margin:14px 0 10px">Signataires</div>
      <div style="display:flex;flex-direction:column;gap:10px" id="signersForm">
        <div style="display:grid;grid-template-columns:1fr 1fr auto;gap:10px;align-items:end">
          <div class="f-group" style="margin:0"><label class="f-label">Nom complet</label><input class="f-in" placeholder="Karim Mendez"></div>
          <div class="f-group" style="margin:0"><label class="f-label">Email</label><input class="f-in" type="email" placeholder="k.mendez@gmail.com"></div>
          <button class="btn btn-outline btn-sm" style="height:40px" onclick="toast('✅ Signataire ajouté','success')">+</button>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr auto;gap:10px;align-items:end">
          <div class="f-group" style="margin:0"><input class="f-in" placeholder="Lyon FC — DG" value="Lyon FC — DG"></div>
          <div class="f-group" style="margin:0"><input class="f-in" type="email" placeholder="dg@lyonfc.fr" value="dg@lyonfc.fr"></div>
          <button class="btn btn-outline btn-sm" style="height:40px;color:var(--danger)" onclick="toast('🗑️ Signataire retiré','info')">✕</button>
        </div>
      </div>
      <div class="form-row" style="margin-top:14px">
        <div class="f-group"><label class="f-label">Délai de signature</label>
          <select class="f-sel"><option>7 jours</option><option>14 jours</option><option>30 jours</option></select>
        </div>
        <div class="f-group"><label class="f-label">Rappels automatiques</label>
          <select class="f-sel"><option>J-3 et J-1</option><option>Chaque jour</option><option>Désactivé</option></select>
        </div>
      </div>
      <div class="f-group form-row one" style="margin-bottom:0">
        <label class="f-label">Message d'accompagnement</label>
        <textarea class="f-ta" placeholder="Bonjour, veuillez trouver ci-joint le contrat à signer. N'hésitez pas à me contacter pour toute question."></textarea>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline btn-sm" onclick="closeModal('sendSignModal')">Annuler</button>
      <div style="display:flex;gap:8px">
        <button class="btn btn-outline btn-sm" onclick="toast('📋 Lien de signature copié','info')">🔗 Copier lien</button>
        <button class="btn btn-primary" onclick="sendForSignature()">📤 Envoyer maintenant</button>
      </div>
    </div>
  </div>
</div>