<!-- TRANSFER DETAIL MODAL -->
<div class="modal-overlay" id="transferModal">
  <div class="modal" style="max-width:760px">
    <div class="modal-head">
      <div class="modal-title">Nouveau dossier de <em>Transfert</em></div>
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

<!-- ══ VIEW: IMAGE & SPONSORING ══ -->
<div class="view" id="view-image">
  <div class="content-pad">
    <div class="section-head">
      <div><div class="section-title">Image & <em>Sponsoring</em></div><div class="section-sub">Valorisation de marque, réseaux sociaux et contrats de sponsoring</div></div>
      <div style="display:flex;gap:8px">
        <button class="btn btn-outline" onclick="toast('📸 Médiathèque ouverte','info')">📸 Médiathèque</button>
        <button class="btn btn-primary" onclick="openModal('sponsorModal')">+ Nouveau sponsor</button>
      </div>
    </div>
    <!-- Athlete selector -->
    <div class="athlete-selector" id="imageAthleteSelector"></div>
    <!-- Image Bento -->
    <div class="image-bento">
      <!-- Brand Score -->
      <div class="card" style="border-radius:14px;text-align:center">
        <div class="card-bar orange" style="margin:0 auto 14px"></div>
        <div style="font-family:'Playfair Display',serif;font-size:15px;font-weight:600;margin-bottom:16px">Score <em style="font-style:italic;color:var(--accent)">Image</em></div>
        <div class="brand-score-ring">
          <svg width="100" height="100" viewBox="0 0 100 100">
            <circle cx="50" cy="50" r="42" fill="none" stroke="var(--bg)" stroke-width="8"/>
            <circle cx="50" cy="50" r="42" fill="none" stroke="var(--accent)" stroke-width="8" stroke-dasharray="264" stroke-dashoffset="53" stroke-linecap="round"/>
          </svg>
          <div class="brand-score-val"><div class="brand-score-num">80</div><div class="brand-score-lbl">/100</div></div>
        </div>
        <div style="font-size:12px;color:var(--ink-mid);margin-top:4px">Valorisation image globale</div>
        <div class="delta warn" style="justify-content:center;margin-top:10px">↑ +8 pts ce trimestre</div>
      </div>
      <!-- Social Media -->
      <div class="card" style="border-radius:14px">
        <div style="font-family:'Playfair Display',serif;font-size:15px;font-weight:600;margin-bottom:14px">Réseaux <em style="font-style:italic;color:var(--primary)">sociaux</em></div>
        <div class="social-row">
          <div class="social-item">
            <div class="social-icon" style="background:#e1306c20">📸</div>
            <div class="social-name">Instagram</div>
            <div style="text-align:right"><div class="social-followers" style="color:#e1306c">284K</div><span class="social-delta" style="background:#fdf2f8;color:#e1306c">↑ +3.2K</span></div>
          </div>
          <div class="social-item">
            <div class="social-icon" style="background:#1da1f220">🐦</div>
            <div class="social-name">X (Twitter)</div>
            <div style="text-align:right"><div class="social-followers" style="color:#1da1f2">91K</div><span class="social-delta" style="background:#e8f5fd;color:#1da1f2">↑ +890</span></div>
          </div>
          <div class="social-item">
            <div class="social-icon" style="background:#ff000020">▶️</div>
            <div class="social-name">YouTube</div>
            <div style="text-align:right"><div class="social-followers" style="color:#ff0000">42K</div><span class="social-delta" style="background:#fff0f0;color:#ff0000">↑ +1.1K</span></div>
          </div>
          <div class="social-item">
            <div class="social-icon" style="background:#00000015">🎵</div>
            <div class="social-name">TikTok</div>
            <div style="text-align:right"><div class="social-followers" style="color:var(--ink)">118K</div><span class="social-delta" style="background:var(--bg);color:var(--ink)">↑ +7.4K</span></div>
          </div>
        </div>
      </div>
      <!-- Media Coverage -->
      <div class="card" style="border-radius:14px">
        <div style="font-family:'Playfair Display',serif;font-size:15px;font-weight:600;margin-bottom:14px">Couverture <em style="font-style:italic;color:var(--primary)">médias</em></div>
        <div style="display:flex;flex-direction:column;gap:10px">
          <div style="display:flex;align-items:center;gap:10px;padding:10px;background:var(--bg);border-radius:9px">
            <div style="font-size:18px">📰</div>
            <div style="flex:1"><div style="font-size:12.5px;font-weight:700">L'Équipe</div><div style="font-size:11px;color:var(--ink-mid)">3 mentions ce mois</div></div>
            <span class="delta up" style="margin-top:0">↑</span>
          </div>
          <div style="display:flex;align-items:center;gap:10px;padding:10px;background:var(--bg);border-radius:9px">
            <div style="font-size:18px">📺</div>
            <div style="flex:1"><div style="font-size:12.5px;font-weight:700">Canal+</div><div style="font-size:11px;color:var(--ink-mid)">Interview post-match</div></div>
            <span class="delta up" style="margin-top:0">↑</span>
          </div>
          <div style="display:flex;align-items:center;gap:10px;padding:10px;background:var(--bg);border-radius:9px">
            <div style="font-size:18px">🌐</div>
            <div style="flex:1"><div style="font-size:12.5px;font-weight:700">Foot Mercato</div><div style="font-size:11px;color:var(--ink-mid)">Valeur Transfermarkt : 8M€</div></div>
            <span class="delta warn" style="margin-top:0">→</span>
          </div>
          <div style="display:flex;align-items:center;gap:10px;padding:10px;background:var(--bg);border-radius:9px">
            <div style="font-size:18px">📡</div>
            <div style="flex:1"><div style="font-size:12.5px;font-weight:700">RMC Sport</div><div style="font-size:11px;color:var(--ink-mid)">Mention transfert potentiel</div></div>
            <span class="delta warn" style="margin-top:0">↑</span>
          </div>
        </div>
      </div>
    </div>
    <!-- Sponsors -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
      <div>
        <div style="font-family:'Playfair Display',serif;font-size:17px;font-weight:600;margin-bottom:14px">Contrats <em style="font-style:italic;color:var(--accent)">sponsoring</em></div>
        <div id="sponsorsList"></div>
      </div>
      <div>
        <div style="font-family:'Playfair Display',serif;font-size:17px;font-weight:600;margin-bottom:14px">Médiathèque <em style="font-style:italic;color:var(--primary)">récente</em></div>
        <div class="media-grid">
          <div class="media-thumb" onclick="toast('📸 Ouverture photo','info')">📸<div class="mt-label">Photo presse</div><div class="mt-new"></div></div>
          <div class="media-thumb" onclick="toast('🎬 Lecture vidéo','info')">🎬<div class="mt-label">Highlight</div></div>
          <div class="media-thumb" onclick="toast('📄 Ouverture bio','info')">📄<div class="mt-label">Bio officielle</div></div>
          <div class="media-thumb" onclick="toast('📸 Ouverture photo','info')">🏅<div class="mt-label">Cérémonie</div><div class="mt-new"></div></div>
          <div class="media-thumb" onclick="toast('📺 Ouverture interview','info')">📺<div class="mt-label">Interview</div></div>
          <div class="media-thumb" style="border-style:dashed;cursor:pointer" onclick="toast('📁 Upload média','info')">＋<div class="mt-label">Ajouter</div></div>
        </div>
      </div>
    </div>
  </div>
</div>