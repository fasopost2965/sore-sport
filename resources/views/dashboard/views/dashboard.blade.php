<!-- ══ VIEW: DASHBOARD ══ -->
  <div class="view active" id="view-dashboard">
    <div class="content-pad">
      <div class="section-head">
        <div>
          <div class="section-title">Bonjour, <em>Admin</em> 👋</div>
          <div class="section-sub">Vue globale de la plateforme · Samedi 7 Mars 2026</div>
        </div>
        <button class="btn btn-outline">📥 Exporter rapport</button>
      </div>
      <div class="bento">
        <div class="card" style="grid-column:span 3">
          <div class="card-bar blue"></div>
          <div class="stat-num" style="font-size:48px"><span class="c-accent">48</span></div>
          <div class="stat-lbl" style="font-size:12px;letter-spacing:0.1em;color:var(--ink)">Utilisateurs actifs</div>
          <div class="delta info" style="margin-top:16px">↑ +6 ce mois</div>
        </div>
        <div class="card" style="grid-column:span 3">
          <div class="card-bar orange"></div>
          <div class="stat-num" style="font-size:38px">3<span class="c-accent">.1M</span></div>
          <div class="stat-lbl" style="font-size:12px;letter-spacing:0.1em;color:var(--ink)">CA Facturé · €</div>
          <div class="delta up" style="margin-top:16px">↑ +18% vs N-1</div>
        </div>
        <div class="card" style="grid-column:span 3">
          <div class="card-bar green"></div>
          <div class="stat-num" style="font-size:48px"><span style="color:#22c55e">12</span></div>
          <div class="stat-lbl" style="font-size:12px;letter-spacing:0.1em;color:var(--ink)">Contrats actifs</div>
          <div class="delta up" style="margin-top:16px">↑ 3 en négociation</div>
        </div>
        <div class="card" style="grid-column:span 3">
          <div class="card-bar purple"></div>
          <div class="stat-num" style="font-size:48px"><span style="color:#8b5cf6">7</span></div>
          <div class="stat-lbl" style="font-size:12px;letter-spacing:0.1em;color:var(--ink)">Devis en attente</div>
          <div class="delta warn" style="margin-top:16px">⏳ 2 expirent bientôt</div>
        </div>

        <!-- USER TYPE BREAKDOWN -->
        <div class="card" style="grid-column:span 5">
          <div style="font-family:'Playfair Display',serif;font-size:18px;font-weight:600;margin-bottom:18px">Répartition des <em style="font-style:italic;color:var(--primary)">utilisateurs</em></div>
          <div id="userBreakdown"></div>
        </div>

        <!-- RECENT ACTIVITY -->
        <div class="card" style="grid-column:span 7">
          <div style="font-family:'Playfair Display',serif;font-size:18px;font-weight:600;margin-bottom:16px">Activité <em style="font-style:italic;color:var(--primary)">récente</em></div>
          <div id="activityFeed"></div>
        </div>

        <!-- FINANCIAL SUMMARY -->
        <div class="card" style="grid-column:span 12">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
            <div style="font-family:'Playfair Display',serif;font-size:18px;font-weight:600">Résumé <em style="font-style:italic;color:var(--primary)">financier</em> · 2026</div>
            <button class="btn btn-outline btn-sm" onclick="showView('billing',document.querySelector('[onclick*=billing]'))">Voir facturation →</button>
          </div>
          <div style="display:flex;gap:24px">
            <div style="flex:1;text-align:center;padding:24px 16px;background:var(--bg);border-radius:16px;border:1px solid var(--border)">
              <div style="font-family:'Playfair Display',serif;font-size:32px;font-weight:700;color:var(--success)">€ 2.4M</div>
              <div style="font-size:11px;color:var(--ink-mid);font-weight:600;text-transform:uppercase;letter-spacing:.08em;margin-top:8px">Encaissé</div>
            </div>
            <div style="flex:1;text-align:center;padding:24px 16px;background:var(--bg);border-radius:16px;border:1px solid var(--border)">
              <div style="font-family:'Playfair Display',serif;font-size:32px;font-weight:700;color:var(--accent)">€ 480K</div>
              <div style="font-size:11px;color:var(--ink-mid);font-weight:600;text-transform:uppercase;letter-spacing:.08em;margin-top:8px">En attente</div>
            </div>
            <div style="flex:1;text-align:center;padding:24px 16px;background:var(--bg);border-radius:16px;border:1px solid var(--border)">
              <div style="font-family:'Playfair Display',serif;font-size:32px;font-weight:700;color:var(--danger)">€ 120K</div>
              <div style="font-size:11px;color:var(--ink-mid);font-weight:600;text-transform:uppercase;letter-spacing:.08em;margin-top:8px">En retard</div>
            </div>
            <div style="flex:1;text-align:center;padding:24px 16px;background:var(--bg);border-radius:16px;border:1px solid var(--border)">
              <div style="font-family:'Playfair Display',serif;font-size:32px;font-weight:700;color:var(--primary)">€ 680K</div>
              <div style="font-size:11px;color:var(--ink-mid);font-weight:600;text-transform:uppercase;letter-spacing:.08em;margin-top:8px">Devis ouverts</div>
            </div>
          </div>
          <!-- Graphe Dynamique ajouté ici -->
          <div style="margin-top:24px; padding-top:24px; border-top:1px solid var(--border);">
              <canvas id="revenueChart" style="width: 100%; height: 260px;"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>