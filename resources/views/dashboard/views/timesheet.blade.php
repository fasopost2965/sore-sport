<!-- ══ VIEW: TIMESHEET ══ -->
<div class="view" id="view-timesheet">
    <div class="content-pad">
      
        <div class="section-head">
            <div>
                <div class="section-title">Temps & <em style="font-style:italic;color:var(--primary)">Présence</em></div>
                <div class="section-sub">Suivi des heures de travail et des sessions de tâches</div>
            </div>
            <button class="btn btn-outline" onclick="toast('📥 Export Excel généré avec succès', 'success')">Exporter rapport</button>
        </div>

        <div style="display:grid; grid-template-columns: 360px 1fr; gap: 24px; align-items: start;">
            
            <!-- CONTROLE DU TIMER -->
            <div style="display:flex; flex-direction:column; gap:24px;">
                <div class="card" style="text-align:center; padding: 40px 24px;">
                    <div id="timerPulse" style="width:12px; height:12px; border-radius:50%; background:var(--primary); margin:0 auto 16px; opacity:0; transition:opacity 0.3s;"></div>
                    <style>
                        #timerPulse.active { opacity:1; animation: pulse 1.5s infinite; }
                    </style>
                    <div id="timerStatus" style="font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:0.1em; color:var(--ink-mid); margin-bottom:10px;">En pause — Prêt</div>
                    
                    <!-- DISPLAY HD -->
                    <div id="timerDisplay" style="font-family:var(--font-serif); font-size:64px; font-weight:700; color:var(--ink); line-height:1; margin-bottom:30px; letter-spacing:-0.02em;">
                        00:00<span style="opacity:0.5;font-size:32px;">:00</span>
                    </div>

                    <input type="text" id="timerTask" placeholder="Que faites-vous actuellement ?" style="width:100%; padding:14px; margin-bottom:20px; border:1px solid var(--border); border-radius:10px; background:var(--bg); font-family:var(--font-sans); font-size:14px; text-align:center; outline:none;" onfocus="this.style.borderColor='var(--primary)';this.style.background='var(--white)';" onblur="this.style.borderColor='var(--border)';this.style.background='var(--bg)';">

                    <button id="timerBtn" class="btn btn-primary" style="width:100%; justify-content:center; padding:16px; font-size:14px;" onclick="toggleTimer()">▶ Commencer une tâche</button>
                </div>

                <div class="card" style="background:linear-gradient(135deg, var(--ink-2) 0%, var(--ink) 100%); color:white;">
                    <div style="font-family:var(--font-serif); font-size:20px; font-weight:700; margin-bottom:16px;">Performances de la semaine</div>
                    
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                        <span style="font-size:13px; color:rgba(255,255,255,0.6);">Heures travaillées</span>
                        <span style="font-family:var(--font-mono); font-size:20px; font-weight:700;">32h 15m</span>
                    </div>
                    
                    <div style="height:6px; background:rgba(255,255,255,0.1); border-radius:6px; overflow:hidden; margin-bottom:16px;">
                        <div style="width:75%; height:100%; background:var(--primary); border-radius:6px;"></div>
                    </div>

                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="font-size:13px; color:rgba(255,255,255,0.6);">Facturation potentielle</span>
                        <span style="font-family:var(--font-sans); font-size:16px; font-weight:700; color:#22c55e;">2 450 €</span>
                    </div>
                </div>
            </div>

            <!-- LISTE DES SESSIONS -->
            <div class="card" style="padding: 32px;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
                    <h3 style="font-family:var(--font-serif); font-size:22px; font-weight:700; margin:0;">Sessions d'activité</h3>
                    <select class="filter-select">
                        <option>Cette semaine</option>
                        <option>Ce mois-ci</option>
                        <option>Toutes les sessions</option>
                    </select>
                </div>
                
                <div id="timesheetList" style="display:flex; flex-direction:column;">
                    <!-- Rempli par renderTimesheet() -->
                </div>
            </div>

        </div>
    </div>
</div>
