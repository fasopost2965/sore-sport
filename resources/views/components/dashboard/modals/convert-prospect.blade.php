<!-- ══ CONVERT PROSPECT MODAL ══ -->
<div class="modal-overlay" id="convertModal">
  <div class="modal" style="max-width:560px">
    <div class="modal-head">
      <div class="modal-title">Convertir <em>Prospect</em></div>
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