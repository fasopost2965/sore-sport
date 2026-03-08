<!-- ══ SIGNATURE PAD MODAL ══ -->
<div class="modal-overlay" id="signPadModal">
  <div class="modal" style="max-width:580px">
    <div class="modal-head">
      <div class="modal-title">Apposer ma <em>Signature</em></div>
      <button class="modal-close" onclick="closeModal('signPadModal');resetSigPad()">✕</button>
    </div>
    <div class="modal-body">
      <!-- Document preview -->
      <div style="background:var(--ink-2);border-radius:12px;padding:16px 20px;display:flex;align-items:center;gap:14px;margin-bottom:16px">
        <div style="font-size:28px">📄</div>
        <div>
          <div style="font-size:14px;font-weight:700;color:#fff">Contrat de représentation</div>
          <div style="font-size:11.5px;color:rgba(255,255,255,.45);margin-top:2px">SSM × Karim Mendez × Lyon FC · 3 ans · 2.4M€</div>
        </div>
        <div style="margin-left:auto;font-size:10px;font-weight:700;padding:4px 10px;border-radius:20px;background:rgba(251,191,36,.15);color:#fbbf24;border:1px solid rgba(251,191,36,.3)">En attente</div>
      </div>

      <!-- Signature tabs -->
      <div class="billing-tabs" style="margin-bottom:14px">
        <button class="btab active" id="tabDraw" onclick="switchSigTab('draw',this)">✏️ Dessiner</button>
        <button class="btab" id="tabType" onclick="switchSigTab('type',this)">⌨️ Taper</button>
        <button class="btab" id="tabUpload" onclick="switchSigTab('upload',this)">📁 Importer</button>
      </div>

      <!-- Draw pad -->
      <div id="sigTabDraw">
        <div class="sig-pad-container" id="sigPadContainer">
          <canvas class="sig-pad-canvas" id="sigCanvas" height="160"></canvas>
          <div class="sig-pad-hint" id="sigPadHint">Signez ici avec votre souris ou votre doigt</div>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px">
          <div style="font-size:11px;color:var(--ink-mid)">🔒 Signature chiffrée · Horodatage eIDAS</div>
          <button class="btn btn-outline btn-sm" onclick="clearSigPad()">🗑️ Effacer</button>
        </div>
      </div>

      <!-- Type signature -->
      <div id="sigTabType" style="display:none">
        <input class="f-in" id="typedSig" placeholder="Tapez votre nom complet" style="font-family:'Playfair Display',serif;font-size:22px;font-style:italic;text-align:center;padding:20px">
        <div style="font-size:11px;color:var(--ink-mid);text-align:center;margin-top:6px">Votre signature manuscrite sera générée automatiquement</div>
      </div>

      <!-- Upload -->
      <div id="sigTabUpload" style="display:none">
        <div style="border:2px dashed var(--border);border-radius:12px;padding:32px;text-align:center;cursor:pointer;transition:all .2s" onclick="toast('📁 Sélecteur de fichier ouvert','info')" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border)'">
          <div style="font-size:36px;margin-bottom:8px">📷</div>
          <div style="font-size:13.5px;font-weight:700;color:var(--ink)">Importer votre signature</div>
          <div style="font-size:12px;color:var(--ink-mid);margin-top:4px">PNG, JPG, SVG · Fond transparent recommandé</div>
        </div>
      </div>

      <!-- Legal -->
      <div style="background:var(--bg);border-radius:10px;padding:12px 14px;margin-top:14px;display:flex;gap:10px;align-items:flex-start">
        <input type="checkbox" id="legalCheck" style="margin-top:2px;cursor:pointer">
        <label for="legalCheck" style="font-size:11.5px;color:var(--ink-mid);cursor:pointer;line-height:1.5">J'accepte que cette signature électronique ait la même valeur légale qu'une signature manuscrite, conformément au règlement eIDAS n°910/2014 et à l'article 1366 du Code Civil français.</label>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline btn-sm" onclick="closeModal('signPadModal');resetSigPad()">Annuler</button>
      <button class="btn btn-primary" id="confirmSigBtn" onclick="confirmSignature()">✅ Confirmer et signer</button>
    </div>
  </div>
</div>