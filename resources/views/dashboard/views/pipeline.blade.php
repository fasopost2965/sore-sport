<!-- ══ VIEW: PIPELINE ══ -->
  <div class="view" id="view-pipeline">
    <div class="content-pad">
      <div class="section-head">
        <div>
          <div class="section-title" style="font-family:'Playfair Display',serif;font-size:32px;font-weight:700;color:var(--ink);letter-spacing:-0.01em">Pipeline <em style="font-style:italic;color:var(--primary)">CRM</em></div>
          <div class="section-sub" style="font-size:14px;color:var(--ink-mid);margin-top:6px">Conversion Prospect → Client · Suivi des opportunités</div>
        </div>
        <button class="btn btn-primary" onclick="openConvert()">+ Convertir prospect</button>
      </div>
      <div class="pipeline-stages" id="pipelineStages"></div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Contact</th><th>Étape</th><th>Valeur estimée</th><th>Probabilité</th><th>Responsable</th><th style="text-align:right">Actions</th></tr>
          </thead>
          <tbody id="pipelineBody"></tbody>
        </table>
      </div>
    </div>
  </div>