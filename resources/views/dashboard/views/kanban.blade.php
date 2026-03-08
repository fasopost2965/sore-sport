<!-- ══ VIEW: KANBAN ══ -->
  <div class="view" id="view-kanban">
    <div class="content-pad" style="display:flex;flex-direction:column;height:calc(100vh - 64px);overflow:hidden">
      <div class="section-head">
        <div>
          <div class="section-title" style="font-family:'Playfair Display',serif;font-size:32px;font-weight:700;color:var(--ink);letter-spacing:-0.01em">Kanban & <em style="font-style:italic;color:var(--primary)">Projets</em></div>
          <div class="section-sub" style="font-size:14px;color:var(--ink-mid);margin-top:6px">Gestion des dossiers, transferts et missions en cours</div>
        </div>
        <div style="display:flex;gap:8px">
          <select class="filter-select" style="font-size:12px;padding:8px 12px">
            <option>Tous les projets</option>
            <option>Transferts athlètes</option>
            <option>Contrats clubs</option>
            <option>Partenariats</option>
          </select>
          <button class="btn btn-primary" onclick="addKanbanCard()">+ Nouvelle tâche</button>
        </div>
      </div>
      <div class="kanban-board" id="kanbanBoard"></div>
    </div>
  </div>