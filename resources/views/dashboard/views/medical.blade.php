<!-- ══ VIEW: MEDICAL ══ -->
<div class="view" id="view-medical">
  <div class="content-pad">
    <div class="section-head">
      <div><div class="section-title" style="font-family:'Playfair Display',serif;font-size:32px;font-weight:700;color:var(--ink);letter-spacing:-0.01em">Suivi <em style="font-style:italic;color:var(--primary)">Médical</em></div><div class="section-sub" style="font-size:14px;color:var(--ink-mid);margin-top:6px">Historique des blessures, tests physiques et visites médicales</div></div>
      <div style="display:flex;gap:8px">
        <button class="btn btn-outline" onclick="openModal('medEventModal')">+ Événement médical</button>
        <button class="btn btn-primary" onclick="toast('🏥 Rapport médical généré','info')">📄 Rapport PDF</button>
      </div>
    </div>
    <!-- Athlete hero -->
    <div class="medical-hero">
      <div class="mh-av" style="background:linear-gradient(135deg,#22c55e,#16a34a)">KM</div>
      <div><div class="mh-name">Karim Mendez</div><div class="mh-sub">Attaquant · 27 ans · 182 cm · 78 kg</div><div style="margin-top:8px;display:flex;gap:6px"><span class="role-pill rp-athlete">Athlète actif</span><span style="font-size:10px;font-weight:700;padding:3px 9px;border-radius:20px;background:rgba(34,197,94,.2);color:#86efac">Fit ✓</span></div></div>
      <div class="mh-stats">
        <div class="mhs-item"><div class="mhs-val">94%</div><div class="mhs-lbl">Disponibilité</div></div>
        <div class="mhs-item"><div class="mhs-val">3</div><div class="mhs-lbl">Blessures totales</div></div>
        <div class="mhs-item"><div class="mhs-val">0</div><div class="mhs-lbl">Actives</div></div>
        <div class="mhs-item"><div class="mhs-val">42j</div><div class="mhs-lbl">Jours manqués</div></div>
      </div>
    </div>
    <div class="body-map">
      <!-- Body diagram -->
      <div class="card" style="border-radius:14px">
        <div style="font-family:'Playfair Display',serif;font-size:20px;font-weight:700;margin-bottom:16px;color:var(--ink);text-align:center">Carte des <em style="font-style:italic;color:var(--primary)">blessures</em></div>
        <div style="position:relative;text-align:center;padding:10px 0">
          <div style="font-size:80px;line-height:1;filter:grayscale(0.3)">🧍</div>
          <div style="position:absolute;top:18%;left:38%;width:12px;height:12px;border-radius:50%;background:#22c55e;border:2px solid #fff;cursor:pointer;box-shadow:0 2px 8px rgba(0,0,0,.2)" title="Cheville — Guérie" onclick="toast('✅ Cheville gauche — Entorse (Guérie — Jan 2025)','success')"></div>
          <div style="position:absolute;top:35%;left:54%;width:12px;height:12px;border-radius:50%;background:#22c55e;border:2px solid #fff;cursor:pointer;box-shadow:0 2px 8px rgba(0,0,0,.2)" title="Ischio — Guéri" onclick="toast('✅ Ischio-jambier droit — Élongation (Guérie — Avr 2024)','success')"></div>
        </div>
        <div style="display:flex;gap:12px;justify-content:center;margin-top:10px">
          <div style="display:flex;align-items:center;gap:5px;font-size:11px"><span style="width:8px;height:8px;background:#22c55e;border-radius:50%;display:inline-block"></span>Guérie</div>
          <div style="display:flex;align-items:center;gap:5px;font-size:11px"><span style="width:8px;height:8px;background:#ef4444;border-radius:50%;display:inline-block"></span>Active</div>
          <div style="display:flex;align-items:center;gap:5px;font-size:11px"><span style="width:8px;height:8px;background:var(--accent);border-radius:50%;display:inline-block"></span>Surveillance</div>
        </div>
      </div>
      <!-- Injury history -->
      <div class="card" style="border-radius:14px">
        <div style="font-family:'Playfair Display',serif;font-size:20px;font-weight:700;margin-bottom:16px;color:var(--ink)">Historique <em style="font-style:italic;color:var(--primary)">blessures</em></div>
        <div id="injuryHistory"></div>
      </div>
      <!-- Physical tests -->
      <div class="card" style="border-radius:14px">
        <div style="font-family:'Playfair Display',serif;font-size:20px;font-weight:700;margin-bottom:16px;color:var(--ink)">Tests <em style="font-style:italic;color:var(--accent)">physiques</em></div>
        <div id="physicalTests"></div>
      </div>
    </div>
    <!-- Next medical events -->
    <div class="card" style="border-radius:14px">
      <div style="font-family:'Playfair Display',serif;font-size:24px;font-weight:700;margin-bottom:20px;color:var(--ink)">Prochaines <em style="font-style:italic;color:var(--primary)">visites médicales</em></div>
      <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px" id="medicalEvents"></div>
    </div>
  </div>
</div>

<!-- MEDICAL EVENT MODAL -->
<div class="modal-overlay" id="medEventModal">
  <div class="modal" style="max-width:540px">
    <div class="modal-head"><div class="modal-title" style="font-family:'Playfair Display',serif;font-size:24px;font-weight:700">Événement <em style="font-style:italic;color:var(--primary)">Médical</em></div><button class="modal-close" onclick="closeModal('medEventModal')">✕</button></div>
    <div class="modal-body">
      <div class="form-row"><div class="f-group"><label class="f-label">Athlète</label><select class="f-sel"><option>Karim Mendez</option><option>Thomas Girard</option></select></div><div class="f-group"><label class="f-label">Type</label><select class="f-sel"><option>Blessure</option><option>Visite médicale transfert</option><option>Test physique</option><option>Contrôle périodique</option></select></div></div>
      <div class="form-row"><div class="f-group"><label class="f-label">Zone corporelle</label><input class="f-in" placeholder="Ex: Cheville gauche"></div><div class="f-group"><label class="f-label">Sévérité</label><select class="f-sel"><option>Légère (0–7 jours)</option><option>Modérée (1–4 semaines)</option><option>Grave (1–3 mois)</option><option>Critique (3+ mois)</option></select></div></div>
      <div class="form-row"><div class="f-group"><label class="f-label">Date début</label><input class="f-in" type="date"></div><div class="f-group"><label class="f-label">Retour estimé</label><input class="f-in" type="date"></div></div>
      <div class="f-group form-row one" style="margin-bottom:0"><label class="f-label">Diagnostic & protocole de soin</label><textarea class="f-ta" placeholder="Diagnostic médical, traitement prescrit, protocole de rééducation…"></textarea></div>
    </div>
    <div class="modal-footer"><button class="btn btn-outline btn-sm" onclick="closeModal('medEventModal')">Annuler</button><button class="btn btn-primary" onclick="closeModal('medEventModal');toast('✅ Événement médical enregistré','success')">Enregistrer</button></div>
  </div>
</div>