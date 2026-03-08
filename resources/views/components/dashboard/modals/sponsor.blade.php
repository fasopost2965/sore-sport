<!-- SPONSOR MODAL -->
<div class="modal-overlay" id="sponsorModal">
  <div class="modal" style="max-width:560px">
    <div class="modal-head"><div class="modal-title">Nouveau <em>Sponsor</em></div><button class="modal-close" onclick="closeModal('sponsorModal')">✕</button></div>
    <div class="modal-body">
      <div class="form-row"><div class="f-group"><label class="f-label">Marque / Entreprise</label><input class="f-in" placeholder="Ex: Adidas France"></div><div class="f-group"><label class="f-label">Catégorie</label><select class="f-sel"><option>Équipement sportif</option><option>Nutrition</option><option>Finance</option><option>Automobile</option><option>Luxe</option><option>Technologie</option></select></div></div>
      <div class="form-row"><div class="f-group"><label class="f-label">Athlète concerné</label><select class="f-sel"><option>Karim Mendez</option><option>Thomas Girard</option></select></div><div class="f-group"><label class="f-label">Valeur annuelle (€)</label><input class="f-in" type="number" placeholder="0"></div></div>
      <div class="form-row"><div class="f-group"><label class="f-label">Début</label><input class="f-in" type="date"></div><div class="f-group"><label class="f-label">Fin</label><input class="f-in" type="date"></div></div>
      <div class="f-group form-row one" style="margin-bottom:0"><label class="f-label">Obligations (posts/mois, événements…)</label><textarea class="f-ta" placeholder="2 posts Instagram/mois, 1 media day/trimestre…"></textarea></div>
    </div>
    <div class="modal-footer"><button class="btn btn-outline btn-sm" onclick="closeModal('sponsorModal')">Annuler</button><button class="btn btn-primary" onclick="closeModal('sponsorModal');toast('✅ Sponsor ajouté','success')">Enregistrer</button></div>
  </div>
</div>

<!-- ══ VIEW: MEDICAL ══ -->
<div class="view" id="view-medical">
  <div class="content-pad">
    <div class="section-head">
      <div><div class="section-title">Suivi <em>Médical</em></div><div class="section-sub">Historique des blessures, tests physiques et visites médicales</div></div>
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
        <div style="font-family:'Playfair Display',serif;font-size:15px;font-weight:600;margin-bottom:14px;text-align:center">Carte des <em style="font-style:italic;color:var(--primary)">blessures</em></div>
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
        <div style="font-family:'Playfair Display',serif;font-size:15px;font-weight:600;margin-bottom:14px">Historique <em style="font-style:italic;color:var(--primary)">blessures</em></div>
        <div id="injuryHistory"></div>
      </div>
      <!-- Physical tests -->
      <div class="card" style="border-radius:14px">
        <div style="font-family:'Playfair Display',serif;font-size:15px;font-weight:600;margin-bottom:14px">Tests <em style="font-style:italic;color:var(--accent)">physiques</em></div>
        <div id="physicalTests"></div>
      </div>
    </div>
    <!-- Next medical events -->
    <div class="card" style="border-radius:14px">
      <div style="font-family:'Playfair Display',serif;font-size:17px;font-weight:600;margin-bottom:16px">Prochaines <em style="font-style:italic;color:var(--primary)">visites médicales</em></div>
      <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px" id="medicalEvents"></div>
    </div>
  </div>
</div>