<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>SSM · Plateforme de Gestion</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --primary:#1a6fc4;--primary-dark:#0554a0;--accent:#e07c00;
  --blue-pale:#e8f2fb;--orange-pale:#fff4e6;
  --bg:#f8f9fa;--white:#ffffff;
  --ink:#0f1117;--ink-2:#1e2330;--ink-mid:#4a5568;
  --border:#e6e9ef;--border-2:#c4cdd8;
  --sidebar-w:260px;
  --success:#16a34a;--danger:#ef4444;--warning:#f59e0b;
}
body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg);color:var(--ink);min-height:100vh;display:flex;overflow-x:hidden}

/* ══ SIDEBAR ══ */
.sidebar{width:var(--sidebar-w);min-height:100vh;background:var(--ink-2);display:flex;flex-direction:column;position:fixed;top:0;left:0;z-index:200;transition:transform .3s ease}
.sidebar-logo{padding:26px 24px 20px;border-bottom:1px solid rgba(255,255,255,.07)}
.logo-mark{font-family:'Space Grotesk',sans-serif;font-weight:600;font-size:17px;color:#fff;letter-spacing:.05em;display:flex;align-items:center;gap:10px}
.logo-icon{width:36px;height:36px;background:var(--primary);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.logo-sub{font-size:10px;font-weight:400;color:rgba(255,255,255,.35);letter-spacing:.12em;text-transform:uppercase;margin-top:1px;font-family:'Plus Jakarta Sans',sans-serif}

.user-badge{margin:12px 16px;background:rgba(10,111,194,.18);border:1px solid rgba(10,111,194,.3);border-radius:12px;padding:12px 14px;display:flex;align-items:center;gap:10px}
.u-avatar{width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-weight:700;font-size:14px;color:#fff;flex-shrink:0;position:relative}
.u-avatar::after{content:'';position:absolute;bottom:0;right:0;width:9px;height:9px;background:#22c55e;border-radius:50%;border:2px solid var(--ink-2)}
.u-info .u-name{font-size:12.5px;font-weight:600;color:#fff;line-height:1.3}
.u-info .u-role{font-size:10px;color:rgba(255,255,255,.45);text-transform:uppercase;letter-spacing:.08em;margin-top:2px}
.role-pill{font-size:9px;font-weight:700;padding:2px 8px;border-radius:20px;margin-top:4px;display:inline-block;letter-spacing:.06em;text-transform:uppercase}
.rp-admin{background:rgba(239,68,68,.2);color:#fca5a5}
.rp-agent{background:rgba(10,111,194,.3);color:#93c5fd}
.rp-athlete{background:rgba(34,197,94,.2);color:#86efac}
.rp-club{background:rgba(224,124,0,.25);color:#fcd34d}
.rp-partner{background:rgba(168,85,247,.25);color:#d8b4fe}
.rp-prospect{background:rgba(100,116,139,.2);color:#94a3b8}

.sidebar-nav{flex:1;padding:12px 12px;display:flex;flex-direction:column;gap:1px;overflow-y:auto}
.nav-sep{height:1px;background:rgba(255,255,255,.06);margin:8px 4px}
.nav-label{font-size:9.5px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.2);padding:10px 12px 4px}
.nav-item{display:flex;align-items:center;gap:11px;padding:9px 12px;border-radius:9px;cursor:pointer;color:rgba(255,255,255,.45);font-size:13px;font-weight:500;position:relative;transition:all .18s;user-select:none;text-decoration:none}
.nav-item:hover{background:rgba(255,255,255,.06);color:rgba(255,255,255,.85)}
.nav-item.active{background:rgba(10,111,194,.22);color:#fff}
.nav-item.active::before{content:'';position:absolute;left:0;top:50%;transform:translateY(-50%);width:3px;height:18px;background:var(--primary);border-radius:0 3px 3px 0}
.nav-icon{font-size:15px;width:18px;text-align:center;flex-shrink:0}
.nav-badge{margin-left:auto;background:var(--accent);color:#fff;font-size:9.5px;font-weight:700;padding:2px 7px;border-radius:20px;font-family:'Space Grotesk',sans-serif}
.sidebar-footer{padding:12px;border-top:1px solid rgba(255,255,255,.07)}

/* ══ MAIN ══ */
.main{margin-left:var(--sidebar-w);flex:1;min-height:100vh;display:flex;flex-direction:column}
.topbar{height:64px;background:var(--white);border-bottom:1px solid var(--border);display:flex;align-items:center;padding:0 28px;gap:12px;position:sticky;top:0;z-index:100}
.topbar-title{font-family:'Playfair Display',serif;font-size:20px;font-weight:600;flex:1}
.topbar-title em{font-style:italic;color:var(--primary)}
.t-actions{display:flex;align-items:center;gap:8px}
.icon-btn{width:36px;height:36px;border-radius:9px;border:1px solid var(--border);background:var(--bg);display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:15px;transition:all .2s;position:relative}
.icon-btn:hover{background:var(--blue-pale);border-color:var(--primary)}
.icon-btn .dot{position:absolute;top:5px;right:5px;width:7px;height:7px;background:var(--accent);border-radius:50%;border:1.5px solid var(--white)}
.btn{border:none;padding:9px 18px;border-radius:9px;font-family:'Plus Jakarta Sans',sans-serif;font-weight:600;font-size:12px;letter-spacing:.06em;text-transform:uppercase;cursor:pointer;transition:all .22s;display:flex;align-items:center;gap:6px}
.btn-primary{background:var(--primary);color:#fff}
.btn-primary:hover{background:var(--primary-dark);transform:translateY(-2px);box-shadow:0 6px 18px rgba(10,111,194,.32)}
.btn-outline{background:transparent;color:var(--primary);border:1.5px solid var(--primary)}
.btn-outline:hover{background:var(--blue-pale)}
.btn-danger{background:#fef2f2;color:var(--danger);border:1px solid #fecaca}
.btn-danger:hover{background:var(--danger);color:#fff}
.btn-success{background:#f0fdf4;color:var(--success);border:1px solid #bbf7d0}
.btn-success:hover{background:var(--success);color:#fff}
.btn-sm{padding:6px 12px;font-size:11px}

/* ══ VIEWS ══ */
.view{display:none;flex:1;flex-direction:column;animation:fadeUp .35s ease both}
.view.active{display:flex}
.content-pad{padding:28px 32px;flex:1}

/* ══ SECTION HEADERS ══ */
.section-head{display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:24px}
.section-title{font-family:'Playfair Display',serif;font-size:32px;font-weight:700;color:var(--ink);letter-spacing:-0.01em}
.section-title em{font-style:italic;color:var(--primary)}
.section-sub{font-size:14px;color:var(--ink-mid);margin-top:6px}

/* ══ DASHBOARD BENTO ══ */
.bento{display:grid;grid-template-columns:repeat(12,1fr);gap:24px}
.card{background:var(--white);border-radius:20px;border:1px solid var(--border);padding:28px;transition:all .35s cubic-bezier(0.22,1,0.36,1);position:relative;overflow:hidden}
.card:hover{transform:translateY(-4px);box-shadow:0 16px 40px rgba(10,111,194,0.08);border-color:rgba(10,111,194,0.15)}
.card-bar{width:34px;height:4px;border-radius:4px;margin-bottom:14px;transition:width .4s}
.card:hover .card-bar{width:56px}
.card-bar.blue{background:var(--primary)}.card-bar.orange{background:var(--accent)}.card-bar.green{background:#22c55e}.card-bar.purple{background:#8b5cf6}
.stat-num{font-family:'Playfair Display',serif;font-size:40px;font-weight:700;line-height:1;letter-spacing:-.02em}
.stat-num .c-accent{color:var(--accent)}.stat-num .c-primary{color:var(--primary)}
.stat-lbl{font-size:11px;font-weight:500;color:var(--ink-mid);text-transform:uppercase;letter-spacing:.08em;margin-top:6px}
.delta{display:inline-flex;align-items:center;gap:4px;margin-top:10px;font-size:11.5px;font-weight:600;padding:3px 9px;border-radius:20px}
.delta.up{background:#f0fdf4;color:#16a34a}.delta.warn{background:var(--orange-pale);color:var(--accent)}.delta.info{background:var(--blue-pale);color:var(--primary)}

/* ══ KANBAN ══ */
.kanban-board{display:flex;gap:16px;overflow-x:auto;padding-bottom:16px;flex:1}
.kanban-board::-webkit-scrollbar{height:6px}
.kanban-board::-webkit-scrollbar-thumb{background:var(--border-2);border-radius:6px}
.kol{min-width:280px;max-width:280px;display:flex;flex-direction:column;gap:10px}
.kol-head{display:flex;align-items:center;gap:8px;padding:12px 14px;background:var(--white);border-radius:12px;border:1px solid var(--border)}
.kol-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0}
.kol-title{font-size:13px;font-weight:700;color:var(--ink);flex:1}
.kol-count{font-family:'Space Grotesk',sans-serif;font-size:11px;font-weight:600;color:var(--ink-mid);background:var(--bg);padding:2px 8px;border-radius:20px}
.kol-body{display:flex;flex-direction:column;gap:8px;flex:1;min-height:100px}
.kcard{background:var(--white);border-radius:11px;border:1px solid var(--border);padding:14px;cursor:grab;transition:all .2s;position:relative}
.kcard:hover{border-color:var(--primary);box-shadow:0 4px 16px rgba(10,111,194,.1);transform:translateY(-2px)}
.kcard.dragging{opacity:.5;transform:rotate(2deg) scale(.97)}
.kcard-tag{display:inline-flex;align-items:center;gap:4px;font-size:10px;font-weight:700;padding:3px 8px;border-radius:20px;margin-bottom:8px;text-transform:uppercase;letter-spacing:.06em}
.kcard-title{font-size:13px;font-weight:600;color:var(--ink);margin-bottom:6px;line-height:1.4}
.kcard-meta{font-size:11px;color:var(--ink-mid);display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.kcard-meta .chip{background:var(--bg);padding:2px 7px;border-radius:6px;font-size:10.5px}
.kcard-footer{display:flex;align-items:center;justify-content:space-between;margin-top:10px;padding-top:10px;border-top:1px solid var(--border)}
.kcard-avatars{display:flex}
.kcard-av{width:22px;height:22px;border-radius:50%;background:linear-gradient(135deg,var(--primary),#38bdf8);display:flex;align-items:center;justify-content:center;font-size:9px;font-weight:700;color:#fff;border:2px solid var(--white);margin-left:-6px}
.kcard-av:first-child{margin-left:0}
.kcard-due{font-size:10px;color:var(--ink-mid);font-family:'Space Grotesk',sans-serif}
.kcard-due.overdue{color:var(--danger)}
.add-card-btn{display:flex;align-items:center;gap:6px;padding:9px 12px;border-radius:9px;border:1.5px dashed var(--border-2);color:var(--ink-mid);font-size:12px;font-weight:500;cursor:pointer;transition:all .2s;background:transparent;width:100%;font-family:'Plus Jakarta Sans',sans-serif}
.add-card-btn:hover{border-color:var(--primary);color:var(--primary);background:var(--blue-pale)}

/* ══ USERS TABLE ══ */
.filter-bar{display:flex;align-items:center;gap:10px;margin-bottom:20px;flex-wrap:wrap}
.search-box{display:flex;align-items:center;gap:8px;background:var(--white);border:1px solid var(--border);border-radius:9px;padding:8px 14px;flex:1;min-width:200px;transition:all .2s}
.search-box:focus-within{border-color:var(--primary);box-shadow:0 0 0 3px rgba(10,111,194,.1)}
.search-box input{border:none;outline:none;background:transparent;font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;width:100%}
.filter-select{border:1px solid var(--border);border-radius:9px;padding:8px 14px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;background:var(--white);color:var(--ink);cursor:pointer;outline:none;transition:border-color .2s}
.filter-select:focus{border-color:var(--primary)}
.table-wrap{background:var(--white);border-radius:14px;border:1px solid var(--border);overflow:hidden}
table{width:100%;border-collapse:collapse}
thead{background:var(--bg)}
th{padding:12px 18px;text-align:left;font-size:11px;font-weight:700;color:var(--ink-mid);text-transform:uppercase;letter-spacing:.08em;border-bottom:1px solid var(--border)}
td{padding:14px 18px;font-size:13px;color:var(--ink);border-bottom:1px solid var(--border)}
tr:last-child td{border-bottom:none}
tr:hover td{background:#fafafa}
.t-avatar{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-weight:700;font-size:13px;color:#fff}
.t-name{font-weight:600;color:var(--ink)}
.t-email{font-size:12px;color:var(--ink-mid);margin-top:2px}
.status-dot{display:inline-flex;align-items:center;gap:5px;font-size:12px;font-weight:600}
.status-dot::before{content:'';width:7px;height:7px;border-radius:50%;display:inline-block}
.sd-active::before{background:#22c55e}.sd-inactive::before{background:var(--border-2)}.sd-pending::before{background:var(--warning)}
.t-actions-cell{display:flex;gap:6px;justify-content:flex-end}
.action-btn{width:30px;height:30px;border-radius:7px;border:1px solid var(--border);background:var(--bg);display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:13px;transition:all .15s}
.action-btn:hover{background:var(--blue-pale);border-color:var(--primary)}

/* ══ BILLING ══ */
.billing-tabs{display:flex;gap:0;background:var(--white);border:1px solid var(--border);border-radius:12px;padding:4px;margin-bottom:24px;width:fit-content}
.btab{padding:8px 20px;border-radius:9px;font-size:13px;font-weight:600;cursor:pointer;color:var(--ink-mid);transition:all .2s;border:none;background:transparent;font-family:'Plus Jakarta Sans',sans-serif}
.btab.active{background:var(--primary);color:#fff;box-shadow:0 2px 8px rgba(10,111,194,.3)}
.inv-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:16px;margin-bottom:24px}
.inv-card{background:var(--white);border-radius:14px;border:1px solid var(--border);padding:20px;transition:all .25s;cursor:pointer}
.inv-card:hover{border-color:var(--primary);box-shadow:0 8px 24px rgba(10,111,194,.1);transform:translateY(-2px)}
.inv-header{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px}
.inv-num{font-family:'Space Grotesk',sans-serif;font-size:12px;font-weight:600;color:var(--ink-mid)}
.inv-status{font-size:10px;font-weight:700;padding:3px 10px;border-radius:20px;text-transform:uppercase;letter-spacing:.06em}
.is-paid{background:#f0fdf4;color:#16a34a}
.is-pending{background:var(--orange-pale);color:var(--accent)}
.is-draft{background:var(--bg);color:var(--ink-mid)}
.is-overdue{background:#fef2f2;color:var(--danger)}
.is-quote{background:var(--blue-pale);color:var(--primary)}
.inv-client{font-size:14px;font-weight:700;color:var(--ink);margin-bottom:4px}
.inv-desc{font-size:12px;color:var(--ink-mid);margin-bottom:14px}
.inv-amount{font-family:'Playfair Display',serif;font-size:28px;font-weight:700;color:var(--ink)}
.inv-amount .cur{font-size:16px;color:var(--ink-mid);font-weight:400}
.inv-footer{display:flex;align-items:center;justify-content:space-between;margin-top:14px;padding-top:14px;border-top:1px solid var(--border)}
.inv-date{font-size:11px;color:var(--ink-mid)}
.inv-actions{display:flex;gap:6px}

/* ══ INVOICE EDITOR MODAL ══ */
.modal-overlay{position:fixed;inset:0;background:rgba(15,17,23,.5);backdrop-filter:blur(4px);z-index:500;display:none;align-items:flex-start;justify-content:center;padding:24px;overflow-y:auto}
.modal-overlay.open{display:flex;animation:fadeIn .2s ease}
.modal{background:var(--white);border-radius:20px;width:100%;max-width:820px;box-shadow:0 32px 80px rgba(15,17,23,.2);animation:slideUp .3s ease;margin:auto}
.modal-head{padding:24px 28px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.modal-title{font-family:'Playfair Display',serif;font-size:22px;font-weight:600}
.modal-title em{font-style:italic;color:var(--primary)}
.modal-close{width:36px;height:36px;border-radius:9px;border:1px solid var(--border);background:var(--bg);cursor:pointer;font-size:16px;display:flex;align-items:center;justify-content:center;transition:all .2s}
.modal-close:hover{background:#fef2f2;border-color:#fecaca}
.modal-body{padding:28px}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px}
.form-row.one{grid-template-columns:1fr}
.form-row.three{grid-template-columns:1fr 1fr 1fr}
.f-group{display:flex;flex-direction:column;gap:5px}
.f-label{font-size:11.5px;font-weight:600;color:var(--ink-mid);text-transform:uppercase;letter-spacing:.06em}
.f-in,.f-sel,.f-ta{background:var(--bg);border:1.5px solid var(--border);border-radius:12px;padding:12px 16px;font-family:'Plus Jakarta Sans',sans-serif;font-size:14px;color:var(--ink);outline:none;transition:all .3s cubic-bezier(0.22,1,0.36,1);width:100%}
.f-in:focus,.f-sel:focus,.f-ta:focus{background:var(--white);border-color:var(--primary);box-shadow:0 0 0 4px rgba(10,111,194,.12)}
.f-ta{resize:vertical;min-height:70px}
.divider{height:1px;background:var(--border);margin:20px 0}

/* Invoice line items */
.line-items{width:100%;border-collapse:collapse;margin-bottom:12px}
.line-items th{padding:8px 10px;text-align:left;font-size:11px;font-weight:700;color:var(--ink-mid);text-transform:uppercase;letter-spacing:.07em;background:var(--bg);border-radius:8px}
.line-items td{padding:6px 6px}
.li-input{background:var(--bg);border:1.5px solid var(--border);border-radius:8px;padding:8px 10px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;color:var(--ink);outline:none;transition:all .2s;width:100%}
.li-input:focus{background:var(--white);border-color:var(--primary);box-shadow:0 0 0 2px rgba(10,111,194,.1)}
.li-del{width:28px;height:28px;border-radius:7px;border:1px solid #fecaca;background:#fef2f2;cursor:pointer;font-size:13px;display:flex;align-items:center;justify-content:center;margin:auto;transition:all .15s;flex-shrink:0}
.li-del:hover{background:var(--danger);color:#fff}
.inv-totals{background:var(--bg);border-radius:12px;padding:16px 18px;margin-top:4px}
.tot-row{display:flex;justify-content:space-between;align-items:center;padding:5px 0;font-size:13.5px}
.tot-row.big{font-family:'Playfair Display',serif;font-size:20px;font-weight:700;padding-top:10px;margin-top:6px;border-top:1.5px solid var(--border)}
.tot-label{color:var(--ink-mid);font-size:13px}
.tot-val{font-weight:700;color:var(--ink);font-family:'Space Grotesk',sans-serif}
.modal-footer{padding:20px 28px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap}

/* ══ CONVERT MODAL ══ */
.convert-options{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin:20px 0}
.convert-opt{border:2px solid var(--border);border-radius:14px;padding:20px;cursor:pointer;transition:all .2s;text-align:center}
.convert-opt:hover,.convert-opt.selected{border-color:var(--primary);background:var(--blue-pale)}
.convert-opt .co-icon{font-size:30px;margin-bottom:8px}
.convert-opt .co-label{font-size:14px;font-weight:700;color:var(--ink);margin-bottom:4px}
.convert-opt .co-desc{font-size:12px;color:var(--ink-mid)}

/* ══ TOAST ══ */
.toast-container{position:fixed;bottom:24px;right:24px;z-index:9999;display:flex;flex-direction:column;gap:8px}
.toast{background:var(--ink-2);color:#fff;padding:12px 18px;border-radius:12px;font-size:13px;font-weight:500;display:flex;align-items:center;gap:10px;box-shadow:0 8px 24px rgba(15,17,23,.25);animation:slideRight .3s ease;min-width:260px}
.toast.success{border-left:3px solid #22c55e}
.toast.info{border-left:3px solid var(--primary)}
.toast.warn{border-left:3px solid var(--accent)}

/* ══ PIPELINE VIEW ══ */
.pipeline-stages{display:flex;gap:0;margin-bottom:24px;background:var(--white);border:1px solid var(--border);border-radius:16px;overflow:hidden;box-shadow:0 4px 12px rgba(15,17,23,0.03)}
.p-stage{flex:1;padding:16px 20px;text-align:center;cursor:pointer;transition:all .3s cubic-bezier(0.22,1,0.36,1);border-right:1px solid var(--border);position:relative}
.p-stage:last-child{border-right:none}
.p-stage:hover{background:var(--blue-pale)}
.p-stage.current{background:var(--primary)}
.p-stage.current .p-label,.p-stage.current .p-count{color:#fff}
.p-stage.done{background:var(--blue-pale)}
.p-label{font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.08em;color:var(--ink-mid);margin-bottom:4px}
.p-count{font-family:'Playfair Display',serif;font-size:26px;font-weight:700;color:var(--ink)}
.arrow-sep{position:absolute;right:-10px;top:50%;transform:translateY(-50%);width:0;height:0;border-top:10px solid transparent;border-bottom:10px solid transparent;border-left:10px solid var(--border);z-index:1}

/* ══ CONTRACTS MODULE ══ */
.contract-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(340px,1fr));gap:16px;margin-bottom:24px}
.contract-card{background:var(--white);border-radius:16px;border:1px solid var(--border);padding:24px;cursor:pointer;transition:all .3s cubic-bezier(0.22,1,0.36,1);position:relative;overflow:hidden}
.contract-card:hover{transform:translateY(-3px);box-shadow:0 16px 40px rgba(10,111,194,.12);border-color:rgba(10,111,194,.25)}
.contract-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;border-radius:14px 14px 0 0}
.cc-active::before{background:linear-gradient(90deg,var(--primary),#38bdf8)}
.cc-expiring::before{background:linear-gradient(90deg,var(--accent),#f59e0b)}
.cc-expired::before{background:linear-gradient(90deg,var(--danger),#f87171)}
.cc-draft::before{background:var(--border)}
.contract-head{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:12px}
.contract-id{font-family:'Space Grotesk',sans-serif;font-size:11px;font-weight:600;color:var(--ink-mid)}
.contract-status{font-size:10px;font-weight:700;padding:3px 10px;border-radius:20px;text-transform:uppercase;letter-spacing:.06em}
.cs-active{background:#f0fdf4;color:#16a34a}
.cs-expiring{background:var(--orange-pale);color:var(--accent)}
.cs-expired{background:#fef2f2;color:var(--danger)}
.cs-draft{background:var(--bg);color:var(--ink-mid)}
.contract-parties{display:flex;align-items:center;gap:10px;margin-bottom:12px}
.party-av{width:36px;height:36px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-weight:700;font-size:14px;color:#fff;flex-shrink:0}
.party-sep{font-size:18px;color:var(--border-2)}
.contract-title{font-size:14px;font-weight:700;color:var(--ink);margin-bottom:4px}
.contract-type-lbl{font-size:11px;color:var(--ink-mid)}
.contract-dates{display:flex;gap:0;background:var(--bg);border-radius:10px;overflow:hidden;margin-bottom:12px}
.cd-item{flex:1;padding:8px 12px;text-align:center;border-right:1px solid var(--border)}
.cd-item:last-child{border-right:none}
.cd-key{font-size:9.5px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--ink-mid);margin-bottom:3px}
.cd-val{font-family:'Space Grotesk',sans-serif;font-size:12px;font-weight:600;color:var(--ink)}
.contract-footer{display:flex;align-items:center;justify-content:space-between}
.contract-value{font-family:'Playfair Display',serif;font-size:20px;font-weight:700;color:var(--ink)}
.contract-value span{font-size:12px;color:var(--ink-mid);font-family:'Plus Jakarta Sans',sans-serif;font-weight:400}
.contract-actions{display:flex;gap:6px}
.expiry-bar{margin-top:12px}
.expiry-track{height:4px;background:var(--bg);border-radius:4px;overflow:hidden}
.expiry-fill{height:100%;border-radius:4px;transition:width 1s ease}
.expiry-label{display:flex;justify-content:space-between;margin-bottom:4px}
.expiry-label span{font-size:10.5px;color:var(--ink-mid)}
.expiry-label strong{font-size:10.5px;font-weight:700}
.clause-list{margin-top:12px;display:flex;flex-wrap:wrap;gap:5px}
.clause-pill{font-size:10px;padding:3px 9px;border-radius:20px;background:var(--bg);border:1px solid var(--border);color:var(--ink-mid);font-weight:500}

/* Alert banner */
.alert-banner{display:flex;align-items:center;gap:12px;padding:12px 18px;border-radius:12px;margin-bottom:16px;border:1px solid}
.ab-warn{background:var(--orange-pale);border-color:rgba(224,124,0,.3);color:var(--accent)}
.ab-danger{background:#fef2f2;border-color:rgba(239,68,68,.25);color:var(--danger)}
.ab-info{background:var(--blue-pale);border-color:rgba(10,111,194,.2);color:var(--primary)}
.ab-icon{font-size:20px;flex-shrink:0}
.ab-text{flex:1;font-size:13px;font-weight:500}
.ab-text strong{font-weight:700;display:block;margin-bottom:1px}
.ab-action{font-size:12px;font-weight:700;text-decoration:underline;cursor:pointer;white-space:nowrap}

/* Contract timeline */
.contract-timeline{position:relative;padding-left:28px}
.ct-line{position:absolute;left:9px;top:0;bottom:0;width:2px;background:var(--border)}
.ct-item{position:relative;margin-bottom:18px}
.ct-dot{position:absolute;left:-23px;width:12px;height:12px;border-radius:50%;border:2px solid var(--white);top:3px}
.ct-date{font-size:10.5px;font-family:'Space Grotesk',sans-serif;color:var(--ink-mid);margin-bottom:2px}
.ct-event{font-size:13px;font-weight:600;color:var(--ink)}
.ct-detail{font-size:12px;color:var(--ink-mid);margin-top:2px}

/* ══ TRANSFERS MODULE ══ */
.transfer-pipeline{display:grid;grid-template-columns:repeat(5,1fr);gap:0;background:var(--white);border:1px solid var(--border);border-radius:14px;overflow:hidden;margin-bottom:24px}
.tp-stage{padding:16px;text-align:center;border-right:1px solid var(--border);cursor:pointer;transition:all .2s;position:relative}
.tp-stage:last-child{border-right:none}
.tp-stage:hover{background:var(--blue-pale)}
.tp-stage.tp-active{background:var(--primary)}
.tp-stage.tp-active *{color:#fff!important}
.tp-stage.tp-done{background:var(--blue-pale)}
.tp-icon{font-size:20px;margin-bottom:4px}
.tp-label{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--ink-mid);margin-bottom:4px}
.tp-count{font-family:'Playfair Display',serif;font-size:24px;font-weight:700;color:var(--ink)}
.tp-arrow{position:absolute;right:-8px;top:50%;transform:translateY(-50%);width:14px;height:14px;background:var(--white);border:1px solid var(--border);border-radius:50%;font-size:8px;display:flex;align-items:center;justify-content:center;z-index:2;color:var(--ink-mid)}

.transfer-card{background:var(--white);border-radius:16px;border:1px solid var(--border);padding:24px;margin-bottom:16px;transition:all .3s cubic-bezier(0.22,1,0.36,1);cursor:pointer}
.transfer-card:hover{border-color:var(--primary);box-shadow:0 12px 32px rgba(10,111,194,.12);transform:translateY(-3px)}
.tc-head{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px}
.tc-player{display:flex;align-items:center;gap:12px}
.tc-av{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-weight:700;font-size:18px;color:#fff;flex-shrink:0}
.tc-name{font-size:15px;font-weight:700;color:var(--ink);margin-bottom:2px}
.tc-pos{font-size:11.5px;color:var(--ink-mid)}
.tc-type{font-size:10px;font-weight:700;padding:3px 10px;border-radius:20px;text-transform:uppercase;letter-spacing:.06em}
.tt-transfer{background:var(--blue-pale);color:var(--primary)}
.tt-loan{background:var(--orange-pale);color:var(--accent)}
.tt-free{background:#f0fdf4;color:#16a34a}
.tc-clubs{display:flex;align-items:center;gap:12px;background:var(--bg);padding:12px 14px;border-radius:10px;margin-bottom:12px}
.club-chip{display:flex;align-items:center;gap:8px;flex:1}
.club-logo{width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px;background:var(--white);border:1px solid var(--border)}
.club-name{font-size:13px;font-weight:700;color:var(--ink)}
.club-league{font-size:10.5px;color:var(--ink-mid)}
.transfer-arrow{font-size:20px;color:var(--ink-mid);flex-shrink:0}
.tc-metrics{display:grid;grid-template-columns:repeat(4,1fr);gap:0;border-top:1px solid var(--border);padding-top:12px}
.tc-metric{text-align:center;border-right:1px solid var(--border);padding:0 8px}
.tc-metric:last-child{border-right:none}
.tm-val{font-family:'Playfair Display',serif;font-size:16px;font-weight:700;color:var(--ink)}
.tm-label{font-size:9.5px;color:var(--ink-mid);text-transform:uppercase;letter-spacing:.06em;margin-top:2px}
.cit-badge{display:inline-flex;align-items:center;gap:5px;font-size:10px;font-weight:700;padding:3px 9px;border-radius:20px}
.cit-ok{background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0}
.cit-pending{background:var(--orange-pale);color:var(--accent);border:1px solid rgba(224,124,0,.3)}
.cit-required{background:#fef2f2;color:var(--danger);border:1px solid #fecaca}

/* Window countdown */
.mercato-banner{background:linear-gradient(135deg,var(--ink-2),#2d3748);border-radius:14px;padding:20px 24px;display:flex;align-items:center;gap:20px;margin-bottom:24px;position:relative;overflow:hidden}
.mercato-banner::before{content:'';position:absolute;width:200px;height:200px;border-radius:50%;background:rgba(10,111,194,.15);top:-60px;right:-40px}
.mb-icon{font-size:32px;flex-shrink:0}
.mb-text{flex:1}
.mb-title{font-family:'Playfair Display',serif;font-size:18px;font-weight:700;color:#fff;margin-bottom:2px}
.mb-sub{font-size:13px;color:rgba(255,255,255,.55)}
.mb-countdown{display:flex;gap:12px}
.mc-box{background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);border-radius:10px;padding:10px 14px;text-align:center;min-width:52px}
.mc-num{font-family:'Playfair Display',serif;font-size:24px;font-weight:700;color:#fff;line-height:1}
.mc-unit{font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:rgba(255,255,255,.4);margin-top:2px}

/* FIFA compliance checklist */
.compliance-list{display:flex;flex-direction:column;gap:8px}
.comp-item{display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:10px;border:1px solid var(--border);background:var(--white)}
.comp-check{width:22px;height:22px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:12px;flex-shrink:0}
.cc-ok{background:#f0fdf4;color:#16a34a}
.cc-warn{background:var(--orange-pale);color:var(--accent)}
.cc-fail{background:#fef2f2;color:var(--danger)}
.comp-label{flex:1;font-size:13px;font-weight:500;color:var(--ink)}
.comp-action{font-size:11px;font-weight:600;color:var(--primary);cursor:pointer;text-decoration:underline}

/* ══ IMAGE & SPONSORING ══ */
.athlete-selector{display:flex;gap:10px;margin-bottom:24px;flex-wrap:wrap}
.athlete-pill{display:flex;align-items:center;gap:9px;padding:9px 16px;border-radius:40px;border:1.5px solid var(--border);cursor:pointer;transition:all .2s;background:var(--white)}
.athlete-pill:hover,.athlete-pill.selected{border-color:var(--primary);background:var(--blue-pale)}
.athlete-pill .ap-av{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:11px;font-weight:700;color:#fff}
.athlete-pill .ap-name{font-size:13px;font-weight:600;color:var(--ink)}
.ap-score{font-family:'Space Grotesk',sans-serif;font-size:11px;color:var(--ink-mid)}

.image-bento{display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;margin-bottom:24px}
.image-bento .card{border-radius:14px}

.brand-score-ring{position:relative;width:100px;height:100px;margin:0 auto 12px}
.brand-score-ring svg{transform:rotate(-90deg)}
.brand-score-val{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center}
.brand-score-num{font-family:'Playfair Display',serif;font-size:26px;font-weight:700;color:var(--ink)}
.brand-score-lbl{font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--ink-mid)}

.social-row{display:flex;flex-direction:column;gap:10px}
.social-item{display:flex;align-items:center;gap:12px;padding:10px 12px;border-radius:10px;background:var(--bg)}
.social-icon{width:32px;height:32px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.social-name{font-size:12.5px;font-weight:600;color:var(--ink);flex:1}
.social-followers{font-family:'Playfair Display',serif;font-size:16px;font-weight:700}
.social-delta{font-size:10.5px;font-weight:600;padding:2px 7px;border-radius:10px}

.sponsor-card{background:var(--white);border-radius:12px;border:1px solid var(--border);padding:16px;display:flex;align-items:center;gap:14px;margin-bottom:10px;cursor:pointer;transition:all .2s}
.sponsor-card:hover{border-color:var(--primary);transform:translateX(3px)}
.sp-logo{width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:22px;background:var(--bg);flex-shrink:0}
.sp-info{flex:1}
.sp-name{font-size:13.5px;font-weight:700;color:var(--ink)}
.sp-cat{font-size:11px;color:var(--ink-mid);margin-top:2px}
.sp-value{font-family:'Playfair Display',serif;font-size:18px;font-weight:700;color:var(--primary)}
.sp-status{font-size:10px;font-weight:700;padding:3px 8px;border-radius:20px}

.media-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:10px}
.media-thumb{aspect-ratio:1;border-radius:10px;background:var(--bg);border:1px solid var(--border);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;cursor:pointer;transition:all .2s;font-size:28px;position:relative;overflow:hidden}
.media-thumb:hover{border-color:var(--primary);transform:scale(1.03)}
.media-thumb .mt-label{font-size:10px;font-weight:600;color:var(--ink-mid)}
.media-thumb .mt-new{position:absolute;top:6px;right:6px;width:7px;height:7px;background:var(--accent);border-radius:50%}

/* ══ MEDICAL MODULE ══ */
.medical-hero{background:linear-gradient(135deg,var(--ink-2) 0%,#242a38 100%);border-radius:20px;padding:32px 36px;display:flex;align-items:center;gap:32px;margin-bottom:24px;position:relative;overflow:hidden;box-shadow:0 12px 32px rgba(30,35,48,0.15)}
.medical-hero::after{content:'🏥';position:absolute;right:24px;bottom:-10px;font-size:80px;opacity:.07}
.mh-av{width:64px;height:64px;border-radius:16px;display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:26px;font-weight:700;color:#fff;flex-shrink:0}
.mh-name{font-family:'Playfair Display',serif;font-size:22px;font-weight:700;color:#fff}
.mh-sub{font-size:13px;color:rgba(255,255,255,.5);margin-top:3px}
.mh-stats{display:flex;gap:24px;margin-left:auto}
.mhs-item{text-align:center}
.mhs-val{font-family:'Playfair Display',serif;font-size:24px;font-weight:700;color:#fff}
.mhs-lbl{font-size:9.5px;color:rgba(255,255,255,.45);text-transform:uppercase;letter-spacing:.07em;margin-top:2px}

.body-map{display:grid;grid-template-columns:1fr 1.4fr 1fr;gap:16px;margin-bottom:24px}
.body-diagram{background:var(--white);border-radius:14px;border:1px solid var(--border);padding:20px;display:flex;align-items:center;justify-content:center;position:relative;min-height:280px}
.body-svg-wrap{position:relative;width:100px}
.injury-dot{position:absolute;width:12px;height:12px;border-radius:50%;border:2px solid #fff;cursor:pointer;transition:all .2s}
.injury-dot:hover{transform:scale(1.4)}
.injury-dot.healed{background:#22c55e}
.injury-dot.active{background:#ef4444;animation:pulse 1.5s infinite}
.injury-dot.monitoring{background:var(--accent)}
@keyframes pulse{0%,100%{box-shadow:0 0 0 0 rgba(239,68,68,.4)}50%{box-shadow:0 0 0 6px rgba(239,68,68,0)}}

.injury-card{background:var(--white);border-radius:12px;border:1px solid var(--border);padding:14px;margin-bottom:10px;display:flex;gap:12px;cursor:pointer;transition:all .2s}
.injury-card:hover{border-color:rgba(239,68,68,.3);background:#fef9f9}
.inj-severity{width:4px;border-radius:4px;flex-shrink:0}
.sev-high{background:var(--danger)}.sev-med{background:var(--accent)}.sev-low{background:#22c55e}
.inj-body{flex:1}
.inj-zone{font-size:13px;font-weight:700;color:var(--ink)}
.inj-type{font-size:11.5px;color:var(--ink-mid);margin-top:2px}
.inj-dates{display:flex;gap:12px;margin-top:8px}
.inj-date-item{font-size:11px;color:var(--ink-mid)}
.inj-date-item strong{color:var(--ink);font-weight:600}
.inj-status{font-size:10px;font-weight:700;padding:3px 8px;border-radius:20px}
.is-healed{background:#f0fdf4;color:#16a34a}
.is-active{background:#fef2f2;color:var(--danger)}
.is-monitoring{background:var(--orange-pale);color:var(--accent)}

.test-row{display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid var(--border)}
.test-row:last-child{border-bottom:none}
.test-icon{width:36px;height:36px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;background:var(--bg)}
.test-name{font-size:13px;font-weight:600;color:var(--ink);flex:1}
.test-val{font-family:'Playfair Display',serif;font-size:17px;font-weight:700}
.test-ref{font-size:10.5px;color:var(--ink-mid);text-align:right}
.test-bar-wrap{width:80px;height:6px;background:var(--bg);border-radius:6px;overflow:hidden;margin-top:3px;margin-left:auto}
.test-bar{height:100%;border-radius:6px}

/* ══ MESSAGING MODULE ══ */
.msg-layout{display:grid;grid-template-columns:300px 1fr;gap:0;background:var(--white);border:1px solid var(--border);border-radius:16px;overflow:hidden;height:calc(100vh - 160px)}
.msg-sidebar{border-right:1px solid var(--border);display:flex;flex-direction:column}
.msg-search{padding:14px;border-bottom:1px solid var(--border)}
.msg-list{flex:1;overflow-y:auto}
.msg-thread{display:flex;align-items:center;gap:11px;padding:13px 16px;cursor:pointer;transition:all .15s;border-bottom:1px solid var(--border);position:relative}
.msg-thread:hover{background:var(--bg)}
.msg-thread.active{background:var(--blue-pale)}
.msg-thread.unread::after{content:'';position:absolute;right:14px;top:50%;transform:translateY(-50%);width:8px;height:8px;border-radius:50%;background:var(--primary)}
.mt-av{width:38px;height:38px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-weight:700;font-size:14px;color:#fff;flex-shrink:0;position:relative}
.mt-av.online::after{content:'';position:absolute;bottom:1px;right:1px;width:9px;height:9px;background:#22c55e;border-radius:50%;border:2px solid var(--white)}
.mt-info{flex:1;min-width:0}
.mt-name{font-size:13px;font-weight:700;color:var(--ink);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.mt-preview{font-size:11.5px;color:var(--ink-mid);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-top:2px}
.mt-time{font-size:10px;color:var(--ink-mid);font-family:'Space Grotesk',sans-serif;flex-shrink:0;align-self:flex-start;padding-top:2px}

.msg-main{display:flex;flex-direction:column}
.msg-header{padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:12px}
.msg-header-av{width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-weight:700;font-size:16px;color:#fff;flex-shrink:0}
.msg-header-name{font-size:15px;font-weight:700;color:var(--ink)}
.msg-header-status{font-size:11.5px;color:#22c55e;font-weight:500}
.msg-body{flex:1;overflow-y:auto;padding:20px;display:flex;flex-direction:column;gap:14px;background:#fafafa}
.msg-bubble-wrap{display:flex;gap:10px}
.msg-bubble-wrap.me{flex-direction:row-reverse}
.bubble-av{width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#fff;flex-shrink:0;align-self:flex-end;font-family:'Playfair Display',serif}
.bubble{max-width:68%;padding:11px 15px;border-radius:14px;font-size:13px;line-height:1.5}
.bubble.them{background:var(--white);border:1px solid var(--border);color:var(--ink);border-radius:4px 14px 14px 14px}
.bubble.me{background:var(--primary);color:#fff;border-radius:14px 4px 14px 14px}
.bubble-time{font-size:10px;opacity:.6;margin-top:4px;display:block}
.bubble-tag{font-size:10px;font-weight:700;padding:2px 7px;border-radius:10px;margin-bottom:5px;display:inline-block}
.btag-urgent{background:rgba(239,68,68,.15);color:var(--danger)}
.btag-contrat{background:var(--blue-pale);color:var(--primary)}
.btag-transfert{background:var(--orange-pale);color:var(--accent)}
.msg-input-area{padding:14px 16px;border-top:1px solid var(--border);display:flex;gap:10px;align-items:flex-end;background:var(--white)}
.msg-input{flex:1;border:1.5px solid var(--border);border-radius:12px;padding:11px 14px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13.5px;resize:none;outline:none;max-height:120px;transition:border-color .2s}
.msg-input:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(10,111,194,.08)}
.send-btn{width:40px;height:40px;border-radius:50%;background:var(--primary);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#fff;font-size:16px;transition:all .2s;flex-shrink:0}
.send-btn:hover{background:var(--primary-dark);transform:scale(1.08)}

/* ══ REPORTING MODULE ══ */
.report-header-card{background:linear-gradient(135deg,var(--ink) 0%,var(--ink-2) 100%);border-radius:20px;padding:36px 40px;display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;position:relative;overflow:hidden;box-shadow:0 16px 40px rgba(15,17,23,0.15)}
.report-header-card::before{content:'';position:absolute;width:300px;height:300px;border-radius:50%;background:rgba(10,111,194,.12);top:-100px;right:-60px}
.report-header-card::after{content:'';position:absolute;width:150px;height:150px;border-radius:50%;background:rgba(224,124,0,.1);bottom:-40px;left:200px}
.rhc-text{position:relative;z-index:1}
.rhc-title{font-family:'Playfair Display',serif;font-size:28px;font-weight:700;color:#fff;margin-bottom:4px}
.rhc-title em{font-style:italic;color:var(--accent)}
.rhc-sub{font-size:13px;color:rgba(255,255,255,.5)}
.rhc-actions{position:relative;z-index:1;display:flex;gap:10px}
.btn-white{background:#fff;color:var(--ink);border:none;padding:10px 18px;border-radius:10px;font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:12px;letter-spacing:.06em;cursor:pointer;transition:all .2s;display:flex;align-items:center;gap:6px}
.btn-white:hover{background:var(--blue-pale);color:var(--primary)}
.btn-ghost{background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.2);padding:10px 18px;border-radius:10px;font-family:'Plus Jakarta Sans',sans-serif;font-weight:600;font-size:12px;cursor:pointer;transition:all .2s;display:flex;align-items:center;gap:6px}
.btn-ghost:hover{background:rgba(255,255,255,.2)}

.valuation-card{background:var(--white);border-radius:14px;border:1px solid var(--border);padding:22px;position:relative;overflow:hidden}
.val-number{font-family:'Playfair Display',serif;font-size:48px;font-weight:700;line-height:1;letter-spacing:-.02em;background:linear-gradient(135deg,var(--primary),#38bdf8);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.val-evolution{display:flex;align-items:center;gap:8px;margin-top:8px}
.val-delta{font-size:13px;font-weight:700;color:#16a34a;background:#f0fdf4;padding:3px 10px;border-radius:20px}
.val-chart{height:60px;display:flex;align-items:flex-end;gap:4px;margin-top:14px}
.vc-bar{flex:1;border-radius:4px 4px 0 0;background:var(--blue-pale);transition:all .3s;cursor:pointer;min-height:4px}
.vc-bar:hover{background:var(--primary)}
.vc-bar.peak{background:var(--primary)}

.kpi-radar{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.radar-item{background:var(--bg);border-radius:10px;padding:12px}
.ri-label{font-size:11px;font-weight:600;color:var(--ink-mid);text-transform:uppercase;letter-spacing:.07em;margin-bottom:6px;display:flex;justify-content:space-between}
.ri-bar{height:8px;background:var(--border);border-radius:8px;overflow:hidden}
.ri-fill{height:100%;border-radius:8px;transition:width 1s ease}

.pitch-deck{background:var(--white);border-radius:14px;border:1px solid var(--border);padding:22px}
.pd-preview{background:var(--ink-2);border-radius:12px;aspect-ratio:16/9;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;cursor:pointer;transition:all .2s;position:relative;overflow:hidden;margin-bottom:14px}
.pd-preview::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(10,111,194,.3),transparent)}
.pd-preview:hover{transform:scale(1.01)}
.pd-preview-title{font-family:'Playfair Display',serif;font-size:20px;font-weight:700;color:#fff;position:relative;z-index:1}
.pd-preview-sub{font-size:12px;color:rgba(255,255,255,.5);position:relative;z-index:1}

/* ══ MICRO-ANIMATIONS & PAGE TRANSITIONS ══ */
@keyframes fadeUp{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}}
@keyframes fadeIn{from{opacity:0}to{opacity:1}}
@keyframes slideUp{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:translateY(0)}}
@keyframes slideRight{from{opacity:0;transform:translateX(20px)}to{opacity:1;transform:translateX(0)}}
@keyframes slideLeft{from{opacity:0;transform:translateX(-20px)}to{opacity:1;transform:translateX(0)}}
@keyframes scaleIn{from{opacity:0;transform:scale(.92)}to{opacity:1;transform:scale(1)}}
@keyframes shimmer{0%{background-position:-200% 0}100%{background-position:200% 0}}
@keyframes drawLine{from{stroke-dashoffset:1000}to{stroke-dashoffset:0}}
@keyframes bounceIn{0%{transform:scale(0.3);opacity:0}50%{transform:scale(1.08)}70%{transform:scale(.97)}100%{transform:scale(1);opacity:1}}
@keyframes checkDraw{0%{stroke-dashoffset:50}100%{stroke-dashoffset:0}}
@keyframes ripple{0%{transform:scale(0);opacity:.5}100%{transform:scale(3);opacity:0}}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-6px)}}
@keyframes glow{0%,100%{box-shadow:0 0 0 0 rgba(10,111,194,0)}50%{box-shadow:0 0 16px 4px rgba(10,111,194,.18)}}

/* View transition */
.view{animation:none}
.view.active{animation:viewEnter .35s cubic-bezier(0.22,1,0.36,1) both}
@keyframes viewEnter{from{opacity:0;transform:translateY(12px) scale(.995)}to{opacity:1;transform:none}}

/* Card stagger children */
.card-stagger > *{opacity:0;animation:fadeUp .4s cubic-bezier(0.22,1,0.36,1) both}
.card-stagger > *:nth-child(1){animation-delay:.05s}
.card-stagger > *:nth-child(2){animation-delay:.1s}
.card-stagger > *:nth-child(3){animation-delay:.15s}
.card-stagger > *:nth-child(4){animation-delay:.2s}
.card-stagger > *:nth-child(5){animation-delay:.25s}

/* Skeleton shimmer */
.skeleton{background:linear-gradient(90deg,var(--bg) 0%,#e8edf5 50%,var(--bg) 100%);background-size:200% 100%;animation:shimmer 1.4s infinite;border-radius:8px}

/* Btn ripple */
.btn-primary{position:relative;overflow:hidden}
.btn-primary::after{content:'';position:absolute;border-radius:50%;background:rgba(255,255,255,.35);width:100%;padding-top:100%;left:50%;top:50%;transform:translate(-50%,-50%) scale(0);opacity:0;transition:none}
.btn-primary:active::after{animation:ripple .5s ease-out}

/* Nav item hover micro */
.nav-item{transition:background .15s, transform .1s, padding-left .15s}
.nav-item:hover{padding-left:22px !important}

/* Card hover lift */
.card{transition:box-shadow .22s, transform .22s}
.card:hover{box-shadow:0 8px 32px rgba(15,17,23,.08);transform:translateY(-1px)}

/* ══ SIGNATURE MODULE ══ */
.sig-hero{background:linear-gradient(135deg,var(--ink) 0%,#1a2744 100%);border-radius:20px;padding:36px 40px;display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;position:relative;overflow:hidden;box-shadow:0 16px 40px rgba(15,17,23,0.15)}
.sig-hero::before{content:'✍️';position:absolute;right:32px;bottom:-10px;font-size:90px;opacity:.06;line-height:1}
.sig-hero-text{}
.sig-hero-title{font-family:'Playfair Display',serif;font-size:26px;font-weight:700;color:#fff;margin-bottom:4px}
.sig-hero-title em{font-style:italic;color:var(--accent)}
.sig-hero-sub{font-size:13px;color:rgba(255,255,255,.45)}
.sig-hero-kpis{display:flex;gap:28px}
.shk{text-align:center}
.shk-val{font-family:'Playfair Display',serif;font-size:28px;font-weight:700;color:#fff;line-height:1}
.shk-lbl{font-size:9.5px;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.08em;margin-top:3px}

.sig-pipeline{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:24px}
.sig-step{background:var(--white);border:1px solid var(--border);border-radius:13px;padding:16px;text-align:center;position:relative;cursor:pointer;transition:all .22s}
.sig-step:hover{border-color:var(--primary);transform:translateY(-2px)}
.sig-step.active-step{border-color:var(--primary);background:var(--blue-pale)}
.sig-step-icon{font-size:26px;margin-bottom:8px;display:block}
.sig-step-label{font-size:12px;font-weight:700;color:var(--ink);margin-bottom:4px}
.sig-step-count{font-family:'Playfair Display',serif;font-size:22px;font-weight:700}
.sig-step-arrow{position:absolute;right:-8px;top:50%;transform:translateY(-50%);width:16px;height:16px;background:var(--bg);border:1px solid var(--border);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:8px;z-index:1}
.sig-step:last-child .sig-step-arrow{display:none}

.sig-doc-card{background:var(--white);border:1px solid var(--border);border-radius:14px;padding:18px 20px;margin-bottom:12px;display:grid;grid-template-columns:auto 1fr auto auto;align-items:center;gap:16px;transition:all .22s;cursor:pointer}
.sig-doc-card:hover{border-color:var(--primary);box-shadow:0 4px 20px rgba(10,111,194,.08);transform:translateX(2px)}
.sdc-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0}
.sdc-title{font-size:14px;font-weight:700;color:var(--ink);margin-bottom:3px}
.sdc-meta{font-size:11.5px;color:var(--ink-mid)}
.sdc-signers{display:flex;gap:-4px;margin-top:8px}
.sdc-signer{display:flex;align-items:center;gap:6px;margin-right:12px}
.sdc-signer-av{width:22px;height:22px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:9px;font-weight:700;color:#fff;font-family:'Playfair Display',serif}
.sdc-signer-name{font-size:11px;color:var(--ink-mid)}
.sdc-signer-check{font-size:12px}
.sig-status-badge{font-size:10.5px;font-weight:700;padding:5px 12px;border-radius:20px;white-space:nowrap;display:flex;align-items:center;gap:5px}
.ssb-pending{background:var(--orange-pale);color:var(--accent);border:1px solid rgba(224,124,0,.25)}
.ssb-partial{background:var(--blue-pale);color:var(--primary);border:1px solid rgba(10,111,194,.2)}
.ssb-complete{background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0}
.ssb-draft{background:var(--bg);color:var(--ink-mid);border:1px solid var(--border)}

/* Signature pad modal */
.sig-pad-container{background:var(--bg);border:2px dashed var(--border);border-radius:14px;margin:16px 0;position:relative;overflow:hidden;cursor:crosshair}
.sig-pad-canvas{display:block;width:100%;touch-action:none}
.sig-pad-hint{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);font-size:13px;color:var(--ink-mid);font-style:italic;pointer-events:none;transition:opacity .2s}
.sig-success-overlay{position:absolute;inset:0;background:rgba(240,253,244,.95);display:flex;flex-direction:column;align-items:center;justify-content:center;border-radius:14px;animation:scaleIn .4s cubic-bezier(0.22,1,0.36,1)}
.sig-success-check{width:60px;height:60px;border-radius:50%;background:#22c55e;display:flex;align-items:center;justify-content:center;margin-bottom:12px;animation:bounceIn .5s cubic-bezier(0.22,1,0.36,1) .1s both}
.sig-check-svg{width:30px;height:30px}
.sig-success-text{font-family:'Playfair Display',serif;font-size:18px;font-weight:700;color:#16a34a}
.sig-success-sub{font-size:12px;color:#4ade80;margin-top:4px}

/* Progress tracker */
.sig-progress-steps{display:flex;align-items:center;margin:20px 0 16px}
.sps-item{display:flex;flex-direction:column;align-items:center;flex:1;position:relative}
.sps-item:not(:last-child)::after{content:'';position:absolute;top:14px;left:50%;width:100%;height:2px;z-index:0}
.sps-item:not(:last-child).done::after{background:var(--primary)}
.sps-item:not(:last-child)::after{background:var(--border)}
.sps-dot{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;border:2px solid var(--border);background:var(--white);z-index:1;transition:all .3s;font-family:'Space Grotesk',sans-serif}
.sps-dot.done{background:var(--primary);border-color:var(--primary);color:#fff}
.sps-dot.current{border-color:var(--primary);color:var(--primary);box-shadow:0 0 0 4px rgba(10,111,194,.15);animation:glow 2s infinite}
.sps-label{font-size:10px;font-weight:600;color:var(--ink-mid);margin-top:6px;text-align:center;max-width:70px}

/* ══ SCROLL ══ */
::-webkit-scrollbar{width:5px;height:5px}
::-webkit-scrollbar-thumb{background:var(--border-2);border-radius:10px}

/* ══ RESPONSIVE ══ */
@media(max-width:900px){
  :root{--sidebar-w:0px}
  .sidebar{transform:translateX(-260px);width:260px}
  .sidebar.open{transform:translateX(0)}
  .main{margin-left:0}
  .content-pad{padding:16px}
  .form-row,.form-row.three{grid-template-columns:1fr}
  .bento>*{grid-column:span 12!important}
  .kanban-board{padding:0 0 16px}
}
</style>
</head>
<body>
<x-dashboard.sidebar />

<div class="main">
  <x-dashboard.topbar />
  @yield('content')
</div>

<x-dashboard.toast />
<script>
// ════════════════════════════════════════
// DATA
// ════════════════════════════════════════
const USERS = [
  {id:1,name:"Marc Leroy",email:"marc@ssm.fr",role:"agent",level:"Senior Agent",status:"active",lastSeen:"Aujourd'hui",avatar:"ML",color:"#0a6fc2"},
  {id:2,name:"Karim Mendez",email:"karim@ssm.fr",role:"athlete",level:"Pro — L1",status:"active",lastSeen:"Il y a 2h",avatar:"KM",color:"#22c55e"},
  {id:3,name:"Sofia Martins",email:"sofia@ssm.fr",role:"agent",level:"Junior Agent",status:"active",lastSeen:"Hier",avatar:"SM",color:"#8b5cf6"},
  {id:4,name:"Lyon FC",email:"contact@lyonfc.fr",role:"club",level:"Partenaire Premium",status:"active",lastSeen:"03/03",avatar:"LF",color:"#e07c00"},
  {id:5,name:"Nike France",email:"sports@nike.fr",role:"partner",level:"Sponsor Gold",status:"active",lastSeen:"01/03",avatar:"NF",color:"#1e2330"},
  {id:6,name:"Thomas Girard",email:"tgirard@mail.fr",role:"prospect",level:"Prospect Chaud",status:"pending",lastSeen:"Jamais",avatar:"TG",color:"#64748b"},
  {id:7,name:"Admin SSM",email:"admin@ssm.fr",role:"admin",level:"Super Admin",status:"active",lastSeen:"Aujourd'hui",avatar:"A",color:"#ef4444"},
  {id:8,name:"OM Club",email:"contact@om.fr",role:"club",level:"Prospect Club",status:"pending",lastSeen:"Jamais",avatar:"OM",color:"#38bdf8"},
  {id:9,name:"SportX Agency",email:"info@sportx.fr",role:"partner",level:"Partenaire Standard",status:"inactive",lastSeen:"Il y a 1 mois",avatar:"SX",color:"#a78bfa"},
];

const ROLE_LABELS = {admin:"Admin",agent:"Agent",athlete:"Athlète",club:"Club",partner:"Partenaire",prospect:"Prospect"};
const ROLE_COLORS = {admin:"rp-admin",agent:"rp-agent",athlete:"rp-athlete",club:"rp-club",partner:"rp-partner",prospect:"rp-prospect"};
const ROLE_ICONS = {admin:"🛡️",agent:"⚡",athlete:"🏅",club:"🏟️",partner:"🤝",prospect:"🔍"};

const INVOICES = [
  {id:"SSM-2026-001",type:"invoice",client:"Lyon FC",desc:"Commission transfert · Karim Mendez",amount:85000,status:"paid",date:"01/02/26",due:"28/02/26"},
  {id:"SSM-2026-002",type:"invoice",client:"Nike France",desc:"Partenariat sponsoring · Saison 2026",amount:120000,status:"pending",date:"15/02/26",due:"15/03/26"},
  {id:"SSM-2026-003",type:"quote",client:"OM Club",desc:"Commission représentation · Dossier recrutement",amount:45000,status:"quote",date:"01/03/26",due:"01/04/26"},
  {id:"SSM-2026-004",type:"invoice",client:"PSG Academy",desc:"Formation & coaching · T1 2026",amount:28000,status:"overdue",date:"05/01/26",due:"05/02/26"},
  {id:"SSM-2026-005",type:"quote",client:"SportX Agency",desc:"Conseil stratégique · Q2 2026",amount:18500,status:"quote",date:"20/02/26",due:"20/03/26"},
  {id:"SSM-2026-006",type:"invoice",client:"Lyon FC",desc:"Suivi dossier médical · Mendez",amount:4500,status:"draft",date:"07/03/26",due:"07/04/26"},
];

const PHP_TASKS = {!! isset($tasks) ? $tasks->toJson() : '[]' !!};

const KANBAN_COLS = [
  {id:"backlog",title:"Backlog",color:"#94a3b8",cards: PHP_TASKS.filter(t=>t.column_id==='backlog')},
  {id:"todo",title:"À faire",color:"#f59e0b",cards: PHP_TASKS.filter(t=>t.column_id==='todo')},
  {id:"inprogress",title:"En cours",color:"#0a6fc2",cards: PHP_TASKS.filter(t=>t.column_id==='inprogress')},
  {id:"review",title:"En révision",color:"#8b5cf6",cards: PHP_TASKS.filter(t=>t.column_id==='review')},
  {id:"done",title:"Terminé",color:"#22c55e",cards: PHP_TASKS.filter(t=>t.column_id==='done')},
];

const PIPELINE_STAGES = ["Prospect","Contacté","Intérêt","Négociation","Conclu"];

const PIPELINE_DEALS = [
  {name:"Thomas Girard",stage:"Négociation",value:"€ 280K",prob:"65%",owner:"ML"},
  {name:"FC Angers",stage:"Intérêt",value:"€ 45K",prob:"40%",owner:"SM"},
  {name:"SportX Agency",stage:"Contacté",value:"€ 120K",prob:"20%",owner:"ML"},
  {name:"Thomas Blanc",stage:"Prospect",value:"€ 60K",prob:"10%",owner:"SM"},
];

// Line items state
let lineItems = [
  {desc:"Commission transfert agent (3%)",qty:1,price:85000,tva:20},
  {desc:"Frais de gestion dossier",qty:1,price:2500,tva:20},
];

// ════════════════════════════════════════
// NAVIGATION
// ════════════════════════════════════════
const TITLES = {
  dashboard:'Tableau de <em>bord</em>', kanban:'Kanban & <em>Projets</em>',
  users:'Utilisateurs & <em>Rôles</em>', pipeline:'Pipeline <em>CRM</em>',
  billing:'Facturation & <em>Devis</em>', contracts:'Gestion des <em>Contrats</em>',
  transfers:'Transferts <em>FIFA</em>', image:'Image & <em>Sponsoring</em>',
  medical:'Suivi <em>Médical</em>', messages:'Messagerie <em>Sécurisée</em>',
  reporting:'Reporting & <em>Valorisation</em>', signature:'Signatures <em>Électroniques</em>',
  timesheet:'Temps & <em>Présence</em>',
};
function showView(id, el) {
  const prev = document.querySelector('.view.active');
  if (prev) { prev.style.animation = 'none'; prev.classList.remove('active'); }
  const next = document.getElementById('view-' + id);
  next.style.animation = '';
  next.classList.add('active');
  document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
  if (el) el.classList.add('active');
  document.getElementById('topbarTitle').innerHTML = TITLES[id] || id;
  const renders = {kanban:renderKanban,users:renderUsers,billing:renderInvoices,pipeline:renderPipeline,dashboard:renderDashboard,contracts:renderContracts,transfers:renderTransfers,image:renderImage,medical:renderMedical,messages:renderMessages,reporting:renderReporting,signature:renderSignature,timesheet:renderTimesheet};
  if (renders[id]) renders[id]();
}

// ════════════════════════════════════════
// TIMESHEET
// ════════════════════════════════════════
const TIMESHEET_DATA = [
    {date: "Aujourd'hui", start: "08:30", end: "12:15", duration: "3h 45m", task: "Analyse prospects L2", user: "ML", status: "terminé", color: "#16a34a"},
    {date: "Aujourd'hui", start: "13:30", end: "15:00", duration: "1h 30m", task: "Négociation contrat Sponsor", user: "SM", status: "terminé", color: "#16a34a"},
    {date: "Hier", start: "09:00", end: "17:00", duration: "7h 00m", task: "Déplacement CDF (Paris)", user: "ML", status: "validé", color: "#0a6fc2"},
];

let timerInterval;
let timerSeconds = 0;
let isTracking = false;

function renderTimesheet() {
    const listHtml = TIMESHEET_DATA.map(t => `
    <div style="display:flex;align-items:center;justify-content:space-between;padding:14px;background:var(--white);border:1px solid var(--border);border-radius:12px;margin-bottom:10px;">
        <div style="display:flex;align-items:center;gap:16px;flex:1">
            <div style="width:36px;height:36px;border-radius:50%;background:var(--blue-pale);color:var(--primary);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px">${t.user}</div>
            <div>
                <div style="font-weight:600;font-size:14px;color:var(--ink)">${t.task}</div>
                <div style="font-size:12px;color:var(--ink-mid);margin-top:2px;">📅 ${t.date} · 🕛 ${t.start} — ${t.end}</div>
            </div>
        </div>
        <div style="font-family:'Space Grotesk',sans-serif;font-weight:700;font-size:16px;color:var(--ink);width:100px;text-align:right;">${t.duration}</div>
        <div style="width:80px;text-align:right;"><span style="font-size:10px;font-weight:700;text-transform:uppercase;padding:4px 8px;border-radius:20px;background:${t.color}20;color:${t.color};">${t.status}</span></div>
    </div>`).join('');
    
    document.getElementById('timesheetList').innerHTML = listHtml;
}

function toggleTimer() {
    const btn = document.getElementById('timerBtn');
    const display = document.getElementById('timerDisplay');
    const status = document.getElementById('timerStatus');
    const pulse = document.getElementById('timerPulse');
    
    // Topbar elements
    const topBtn = document.getElementById('topTimerBtn');
    const topIcon = document.getElementById('topTimerIcon');
    const topDisplay = document.getElementById('topTimerDisplay');

    if (!isTracking) {
        // Start
        isTracking = true;
        
        if (btn) {
            btn.innerHTML = "⏹ Arrêter la session";
            btn.className = "btn btn-danger";
        }
        if (status) status.innerHTML = "En cours d'enregistrement...";
        if (pulse) pulse.classList.add('active');
        
        if (topBtn) {
            topBtn.style.color = 'var(--danger)';
            topIcon.innerHTML = "⏹";
        }
        
        timerInterval = setInterval(() => {
            timerSeconds++;
            const h = Math.floor(timerSeconds / 3600).toString().padStart(2, '0');
            const m = Math.floor((timerSeconds % 3600) / 60).toString().padStart(2, '0');
            const s = (timerSeconds % 60).toString().padStart(2, '0');
            if (display) display.innerHTML = `${h}:${m}<span style="opacity:0.5;font-size:24px;">:${s}</span>`;
            if (topDisplay) topDisplay.innerHTML = `${h}:${m}`;
        }, 1000);
        
        toast('⏱ Session de travail démarrée', 'info');
    } else {
        // Stop
        isTracking = false;
        clearInterval(timerInterval);
        if (btn) {
            btn.innerHTML = "▶ Commencer une tâche";
            btn.className = "btn btn-primary";
        }
        if (status) status.innerHTML = "En pause — Prêt";
        if (pulse) pulse.classList.remove('active');
        
        if (topBtn) {
            topBtn.style.color = 'var(--primary)';
            topIcon.innerHTML = "▶";
            topDisplay.innerHTML = "00:00";
        }
        
        const h = Math.floor(timerSeconds / 3600);
        const m = Math.floor((timerSeconds % 3600) / 60);
        
        if(timerSeconds > 10) {
            const taskName = document.getElementById('timerTask') ? document.getElementById('timerTask').value : "Tâche rapide (Topbar)";
            TIMESHEET_DATA.unshift({
                date: "A l'instant", start: "Maintenant", end: "Maintenant", 
                duration: `${h}h ${m}m`, task: taskName || "Tâche générique", 
                user: "A", status: "terminé", color: "#16a34a"
            });
            renderTimesheet();
            toast('✅ Session enregistrée avec succès', 'success');
            
            // Notification Facturation simulation
            setTimeout(() => {
                if(confirm("Voulez-vous marquer cette session ('" + (taskName || 'Tâche générique') + "') comme à facturer ?")) {
                    toast('💶 Temps ajouté à la file de facturation !', 'info');
                }
            }, 800);
        }
        
        timerSeconds = 0;
        if (display) display.innerHTML = `00:00<span style="opacity:0.5;font-size:24px;">:00</span>`;
        if (document.getElementById('timerTask')) document.getElementById('timerTask').value = '';
    }
}

// ════════════════════════════════════════
// DASHBOARD
// ════════════════════════════════════════
function renderDashboard() {
  // User breakdown
  const counts = {};
  USERS.forEach(u => counts[u.role] = (counts[u.role]||0)+1);
  const total = USERS.length;
  document.getElementById('userBreakdown').innerHTML = Object.entries(counts).map(([role, count]) => {
    const pct = Math.round(count/total*100);
    return `<div style="margin-bottom:14px">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px">
        <span style="font-size:13px;font-weight:600;display:flex;align-items:center;gap:6px">${ROLE_ICONS[role]} ${ROLE_LABELS[role]}</span>
        <span style="font-family:'Space Grotesk',sans-serif;font-size:12px;font-weight:600;color:var(--primary)">${count} — ${pct}%</span>
      </div>
      <div style="height:6px;background:var(--bg);border-radius:6px;overflow:hidden">
        <div style="height:100%;width:${pct}%;background:linear-gradient(90deg,var(--primary),#38bdf8);border-radius:6px;transition:width 1s ease"></div>
      </div>
    </div>`;
  }).join('');

  // Activity
  const activities = [
    {icon:"💶",text:"Facture SSM-2026-002 envoyée à Nike France",time:"Il y a 1h",color:"#f0fdf4"},
    {icon:"👤",text:"Prospect Thomas Girard ajouté au pipeline",time:"Il y a 3h",color:"var(--blue-pale)"},
    {icon:"📋",text:"Tâche Kanban mise à jour: Négociation Lyon FC",time:"Hier 16h22",color:"var(--orange-pale)"},
    {icon:"✅",text:"Devis SSM-2026-003 accepté par OM Club",time:"Hier 14h05",color:"#f0fdf4"},
    {icon:"📝",text:"Contrat avenant n°2 en attente de signature",time:"03/03",color:"#fef2f2"},
  ];
  document.getElementById('activityFeed').innerHTML = activities.map(a => `
    <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border)">
      <div style="width:32px;height:32px;border-radius:9px;background:${a.color};display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0">${a.icon}</div>
      <div style="flex:1;font-size:13px;color:var(--ink)">${a.text}</div>
      <div style="font-size:11px;color:var(--ink-mid);white-space:nowrap;font-family:'Space Grotesk',sans-serif">${a.time}</div>
    </div>`).join('');
    
  // Graphe Dynamique
  const ctx = document.getElementById('revenueChart');
  if (ctx && !window.revChartInit) {
    window.revChartInit = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'],
            datasets: [{
                label: 'CA Facturé (€)',
                data: [120000, 190000, 150000, 220000, 180000, 310000, 290000, 350000, 320000, 480000, 420000, 500000],
                borderColor: '#0a6fc2',
                backgroundColor: 'rgba(10, 111, 194, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#0a6fc2',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { borderDash: [5, 5], color: '#e6e9ef' },
                    ticks: { callback: function(value) { return value / 1000 + 'k'; }, color: '#4a5568', font: {family: "'Space Grotesk', sans-serif"} }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#4a5568', font: {family: "'Plus Jakarta Sans', sans-serif"} }
                }
            }
        }
    });
  }
}

// ════════════════════════════════════════
// KANBAN
// ════════════════════════════════════════
function renderKanban() {
  const board = document.getElementById('kanbanBoard');
  board.innerHTML = KANBAN_COLS.map(col => `
    <div class="kol" data-col="${col.id}">
      <div class="kol-head">
        <div class="kol-dot" style="background:${col.color}"></div>
        <div class="kol-title">${col.title}</div>
        <div class="kol-count">${col.cards.length}</div>
      </div>
      <div class="kol-body" ondragover="dragOver(event)" ondrop="drop(event,'${col.id}')" data-col="${col.id}">
        ${col.cards.map(c => renderKCard(c)).join('')}
      </div>
      <button class="add-card-btn" onclick="addKanbanCard('${col.id}')">+ Ajouter une tâche</button>
    </div>`).join('');
}

function renderKCard(c) {
  const priorityColors = {urgent:"#fef2f2",high:"var(--orange-pale)",medium:"var(--blue-pale)",low:"#f0fdf4",done:"#f0fdf4"};
  const priorityText = {urgent:"🔴 Urgent",high:"🟠 Haute",medium:"🔵 Normale",low:"🟢 Basse",done:"✅ Fait"};
  return `<div class="kcard" draggable="true" data-id="${c.id}" ondragstart="dragStart(event,'${c.id}')" ondragend="dragEnd(event)">
    <div style="display:flex; justify-content:space-between; align-items:flex-start;">
      <div class="kcard-tag" style="background:${c.tag_color || c.tagColor};color:${c.tag_text || c.tagText}">${c.tag}</div>
      <div style="display:flex; gap:4px;">
        <button style="border:none;background:transparent;cursor:pointer;font-size:12px;opacity:0.6;" onclick="event.stopPropagation();editKanbanCard('${c.id}')" title="Éditer">✏️</button>
        <button style="border:none;background:transparent;cursor:pointer;font-size:12px;opacity:0.6;color:var(--danger);" onclick="event.stopPropagation();deleteKanbanCard('${c.id}')" title="Supprimer">✕</button>
      </div>
    </div>
    <div class="kcard-title">${c.title}</div>
    <div class="kcard-meta">
      <span class="chip" style="background:${priorityColors[c.priority]}">${priorityText[c.priority]}</span>
    </div>
    <div class="kcard-footer">
      <div class="kcard-avatars">${c.assignees.map(a=>`<div class="kcard-av">${a[0]}</div>`).join('')}</div>
      <span class="kcard-due ${isDue(c.due)?'overdue':''}">📅 ${c.due}</span>
    </div>
  </div>`;
}

function isDue(due) {
  return false;
}

let dragging = null;
function dragStart(e, id) {
  dragging = id;
  e.target.classList.add('dragging');
}
function dragEnd(e) { e.target.classList.remove('dragging'); }
function dragOver(e) { e.preventDefault(); }
function drop(e, colId) {
  e.preventDefault();
  if (!dragging) return;
  
  let card, fromCol;
  KANBAN_COLS.forEach(col => {
    const idx = col.cards.findIndex(c => c.id == dragging);
    if (idx > -1) { card = col.cards.splice(idx,1)[0]; fromCol = col.id; }
  });
  if (card) {
    const toCol = KANBAN_COLS.find(c => c.id === colId);
    card.column_id = colId;
    toCol.cards.push(card);
    renderKanban();
    
    fetch('/tasks/' + card.id, {
      method: 'PUT',
      headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
      body: JSON.stringify({ column_id: colId })
    });
    toast('✅ Tâche déplacée vers ' + toCol.title, 'success');
  }
  dragging = null;
}

function addKanbanCard(colId) {
  const title = prompt('Titre de la tâche:');
  if (!title) return;
  
  fetch('/tasks', {
    method: 'POST',
    headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
    body: JSON.stringify({ title, column_id: colId||'backlog', tag:'Tâche', tag_color:'var(--blue-pale)', tag_text:'var(--primary)' })
  }).then(r=>r.json()).then(task => {
    const col = KANBAN_COLS.find(c => c.id === (colId || 'backlog'));
    col.cards.push(task);
    renderKanban();
    toast('✅ Tâche créée', 'success');
  });
}

function deleteKanbanCard(id) {
  if(!confirm('Supprimer cette tâche de manière définitive ?')) return;
  
  fetch('/tasks/' + id, {
    method: 'DELETE',
    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
  }).then(()=>{
    KANBAN_COLS.forEach(col => {
      col.cards = col.cards.filter(c => c.id != id);
    });
    renderKanban();
    toast('🗑️ Tâche supprimée', 'info');
  });
}

function editKanbanCard(id) {
  let card;
  KANBAN_COLS.forEach(col => {
    const found = col.cards.find(c => c.id == id);
    if(found) card = found;
  });
  if(!card) return;
  const newTitle = prompt('Modifier le titre:', card.title);
  if(newTitle && newTitle.trim() !== '') {
    card.title = newTitle;
    
    fetch('/tasks/' + card.id, {
      method: 'PUT',
      headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
      body: JSON.stringify({ title: newTitle })
    });
    
    renderKanban();
    toast('✏️ Tâche modifiée', 'success');
  }
}

// ════════════════════════════════════════
// USERS
// ════════════════════════════════════════
let filteredUsers = [...USERS];
function renderUsers(users) {
  users = users || filteredUsers;
  // Role stats
  const counts = {};
  USERS.forEach(u => counts[u.role] = (counts[u.role]||0)+1);
  document.getElementById('roleStats').innerHTML = Object.entries(counts).map(([r,c])=>`
    <div style="display:inline-flex;align-items:center;gap:6px;background:var(--white);border:1px solid var(--border);border-radius:20px;padding:6px 14px;margin:0 6px 6px 0;cursor:pointer" onclick="filterByRole('${r}')">
      <span>${ROLE_ICONS[r]}</span>
      <span style="font-size:12.5px;font-weight:600;color:var(--ink)">${ROLE_LABELS[r]}</span>
      <span style="font-family:'Space Grotesk',sans-serif;font-size:11px;font-weight:700;color:var(--primary)">${c}</span>
    </div>`).join('');

  const statusMap = {active:'sd-active Actif',inactive:'sd-inactive Inactif',pending:'sd-pending En attente'};
  document.getElementById('usersTableBody').innerHTML = users.map(u => `
    <tr>
      <td>
        <div style="display:flex;align-items:center;gap:10px">
          <div class="t-avatar" style="background:${u.color}">${u.avatar}</div>
          <div>
            <div class="t-name">${u.name}</div>
            <div class="t-email">${u.email}</div>
          </div>
        </div>
      </td>
      <td><span class="role-pill ${ROLE_COLORS[u.role]}">${ROLE_ICONS[u.role]} ${ROLE_LABELS[u.role]}</span></td>
      <td style="font-size:12.5px;color:var(--ink-mid)">${u.level}</td>
      <td><span class="status-dot ${statusMap[u.status].split(' ')[0]}">${statusMap[u.status].split(' ')[1]}</span></td>
      <td style="font-size:12px;color:var(--ink-mid)">${u.lastSeen}</td>
      <td>
        <div class="t-actions-cell">
          <div class="action-btn" title="Voir profil">👁</div>
          <div class="action-btn" title="Modifier">✏️</div>
          <div class="action-btn" title="Convertir" onclick="openConvert()" style="background:var(--orange-pale)">🔄</div>
          <div class="action-btn" title="Supprimer" style="background:#fef2f2">🗑</div>
        </div>
      </td>
    </tr>`).join('');
}

function filterUsers(q) {
  filteredUsers = USERS.filter(u => u.name.toLowerCase().includes(q.toLowerCase()) || u.email.toLowerCase().includes(q.toLowerCase()));
  renderUsers(filteredUsers);
}

function filterByRole(role) {
  filteredUsers = role ? USERS.filter(u => u.role === role) : [...USERS];
  renderUsers(filteredUsers);
}

function openAddUser() { document.getElementById('addUserModal').classList.add('open'); }
function addUser() {
  closeModal('addUserModal');
  toast('✅ Utilisateur créé avec succès', 'success');
  renderUsers();
}

// ════════════════════════════════════════
// PIPELINE
// ════════════════════════════════════════
function renderPipeline() {
  const current = "Négociation"; // This is just for the header highlight
  document.getElementById('pipelineStages').innerHTML = PIPELINE_STAGES.map((s,i) => `
    <div class="p-stage ${s===current?'current':i<PIPELINE_STAGES.indexOf(current)?'done':''}">
      <div class="p-label">${s}</div>
      <div class="p-count">${PIPELINE_DEALS.filter(d=>d.stage===s).length}</div>
    </div>`).join('');

  const stageColors = {Prospect:"rp-prospect",Contacté:"rp-agent",Intérêt:"rp-athlete",Négociation:"rp-club",Conclu:"rp-admin"};
  
  // Create select dropdowns for stages
  document.getElementById('pipelineBody').innerHTML = PIPELINE_DEALS.map((d, idx)=>`
    <tr>
      <td><div style="font-weight:600">${d.name}</div></td>
      <td>
        <select class="filter-select" style="font-size:11px; padding:4px 8px; border-radius:6px; background:var(--white); border:1px solid var(--border);" onchange="changeDealStage(${idx}, this.value)">
            ${PIPELINE_STAGES.map(s => `<option value="${s}" ${s===d.stage?'selected':''}>${s}</option>`).join('')}
        </select>
      </td>
      <td><span style="font-family:'Playfair Display',serif;font-weight:700;font-size:16px">${d.value}</span></td>
      <td>
        <div style="display:flex;align-items:center;gap:8px">
          <div style="flex:1;height:6px;background:var(--bg);border-radius:6px;overflow:hidden">
            <div style="height:100%;width:${d.prob};background:linear-gradient(90deg,var(--primary),#38bdf8);border-radius:6px"></div>
          </div>
          <span style="font-size:12px;font-weight:600;color:var(--primary)">${d.prob}</span>
        </div>
      </td>
      <td><div class="t-avatar" style="background:var(--primary);width:28px;height:28px;font-size:11px;display:inline-flex">${d.owner}</div></td>
      <td>
        <div class="t-actions-cell">
          <button class="btn btn-outline btn-sm" onclick="openConvert()">🔄 Convertir</button>
          <button class="btn btn-primary btn-sm" onclick="openNewQuote()">📄 Devis</button>
        </div>
      </td>
    </tr>`).join('');
}

function changeDealStage(dealIdx, newStage) {
    if(PIPELINE_DEALS[dealIdx]) {
        PIPELINE_DEALS[dealIdx].stage = newStage;
        
        // Auto-update probability based on stage
        const probMap = {Prospect:"10%",Contacté:"20%",Intérêt:"40%",Négociation:"70%",Conclu:"100%"};
        PIPELINE_DEALS[dealIdx].prob = probMap[newStage] || "0%";
        
        renderPipeline();
        toast('🎯 Pipeline mis à jour (' + newStage + ')', 'success');
    }
}

// ════════════════════════════════════════
// BILLING
// ════════════════════════════════════════
let billingFilter = 'all';
function switchBillingTab(tab, el) {
  billingFilter = tab;
  document.querySelectorAll('.btab').forEach(b=>b.classList.remove('active'));
  el.classList.add('active');
  renderInvoices();
}

function renderInvoices() {
  const filtered = billingFilter === 'all' ? INVOICES :
    billingFilter === 'invoice' ? INVOICES.filter(i=>i.type==='invoice'&&i.status!=='draft') :
    billingFilter === 'quote' ? INVOICES.filter(i=>i.type==='quote') :
    INVOICES.filter(i=>i.status==='draft');

  const statusLabel = {paid:'Payée',pending:'En attente',draft:'Brouillon',overdue:'En retard',quote:'Devis'};
  const statusClass = {paid:'is-paid',pending:'is-pending',draft:'is-draft',overdue:'is-overdue',quote:'is-quote'};

  document.getElementById('invoiceGrid').innerHTML = filtered.map(inv => `
    <div class="inv-card" onclick="openEditInvoice('${inv.id}')">
      <div class="inv-header">
        <div class="inv-num">${inv.id}</div>
        <span class="inv-status ${statusClass[inv.status]}">${statusLabel[inv.status]}</span>
      </div>
      <div class="inv-client">${inv.client}</div>
      <div class="inv-desc">${inv.desc}</div>
      <div class="inv-amount"><span class="cur">€ </span>${inv.amount.toLocaleString('fr-FR')}</div>
      <div class="inv-footer">
        <div class="inv-date">📅 Émis ${inv.date} · Échéance ${inv.due}</div>
        <div class="inv-actions">
          ${inv.type==='quote'?`<button class="btn btn-success btn-sm" onclick="event.stopPropagation();convertToInvoice('${inv.id}')">→ Facture</button>`:''}
          <button class="btn btn-outline btn-sm" onclick="event.stopPropagation();generatePDF('${inv.id}')">📄 PDF</button>
        </div>
      </div>
    </div>`).join('');
}

function openNewInvoice() {
  document.getElementById('docType').value = 'invoice';
  document.getElementById('modalTitle').innerHTML = 'Nouvelle <em>Facture</em>';
  lineItems = [{desc:"Commission transfert agent",qty:1,price:85000,tva:20}];
  renderLineItems();
  document.getElementById('invoiceModal').classList.add('open');
}

function openNewQuote() {
  document.getElementById('docType').value = 'quote';
  document.getElementById('modalTitle').innerHTML = 'Nouveau <em>Devis</em>';
  lineItems = [{desc:"Prestation de représentation sportive",qty:1,price:45000,tva:20}];
  renderLineItems();
  document.getElementById('invoiceModal').classList.add('open');
}

function openEditInvoice(id) {
  const inv = INVOICES.find(i=>i.id===id);
  if(!inv) return;
  document.getElementById('docType').value = inv.type==='quote'?'quote':'invoice';
  document.getElementById('docNum').value = inv.id;
  document.getElementById('modalTitle').innerHTML = inv.type==='quote'?'Modifier <em>Devis</em>':'Modifier <em>Facture</em>';
  lineItems = [{desc:inv.desc,qty:1,price:inv.amount,tva:20}];
  renderLineItems();
  document.getElementById('invoiceModal').classList.add('open');
}

function addLineItem() {
  lineItems.push({desc:'',qty:1,price:0,tva:20});
  renderLineItems();
}

function renderLineItems() {
  document.getElementById('lineItemsBody').innerHTML = lineItems.map((li,i)=>`
    <tr>
      <td><input class="li-input" value="${li.desc}" placeholder="Description" oninput="lineItems[${i}].desc=this.value"></td>
      <td><input class="li-input" type="number" value="${li.qty}" style="text-align:center" oninput="lineItems[${i}].qty=+this.value;updateTotals()"></td>
      <td><input class="li-input" type="number" value="${li.price}" oninput="lineItems[${i}].price=+this.value;updateTotals()"></td>
      <td><input class="li-input" type="number" value="${li.tva}" style="text-align:center" oninput="lineItems[${i}].tva=+this.value;updateTotals()"></td>
      <td><input class="li-input" readonly value="${(li.qty*li.price).toLocaleString('fr-FR')} €" style="font-weight:600;background:var(--white)"></td>
      <td><button class="li-del" onclick="removeLine(${i})">✕</button></td>
    </tr>`).join('');
  updateTotals();
}

function removeLine(i) {
  lineItems.splice(i,1);
  renderLineItems();
}

function updateTotals() {
  // Recalc HT totals per line
  lineItems.forEach(li => {
    document.querySelectorAll('#lineItemsBody tr').forEach((tr,i)=>{
      if(i===lineItems.indexOf(li)) {
        const inputs = tr.querySelectorAll('input');
        if(inputs[4]) inputs[4].value = (li.qty*li.price).toLocaleString('fr-FR')+' €';
      }
    });
  });
  const ht = lineItems.reduce((s,li)=>s+li.qty*li.price,0);
  const tva = lineItems.reduce((s,li)=>s+li.qty*li.price*li.tva/100,0);
  const ttc = ht + tva;
  document.getElementById('invTotals').innerHTML = `
    <div class="tot-row"><span class="tot-label">Sous-total HT</span><span class="tot-val">${ht.toLocaleString('fr-FR')} €</span></div>
    <div class="tot-row"><span class="tot-label">TVA (moy.)</span><span class="tot-val">${tva.toLocaleString('fr-FR')} €</span></div>
    <div class="tot-row big"><span>Total TTC</span><span style="color:var(--primary)">${ttc.toLocaleString('fr-FR')} €</span></div>`;
}

function updateDocType() {
  const t = document.getElementById('docType').value;
  document.getElementById('modalTitle').innerHTML = t==='quote'?'Nouveau <em>Devis</em>':t==='draft'?'<em>Brouillon</em>':'Nouvelle <em>Facture</em>';
}

function convertToInvoice(id) {
  const inv = INVOICES.find(i=>i.id===id);
  if(inv) { inv.type='invoice'; inv.status='pending'; renderInvoices(); }
  toast('🔄 Devis converti en facture !', 'success');
}

function convertQuoteToInvoice() {
  document.getElementById('docType').value = 'invoice';
  updateDocType();
  toast('🔄 Converti en facture', 'success');
}

function generatePDF(id) {
  toast('📄 PDF généré — ouverture en cours...', 'info');
  setTimeout(()=>{ window.open('/invoice-preview?id=' + encodeURIComponent(id), '_blank'); }, 800);
}

function previewPDF() {
  toast('👁 Aperçu PDF — ouverture en cours...', 'info');
  const dNum = document.getElementById('docNum') ? document.getElementById('docNum').value : '';
  setTimeout(()=>{ window.open('/invoice-preview?id=' + encodeURIComponent(dNum || 'preview'), '_blank'); }, 800);
}

function saveAndGenerate() {
  closeModal('invoiceModal');
  toast('✅ Document sauvegardé et envoyé !', 'success');
  renderInvoices();
}

function saveDraft() {
  closeModal('invoiceModal');
  toast('💾 Brouillon sauvegardé', 'info');
}

// ════════════════════════════════════════
// CONVERT / MODALS
// ════════════════════════════════════════
function openConvert() { document.getElementById('convertModal').classList.add('open'); }
function selectConvert(el) {
  document.querySelectorAll('.convert-opt').forEach(o=>o.classList.remove('selected'));
  el.classList.add('selected');
}
function doConvert() {
  closeModal('convertModal');
  toast('✅ Prospect converti en client !', 'success');
}

function closeModal(id) { document.getElementById(id).classList.remove('open'); }

// Close on overlay click
document.querySelectorAll('.modal-overlay').forEach(o => {
  o.addEventListener('click', e => { if(e.target===o) o.classList.remove('open'); });
});

// ════════════════════════════════════════
// TOAST
// ════════════════════════════════════════
function toast(msg, type='info') {
  const icons = {success:'✅',info:'ℹ️',warn:'⚠️'};
  const t = document.createElement('div');
  t.className = `toast ${type}`;
  t.innerHTML = `<span>${icons[type]}</span>${msg}`;
  document.getElementById('toastContainer').appendChild(t);
  setTimeout(()=>t.remove(), 3500);
}

// ════════════════════════════════════════
// CONTRACTS DATA & RENDER
// ════════════════════════════════════════
const CONTRACTS = [
  {id:'SSM-CTR-2026-001',type:'Représentation athlète',athlete:'Karim Mendez',counterparty:'Lyon FC',start:'01/07/2024',end:'30/06/2026',value:3600000,commission:3,status:'expiring',daysLeft:115,signed:true,clauses:['Clause libératoire','Prime à la signature','Arbitrage FIFA'],avatarA:'KM',colorA:'#22c55e',avatarB:'LF',colorB:'#e07c00'},
  {id:'SSM-CTR-2026-002',type:'Sponsoring / Image',athlete:'Karim Mendez',counterparty:'Nike France',start:'01/01/2026',end:'31/12/2027',value:240000,commission:10,status:'active',daysLeft:665,signed:true,clauses:['Droits à l\'image inclus','Option de renouvellement'],avatarA:'KM',colorA:'#22c55e',avatarB:'NF',colorB:'#1e2330'},
  {id:'SSM-CTR-2026-003',type:'Représentation athlète',athlete:'Thomas Girard',counterparty:'SSM — Marc Leroy',start:'15/02/2026',end:'14/02/2028',value:0,commission:3,status:'active',daysLeft:709,signed:true,clauses:['Arbitrage FIFA','Exclusivité zones Europe'],avatarA:'TG',colorA:'#64748b',avatarB:'ML',colorB:'#0a6fc2'},
  {id:'SSM-CTR-2026-004',type:'Accord intermédiaire',athlete:'SSM',counterparty:'OM Club',start:'01/03/2026',end:'30/06/2026',value:45000,commission:0,status:'active',daysLeft:115,signed:false,clauses:['Clause de confidentialité'],avatarA:'A',colorA:'#ef4444',avatarB:'OM',colorB:'#38bdf8'},
  {id:'SSM-CTR-2025-008',type:'Contrat sportif',athlete:'Rémi Fontaine',counterparty:'PSG Academy',start:'01/07/2025',end:'28/02/2026',value:180000,commission:3,status:'expired',daysLeft:-7,signed:true,clauses:['Renouvellement possible'],avatarA:'RF',colorA:'#8b5cf6',avatarB:'PA',colorB:'#1e2330'},
  {id:'SSM-CTR-2026-005',type:'Sponsoring',athlete:'Karim Mendez',counterparty:'Adidas FR',start:'—',end:'—',value:80000,commission:10,status:'draft',daysLeft:null,signed:false,clauses:[],avatarA:'KM',colorA:'#22c55e',avatarB:'AD',colorB:'#0f1117'},
];

let contractFilter = 'all';
function switchContractTab(tab, el) {
  contractFilter = tab;
  document.querySelectorAll('.btab').forEach(b=>b.classList.remove('active'));
  el.classList.add('active');
  renderContracts();
}

function renderContracts() {
  // Alerts
  const expiring = CONTRACTS.filter(c=>c.status==='expiring');
  const expired = CONTRACTS.filter(c=>c.status==='expired');
  const unsigned = CONTRACTS.filter(c=>c.status==='active'&&!c.signed);
  let alerts = '';
  if(expired.length) alerts += `<div class="alert-banner ab-danger"><span class="ab-icon">🚨</span><div class="ab-text"><strong>${expired.length} contrat(s) expiré(s)</strong>Action requise — renégociation ou clôture.</div><span class="ab-action" onclick="switchContractTab('expired',document.querySelectorAll('.btab')[4])">Voir →</span></div>`;
  if(expiring.length) alerts += `<div class="alert-banner ab-warn"><span class="ab-icon">⚠️</span><div class="ab-text"><strong>${expiring.length} contrat(s) expirent dans moins de 6 mois</strong>Préparez le renouvellement dès maintenant.</div><span class="ab-action">Planifier →</span></div>`;
  if(unsigned.length) alerts += `<div class="alert-banner ab-info"><span class="ab-icon">✍️</span><div class="ab-text"><strong>${unsigned.length} accord(s) en attente de signature</strong>Relancez les parties concernées.</div><span class="ab-action">Voir →</span></div>`;
  document.getElementById('contractAlerts').innerHTML = alerts;

  // Stats
  const total = CONTRACTS.length;
  const active = CONTRACTS.filter(c=>c.status==='active').length;
  const totalVal = CONTRACTS.filter(c=>c.value>0).reduce((s,c)=>s+c.value,0);
  const commissions = CONTRACTS.filter(c=>c.value>0).reduce((s,c)=>s+c.value*c.commission/100,0);
  document.getElementById('contractStats').innerHTML = [
    {label:'Total contrats',val:total,icon:'📜',color:'var(--primary)'},
    {label:'Actifs',val:active,icon:'✅',color:'#22c55e'},
    {label:'Valeur totale',val:'€'+Math.round(totalVal/1000)+'K',icon:'💶',color:'var(--accent)'},
    {label:'Commissions SSM',val:'€'+Math.round(commissions/1000)+'K',icon:'⚡',color:'#8b5cf6'},
  ].map(s=>`<div class="card" style="border-radius:14px;padding:18px">
    <div style="font-size:22px;margin-bottom:8px">${s.icon}</div>
    <div style="font-family:'Playfair Display',serif;font-size:26px;font-weight:700;color:${s.color}">${s.val}</div>
    <div style="font-size:11px;color:var(--ink-mid);text-transform:uppercase;letter-spacing:.07em;margin-top:4px">${s.label}</div>
  </div>`).join('');

  // Grid
  const filtered = contractFilter==='all' ? CONTRACTS : CONTRACTS.filter(c=>c.status===contractFilter);
  const statusClass = {active:'cc-active',expiring:'cc-expiring',expired:'cc-expired',draft:'cc-draft'};
  const statusBadge = {active:'cs-active',expiring:'cs-expiring',expired:'cs-expired',draft:'cs-draft'};
  const statusLabel = {active:'Actif',expiring:'Expire bientôt',expired:'Expiré',draft:'Brouillon'};
  document.getElementById('contractGrid').innerHTML = filtered.map(c=>{
    const pct = c.daysLeft!==null ? Math.max(0,Math.min(100,Math.round(c.daysLeft/730*100))) : 0;
    const fillColor = c.status==='active'?'linear-gradient(90deg,var(--primary),#38bdf8)':c.status==='expiring'?'linear-gradient(90deg,var(--accent),#f59e0b)':'#ef4444';
    return `<div class="contract-card ${statusClass[c.status]}" onclick="openContractModal('edit')">
      <div class="contract-head">
        <div class="contract-id">${c.id}</div>
        <span class="contract-status ${statusBadge[c.status]}">${statusLabel[c.status]}</span>
      </div>
      <div class="contract-parties">
        <div class="party-av" style="background:${c.colorA}">${c.avatarA}</div>
        <div style="flex:1">
          <div style="font-size:13px;font-weight:700;color:var(--ink)">${c.athlete}</div>
          <div style="font-size:11px;color:var(--ink-mid)">${c.type}</div>
        </div>
        <span class="party-sep">⇄</span>
        <div style="text-align:right">
          <div style="font-size:13px;font-weight:700;color:var(--ink)">${c.counterparty}</div>
          <div class="party-av" style="background:${c.colorB};width:26px;height:26px;font-size:10px;margin-left:auto;margin-top:4px">${c.avatarB}</div>
        </div>
      </div>
      <div class="contract-dates">
        <div class="cd-item"><div class="cd-key">Début</div><div class="cd-val">${c.start}</div></div>
        <div class="cd-item"><div class="cd-key">Fin</div><div class="cd-val" style="${c.status==='expiring'?'color:var(--accent)':c.status==='expired'?'color:var(--danger)':''}">${c.end}</div></div>
        <div class="cd-item"><div class="cd-key">Reste</div><div class="cd-val" style="${c.daysLeft!==null&&c.daysLeft<0?'color:var(--danger)':''}">${c.daysLeft!==null?(c.daysLeft<0?'Expiré':c.daysLeft+' j.'):'—'}</div></div>
      </div>
      ${c.daysLeft!==null&&c.status!=='draft'?`<div class="expiry-bar">
        <div class="expiry-label"><span>Durée restante</span><strong style="${c.status==='expiring'?'color:var(--accent)':''}">${pct}%</strong></div>
        <div class="expiry-track"><div class="expiry-fill" style="width:${pct}%;background:${fillColor}"></div></div>
      </div>`:''}
      <div class="contract-footer" style="margin-top:12px">
        <div>
          <div class="contract-value">${c.value>0?'€ '+c.value.toLocaleString('fr-FR'):'—'} <span>${c.value>0?'/ Commission '+c.commission+'%':''}</span></div>
          <div style="margin-top:6px">${!c.signed?'<span style="font-size:10.5px;font-weight:700;color:var(--accent)">⏳ Signature en attente</span>':'<span style="font-size:10.5px;font-weight:700;color:#16a34a">✅ Signé</span>'}</div>
        </div>
        <div class="contract-actions">
          <div class="action-btn" title="Voir" onclick="event.stopPropagation()">👁</div>
          <div class="action-btn" title="Avenant" onclick="event.stopPropagation();openContractModal('avenant')">+📋</div>
          <div class="action-btn" title="PDF" onclick="event.stopPropagation();toast('📄 Contrat exporté','info')">📄</div>
        </div>
      </div>
      ${c.clauses.length?`<div class="clause-list">${c.clauses.map(cl=>`<span class="clause-pill">${cl}</span>`).join('')}</div>`:''}
    </div>`;
  }).join('') || '<div style="text-align:center;padding:48px;color:var(--ink-mid)">Aucun contrat dans cette catégorie</div>';
}

function openContractModal(mode) {
  const titles = {new:'Nouveau <em>Contrat</em>',edit:'Modifier le <em>Contrat</em>',avenant:'Nouvel <em>Avenant</em>'};
  document.getElementById('contractModalTitle').innerHTML = titles[mode]||titles.new;
  document.getElementById('contractDetailModal').classList.add('open');
}
function saveContract() {
  closeModal('contractDetailModal');
  toast('✅ Contrat enregistré avec succès', 'success');
  renderContracts();
}

// ════════════════════════════════════════
// TRANSFERS DATA & RENDER
// ════════════════════════════════════════
const TRANSFERS = [
  {id:'TRF-2026-001',player:'Karim Mendez',pos:'Attaquant · L1',from:'Olympique de Marseille',fromLeague:'Ligue 1',to:'Lyon FC',toLeague:'Ligue 1',type:'transfer',fee:2400000,salary:85000,commission:72000,cit:'pending',stage:'Négociation',docs:5,docsTotal:8,avK:'KM',color:'#22c55e'},
  {id:'TRF-2026-002',player:'Thomas Girard',pos:'Milieu offensif · D2',from:'FC Angers',fromLeague:'Ligue 2',to:'RC Lens',toLeague:'Ligue 1',type:'loan',fee:0,salary:12000,commission:18000,cit:'required',stage:'Intérêt',docs:2,docsTotal:8,avK:'TG',color:'#64748b'},
  {id:'TRF-2026-003',player:'Rémi Fontaine',pos:'Défenseur · N1',from:'PSG Academy',fromLeague:'National 1',to:'En négociation',toLeague:'—',type:'free',fee:0,salary:0,commission:9000,cit:'required',stage:'Prospect',docs:1,docsTotal:8,avK:'RF',color:'#8b5cf6'},
];

const TRANSFER_STAGES = [
  {id:'prospect',label:'Détection',icon:'🔍'},
  {id:'interet',label:'Intérêt club',icon:'💬'},
  {id:'negociation',label:'Négociation',icon:'🤝'},
  {id:'medical',label:'Visite médicale',icon:'🏥'},
  {id:'officiel',label:'Officiel',icon:'✅'},
];
const STAGE_MAP = {'Prospect':'prospect','Intérêt':'interet','Négociation':'negociation','Médical':'medical','Officiel':'officiel'};

function renderTransfers() {
  // Mercato countdown (to July 1)
  const target = new Date('2026-07-01');
  const now = new Date();
  const diff = Math.max(0, target - now);
  const days = Math.floor(diff/86400000);
  const hours = Math.floor((diff%86400000)/3600000);
  const mins = Math.floor((diff%3600000)/60000);
  document.getElementById('mercatoCountdown').innerHTML = [
    {num:Math.floor(days/30),unit:'Mois'},
    {num:days%30,unit:'Jours'},
    {num:hours,unit:'Heures'},
    {num:mins,unit:'Min'},
  ].map(u=>`<div class="mc-box"><div class="mc-num">${String(u.num).padStart(2,'0')}</div><div class="mc-unit">${u.unit}</div></div>`).join('');

  // Pipeline
  const stageCounts = {};
  TRANSFERS.forEach(t=>{ const s=STAGE_MAP[t.stage]||'prospect'; stageCounts[s]=(stageCounts[s]||0)+1; });
  document.getElementById('transferPipeline').innerHTML = TRANSFER_STAGES.map((s,i)=>`
    <div class="tp-stage ${s.id==='negociation'?'tp-active':i<2?'tp-done':''}">
      <div class="tp-icon">${s.icon}</div>
      <div class="tp-label">${s.label}</div>
      <div class="tp-count">${stageCounts[s.id]||0}</div>
      ${i<4?`<div class="tp-arrow">›</div>`:''}
    </div>`).join('');

  // Compliance
  const items = [
    {label:'Licence agent FIFA 2026 — valide',ok:true},
    {label:'Déclarations de représentation à jour',ok:true},
    {label:'Formation continue FIFA (8h/an)',ok:true},
    {label:'Déclaration flux TRF-2026-001 soumise',warn:true,action:'Compléter'},
    {label:'CIT TRF-2026-002 — en attente fédération',warn:true,action:'Relancer'},
    {label:'Conflit d\'intérêt TRF-2026-003 vérifié',ok:false,action:'Vérifier'},
  ];
  document.getElementById('complianceList').innerHTML = items.map(it=>{
    const cls = it.ok===true?'cc-ok':it.warn?'cc-warn':'cc-fail';
    const icon = it.ok===true?'✓':it.warn?'⚠':'✕';
    return `<div class="comp-item">
      <div class="comp-check ${cls}">${icon}</div>
      <div class="comp-label">${it.label}</div>
      ${it.action?`<span class="comp-action" onclick="toast('📋 Action lancée','info')">${it.action}</span>`:''}
    </div>`;
  }).join('');

  // Stats
  const totalFees = TRANSFERS.reduce((s,t)=>s+t.fee,0);
  const totalComm = TRANSFERS.reduce((s,t)=>s+t.commission,0);
  document.getElementById('transferStats').innerHTML = `
    <div style="display:flex;flex-direction:column;gap:14px">
      ${[
        {label:'Dossiers en cours',val:TRANSFERS.length,unit:'',color:'var(--primary)'},
        {label:'Indemnités totales estimées',val:'€ '+totalFees.toLocaleString('fr-FR'),unit:'',color:'var(--accent)'},
        {label:'Commissions SSM estimées',val:'€ '+totalComm.toLocaleString('fr-FR'),unit:'',color:'#22c55e'},
        {label:'CIT en attente',val:TRANSFERS.filter(t=>t.cit!=='ok').length,unit:' dossiers',color:'var(--danger)'},
      ].map(s=>`<div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid var(--border)">
        <span style="font-size:13px;color:var(--ink-mid)">${s.label}</span>
        <span style="font-family:'Playfair Display',serif;font-size:18px;font-weight:700;color:${s.color}">${s.val}${s.unit}</span>
      </div>`).join('')}
    </div>`;

  // Cards
  const citClass = {ok:'cit-ok',pending:'cit-pending',required:'cit-required'};
  const citLabel = {ok:'✓ CIT Obtenu',pending:'⏳ CIT En cours',required:'⚠ CIT Requis'};
  const typeClass = {transfer:'tt-transfer',loan:'tt-loan',free:'tt-free'};
  const typeLabel = {transfer:'Transfert',loan:'Prêt',free:'Joueur libre'};
  document.getElementById('transferCards').innerHTML = TRANSFERS.map(t=>`
    <div class="transfer-card" onclick="openTransferModal()">
      <div class="tc-head">
        <div class="tc-player">
          <div class="tc-av" style="background:${t.color}">${t.avK}</div>
          <div>
            <div class="tc-name">${t.player}</div>
            <div class="tc-pos">${t.pos}</div>
          </div>
        </div>
        <div style="display:flex;gap:6px;align-items:center">
          <span class="tc-type ${typeClass[t.type]}">${typeLabel[t.type]}</span>
          <span class="cit-badge ${citClass[t.cit]}">${citLabel[t.cit]}</span>
        </div>
      </div>
      <div class="tc-clubs">
        <div class="club-chip">
          <div class="club-logo">🏟️</div>
          <div><div class="club-name">${t.from}</div><div class="club-league">${t.fromLeague}</div></div>
        </div>
        <div class="transfer-arrow">→</div>
        <div class="club-chip">
          <div class="club-logo">🏟️</div>
          <div><div class="club-name">${t.to}</div><div class="club-league">${t.toLeague}</div></div>
        </div>
      </div>
      <div class="tc-metrics">
        <div class="tc-metric">
          <div class="tm-val">${t.fee>0?'€'+Math.round(t.fee/1000)+'K':'Libre'}</div>
          <div class="tm-label">Indemnité</div>
        </div>
        <div class="tc-metric">
          <div class="tm-val">${t.salary>0?'€'+t.salary.toLocaleString('fr-FR'):'—'}</div>
          <div class="tm-label">Salaire/mois</div>
        </div>
        <div class="tc-metric">
          <div class="tm-val" style="color:var(--accent)">€${Math.round(t.commission/1000)}K</div>
          <div class="tm-label">Commission SSM</div>
        </div>
        <div class="tc-metric">
          <div class="tm-val">${t.docs}/${t.docsTotal}</div>
          <div class="tm-label">Docs validés</div>
        </div>
      </div>
      <div style="margin-top:12px">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px">
          <span style="font-size:11px;color:var(--ink-mid)">Complétion dossier</span>
          <span style="font-size:11px;font-weight:700;color:var(--primary)">${Math.round(t.docs/t.docsTotal*100)}%</span>
        </div>
        <div style="height:5px;background:var(--bg);border-radius:5px;overflow:hidden">
          <div style="height:100%;width:${Math.round(t.docs/t.docsTotal*100)}%;background:linear-gradient(90deg,var(--primary),#38bdf8);border-radius:5px"></div>
        </div>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;margin-top:14px;padding-top:12px;border-top:1px solid var(--border)">
        <span style="font-size:12px;color:var(--ink-mid)">Étape : <strong style="color:var(--ink)">${t.stage}</strong></span>
        <div style="display:flex;gap:6px">
          <button class="btn btn-outline btn-sm" onclick="event.stopPropagation();toast('📋 CIT généré','info')">📋 CIT</button>
          <button class="btn btn-primary btn-sm" onclick="event.stopPropagation();toast('🌐 Soumis FIFA Connect','success')">🌐 FIFA</button>
        </div>
      </div>
    </div>`).join('');
}

function openTransferModal() { document.getElementById('transferModal').classList.add('open'); }
function saveTransfer() {
  closeModal('transferModal');
  toast('✅ Dossier de transfert créé !', 'success');
  renderTransfers();
}

// ════════════════════════════════════════
// IMAGE & SPONSORING
// ════════════════════════════════════════
const SPONSORS = [
  {brand:'Nike France',cat:'Équipement sportif',icon:'👟',value:120000,status:'active',end:'31/12/27'},
  {brand:'Red Bull',cat:'Nutrition / Energie',icon:'🥤',value:45000,status:'active',end:'30/06/26'},
  {brand:'BMW France',cat:'Automobile',icon:'🚗',value:28000,status:'expiring',end:'30/04/26'},
  {brand:'Adidas FR',cat:'Équipement sportif',icon:'⚡',value:80000,status:'draft',end:'—'},
];
const ATHLETES_SHORT = [
  {id:'km',name:'Karim Mendez',av:'KM',color:'#22c55e'},
  {id:'tg',name:'Thomas Girard',av:'TG',color:'#64748b'},
];

function renderImage() {
  renderAthleteSelector('imageAthleteSelector');
  const spStatusClass = {active:'is-paid',expiring:'is-pending',draft:'is-draft'};
  const spStatusLabel = {active:'Actif',expiring:'Expire bientôt',draft:'En cours'};
  document.getElementById('sponsorsList').innerHTML = SPONSORS.map(s=>`
    <div class="sponsor-card">
      <div class="sp-logo">${s.icon}</div>
      <div class="sp-info"><div class="sp-name">${s.brand}</div><div class="sp-cat">${s.cat} · Fin ${s.end}</div></div>
      <div style="text-align:right"><div class="sp-value">€${Math.round(s.value/1000)}K/an</div><span class="sp-status ${spStatusClass[s.status]}">${spStatusLabel[s.status]}</span></div>
    </div>`).join('');
}

// ════════════════════════════════════════
// MEDICAL
// ════════════════════════════════════════
const INJURIES = [
  {zone:'Cheville gauche',type:'Entorse latérale',severity:'med',start:'12/01/2025',end:'02/02/2025',days:21,status:'healed'},
  {zone:'Ischio-jambier droit',type:'Élongation musculaire',severity:'high',start:'08/04/2024',end:'19/05/2024',days:41,status:'healed'},
  {zone:'Genou droit',type:'Contusion légère',severity:'low',start:'15/11/2023',end:'22/11/2023',days:7,status:'healed'},
];
const PHYS_TESTS = [
  {icon:'❤️',name:'VO2 Max',val:'68',unit:'ml/kg/min',pct:85,color:'#ef4444'},
  {icon:'⚡',name:'Vitesse max',val:'34.2',unit:'km/h',pct:92,color:'var(--accent)'},
  {icon:'💪',name:'Puissance quadriceps',val:'320',unit:'Nm',pct:78,color:'var(--primary)'},
  {icon:'🎯',name:'Endurance (Yo-Yo)',val:'Niv. 18.4',unit:'',pct:88,color:'#22c55e'},
  {icon:'⚖️',name:'IMC',val:'23.6',unit:'',pct:95,color:'#8b5cf6'},
];
const MED_EVENTS = [
  {date:'14 Mars 2026',label:'Visite médicale — Transfert Lyon',icon:'🏥',color:'var(--primary)'},
  {date:'01 Avr. 2026',label:'Bilan cardiovasculaire périodique',icon:'❤️',color:'#ef4444'},
  {date:'15 Avr. 2026',label:'Tests physiques pré-saison',icon:'⚡',color:'var(--accent)'},
];

function renderMedical() {
  document.getElementById('injuryHistory').innerHTML = INJURIES.map(inj=>`
    <div class="injury-card">
      <div class="inj-severity sev-${inj.severity}"></div>
      <div class="inj-body">
        <div class="inj-zone">${inj.zone}</div>
        <div class="inj-type">${inj.type}</div>
        <div class="inj-dates">
          <div class="inj-date-item"><strong>${inj.start}</strong> → ${inj.end}</div>
          <div class="inj-date-item"><strong>${inj.days} jours</strong> d'indisponibilité</div>
        </div>
      </div>
      <span class="inj-status is-${inj.status}">${inj.status==='healed'?'✅ Guérie':inj.status==='active'?'🔴 Active':'⚠ Surveillance'}</span>
    </div>`).join('');

  document.getElementById('physicalTests').innerHTML = PHYS_TESTS.map(t=>`
    <div class="test-row">
      <div class="test-icon">${t.icon}</div>
      <div class="test-name">${t.name}</div>
      <div style="text-align:right">
        <div class="test-val" style="color:${t.color}">${t.val} <span style="font-size:11px;color:var(--ink-mid);font-family:'Plus Jakarta Sans',sans-serif;font-weight:400">${t.unit}</span></div>
        <div class="test-bar-wrap"><div class="test-bar" style="width:${t.pct}%;background:${t.color}"></div></div>
      </div>
    </div>`).join('');

  document.getElementById('medicalEvents').innerHTML = MED_EVENTS.map(e=>`
    <div style="background:var(--bg);border-radius:12px;padding:16px;border:1px solid var(--border)">
      <div style="font-size:24px;margin-bottom:8px">${e.icon}</div>
      <div style="font-family:'Playfair Display',serif;font-size:14px;font-weight:700;color:${e.color}">${e.date}</div>
      <div style="font-size:12.5px;color:var(--ink);margin-top:4px">${e.label}</div>
    </div>`).join('');
}

// ════════════════════════════════════════
// MESSAGING
// ════════════════════════════════════════
const THREADS = [
  {id:1,name:'Marc Leroy',av:'ML',color:'#0a6fc2',online:true,unread:true,preview:'Réunion Lyon confirmée pour le 10',time:'14:22',role:'Agent Principal'},
  {id:2,name:'Lyon FC — DG',av:'LF',color:'#e07c00',online:false,unread:true,preview:'Notre offre finale est de 2.4M€',time:'12:05',role:'Club'},
  {id:3,name:'Karim Mendez',av:'KM',color:'#22c55e',online:true,unread:false,preview:'Ok je serai là le 14 pour le médical',time:'Hier',role:'Athlète'},
  {id:4,name:'Sofia Martins',av:'SM',color:'#8b5cf6',online:false,unread:false,preview:'Devis SportX envoyé',time:'Hier',role:'Agent'},
  {id:5,name:'Nike France',av:'NF',color:'#1e2330',online:false,unread:true,preview:'Avenant signé — merci pour tout',time:'03/03',role:'Partenaire'},
];
const CONVERSATION = [
  {from:'ML',color:'#0a6fc2',text:'Karim, j\'ai eu le DG de Lyon ce matin. Leur offre est sérieuse.',time:'10:32',tag:'transfert',tagLabel:'Transfert'},
  {from:'me',color:'#0a6fc2',text:'Combien proposent-ils exactement ? On est à 2.4M d\'indemnité minimum.',time:'10:35'},
  {from:'ML',color:'#0a6fc2',text:'2.4M + 10% sur revente. Salaire 85K/mois. Contrat 3 ans avec option.',time:'10:38',tag:'contrat',tagLabel:'Contrat'},
  {from:'me',color:'#0a6fc2',text:'C\'est dans notre fourchette. On programme la visite médicale pour le 14 mars ?',time:'10:40'},
  {from:'ML',color:'#0a6fc2',text:'Oui, la clinique SportMed est disponible. Je confirme et t\'envoie le CIT dès validation.',time:'10:42',tag:'urgent',tagLabel:'Action requise'},
];
let activeThread = 1;

function renderMessages() {
  const sidebar = `
    <div class="msg-sidebar">
      <div class="msg-search">
        <div class="search-box"><span>🔍</span><input type="text" placeholder="Rechercher…"></div>
      </div>
      <div class="msg-list">
        ${THREADS.map(t=>`
          <div class="msg-thread${t.unread?' unread':''}${t.id===activeThread?' active':''}" onclick="selectThread(${t.id})">
            <div class="mt-av${t.online?' online':''}" style="background:${t.color}">${t.av}</div>
            <div class="mt-info">
              <div class="mt-name">${t.name}</div>
              <div class="mt-preview">${t.preview}</div>
            </div>
            <div class="mt-time">${t.time}</div>
          </div>`).join('')}
      </div>
    </div>`;

  const active = THREADS.find(t=>t.id===activeThread);
  const main = `
    <div class="msg-main">
      <div class="msg-header">
        <div class="msg-header-av" style="background:${active.color}">${active.av}</div>
        <div><div class="msg-header-name">${active.name}</div><div class="msg-header-status">🟢 En ligne · ${active.role}</div></div>
        <div style="margin-left:auto;display:flex;gap:8px">
          <div class="icon-btn" title="Appel vidéo" onclick="toast('📹 Appel vidéo — bientôt disponible','info')">📹</div>
          <div class="icon-btn" title="Joindre document" onclick="toast('📎 Pièce jointe ajoutée','info')">📎</div>
          <div class="icon-btn" title="Chiffrement actif">🔒</div>
        </div>
      </div>
      <div class="msg-body">
        ${CONVERSATION.map(msg=>{
          const isMe = msg.from==='me';
          return `<div class="msg-bubble-wrap${isMe?' me':''}">
            ${!isMe?`<div class="bubble-av" style="background:${msg.color}">${msg.from}</div>`:''}
            <div>
              ${msg.tag?`<span class="bubble-tag btag-${msg.tag}">${msg.tagLabel}</span><br>`:''}
              <div class="bubble ${isMe?'me':'them'}">${msg.text}<span class="bubble-time">${msg.time}</span></div>
            </div>
            ${isMe?`<div class="bubble-av" style="background:var(--primary)">A</div>`:''}
          </div>`;
        }).join('')}
      </div>
      <div class="msg-input-area">
        <div class="icon-btn" onclick="toast('📎 Pièce jointe','info')">📎</div>
        <textarea class="msg-input" rows="1" placeholder="Écrire un message sécurisé…" id="msgInputField" onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();sendMessage()}"></textarea>
        <button class="send-btn" onclick="sendMessage()">➤</button>
      </div>
    </div>`;

  document.getElementById('msgLayout').innerHTML = sidebar + main;
}

function selectThread(id) {
  activeThread = id;
  THREADS.find(t=>t.id===id).unread = false;
  renderMessages();
}

function sendMessage() {
  const inp = document.getElementById('msgInputField');
  if(!inp || !inp.value.trim()) return;
  CONVERSATION.push({from:'me',color:'var(--primary)',text:inp.value.trim(),time:new Date().toLocaleTimeString('fr-FR',{hour:'2-digit',minute:'2-digit'})});
  inp.value='';
  renderMessages();
  setTimeout(()=>{const b=document.querySelector('.msg-body');if(b)b.scrollTop=b.scrollHeight;},50);
}

// ════════════════════════════════════════
// REPORTING & VALORISATION
// ════════════════════════════════════════
const KPI_ITEMS = [
  {label:'Technique',val:88,color:'var(--primary)'},
  {label:'Physique',val:82,color:'#22c55e'},
  {label:'Mental',val:79,color:'#e07c00'},
  {label:'Image',val:80,color:'#8b5cf6'},
  {label:'Expérience',val:74,color:'#e07c00'},
  {label:'Réseau',val:67,color:'#38bdf8'},
];

function renderAthleteSelector(id) {
  document.getElementById(id).innerHTML = ATHLETES_SHORT.map((a,i)=>`
    <div class="athlete-pill${i===0?' selected':''}" onclick="selectAthlete(this,'${id}')">
      <div class="ap-av" style="background:${a.color}">${a.av}</div>
      <div><div class="ap-name">${a.name}</div><div class="ap-score">Score image : 80/100</div></div>
    </div>`).join('');
}

function selectAthlete(el, containerId) {
  document.querySelectorAll(`#${containerId} .athlete-pill`).forEach(p=>p.classList.remove('selected'));
  el.classList.add('selected');
}

function renderReporting() {
  renderAthleteSelector('reportAthleteSelector');

  // Valuation chart
  const vals = [55,60,62,68,72,75,74,78,82];
  const max = Math.max(...vals);
  document.getElementById('valChart').innerHTML = vals.map((v,i)=>`
    <div class="vc-bar${i===vals.length-1?' peak':''}" style="height:${Math.round(v/max*56)+4}px" title="€${v*100}K"></div>`).join('');

  // KPI radar - inline fix for accent
  document.getElementById('kpiRadar').innerHTML = [
    {label:'Technique',val:88,color:'var(--primary)'},
    {label:'Physique',val:82,color:'#22c55e'},
    {label:'Mental',val:79,color:'#e07c00'},
    {label:'Image',val:80,color:'#8b5cf6'},
    {label:'Expérience',val:74,color:'#e07c00'},
    {label:'Réseau',val:67,color:'#38bdf8'},
  ].map(k=>`
    <div class="radar-item">
      <div class="ri-label"><span>${k.label}</span><span style="color:${k.color};font-weight:700">${k.val}</span></div>
      <div class="ri-bar"><div class="ri-fill" style="width:${k.val}%;background:${k.color}"></div></div>
    </div>`).join('');

  // ROI
  document.getElementById('roiStats').innerHTML = [
    {label:'Commissions générées',val:'€ 157K',delta:'↑ +23%',up:true},
    {label:'Heures dossier Karim',val:'142h',delta:'Rentable',up:true},
    {label:'Valeur portefeuille total',val:'€ 12.4M',delta:'↑ +18%',up:true},
    {label:'Deals closés 2026',val:'3',delta:'En cours : 2',up:null},
  ].map(r=>`
    <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid var(--border)">
      <span style="font-size:12.5px;color:var(--ink-mid)">${r.label}</span>
      <div style="text-align:right">
        <div style="font-family:'Playfair Display',serif;font-size:17px;font-weight:700;color:var(--ink)">${r.val}</div>
        <div style="font-size:10.5px;font-weight:600;color:${r.up===true?'#16a34a':r.up===false?'var(--danger)':'var(--ink-mid)'}">${r.delta}</div>
      </div>
    </div>`).join('');

  // Portfolio
  document.getElementById('portfolioAnalytics').innerHTML = ATHLETES_SHORT.concat([{id:'rf',name:'Rémi Fontaine',av:'RF',color:'#8b5cf6'}]).map(a=>`
    <div style="display:flex;align-items:center;gap:12px;padding:12px;background:var(--bg);border-radius:10px;cursor:pointer;transition:all .2s" onmouseover="this.style.background='var(--blue-pale)'" onmouseout="this.style.background='var(--bg)'">
      <div style="width:32px;height:32px;border-radius:50%;background:${a.color};display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-weight:700;font-size:12px;color:#fff;flex-shrink:0">${a.av}</div>
      <div style="flex:1"><div style="font-size:13px;font-weight:700;color:var(--ink)">${a.name}</div><div style="height:5px;background:var(--border);border-radius:5px;margin-top:5px;overflow:hidden"><div style="height:100%;width:${50+Math.random()*45|0}%;background:linear-gradient(90deg,var(--primary),#38bdf8);border-radius:5px"></div></div></div>
      <div style="font-family:'Playfair Display',serif;font-size:16px;font-weight:700;color:var(--primary)">€${(2+Math.random()*8).toFixed(1)}M</div>
    </div>`).join('');
}

function openModal(id) { document.getElementById(id).classList.add('open'); }

// ════════════════════════════════════════
// SIGNATURE MODULE
// ════════════════════════════════════════
const SIG_DOCS = [
  {id:1,title:'Contrat de représentation — Karim Mendez × Lyon FC',type:'contract',icon:'📜',color:'#e8f2fb',status:'pending',signers:[{name:'Karim Mendez',av:'KM',color:'#22c55e',signed:false},{name:'Lyon FC — DG',av:'LF',color:'#e07c00',signed:false},{name:'SSM — Admin',av:'A',color:'#0a6fc2',signed:false}],sent:'05/03/2026',deadline:'19/03/2026'},
  {id:2,title:'Avenant contrat — Thomas Girard × RC Lens',type:'contract',icon:'📄',color:'#f0fdf4',status:'partial',signers:[{name:'Thomas Girard',av:'TG',color:'#64748b',signed:true},{name:'RC Lens',av:'RL',color:'#ef4444',signed:false}],sent:'03/03/2026',deadline:'17/03/2026'},
  {id:3,title:'Contrat sponsoring Nike — Karim Mendez',type:'sponsor',icon:'👟',color:'#fff4e6',status:'pending',signers:[{name:'Karim Mendez',av:'KM',color:'#22c55e',signed:false},{name:'Nike France',av:'NF',color:'#1e2330',signed:true}],sent:'01/03/2026',deadline:'15/03/2026'},
  {id:4,title:'Contrat de représentation — Rémi Fontaine × Toulouse FC',type:'contract',icon:'📜',color:'#e8f2fb',status:'complete',signers:[{name:'Rémi Fontaine',av:'RF',color:'#8b5cf6',signed:true},{name:'Toulouse FC',av:'TF',color:'#7c3aed',signed:true},{name:'SSM',av:'A',color:'#0a6fc2',signed:true}],sent:'20/02/2026',deadline:'06/03/2026'},
  {id:5,title:'Accord prêt — Sofia Martins × Nice FC',type:'contract',icon:'📋',color:'#fef2f2',status:'complete',signers:[{name:'Sofia Martins',av:'SM',color:'#ec4899',signed:true},{name:'Nice FC',av:'NF',color:'#ef4444',signed:true}],sent:'15/02/2026',deadline:'01/03/2026'},
];

const SIG_ACTIVITY = [
  {time:'Il y a 2h',icon:'✅',text:'Nike France a signé le contrat sponsoring',color:'#22c55e'},
  {time:'Hier 16:42',icon:'👁️',text:'Lyon FC a consulté le contrat de représentation',color:'var(--primary)'},
  {time:'Hier 14:15',icon:'📨',text:'Relance envoyée à Karim Mendez',color:'var(--accent)'},
  {time:'05/03 10:30',icon:'📤',text:'Contrat envoyé à 3 signataires',color:'var(--primary)'},
  {time:'04/03 09:00',icon:'✅',text:'Thomas Girard a signé l\'avenant',color:'#22c55e'},
];

let sigFilter = 'all';

function renderSignature() {
  const statusMap = {pending:'ssb-pending',partial:'ssb-partial',complete:'ssb-complete',draft:'ssb-draft'};
  const statusLabel = {pending:'⏳ En attente',partial:'✍️ Partiel',complete:'✅ Signé',draft:'📝 Brouillon'};
  const docs = sigFilter === 'all' ? SIG_DOCS : SIG_DOCS.filter(d => d.status === sigFilter);

  document.getElementById('sigDocsList').innerHTML = docs.map(doc => `
    <div class="sig-doc-card card-stagger" onclick="openSigDoc(${doc.id})">
      <div class="sdc-icon" style="background:${doc.color}">${doc.icon}</div>
      <div>
        <div class="sdc-title">${doc.title}</div>
        <div class="sdc-meta">Envoyé le ${doc.sent} · Échéance ${doc.deadline}</div>
        <div class="sdc-signers">
          ${doc.signers.map(s=>`<div class="sdc-signer">
            <div class="sdc-signer-av" style="background:${s.color}">${s.av}</div>
            <div class="sdc-signer-name">${s.name.split(' ')[0]}</div>
            <span class="sdc-signer-check">${s.signed?'✅':'⏳'}</span>
          </div>`).join('')}
        </div>
      </div>
      <div>
        <div style="font-size:11px;color:var(--ink-mid);text-align:right;margin-bottom:6px">
          ${doc.signers.filter(s=>s.signed).length}/${doc.signers.length} signatures
        </div>
        <!-- Mini progress bar -->
        <div style="width:80px;height:5px;background:var(--border);border-radius:5px;overflow:hidden">
          <div style="height:100%;width:${Math.round(doc.signers.filter(s=>s.signed).length/doc.signers.length*100)}%;background:${doc.status==='complete'?'#22c55e':'var(--primary)'};border-radius:5px;transition:width .6s ease"></div>
        </div>
      </div>
      <span class="sig-status-badge ${statusMap[doc.status]}">${statusLabel[doc.status]}</span>
    </div>`).join('');

  document.getElementById('sigActivity').innerHTML = SIG_ACTIVITY.map(a=>`
    <div style="display:flex;gap:10px;padding:10px 0;border-bottom:1px solid var(--border);align-items:flex-start">
      <div style="width:28px;height:28px;border-radius:50%;background:${a.color}18;display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0">${a.icon}</div>
      <div style="flex:1"><div style="font-size:12.5px;color:var(--ink)">${a.text}</div><div style="font-size:10.5px;color:var(--ink-mid);margin-top:2px">${a.time}</div></div>
    </div>`).join('');

  // Animate doc cards stagger
  setTimeout(()=>{
    document.querySelectorAll('.sig-doc-card').forEach((c,i)=>{
      c.style.opacity='0';c.style.transform='translateY(12px)';
      setTimeout(()=>{c.style.transition='all .35s cubic-bezier(0.22,1,0.36,1)';c.style.opacity='1';c.style.transform='';},i*60);
    });
  },30);
}

function filterSigs(status, el) {
  sigFilter = status === sigFilter ? 'all' : status;
  document.querySelectorAll('.sig-step').forEach(s=>s.classList.remove('active-step'));
  if (sigFilter !== 'all') el.classList.add('active-step');
  renderSignature();
}

function openSigDoc(id) {
  const doc = SIG_DOCS.find(d=>d.id===id);
  toast(`📄 ${doc.title}`, 'info');
}

function sendForSignature() {
  closeModal('sendSignModal');
  toast('📤 Document envoyé · 2 signataires notifiés par email', 'success');
}

// ── Signature Pad ──
let sigCanvas, sigCtx, sigDrawing = false, sigHasSig = false;

function initSigPad() {
  sigCanvas = document.getElementById('sigCanvas');
  if (!sigCanvas) return;
  const container = document.getElementById('sigPadContainer');
  sigCanvas.width = container.offsetWidth || 500;
  sigCtx = sigCanvas.getContext('2d');
  sigCtx.strokeStyle = '#0f1117';
  sigCtx.lineWidth = 2.2;
  sigCtx.lineCap = 'round';
  sigCtx.lineJoin = 'round';

  const getPos = e => {
    const r = sigCanvas.getBoundingClientRect();
    const src = e.touches ? e.touches[0] : e;
    return {x:(src.clientX-r.left)*(sigCanvas.width/r.width), y:(src.clientY-r.top)*(sigCanvas.height/r.height)};
  };
  sigCanvas.onmousedown = sigCanvas.ontouchstart = e => {
    sigDrawing=true; const p=getPos(e);
    sigCtx.beginPath(); sigCtx.moveTo(p.x,p.y);
    document.getElementById('sigPadHint').style.opacity='0';
    e.preventDefault();
  };
  sigCanvas.onmousemove = sigCanvas.ontouchmove = e => {
    if(!sigDrawing) return;
    const p=getPos(e); sigCtx.lineTo(p.x,p.y); sigCtx.stroke(); sigCtx.beginPath(); sigCtx.moveTo(p.x,p.y);
    sigHasSig=true; e.preventDefault();
  };
  sigCanvas.onmouseup = sigCanvas.ontouchend = () => { sigDrawing=false; sigCtx.beginPath(); };
}

function clearSigPad() {
  if(!sigCtx) return;
  sigCtx.clearRect(0,0,sigCanvas.width,sigCanvas.height);
  sigHasSig=false;
  document.getElementById('sigPadHint').style.opacity='1';
}

function resetSigPad() { clearSigPad(); }

function switchSigTab(tab, el) {
  document.querySelectorAll('.btab').forEach(b=>b.classList.remove('active'));
  el.classList.add('active');
  document.getElementById('sigTabDraw').style.display = tab==='draw'?'block':'none';
  document.getElementById('sigTabType').style.display = tab==='type'?'block':'none';
  document.getElementById('sigTabUpload').style.display = tab==='upload'?'block':'none';
  if(tab==='draw') setTimeout(initSigPad,50);
}

function confirmSignature() {
  const legal = document.getElementById('legalCheck');
  const typedSig = document.getElementById('typedSig');
  const tabType = document.getElementById('tabType')?.classList.contains('active');
  if (!legal?.checked) { toast('⚠️ Veuillez accepter les conditions légales','warn'); return; }
  if (!sigHasSig && !tabType) { toast('⚠️ Veuillez apposer votre signature','warn'); return; }

  // Show success overlay
  const container = document.getElementById('sigPadContainer');
  if(container) {
    const overlay = document.createElement('div');
    overlay.className = 'sig-success-overlay';
    overlay.innerHTML = `
      <div class="sig-success-check">
        <svg class="sig-check-svg" viewBox="0 0 30 30" fill="none">
          <path d="M6 15 L12 21 L24 9" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="50" stroke-dashoffset="50">
            <animate attributeName="stroke-dashoffset" from="50" to="0" dur=".4s" fill="freeze"/>
          </path>
        </svg>
      </div>
      <div class="sig-success-text">Signature apposée !</div>
      <div class="sig-success-sub">Horodatage · ${new Date().toLocaleString('fr-FR')}</div>`;
    container.appendChild(overlay);
  }

  setTimeout(() => {
    closeModal('signPadModal');
    resetSigPad();
    toast('✅ Contrat signé et archivé · Certificat eIDAS émis', 'success');
    // Update doc status in data
    const doc = SIG_DOCS.find(d=>d.id===1);
    if(doc) { const s=doc.signers.find(s=>s.av==='A'); if(s) s.signed=true; }
    renderSignature();
  }, 1800);
}

// Init sig pad when modal opens
const _origOpenModal = openModal;
function openModal(id) {
  _origOpenModal(id);
  if(id==='signPadModal') setTimeout(initSigPad,100);
}

// ════════════════════════════════════════
// MICRO-ANIMATIONS ENGINE
// ════════════════════════════════════════
// Counter animation for stat numbers
function animateCounter(el, target, duration=800, prefix='', suffix='') {
  const start = 0, step = 16;
  const steps = Math.ceil(duration/step);
  let current = 0;
  const inc = target/steps;
  const timer = setInterval(()=>{
    current = Math.min(current+inc, target);
    el.textContent = prefix + (Number.isInteger(target) ? Math.round(current) : current.toFixed(1)) + suffix;
    if(current>=target) clearInterval(timer);
  }, step);
}

// Intersection Observer for stagger entrance
function observeCards() {
  const io = new IntersectionObserver((entries)=>{
    entries.forEach((entry,i)=>{
      if(entry.isIntersecting){
        const el = entry.target;
        el.style.opacity='0'; el.style.transform='translateY(16px)';
        setTimeout(()=>{
          el.style.transition='opacity .4s cubic-bezier(0.22,1,0.36,1), transform .4s cubic-bezier(0.22,1,0.36,1)';
          el.style.opacity='1'; el.style.transform='';
        }, i*50);
        io.unobserve(el);
      }
    });
  },{threshold:0.1});
  document.querySelectorAll('.card,.kpi-card,.transfer-card,.contract-card').forEach(c=>io.observe(c));
}

// ════════════════════════════════════════
// INIT
// ════════════════════════════════════════
renderDashboard();
renderLineItems();
renderUsers();

// Kick micro-animations
setTimeout(observeCards, 200);

// Animate dashboard stat counters on load
setTimeout(()=>{
  document.querySelectorAll('.stat-num').forEach(el=>{
    const txt = el.innerText.replace(/[^0-9.]/g,'');
    const num = parseFloat(txt);
    if(!isNaN(num) && num > 0) {
      const prefix = el.innerText.includes('€') ? '€' : '';
      animateCounter(el.querySelector('.c-accent')||el, num, 900, prefix);
    }
  });
}, 300);

// Mobile menu
if(window.innerWidth < 900) document.getElementById('menuBtn').style.display='flex';
window.addEventListener('resize',()=>{
  document.getElementById('menuBtn').style.display = window.innerWidth<900?'flex':'none';
});
</script>
</body>
</html>
