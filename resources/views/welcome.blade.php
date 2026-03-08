<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sore Sports Management — Agence de Management Sportif International</title>
<meta name="description" content="Sore Sports Management accompagne les clubs, équipes nationales et athlètes dans la structuration de leur carrière, la négociation stratégique et leur rayonnement international.">
<meta name="keywords" content="Management sportif, agent FIFA, carrière sportive, négociation contrat foot, événements sportifs, Afrique, Canada, Europe">
<meta property="og:title" content="Sore Sports Management — Agence de Management Sportif International">
<meta property="og:description" content="Sore Sports Management accompagne les clubs, équipes nationales et athlètes dans la structuration de leur carrière, la négociation stratégique et leur rayonnement international.">
<meta property="og:image" content="/images/logo-original.png">
<meta property="og:type" content="website">
<link rel="icon" type="image/svg+xml" href="/images/logo-ssm.svg">
<link rel="alternate icon" href="/favicon.ico">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --blue:       #0a6fc2;
  --blue-dark:  #0554a0;
  --blue-pale:  #e8f2fb;
  --orange:     #e07c00;
  --orange-pale:#fff4e6;
  --bg:         #f7f6f4;
  --white:      #ffffff;
  --ink:        #0f1117;
  --ink-2:      #1e2330;
  --ink-mid:    #4a5568;
  --ink-light:  #9aaabf;
  --border:     #e2e6ec;
  --border-s:   #c4cdd8;
}

html { scroll-behavior: smooth; }
body {
  background: var(--bg);
  color: var(--ink);
  font-family: 'Plus Jakarta Sans', sans-serif;
  overflow-x: hidden;
  cursor: none;
}

/* CURSOR */
.cur { position:fixed; width:8px; height:8px; background:var(--blue); border-radius:50%; pointer-events:none; z-index:9999; transform:translate(-50%,-50%); transition:width .15s,height .15s,background .2s; }
.cur-ring { position:fixed; width:32px; height:32px; border:1.5px solid var(--blue); border-radius:50%; pointer-events:none; z-index:9998; transform:translate(-50%,-50%); opacity:.5; transition:transform .2s ease-out,width .25s,height .25s,border-color .2s; }
body:has(a:hover,button:hover) .cur { width:14px;height:14px;background:var(--orange); }
body:has(a:hover,button:hover) .cur-ring { width:48px;height:48px;border-color:var(--orange);opacity:.4; }

/* NAV */
nav { position:fixed; top:0; left:0; right:0; z-index:100; display:flex; align-items:center; justify-content:space-between; padding:0 3.5rem; height:72px; transition:background .35s,border-color .35s,height .3s; border-bottom:1px solid transparent; }
nav.scrolled { background:rgba(255,255,255,.96); border-color:var(--border); height:62px; backdrop-filter:blur(12px); box-shadow: 0 4px 20px rgba(0,0,0,0.05); }

.nav-logo { display:flex; align-items:center; gap:.8rem; text-decoration:none; }
.logo-mark { width:36px; height:36px; position:relative; flex-shrink:0; }
.ld { width:14px; height:14px; transform:rotate(45deg); position:absolute; }
.ld1 { background:var(--blue); top:1px; left:1px; }
.ld2 { background:var(--orange); bottom:1px; right:1px; }
.logo-ssm { position:absolute; inset:0; display:flex; align-items:center; justify-content:center; font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:.65rem; color:#fff; z-index:1; letter-spacing:.04em; }
.logo-text-wrap { line-height:1.15; }
.logo-name { font-family:'Space Grotesk',sans-serif; font-size:.9rem; font-weight:700; color:#fff; letter-spacing:.02em; transition:color 0.3s; }
.logo-sub { font-size:.58rem; font-weight:600; color:var(--blue); letter-spacing:.15em; text-transform:uppercase; }

.nav-links { display:flex; align-items:center; gap:2.5rem; }
.nav-links a { font-size:.78rem; font-weight:500; color:rgba(255,255,255,0.85); text-decoration:none; transition:color .2s; position:relative; }
.nav-links a::after { content:''; position:absolute; bottom:-4px; left:0; right:0; height:2px; background:var(--blue); transform:scaleX(0); transform-origin:left; transition:transform .25s; }
.nav-links a:hover { color:#fff; }
.nav-links a:hover::after { transform:scaleX(1); }

/* NAV SCROLLED STATES */
nav.scrolled .logo-name { color:var(--ink); }
nav.scrolled .nav-links a { color:var(--ink-mid); }
nav.scrolled .nav-links a:hover { color:var(--ink); }

.nav-actions { display:flex; align-items:center; gap:1rem; }
.nav-outline-btn { border:1.5px solid rgba(255,255,255,0.3); color:#fff; padding:.5rem 1.2rem; font-size:.7rem; font-weight:700; letter-spacing:.06em; text-transform:uppercase; text-decoration:none; border-radius:4px; transition:border-color .2s,background .2s; backdrop-filter:blur(5px); }
.nav-outline-btn:hover { border-color:#fff; background:rgba(255,255,255,0.1); }
.nav-cta { background:var(--blue); color:#fff; padding:.5rem 1.2rem; font-size:.7rem; font-weight:700; letter-spacing:.06em; text-transform:uppercase; text-decoration:none; border-radius:4px; transition:background .2s,transform .15s; display:inline-flex; align-items:center; gap:.4rem; box-shadow:0 2px 10px rgba(10,111,194,0.3); }
.nav-cta:hover { background:var(--blue-dark); transform:translateY(-1px); }
/* SCROLLED STATES FOR BUTTONS */
nav.scrolled .nav-outline-btn { border-color:var(--border-s); color:var(--ink-mid); }
nav.scrolled .nav-outline-btn:hover { border-color:var(--blue); color:var(--blue); background:transparent; }

/* HERO */
.hero { min-height:100vh; display:flex; align-items:center; background-color: var(--ink); position:relative; overflow:hidden; }
.hero-slider { position:absolute; inset:0; z-index:0; }
.hero-slide { position:absolute; inset:0; background-size:cover; background-position:center; opacity:0; animation: sliderAnim 24s infinite; filter: brightness(0.9); }
.hero-slide:nth-child(1) { background-image: url('/images/hero-bg.png'); animation-delay: 0s; }
.hero-slide:nth-child(2) { background-image: url('/images/hero-slide-2.png'); animation-delay: 6s; }
.hero-slide:nth-child(3) { background-image: url('/images/sore-sports-real-2.jpg'); animation-delay: 12s; background-position: top center; }
.hero-slide:nth-child(4) { background-image: url('/images/hero-slide-3.png'); animation-delay: 18s; }
@keyframes sliderAnim {
  0% { opacity: 0; transform: scale(1.05); }
  5% { opacity: 1; transform: scale(1); }
  25% { opacity: 1; transform: scale(1); }
  32% { opacity: 0; transform: scale(1.05); }
  100% { opacity: 0; transform: scale(1.05); }
}
.hero::before { content:''; position:absolute; inset:0; background: linear-gradient(90deg, rgba(15,17,23,0.95) 0%, rgba(15,17,23,0.7) 45%, rgba(15,17,23,0.2) 100%); z-index:1; }
.hero-content { position:relative; z-index:2; padding:8rem 4.5rem; width:100%; max-width:1400px; margin:0 auto; display:flex; flex-direction:column; justify-content:center; pointer-events:none; }
.hero-btns > a { pointer-events:auto; }
.hero-eyebrow { display:inline-flex; align-items:center; gap:.6rem; background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.15); padding:.4rem 1.2rem; font-size:.65rem; font-weight:700; letter-spacing:.2em; text-transform:uppercase; color:#fff; border-radius:30px; margin-bottom:2.5rem; width:fit-content; opacity:0; animation:fadeUp .7s .3s ease forwards; backdrop-filter:blur(10px); }
.hero-eyebrow-dot { width:8px; height:8px; background:var(--orange); border-radius:50%; box-shadow: 0 0 10px rgba(224,124,0,0.6); }
h1.hero-title { font-family:'Playfair Display',serif; font-size:clamp(3.5rem,6vw,6.5rem); font-weight:400; line-height:1.05; letter-spacing:-.02em; color:#fff; margin-bottom:2rem; max-width:850px; opacity:0; animation:fadeUp .8s .45s ease forwards; text-shadow: 0 4px 20px rgba(0,0,0,0.4); }
h1.hero-title em { font-style:italic; color:var(--orange); }
h1.hero-title .ot { font-style:normal; color:#fff; }
.hero-desc { font-size:1.1rem; line-height:1.75; color:rgba(255,255,255,0.85); max-width:550px; margin-bottom:3.5rem; opacity:0; animation:fadeUp .7s .6s ease forwards; font-weight:400; text-shadow: 0 2px 10px rgba(0,0,0,0.4); }
.hero-btns { display:flex; gap:1.2rem; opacity:0; animation:fadeUp .7s .75s ease forwards; }
.btn-blue { background:var(--blue); color:#fff; padding:1.1rem 2.5rem; font-size:.85rem; font-weight:700; letter-spacing:.07em; text-transform:uppercase; text-decoration:none; cursor:none; transition:background .3s,transform .2s, box-shadow .3s; display:inline-flex; align-items:center; gap:0.6rem; border-radius:4px; box-shadow: 0 4px 15px rgba(10,111,194,0.3); }
.btn-blue::after { content:'↗'; font-size:1.1em; transition:transform 0.3s; }
.btn-blue:hover { background:var(--blue-dark); transform:translateY(-3px); box-shadow: 0 6px 20px rgba(10,111,194,0.4); }
.btn-blue:hover::after { transform:translate(3px, -3px); }
.btn-outline { border:1.5px solid rgba(255,255,255,0.3); color:#fff; padding:1.1rem 2.5rem; font-size:.85rem; font-weight:700; letter-spacing:.07em; text-transform:uppercase; text-decoration:none; cursor:none; transition:border-color .3s,color .3s, background .3s; border-radius:4px; backdrop-filter:blur(5px); }
.btn-outline:hover { border-color:#fff; background:rgba(255,255,255,0.1); }
.hero-scroll { position:absolute; bottom:2.5rem; left:4.5rem; display:flex; flex-direction:column; align-items:center; gap:.8rem; font-size:.6rem; font-weight:700; letter-spacing:.25em; text-transform:uppercase; color:rgba(255,255,255,0.5); opacity:0; animation:fadeUp 1s 1.5s ease forwards; z-index:2; }
.hero-scroll-line { width:1px; height:45px; background:linear-gradient(to bottom, rgba(255,255,255,0.5), transparent); animation:scrollLine 2s ease-in-out infinite; }
@keyframes scrollLine { 0% { transform:scaleY(0); transform-origin:top; } 50% { transform:scaleY(1); transform-origin:top; } 50.1% { transform:scaleY(1); transform-origin:bottom; } 100% { transform:scaleY(0); transform-origin:bottom; } }
@keyframes fadeUp { from{opacity:0;transform:translateY(22px)} to{opacity:1;transform:translateY(0)} }
@keyframes fadeIn { to{opacity:1} }

/* REVEAL ON SCROLL */
.r { opacity: 0; transform: translateY(40px); transition: opacity 1s cubic-bezier(.16,1,.3,1), transform 1s cubic-bezier(.16,1,.3,1); will-change: transform, opacity; }
.r.v { opacity: 1; transform: translateY(0); }
.d1 { transition-delay: .15s; }
.d2 { transition-delay: .3s; }
.d3 { transition-delay: .45s; }

/* STRIPE */
.stripe { height:5px; background:linear-gradient(90deg,var(--blue) 0%,var(--blue) 65%,var(--orange) 65%,var(--orange) 100%); }

/* TICKER */
.ticker { background:var(--blue); overflow:hidden; padding:.9rem 0; }
.ticker-track { display:flex; width:max-content; animation:tick 26s linear infinite; }
.t-item { display:flex; align-items:center; gap:2.5rem; padding:0 2.5rem; font-size:.63rem; font-weight:700; letter-spacing:.18em; text-transform:uppercase; color:rgba(255,255,255,.82); white-space:nowrap; }
.t-sep { color:rgba(255,255,255,.35); font-size:.45rem; }
@keyframes tick { from{transform:translateX(0)} to{transform:translateX(-50%)} }

/* SECTION UTILS */
.stag { display:inline-flex; align-items:center; gap:.5rem; font-size:.62rem; font-weight:700; letter-spacing:.2em; text-transform:uppercase; color:var(--blue); margin-bottom:1.2rem; }
.stag::before { content:''; width:22px; height:2px; background:var(--blue); }
.sec-title { font-family:'Playfair Display',serif; font-size:clamp(2rem,4vw,3.4rem); font-weight:400; line-height:1.1; color:var(--ink); letter-spacing:-.01em; }
.sec-title em { font-style:italic; color:var(--blue); }
.sec-title .ot { font-style:italic; color:var(--orange); }

/* STATS */
.stats { background:var(--white); display:grid; grid-template-columns:repeat(4,1fr); border-bottom:1px solid var(--border); }
.stat { padding:3.5rem 3rem; border-right:1px solid var(--border); position:relative; overflow:hidden; transition:background .3s; }
.stat:last-child { border-right:none; }
.stat:hover { background:var(--bg); }
.stat::after { content:''; position:absolute; bottom:0; left:0; width:100%; height:3px; background:var(--c,var(--blue)); transform:scaleX(0); transform-origin:left; transition:transform .4s cubic-bezier(.16,1,.3,1); }
.stat:hover::after { transform:scaleX(1); }
.stat-val { font-family:'Playfair Display',serif; font-size:3.5rem; font-weight:600; line-height:1; color:var(--c,var(--blue)); margin-bottom:.5rem; }
.stat-lbl { font-size:.75rem; font-weight:500; color:var(--ink-mid); line-height:1.5; }

/* ABOUT */
.about { display:grid; grid-template-columns:1fr 1fr; background:var(--white); border-bottom:1px solid var(--border); }
.about-l { padding:8rem 4.5rem 8rem 3.5rem; border-right:1px solid var(--border); }
.about-p { font-size:.95rem; line-height:1.85; color:var(--ink-mid); margin-bottom:1.5rem; margin-top:2rem; }
.ab-bars { margin-top:2.5rem; display:flex; flex-direction:column; gap:1.4rem; }
.bar-meta { display:flex; justify-content:space-between; margin-bottom:.45rem; }
.bar-name { font-size:.76rem; font-weight:600; color:var(--ink); }
.bar-pct { font-size:.76rem; font-weight:700; }
.bar-bg { height:3px; background:var(--border); }
.bar-fill { height:100%; transition:width 1.4s cubic-bezier(.16,1,.3,1); }

.about-r { background:var(--bg); display:flex; flex-direction:column; }
.about-top { flex:1.2; background: url('/images/about-real.png') center/cover no-repeat; position:relative; overflow:hidden; display:flex; align-items:flex-end; padding:3.5rem; }
.about-top::before { content:''; position:absolute; inset:0; background:linear-gradient(135deg,rgba(10,111,194,.6),rgba(5,84,160,.85)); mix-blend-mode:multiply; }
.about-wm { display:none; }
.about-badge { position:relative; z-index:1; }
.about-badge-num { font-family:'Playfair Display',serif; font-size:3.5rem; font-weight:700; color:#fff; line-height:1; }
.about-badge-lbl { font-size:.68rem; font-weight:600; color:rgba(255,255,255,.55); letter-spacing:.12em; text-transform:uppercase; margin-top:.3rem; }
.about-bottom { display:grid; grid-template-columns:1fr 1fr; }
.ab-cell { padding:2.5rem 3rem; border-top:1px solid var(--border); }
.ab-cell:first-child { border-right:1px solid var(--border); }
.ab-num { font-family:'Playfair Display',serif; font-size:2.8rem; font-weight:600; line-height:1; margin-bottom:.35rem; }
.ab-lbl { font-size:.72rem; font-weight:500; color:var(--ink-mid); line-height:1.45; }

/* SERVICES */
.services { padding:8rem 3.5rem; background:var(--bg); border-bottom:1px solid var(--border); overflow: hidden; }
.svc-head { display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:4rem; }
.svc-container-wrap { display: flex; justify-content: center; align-items: center; min-height: 550px; padding: 2rem 0; }
.svc-stack-container { position: relative; width: 380px; height: 480px; perspective: 1500px; margin: 0 auto; }
.svc { position: absolute; top:0; left:0; width:100%; height:100%; background:var(--white); padding:3rem 2.5rem 2.5rem; cursor:pointer; border-radius:16px; border:1px solid var(--border); box-shadow:0 10px 40px rgba(10,111,194,0.08); display:flex; flex-direction:column; justify-content:flex-start; transform-origin:center 80%; transition:transform 0.6s cubic-bezier(0.23,1,0.32,1), box-shadow 0.6s cubic-bezier(0.23,1,0.32,1), filter 0.6s ease, opacity 0.6s ease; will-change:transform,opacity; }
.svc:hover { box-shadow: 0 15px 50px rgba(10,111,194,0.12); }
.svc-bar { width:36px; height:4px; background:var(--c,var(--blue)); margin-bottom:2rem; transition:width .4s cubic-bezier(.16,1,.3,1); }
.svc:hover .svc-bar { width:66px; }
.svc-num { font-size:.6rem; font-weight:700; letter-spacing:.2em; color:var(--ink-light); margin-bottom:1.5rem; }
.svc-icon { width:34px; height:34px; color:var(--c,var(--blue)); margin-bottom:1.5rem; flex-shrink:0; }
.svc-icon svg { width:100%; height:100%; }
.svc-title { font-family:'Playfair Display',serif; font-size:1.4rem; font-weight:600; color:var(--ink); margin-bottom:.9rem; line-height:1.2; }
.svc-desc { font-size:.85rem; color:var(--ink-mid); line-height:1.72; flex-grow:1; }
.svc-more { display:inline-flex; align-items:center; gap:.4rem; margin-top:1.8rem; font-size:.75rem; font-weight:800; letter-spacing:.09em; text-transform:uppercase; color:var(--blue); text-decoration:none; transition:gap .3s cubic-bezier(0.16, 1, 0.3, 1), color .2s; cursor:pointer; background:none; border:none; padding:0; font-family:inherit; }
.svc-more:hover { gap:.8rem; color: var(--blue-dark); text-shadow: 0 2px 4px rgba(10,111,194,0.15); }
.svc.throw-out { animation: svcFlyOutLeft 0.6s cubic-bezier(0.215, 0.61, 0.355, 1) forwards; pointer-events:none; }
.svc.no-transition { transition: none !important; }
@keyframes svcFlyOutLeft { 0% { transform: scale(1) translateY(0) rotate(0); opacity: 1; } 100% { transform: translate(-120%, -100px) rotate(-20deg); opacity: 0; } }

/* MODALS */
dialog.svc-modal { margin:auto; padding:3rem; border:none; border-radius:12px; background:#fff; max-width:600px; box-shadow:0 20px 40px rgba(0,0,0,0.2); opacity: 0; transform: scale(0.95); transition: opacity 0.3s cubic-bezier(0.16, 1, 0.3, 1), transform 0.3s cubic-bezier(0.16, 1, 0.3, 1); cursor: auto; }
dialog.svc-modal[open] { opacity: 1; transform: scale(1); }
dialog.svc-modal * { cursor: auto; }
dialog.svc-modal a, dialog.svc-modal button, dialog.svc-modal [role="button"] { cursor: pointer; }
dialog.svc-modal::backdrop { background:rgba(15,17,23,0); backdrop-filter:blur(0px); transition: background 0.3s ease, backdrop-filter 0.3s ease; cursor: auto; }
dialog.svc-modal[open]::backdrop { background:rgba(15,17,23,0.7); backdrop-filter:blur(8px); cursor: auto; }
/* Hide custom cursor dots when any dialog is open so native cursor takes over */
body:has(dialog[open]) .cur,
body:has(dialog[open]) .cur-ring { opacity: 0; pointer-events: none; }
.modal-close { position:absolute; top:1.5rem; right:1.5rem; background:none; border:none; font-size:1.5rem; cursor:pointer; color:var(--ink-light); transition:color .2s; }
.modal-close:hover { color:var(--ink); }
.modal-title { font-family:'Playfair Display',serif; font-size:1.8rem; font-weight:700; color:var(--ink); margin-bottom:1rem; }
.modal-body { font-size:1rem; color:var(--ink-mid); line-height:1.8; margin-bottom:2rem; }


/* WHY */
.why { display:grid; grid-template-columns:1fr 1fr; background:var(--white); border-bottom:1px solid var(--border); }
.why-l { padding:8rem 4.5rem 8rem 3.5rem; border-right:1px solid var(--border); }
.why-intro { font-size:.94rem; line-height:1.82; color:var(--ink-mid); margin:1.5rem 0 2.5rem; }
.why-list { display:flex; flex-direction:column; }
.why-row { display:grid; grid-template-columns:44px 1fr; gap:1.5rem; padding:1.8rem 0; border-bottom:1px solid var(--border); }
.why-row:first-child { border-top:1px solid var(--border); }
.why-n { font-family:'Playfair Display',serif; font-size:1.3rem; font-weight:600; color:var(--border-s); transition:color .2s; line-height:1.4; }
.why-row:hover .why-n { color:var(--blue); }
.why-t { font-size:.88rem; font-weight:700; color:var(--ink); margin-bottom:.3rem; }
.why-d { font-size:.82rem; color:var(--ink-mid); line-height:1.65; }

.why-r { display:flex; flex-direction:column; }
.why-visual { flex:1; background: url('/images/why.png') center/cover no-repeat; position:relative; overflow:hidden; display:flex; align-items:flex-end; padding:4rem; min-height:400px; }
.why-visual::before { content:''; position:absolute; inset:0; background:linear-gradient(to top, rgba(15,17,23,0.95), rgba(15,17,23,0.3)); }
.why-quote { position:relative; z-index:1; font-family:'Playfair Display',serif; font-size:1.6rem; font-weight:400; font-style:italic; color:rgba(255,255,255,.9); line-height:1.5; max-width:320px; }
.why-quote strong { color:var(--orange); font-weight:700; font-style:normal; }
.why-bottom-bar { padding:3rem 4rem; background:var(--blue); display:flex; justify-content:space-between; align-items:center; }
.wbb-item {}
.wbb-lbl { font-size:.62rem; font-weight:700; letter-spacing:.15em; text-transform:uppercase; color:rgba(255,255,255,.5); }
.wbb-val { font-family:'Playfair Display',serif; font-size:2rem; font-weight:600; color:#fff; margin-top:.15rem; }
.wbb-cta { background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.25); color:#fff; padding:.65rem 1.5rem; font-size:.7rem; font-weight:700; letter-spacing:.1em; text-transform:uppercase; text-decoration:none; cursor:none; transition:background .2s; }
.wbb-cta:hover { background:rgba(255,255,255,.22); }

/* PROCESS */
.process { padding:8rem 3.5rem; background:var(--bg); border-bottom:1px solid var(--border); }
.proc-head { margin-bottom:4.5rem; }
.proc-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:2px; background:var(--border); }
.proc-step { background:var(--white); padding:4rem 3rem; position:relative; overflow:hidden; }
.proc-ltr { font-family:'Playfair Display',serif; font-size:11rem; font-weight:700; line-height:1; color:var(--bg); position:absolute; top:-1.5rem; right:1rem; pointer-events:none; }
.proc-num { font-size:.6rem; font-weight:700; letter-spacing:.22em; text-transform:uppercase; color:var(--blue); margin-bottom:2.5rem; }
.proc-title { font-family:'Playfair Display',serif; font-size:1.6rem; font-weight:600; color:var(--ink); margin-bottom:1.2rem; line-height:1.2; }
.proc-desc { font-size:.85rem; color:var(--ink-mid); line-height:1.75; }

/* DISCIPLINES */
.disciplines { background:var(--white); border-bottom:1px solid var(--border); padding:8rem 3.5rem; }
.disc-head { margin-bottom:3rem; }
.disc-pills { display:flex; flex-wrap:wrap; gap:.7rem; }
.pill { padding:.6rem 1.4rem; border:1.5px solid var(--border); font-size:.74rem; font-weight:600; letter-spacing:.05em; color:var(--ink-mid); cursor:none; transition:border-color .2s,color .2s,background .2s; }
.pill:hover,.pill.on { border-color:var(--blue); color:var(--blue); background:var(--blue-pale); }

/* CALLOUT */
.callout { background:var(--ink-2); padding:7rem 3.5rem; position:relative; overflow:hidden; border-bottom:1px solid var(--border); }
.callout::before { content:''; position:absolute; inset:0; background:repeating-linear-gradient(-45deg,rgba(10,111,194,.04) 0,rgba(10,111,194,.04) 1px,transparent 1px,transparent 28px); }
.callout-in { position:relative; z-index:1; max-width:880px; }
.callout-tag { display:inline-flex; align-items:center; gap:.5rem; font-size:.6rem; font-weight:700; letter-spacing:.2em; text-transform:uppercase; color:rgba(255,255,255,.3); margin-bottom:1.5rem; }
.callout-tag::before { content:''; width:20px; height:1px; background:rgba(255,255,255,.3); }
.callout-q { font-family:'Playfair Display',serif; font-size:clamp(1.8rem,3.5vw,3rem); font-weight:400; line-height:1.45; color:rgba(255,255,255,.82); margin-bottom:2.5rem; }
.callout-q strong { color:#fff; font-weight:700; font-style:italic; }
.callout-sig { font-size:.7rem; font-weight:600; letter-spacing:.14em; text-transform:uppercase; color:rgba(255,255,255,.35); }

/* TEAM */
.team { padding:8rem 3.5rem; background:var(--bg); border-bottom:1px solid var(--border); }
.team-head { margin-bottom:4rem; }
.team-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:2px; background:var(--border); }
.tm { background:var(--white); overflow:hidden; cursor:none; transition:background .3s, transform .5s cubic-bezier(.16,1,.3,1), box-shadow .5s cubic-bezier(.16,1,.3,1); }
.tm:hover { background:#fff; transform:translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
.tm-photo { aspect-ratio:4/5; position:relative; overflow:hidden; background:linear-gradient(160deg,#1e2330 0%,#0f1117 100%); display:flex; align-items:center; justify-content:center; transition:transform .6s cubic-bezier(.16,1,.3,1); }
.tm:hover .tm-photo { transform: scale(1.05); }
.tm-init { font-family:'Playfair Display',serif; font-size:5rem; font-weight:600; color:rgba(10,111,194,.18); user-select:none; }
.tm-ov { position:absolute; inset:0; background:linear-gradient(to top,rgba(15,17,23,.85) 0%,transparent 50%); }
.tm-tag-wrap { position:absolute; bottom:1.5rem; left:1.5rem; z-index:1; }
.tm-tag { display:inline-block; padding:.28rem .8rem; font-size:.58rem; font-weight:700; letter-spacing:.15em; text-transform:uppercase; color:#fff; }
.tm-info { padding:1.8rem 2.5rem; border-top:1px solid var(--border); }
.tm-name { font-size:1rem; font-weight:700; color:var(--ink); margin-bottom:.2rem; }
.tm-role { font-size:.7rem; font-weight:600; color:var(--blue); letter-spacing:.06em; text-transform:uppercase; }

/* FAQ */
.faq { background:var(--white); border-bottom:1px solid var(--border); display:grid; grid-template-columns:2fr 3fr; }
.faq-l { padding:8rem 4rem 8rem 3.5rem; border-right:1px solid var(--border); position:relative; overflow:hidden; }
.faq-l::after { content:'?'; font-family:'Playfair Display',serif; font-size:18rem; font-weight:700; color:rgba(10,111,194,.04); line-height:1; position:absolute; bottom:-3rem; left:1.5rem; pointer-events:none; }
.faq-intro { font-size:.9rem; line-height:1.78; color:var(--ink-mid); margin-top:1.5rem; }
.faq-r { padding:6rem 3.5rem; }
.faq-list {}
.faq-item { border-bottom:1px solid var(--border); }
.faq-q { display:flex; justify-content:space-between; align-items:center; padding:1.8rem 0; cursor:none; font-size:.9rem; font-weight:600; color:var(--ink); transition:color .2s; gap:1rem; }
.faq-q:hover { color:var(--blue); }
.faq-ico { width:28px; height:28px; border:1.5px solid var(--border-s); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:1rem; color:var(--blue); flex-shrink:0; transition:transform .3s,background .2s,border-color .2s; }
.faq-item.open .faq-ico { transform:rotate(45deg); background:var(--blue); border-color:var(--blue); color:#fff; }
.faq-a { font-size:.86rem; color:var(--ink-mid); line-height:1.82; max-height:0; overflow:hidden; transition:max-height .4s ease,padding .3s; }
.faq-item.open .faq-a { max-height:200px; padding-bottom:1.8rem; }

/* CONTACT */
.contact { display:grid; grid-template-columns:1fr 1fr; background:var(--bg); border-bottom:1px solid var(--border); }
.contact-l { padding:8rem 4.5rem 8rem 3.5rem; background:var(--white); border-right:1px solid var(--border); }
.contact-title { font-family:'Playfair Display',serif; font-size:clamp(2rem,4vw,3.5rem); font-weight:400; line-height:1.1; margin:1.2rem 0 1.5rem; }
.contact-title em { font-style:italic; color:var(--blue); }
.contact-intro { font-size:.9rem; line-height:1.8; color:var(--ink-mid); margin-bottom:2.5rem; }
.info-list { display:flex; flex-direction:column; }
.info-row { display:flex; gap:1.2rem; align-items:flex-start; padding:1.4rem 0; border-bottom:1px solid var(--border); }
.info-row:first-child { border-top:1px solid var(--border); }
.info-ico { width:36px; height:36px; background:var(--blue-pale); display:flex; align-items:center; justify-content:center; font-size:.88rem; flex-shrink:0; }
.info-lbl { font-size:.6rem; font-weight:700; letter-spacing:.15em; text-transform:uppercase; color:var(--ink-light); margin-bottom:.2rem; }
.info-val { font-size:.86rem; font-weight:500; color:var(--ink); }
.socials { display:flex; gap:.6rem; margin-top:2.5rem; }
.soc { width:38px; height:38px; border:1.5px solid var(--border); display:flex; align-items:center; justify-content:center; font-size:.7rem; font-weight:700; color:var(--ink-mid); text-decoration:none; cursor:none; transition:border-color .2s,color .2s,background .2s; }
.soc:hover { border-color:var(--blue); color:var(--blue); background:var(--blue-pale); }

.contact-r { padding:6rem 3.5rem; }
.avail { display:inline-flex; align-items:center; gap:.5rem; background:var(--blue-pale); padding:.32rem .9rem; font-size:.62rem; font-weight:700; letter-spacing:.14em; text-transform:uppercase; color:var(--blue); margin-bottom:2rem; }
.avail-dot { width:6px; height:6px; background:#22c55e; border-radius:50%; animation:pulse 2s infinite; }
@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.3} }
.f-label { font-size:.63rem; font-weight:700; letter-spacing:.14em; text-transform:uppercase; color:var(--ink-mid); display:block; margin-bottom:.45rem; }
.f-row { display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:1rem; }
.f-full { margin-bottom:1rem; }
.f-in,.f-ta { width:100%; background:var(--bg); border:1.5px solid var(--border); color:var(--ink); padding:.82rem 1rem; font-family:'Plus Jakarta Sans',sans-serif; font-size:.88rem; outline:none; transition:border-color .2s; }
.f-in:focus,.f-ta:focus { border-color:var(--blue); background:#fff; }
.f-ta { resize:vertical; min-height:130px; }
.f-btn { width:100%; margin-top:1.5rem; background:var(--blue); color:#fff; border:none; padding:1rem; font-family:'Plus Jakarta Sans',sans-serif; font-size:.78rem; font-weight:700; letter-spacing:.1em; text-transform:uppercase; cursor:none; transition:background .2s; }
.f-btn:hover { background:var(--blue-dark); }

/* MULTI-STEP FORM */
.form-steps { display:flex; gap:0; margin-bottom:2rem; position:relative; }
.form-steps::before { content:''; position:absolute; top:17px; left:0; right:0; height:2px; background:var(--border); z-index:0; }
.step-indicator { flex:1; display:flex; flex-direction:column; align-items:center; gap:.5rem; position:relative; z-index:1; }
.step-circle { width:36px; height:36px; border-radius:50%; background:var(--border); color:var(--ink-light); display:flex; align-items:center; justify-content:center; font-size:.72rem; font-weight:700; transition:background .3s,color .3s,box-shadow .3s; }
.step-indicator.active .step-circle { background:var(--blue); color:#fff; box-shadow:0 0 0 4px var(--blue-pale); }
.step-indicator.done .step-circle { background:var(--blue); color:#fff; }
.step-label { font-size:.58rem; font-weight:600; letter-spacing:.08em; text-transform:uppercase; color:var(--ink-light); text-align:center; transition:color .3s; }
.step-indicator.active .step-label { color:var(--blue); }
.step-indicator.done .step-label { color:var(--blue); }
.form-step-panel { display:none; animation:stepFadeIn .35s ease forwards; }
.form-step-panel.active { display:block; }
@keyframes stepFadeIn { from{opacity:0;transform:translateY(8px)} to{opacity:1;transform:translateY(0)} }
.request-type-grid { display:grid; grid-template-columns:1fr 1fr; gap:.75rem; margin-bottom:1.5rem; }
.request-type-btn { display:flex; flex-direction:column; align-items:flex-start; gap:.4rem; padding:1.1rem 1.2rem; border:1.5px solid var(--border); background:var(--bg); cursor:pointer; font-family:inherit; transition:border-color .2s,background .2s; text-align:left; border-radius:4px; }
.request-type-btn:hover { border-color:var(--blue); background:var(--blue-pale); }
.request-type-btn.selected { border-color:var(--blue); background:var(--blue-pale); }
.request-type-btn .rt-icon { font-size:1.4rem; }
.request-type-btn .rt-title { font-size:.78rem; font-weight:700; color:var(--ink); }
.request-type-btn .rt-desc { font-size:.65rem; color:var(--ink-mid); line-height:1.4; }
.form-nav-btns { display:flex; gap:.75rem; margin-top:1.5rem; }
.f-btn-back { flex:1; background:transparent; border:1.5px solid var(--border); color:var(--ink-mid); padding:.9rem; font-family:inherit; font-size:.75rem; font-weight:700; letter-spacing:.08em; text-transform:uppercase; cursor:pointer; transition:border-color .2s,color .2s; }
.f-btn-back:hover { border-color:var(--blue); color:var(--blue); }
.f-btn-next { flex:2; background:var(--blue); color:#fff; border:none; padding:.9rem; font-family:inherit; font-size:.75rem; font-weight:700; letter-spacing:.1em; text-transform:uppercase; cursor:pointer; transition:background .2s; }
.f-btn-next:hover { background:var(--blue-dark); }

/* VISION ENHANCED */
.vision { background:var(--ink-2); position:relative; overflow:hidden; border-bottom:1px solid var(--border); }
.vision-parallax-bg { position:absolute; inset:-20%; background: url('/images/hero-slide-2.png') center/cover no-repeat; opacity:.07; transform:translateY(0); will-change:transform; }
.vision-in { position:relative; z-index:2; display:grid; grid-template-columns:1fr 1fr; min-height:520px; }
.vision-l { padding:8rem 4.5rem 8rem 3.5rem; display:flex; flex-direction:column; justify-content:center; border-right:1px solid rgba(255,255,255,.08); }
.vision-tag { display:inline-flex; align-items:center; gap:.5rem; font-size:.6rem; font-weight:700; letter-spacing:.2em; text-transform:uppercase; color:rgba(255,255,255,.4); margin-bottom:1.5rem; }
.vision-tag::before { content:''; width:20px; height:1px; background:rgba(255,255,255,.3); }
.vision-title { font-family:'Playfair Display',serif; font-size:clamp(2rem,3.5vw,3rem); font-weight:400; line-height:1.3; color:#fff; margin-bottom:1.5rem; }
.vision-title strong { color:var(--orange); font-weight:700; font-style:italic; }
.vision-body { font-size:.92rem; line-height:1.85; color:rgba(255,255,255,.65); margin-bottom:2rem; max-width:420px; }
.vision-sig { font-size:.7rem; font-weight:600; letter-spacing:.14em; text-transform:uppercase; color:rgba(255,255,255,.3); }
.vision-r { display:grid; grid-template-columns:1fr 1fr; gap:1px; background:rgba(255,255,255,.06); }
.vision-card { padding:3rem 2.5rem; background:rgba(255,255,255,.02); display:flex; flex-direction:column; gap:1rem; transition:background .3s; border-bottom:1px solid rgba(255,255,255,.06); }
.vision-card:hover { background:rgba(255,255,255,.05); }
.vision-card-icon { font-size:2rem; }
.vision-card-num { font-family:'Playfair Display',serif; font-size:2.5rem; font-weight:700; color:var(--orange); line-height:1; }
.vision-card-label { font-size:.72rem; font-weight:600; color:rgba(255,255,255,.5); letter-spacing:.1em; text-transform:uppercase; }
.vision-card-desc { font-size:.78rem; color:rgba(255,255,255,.4); line-height:1.6; }
.vision-bottom { grid-column:1/-1; padding:2.5rem 3.5rem; background:rgba(10,111,194,.08); border-top:1px solid rgba(10,111,194,.2); display:flex; align-items:center; justify-content:space-between; }
.vision-bottom-text { font-family:'Playfair Display',serif; font-size:1rem; color:rgba(255,255,255,.6); font-style:italic; }
.vision-bottom-cta { background:var(--orange); color:#fff; padding:.65rem 1.6rem; font-size:.7rem; font-weight:700; letter-spacing:.1em; text-transform:uppercase; text-decoration:none; border-radius:4px; transition:background .2s; }
.vision-bottom-cta:hover { background:#c46d00; }

/* PARALLAX SECTIONS */
.parallax-hero { background-attachment: fixed; }
.section-parallax { position:relative; overflow:hidden; }
.parallax-layer { position:absolute; inset:-15%; will-change:transform; background-size:cover; background-position:center; }

/* BACK TO TOP */
.back-to-top { position:fixed; bottom:2.5rem; right:2.5rem; width:48px; height:48px; background:var(--blue); color:#fff; border:none; border-radius:50%; display:flex; align-items:center; justify-content:center; cursor:pointer; z-index:200; opacity:0; visibility:hidden; transform:translateY(20px); transition:opacity .3s,visibility .3s,transform .3s,background .2s,box-shadow .3s; box-shadow:0 4px 20px rgba(10,111,194,0.35); }
.back-to-top.visible { opacity:1; visibility:visible; transform:translateY(0); }
.back-to-top:hover { background:var(--blue-dark); box-shadow:0 6px 25px rgba(10,111,194,0.5); transform:translateY(-3px); }
.back-to-top svg { pointer-events:none; }

/* FOOTER */

footer { background:var(--ink); }
.footer-top { display:grid; grid-template-columns:1.8fr 1fr 1fr 1fr; border-bottom:1px solid rgba(255,255,255,.07); }
.fcol { padding:5rem 3.5rem; border-right:1px solid rgba(255,255,255,.06); }
.fcol:last-child { border-right:none; }
.fbrand { font-family:'Playfair Display',serif; font-size:1.5rem; font-weight:400; color:#fff; line-height:1.2; margin-bottom:1.2rem; }
.fbrand span { font-style:italic; color:var(--blue); }
.ftagline { font-size:.82rem; line-height:1.75; color:rgba(255,255,255,.45); max-width:240px; }
.fcol-title { font-size:.6rem; font-weight:700; letter-spacing:.22em; text-transform:uppercase; color:rgba(255,255,255,.28); margin-bottom:1.8rem; }
.flinks { display:flex; flex-direction:column; gap:.85rem; }
.flinks a { font-size:.82rem; color:rgba(255,255,255,.5); text-decoration:none; transition:color .2s; }
.flinks a:hover { color:#fff; }
.footer-bottom { padding:1.8rem 3.5rem; display:flex; justify-content:space-between; align-items:center; }
.fcopy { font-size:.7rem; color:rgba(255,255,255,.28); }
.fcerts { display:flex; gap:1.2rem; }
.fcert { font-size:.6rem; font-weight:700; letter-spacing:.14em; text-transform:uppercase; color:var(--blue); border:1px solid rgba(10,111,194,.3); padding:.22rem .7rem; }

/* REVEAL */
.r { opacity:0; transform:translateY(26px); transition:opacity .72s ease,transform .72s cubic-bezier(.16,1,.3,1); }
.r.v { opacity:1; transform:translateY(0); }
.d1{transition-delay:.08s}.d2{transition-delay:.16s}.d3{transition-delay:.24s}.d4{transition-delay:.32s}

/* ============================================
   FROM CARD STACK: Services Card Stack Effect
   ============================================ */
/* The layout and animations have been merged into .svc above */

/* ============================================
   FROM SCHOOL FORM: Floating Sports Icons BG
   ============================================ */
.float-sports-bg {
  position: absolute;
  inset: 0;
  pointer-events: none;
  overflow: hidden;
  z-index: 1;
}
.fsport {
  position: absolute;
  font-size: 2rem;
  opacity: .08;
  animation: floatySport ease-in-out infinite alternate;
  will-change: transform;
  user-select: none;
}
@keyframes floatySport {
  0%   { transform: translateY(0px) rotate(0deg); }
  100% { transform: translateY(-28px) rotate(14deg); }
}

/* ============================================
   FROM SCHOOL FORM: Enhanced Input Focus
   ============================================ */
.f-in:focus, .f-ta:focus {
  border-color: var(--blue) !important;
  background: #fff !important;
  box-shadow: 0 0 0 3px rgba(10, 111, 194, 0.12) !important;
  outline: none;
}
select.f-in { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%234a5568' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 1rem center; padding-right: 2.5rem; }
/* Input error state */
.f-in.f-error { border-color: #ef4444 !important; background: #fef2f2 !important; }
/* Form success message */
.f-success-msg { display:none; margin-top:1rem; padding:1rem 1.2rem; background:#ecfdf5; color:#059669; border:1px solid #a7f3d0; border-radius:6px; font-size:.84rem; font-weight:600; text-align:center; }
.f-success-msg.show { display:block; animation: stepFadeIn .4s ease forwards; }

/* ============================================
   MOBILE RESPONSIVENESS & TOUCH
   ============================================ */
/* Hide custom cursor on touch devices */
@media (hover: none) and (pointer: coarse) {
  .cur, .cur-ring { display: none !important; }
  * { cursor: auto !important; }
}

/* Hamburger toggle */
.menu-toggle { display:none; background:none; border:none; cursor:pointer; padding:.5rem; z-index:200; }
.menu-toggle span { display:block; width:24px; height:2px; background:var(--ink); margin-bottom:5px; transition:transform .3s, opacity .3s; }
.menu-toggle span:last-child { margin-bottom:0; }

@media (max-width: 1024px) {
  nav { padding: 0 2rem; }
  .hero-content { padding: 8rem 2rem; }
  .about, .why, .faq, .contact, .vision-in { grid-template-columns: 1fr; }
  .about-l, .why-l, .faq-l, .contact-l, .vision-l { padding: 5rem 2rem; border-right: none; border-bottom: 1px solid var(--border); }
  .about-r, .why-r, .faq-r, .contact-r, .vision-r { padding: 4rem 2rem; }
  .about-top { min-height: 400px; }
  .stats, .team-grid { grid-template-columns: repeat(2, 1fr); }
  .proc-grid { grid-template-columns: 1fr; }
  .stat:nth-child(2) { border-right: none; }
  .stat { border-bottom: 1px solid var(--border); padding: 2.5rem; }
  .services, .process, .disciplines, .team { padding: 5rem 2rem; }
  .footer-top { grid-template-columns: repeat(2, 1fr); gap: 3rem; }
  .fcol { padding: 3rem 0; border: none; }
}

@media (max-width: 768px) {
  h1.hero-title { font-size: clamp(2.5rem, 10vw, 3.5rem); }
  .nav-links, .nav-actions { display: none; }
  .menu-toggle { display: block; }
  
  /* Mobile Menu Open State */
  body.menu-open { overflow: hidden; }
  body.menu-open .nav-links { display: flex; flex-direction: column; position: fixed; top: 0; left: 0; width: 100%; height: 100vh; background: #fff; padding-top: 100px; z-index: 90; gap: 2rem; align-items: center; justify-content: center; font-size: 1.2rem; }
  body.menu-open .nav-links a { color: var(--ink); font-size: 1.4rem; }
  body.menu-open .menu-toggle span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
  body.menu-open .menu-toggle span:nth-child(2) { opacity: 0; }
  body.menu-open .menu-toggle span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

  .stats, .team-grid, .about-bottom { grid-template-columns: 1fr; }
  .stat, .ab-cell { border-right: none; border-bottom: 1px solid var(--border); }
  
  .svc-container-wrap { min-height: 520px; }
  .svc-stack-container { width: 100%; max-width: 320px; height: 420px; }
  .svc { padding: 2rem; }
  
  .footer-top { grid-template-columns: 1fr; gap: 2rem; }
  .footer-bottom { flex-direction: column; gap: 1.5rem; text-align: center; }
}
</style>
</head>
<body>
<div id="top"></div>

<div class="cur" id="cur"></div>
<div class="cur-ring" id="cr"></div>

<!-- NAV -->
<nav id="nav">
  <a href="#top" class="nav-logo">
    <img src="/images/logo-ssm.svg" alt="Sore Sports Management - Agence de Management Sportif" style="height:52px; width:auto; max-width:200px; object-fit:contain; filter:drop-shadow(0 2px 6px rgba(0,0,0,0.25));">
  </a>
  <div class="nav-links">
    <a href="#about">À propos</a>
    <a href="#services">Services</a>
    <a href="#process">Méthode</a>
    <a href="#team">Équipe</a>
    <a href="#contact">Contact</a>
  </div>
  <div class="nav-actions">
    <a href="#contact" class="nav-outline-btn">Consultation</a>
    <a href="/login" class="nav-cta">
      <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
      Connexion
    </a>
  </div>
  <button class="menu-toggle" id="menuToggle" aria-label="Menu principal" aria-expanded="false">
    <span></span><span></span><span></span>
  </button>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-slider">
    <div class="hero-slide"></div>
    <div class="hero-slide"></div>
    <div class="hero-slide"></div>
    <div class="hero-slide"></div>
  </div>
  <div class="hero-content">
    <div class="hero-eyebrow"><span class="hero-eyebrow-dot"></span>Agence de Management Sportif International</div>
    <h1 class="hero-title">
      Élevez votre carrière au rang <em>mondial</em>.
    </h1>
    <p class="hero-desc">
      Sore Sports Management accompagne les clubs, équipes nationales et athlètes dans la structuration de leur carrière, la négociation stratégique et leur rayonnement international.
    </p>
    <div class="hero-btns">
      <a href="#services" class="btn-blue">Nos Services</a>
      <a href="#about" class="btn-outline">Découvrir l'Agence</a>
    </div>
  </div>
  <div class="hero-scroll"><div class="hero-scroll-line"></div>Scroll</div>
</section>

<div class="stripe"></div>

<!-- TICKER -->
<div class="ticker">
  <div class="ticker-track">
    <div class="t-item">Agent FIFA Licencié <span class="t-sep">◆</span> Gestion de Carrière <span class="t-sep">◆</span> Football Camps <span class="t-sep">◆</span> Matchs Amicaux FIFA <span class="t-sep">◆</span> Négociation Contrats <span class="t-sep">◆</span> Événementiel Sportif <span class="t-sep">◆</span> Marketing Digital <span class="t-sep">◆</span> Québec · Canada <span class="t-sep">◆</span> Afrique · Europe · Asie <span class="t-sep">◆</span></div>
    <div class="t-item">Agent FIFA Licencié <span class="t-sep">◆</span> Gestion de Carrière <span class="t-sep">◆</span> Football Camps <span class="t-sep">◆</span> Matchs Amicaux FIFA <span class="t-sep">◆</span> Négociation Contrats <span class="t-sep">◆</span> Événementiel Sportif <span class="t-sep">◆</span> Marketing Digital <span class="t-sep">◆</span> Québec · Canada <span class="t-sep">◆</span> Afrique · Europe · Asie <span class="t-sep">◆</span></div>
  </div>
</div>

<!-- STATS -->
<div class="stats">
  <div class="stat r" style="--c:var(--blue)"><div class="stat-val">2019</div><div class="stat-lbl">Fondée à Québec,<br>Canada</div></div>
  <div class="stat r d1" style="--c:var(--orange)"><div class="stat-val">100+</div><div class="stat-lbl">Joueurs accompagnés<br>vers le succès</div></div>
  <div class="stat r d2" style="--c:var(--blue)"><div class="stat-val">50+</div><div class="stat-lbl">Pays couverts par<br>notre réseau</div></div>
  <div class="stat r d3" style="--c:var(--orange)"><div class="stat-val">FIFA</div><div class="stat-lbl">Agent certifié<br>& accrédité</div></div>
</div>

<!-- ABOUT -->
<section class="about" id="about">
  <div class="about-l r">
    <div class="stag">À propos de SSM</div>
    <h2 class="sec-title">Des opportunités <em>mondiales</em><br>pour chaque talent</h2>
    <p class="about-p">Depuis 2019, Sore Sports Management s'engage à accompagner les talents sportifs et les clubs dans leur quête de succès. Grâce à nos partenariats internationaux et notre expertise reconnue, nous sommes devenus une référence dans l'industrie du sport.</p>
    <p class="about-p">Notre mission va bien au-delà du simple accompagnement sportif. Nous renforçons la notoriété de votre équipe à l'échelle internationale grâce à une stratégie digitale percutante, des partenariats solides et une présence optimisée sur tous les canaux.</p>
    <div class="ab-bars">
      <div>
        <div class="bar-meta"><span class="bar-name">Événementiel Sportif</span><span class="bar-pct" style="color:var(--blue)">70%</span></div>
        <div class="bar-bg"><div class="bar-fill" style="width:0;background:var(--blue)" data-w="70"></div></div>
      </div>
      <div>
        <div class="bar-meta"><span class="bar-name">Management Sportif</span><span class="bar-pct" style="color:var(--orange)">30%</span></div>
        <div class="bar-bg"><div class="bar-fill" style="width:0;background:var(--orange)" data-w="30"></div></div>
      </div>
    </div>
    <div style="margin-top:3rem"><a href="#contact" class="btn-blue">Travailler avec nous</a></div>
  </div>
  <div class="about-r r d2">
    <div class="about-top">
      <div class="about-wm">SSM</div>
      <div class="about-badge">
        <div class="about-badge-num">100+</div>
        <div class="about-badge-lbl">Joueurs accompagnés depuis 2019</div>
      </div>
    </div>
    <div class="about-bottom">
      <div class="ab-cell"><div class="ab-num" style="color:var(--blue)">50+</div><div class="ab-lbl">Pays dans notre réseau mondial</div></div>
      <div class="ab-cell"><div class="ab-num" style="color:var(--orange)">FIFA</div><div class="ab-lbl">Agent certifié & accrédité</div></div>
    </div>
  </div>
</section>

<!-- SERVICES -->
<section class="services" id="services">
  <div class="svc-head r">
    <div>
      <div class="stag">Que faisons-nous</div>
      <h2 class="sec-title">Services sur mesure vers<br>le <span class="ot">succès</span></h2>
    </div>
    <a href="#contact" class="btn-blue">Trouver une solution →</a>
  </div>
  <div class="svc-container-wrap">
    <div class="svc-stack-container" id="svcStack">
      <div class="svc" style="--c:var(--blue)">
        <div>
          <div class="svc-bar"></div>
          <div class="svc-num">01</div>
          <div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg></div>
          <div class="svc-title">Contrat &amp; Négociation</div>
          <div class="svc-desc">Nous négocions pour vous les meilleures opportunités et garantissons votre sécurité juridique à chaque étape de votre carrière sportive.</div>
        </div>
        <button class="svc-more" onclick="event.stopPropagation(); document.getElementById('modal-nego').showModal()">En savoir plus →</button>
      </div>
      <div class="svc" style="--c:var(--orange)">
        <div>
          <div class="svc-bar"></div>
          <div class="svc-num">02</div>
          <div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg></div>
          <div class="svc-title">Gestion de Carrière</div>
          <div class="svc-desc">Un accompagnement sur mesure pour construire, optimiser et maximiser chaque étape de votre parcours, de l'émergent au professionnel.</div>
        </div>
        <button class="svc-more" onclick="event.stopPropagation(); document.getElementById('modal-career').showModal()">En savoir plus →</button>
      </div>
      <div class="svc" style="--c:var(--blue)">
        <div>
          <div class="svc-bar"></div>
          <div class="svc-num">03</div>
          <div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
          <div class="svc-title">Organisation d'Événements</div>
          <div class="svc-desc">Football camps, stages internationaux, matchs amicaux FIFA — des plateformes pour révéler et connecter les talents à l'échelle mondiale.</div>
        </div>
        <button class="svc-more" onclick="event.stopPropagation(); document.getElementById('modal-events').showModal()">En savoir plus →</button>
      </div>
      <div class="svc" style="--c:var(--orange)">
        <div>
          <div class="svc-bar"></div>
          <div class="svc-num">04</div>
          <div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg></div>
          <div class="svc-title">Marketing &amp; Promotion</div>
          <div class="svc-desc">Développez votre notoriété et valorisez votre image dans le monde du sport grâce à une stratégie digitale percutante et solide.</div>
        </div>
        <button class="svc-more" onclick="event.stopPropagation(); document.getElementById('modal-marketing').showModal()">En savoir plus →</button>
      </div>
    </div>
  </div>
</section>

<!-- WHY -->
<section class="why" id="why">
  <div class="why-l r">
    <div class="stag">Pourquoi nous choisir</div>
    <h2 class="sec-title">Votre partenaire pour un <em>succès sportif assuré</em></h2>
    <p class="why-intro">Nous transformons le potentiel en réussite grâce à un accompagnement stratégique, des solutions sur mesure et une expertise mondiale reconnue.</p>
    <div class="why-list">
      <div class="why-row"><div class="why-n">01</div><div><div class="why-t">Expertise mondiale</div><div class="why-d">Présence étendue couvrant l'Afrique, l'Europe et le Canada avec un réseau international de plus de 50 pays.</div></div></div>
      <div class="why-row"><div class="why-n">02</div><div><div class="why-t">Accompagnement personnalisé</div><div class="why-d">Solutions adaptées à chaque talent et club, des émergents jusqu'aux professionnels confirmés, avec un suivi individualisé.</div></div></div>
      <div class="why-row"><div class="why-n">03</div><div><div class="why-t">Conformité FIFA</div><div class="why-d">Services alignés sur les normes FIFA. Agent licencié garantissant sécurité juridique et légitimité internationale.</div></div></div>
      <div class="why-row"><div class="why-n">04</div><div><div class="why-t">Résultats garantis</div><div class="why-d">Plus de 100 joueurs accompagnés vers le succès depuis 2019. Engagement pour des opportunités concrètes et mesurables.</div></div></div>
    </div>
  </div>
  <div class="why-r r d2">
    <div class="why-visual">
      <div class="why-quote">"Faire de chaque talent<br><strong>une réussite mondiale."</strong></div>
    </div>
    <div class="why-bottom-bar">
      <div class="wbb-item"><div class="wbb-lbl">Opérationnel dans</div><div class="wbb-val">50+ Pays</div></div>
      <div class="wbb-item"><div class="wbb-lbl">Fondé en</div><div class="wbb-val">2019</div></div>
      <a href="#contact" class="wbb-cta">Nous contacter →</a>
    </div>
  </div>
</section>

<!-- PROCESS -->
<section class="process" id="process">
  <div class="proc-head r">
    <div class="stag">Notre méthode</div>
    <h2 class="sec-title">Développement <em>A · B · C</em></h2>
  </div>
  <div class="proc-grid">
    <div class="proc-step r"><div class="proc-ltr">A</div><div class="proc-num">Étape 01</div><div class="proc-title">Analyse &amp; Diagnostic</div><div class="proc-desc">Nous évaluons vos besoins, vos objectifs et votre potentiel pour définir une stratégie adaptée à votre parcours sportif ou organisationnel. Chaque profil fait l'objet d'une analyse approfondie.</div></div>
    <div class="proc-step r d1"><div class="proc-ltr">B</div><div class="proc-num">Étape 02</div><div class="proc-title">Mise en Œuvre</div><div class="proc-desc">Nous élaborons un plan d'action précis et mobilisons nos ressources pour concrétiser vos ambitions — négociations contractuelles, gestion ou promotion internationale.</div></div>
    <div class="proc-step r d2"><div class="proc-ltr">C</div><div class="proc-num">Étape 03</div><div class="proc-title">Suivi &amp; Optimisation</div><div class="proc-desc">Nous vous accompagnons à chaque étape pour garantir votre progression et ajustons nos actions pour des résultats durables et mesurables sur le long terme.</div></div>
  </div>
  <div style="text-align:center; margin-top:4.5rem;" class="r d3">
    <a href="#contact" class="btn-blue">Démarrer l'accompagnement</a>
  </div>
</section>

<!-- DISCIPLINES -->
<section class="disciplines" id="disciplines">
  <div class="disc-head r">
    <div class="stag">Disciplines</div>
    <h2 class="sec-title">Notre univers <em>sportif</em></h2>
  </div>
  <div class="disc-pills r">
    <div class="pill on" onclick="openDiscipline('Football')">Football</div>
    <div class="pill" onclick="openDiscipline('Basketball')">Basketball</div>
    <div class="pill" onclick="openDiscipline('Athlétisme')">Athlétisme</div>
    <div class="pill" onclick="openDiscipline('Sports de Combat')">Sports de Combat</div>
    <div class="pill" onclick="openDiscipline('Esport')">Esport</div>
    <div class="pill" onclick="openDiscipline('Sports d\'Équipe')">Sports d'Équipe</div>
  </div>
</section>

<!-- VISION -->
<section class="vision" id="vision">
  <!-- Floating sports icons (from School Form pattern) -->
  <div class="float-sports-bg" aria-hidden="true">
    <span class="fsport" style="top:8%; left:5%; animation-duration:4.2s; font-size:2.4rem;">⚽</span>
    <span class="fsport" style="top:15%; left:88%; animation-duration:5.1s; animation-delay:.5s; font-size:1.8rem;">🏀</span>
    <span class="fsport" style="top:60%; left:3%; animation-duration:6s; animation-delay:1s; font-size:2rem;">🏃</span>
    <span class="fsport" style="top:75%; left:92%; animation-duration:4.8s; animation-delay:.3s; font-size:2.2rem;">🥊</span>
    <span class="fsport" style="top:40%; left:50%; animation-duration:5.5s; animation-delay:.8s; font-size:1.6rem;">🏆</span>
    <span class="fsport" style="top:85%; left:45%; animation-duration:3.9s; animation-delay:1.2s; font-size:2rem;">🌍</span>
    <span class="fsport" style="top:30%; left:78%; animation-duration:5.8s; animation-delay:.2s; font-size:1.5rem;">🎽</span>
    <span class="fsport" style="top:55%; left:25%; animation-duration:4.5s; animation-delay:1.5s; font-size:1.9rem;">⚡</span>
  </div>
  <div class="vision-parallax-bg" id="visionBg"></div>
  <div class="vision-in r">
    <div class="vision-l">
      <div class="vision-tag">Notre vision</div>
      <h2 class="vision-title">Devenir la <strong>référence mondiale</strong> du management sportif</h2>
      <p class="vision-body">Notre ambition est de bâtir un écosystème sportif international de confiance — où chaque talent trouve sa voie, chaque club son partenaire stratégique, et chaque athlète son avenir professionnel.</p>
      <p class="vision-body" style="margin-bottom:2.5rem">De Québec à Dubaï, de Paris à Dakar, nous agissons là où le sport se construit. Notre vision est simple : <em style="color:rgba(255,255,255,.8)">rendre le talent visible, mesurable et durable</em>.</p>
      <div class="vision-sig">Abdoul Sore — CEO &amp; Agent FIFA · Sore Sports Management</div>
    </div>
    <div class="vision-r">
      <div class="vision-card r">
        <div class="vision-card-icon">🌍</div>
        <div class="vision-card-num">50+</div>
        <div class="vision-card-label">Pays couverts</div>
        <div class="vision-card-desc">Un réseau actif sur 4 continents pour placer vos talents partout dans le monde.</div>
      </div>
      <div class="vision-card r d1">
        <div class="vision-card-icon">🏆</div>
        <div class="vision-card-num">100+</div>
        <div class="vision-card-label">Athlètes accompagnés</div>
        <div class="vision-card-desc">Des carrières structurées, négociées et propulsées depuis 2019.</div>
      </div>
      <div class="vision-card r d2">
        <div class="vision-card-icon">⚖️</div>
        <div class="vision-card-num">FIFA</div>
        <div class="vision-card-label">Agent certifié</div>
        <div class="vision-card-desc">Conformité totale aux réglementations FIFA. Légitimité garantie.</div>
      </div>
      <div class="vision-card r d3">
        <div class="vision-card-icon">🚀</div>
        <div class="vision-card-num">2019</div>
        <div class="vision-card-label">Fondée à Québec</div>
        <div class="vision-card-desc">Une agence jeune, ambitieuse et en constante expansion internationale.</div>
      </div>
      <div class="vision-bottom">
        <div class="vision-bottom-text">"Faire de chaque talent une réussite mondiale."</div>
        <a href="#contact" class="vision-bottom-cta">Nous rejoindre →</a>
      </div>
    </div>
  </div>
</section>

<!-- TEAM -->
<section class="team" id="team">
  <div class="team-head r">
    <div class="stag">Notre équipe</div>
    <h2 class="sec-title">Découvrez <em>Sore Sports</em> Management</h2>
  </div>
  <div class="team-grid">
    <div class="tm r">
      <div class="tm-photo" style="background:url('/images/Sore%20Abdoul.png') top center/cover no-repeat;"><div class="tm-ov"></div><div class="tm-tag-wrap"><span class="tm-tag" style="background:var(--blue)">CEO</span></div></div>
      <div class="tm-info"><div class="tm-name">Sore Abdoul</div><div class="tm-role">CEO — Agent Match FIFA</div></div>
    </div>
    <div class="tm r d1">
      <div class="tm-photo" style="background:url('/images/Sow%20Amadou.png') top center/cover no-repeat;"><div class="tm-ov"></div><div class="tm-tag-wrap"><span class="tm-tag" style="background:var(--orange)">Directeur</span></div></div>
      <div class="tm-info"><div class="tm-name">Sow Amadou</div><div class="tm-role">Directeur des Opérations</div></div>
    </div>
    <div class="tm r d2">
      <div class="tm-photo" style="background:url('/images/Sore%20Olena.jpg') top center/cover no-repeat;"><div class="tm-ov"></div><div class="tm-tag-wrap"><span class="tm-tag" style="background:var(--blue)">Communication</span></div></div>
      <div class="tm-info"><div class="tm-name">Sore Olena</div><div class="tm-role">Chargée de Communication</div></div>
    </div>
    <div class="tm r d3">
      <div class="tm-photo" style="background:url('/images/Zalila%20Hamed.png') top center/cover no-repeat;"><div class="tm-ov"></div><div class="tm-tag-wrap"><span class="tm-tag" style="background:var(--blue)">Physique</span></div></div>
      <div class="tm-info"><div class="tm-name">Zalila Hamed</div><div class="tm-role">Conseiller Physique</div></div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="faq" id="faq">
  <div class="faq-l r">
    <div class="stag">FAQ</div>
    <h2 class="sec-title">Questions <em>fréquentes</em></h2>
    <p class="faq-intro">Tout ce que vous devez savoir sur nos services et notre façon de travailler. Une autre question ? Contactez-nous directement.</p>
  </div>
  <div class="faq-r r d1">
    <div class="faq-list">
      <div class="faq-item open">
        <div class="faq-q">Quels services propose Sore Sports Management ?<span class="faq-ico">+</span></div>
        <div class="faq-a">Nous offrons des services d'intermédiaire, organisation d'événements sportifs, matchs journée FIFA, promotion et marketing digital, et bien plus pour accompagner équipes nationales, clubs et organisations vers le succès international.</div>
      </div>
      <div class="faq-item">
        <div class="faq-q">Travaillez-vous avec des clubs débutants ou uniquement des professionnels ?<span class="faq-ico">+</span></div>
        <div class="faq-a">Nous accompagnons aussi bien les clubs émergents que les professionnels confirmés, en adaptant nos services aux besoins spécifiques et aux ambitions de chaque profil. Notre approche est toujours personnalisée.</div>
      </div>
      <div class="faq-item">
        <div class="faq-q">Dans quelles régions intervenez-vous ?<span class="faq-ico">+</span></div>
        <div class="faq-a">Nous opérons principalement en Afrique, en Europe, et au Canada, avec un réseau étendu dans d'autres régions comme l'Asie et le Moyen-Orient. Notre présence couvre plus de 50 pays à travers le monde.</div>
      </div>
      <div class="faq-item">
        <div class="faq-q">Comment entrer en contact avec votre équipe ?<span class="faq-ico">+</span></div>
        <div class="faq-a">Contactez-nous via le formulaire ci-dessous, par email à contact@sore-sports.com ou au +1 (438) 399-6772. Disponibles du lundi au vendredi, 9h–19h. Consultation initiale gratuite.</div>
      </div>
    </div>
  </div>
</section>

<!-- CONTACT -->
<section class="contact" id="contact">
  <div class="contact-l r">
    <div class="stag">Nous contacter</div>
    <h2 class="contact-title">Consultation <em>gratuite</em></h2>
    <p class="contact-intro">24h/24 et 7j/7. Notre équipe vous répond dans les plus brefs délais pour analyser votre projet et vous proposer les meilleures solutions.</p>
    <div class="info-list">
      <div class="info-row"><div class="info-ico">📍</div><div><div class="info-lbl">Adresse</div><div class="info-val">Rue Laval, Chicoutimi, QC G7J 1Y2, Canada</div></div></div>
      <div class="info-row"><div class="info-ico">📞</div><div><div class="info-lbl">Téléphone</div><div class="info-val">+1 (438) 399-6772</div></div></div>
      <div class="info-row"><div class="info-ico">✉</div><div><div class="info-lbl">Email</div><div class="info-val">contact@sore-sports.com</div></div></div>
      <div class="info-row"><div class="info-ico">🕐</div><div><div class="info-lbl">Horaires</div><div class="info-val">Lundi — Vendredi · 9h00 à 19h00</div></div></div>
    </div>
    <div class="socials">
      <a href="https://www.facebook.com/soresports.management/" class="soc">f</a>
      <a href="https://www.instagram.com/soresports.management/" class="soc">ig</a>
      <a href="https://www.linkedin.com/in/abdoul-sore-966815226/" class="soc">in</a>
      <a href="https://www.youtube.com/channel/UCgHKXKtzmY6SPphScMbwKug" class="soc">yt</a>
    </div>
  </div>
  <div class="contact-r r d1">
    <div class="avail"><span class="avail-dot"></span>Disponible pour de nouveaux mandats</div>

    <!-- MULTI-STEP FORM -->
    <div class="form-steps" id="formSteps">
      <div class="step-indicator active" data-step="1">
        <div class="step-circle">1</div>
        <div class="step-label">Type</div>
      </div>
      <div class="step-indicator" data-step="2">
        <div class="step-circle">2</div>
        <div class="step-label">Infos</div>
      </div>
      <div class="step-indicator" data-step="3">
        <div class="step-circle">3</div>
        <div class="step-label">Détails</div>
      </div>
      <div class="step-indicator" data-step="4">
        <div class="step-circle">✓</div>
        <div class="step-label">Envoi</div>
      </div>
    </div>

    <!-- MAIN FORM ELEMENT WRAPPER FOR BACKEND INTEGRATION -->
    <form id="registrationForm" method="POST" action="/contact-submit">
      @csrf
      
      <!-- STEP 1 : Type de demande -->
      <div class="form-step-panel active" id="step1">
        <p style="font-size:.8rem;color:var(--ink-mid);margin-bottom:1.2rem;">Sélectionnez la nature de votre demande :</p>
      <div class="request-type-grid">
        <button class="request-type-btn" onclick="selectRequestType(this,'information')">
          <span class="rt-icon">ℹ️</span>
          <span class="rt-title">Demande d'information</span>
          <span class="rt-desc">En savoir plus sur nos services et offres</span>
        </button>
        <button class="request-type-btn" onclick="selectRequestType(this,'candidature')">
          <span class="rt-icon">🏅</span>
          <span class="rt-title">Candidature Athlète</span>
          <span class="rt-desc">Soumettre mon profil sportif pour accompagnement</span>
        </button>
        <button class="request-type-btn" onclick="selectRequestType(this,'club')">
          <span class="rt-icon">🏟️</span>
          <span class="rt-title">Demande Club / Fédération</span>
          <span class="rt-desc">Partenariat ou organisation d'événements</span>
        </button>
        <button class="request-type-btn" onclick="selectRequestType(this,'partenariat')">
          <span class="rt-icon">🤝</span>
          <span class="rt-title">Partenariat / Sponsors</span>
          <span class="rt-desc">Collaboration commerciale ou médiatique</span>
        </button>
      </div>
      <div class="form-nav-btns">
        <button class="f-btn-next" onclick="goToStep(2)" id="btnStep1Next" disabled style="opacity:.5;cursor:not-allowed">Continuer →</button>
      </div>
    </div>

    <!-- STEP 2 : Informations personnelles -->
    <div class="form-step-panel" id="step2">
      <div class="f-row">
        <div><label class="f-label">Prénom</label><input type="text" class="f-in" id="f-prenom" placeholder="Votre prénom" required></div>
        <div><label class="f-label">Nom</label><input type="text" class="f-in" id="f-nom" placeholder="Votre nom" required></div>
      </div>
      <div class="f-full"><label class="f-label">Email</label><input type="email" class="f-in" id="f-email" placeholder="votre@email.com" required></div>
      <div class="f-full"><label class="f-label">Téléphone (optionnel)</label><input type="tel" class="f-in" id="f-tel" placeholder="+1 (438) 000-0000"></div>
      <div class="f-full"><label class="f-label">Pays / Ville</label><input type="text" class="f-in" id="f-pays" placeholder="Ex: Montréal, Canada" required></div>
      <div class="form-nav-btns">
        <button class="f-btn-back" onclick="goToStep(1)">← Retour</button>
        <button class="f-btn-next" onclick="goToStep(3)">Continuer →</button>
      </div>
    </div>

    <!-- STEP 3 : Détails de la demande -->
    <div class="form-step-panel" id="step3">
      <div id="step3-dynamic"></div>
      <div class="f-full"><label class="f-label">Message complémentaire</label><textarea class="f-ta" id="f-message" placeholder="Décrivez votre projet, vos ambitions et vos besoins..."></textarea></div>
      <div class="form-nav-btns">
        <button class="f-btn-back" onclick="goToStep(2)">← Retour</button>
        <button class="f-btn-next" onclick="goToStep(4)">Envoyer la demande →</button>
      </div>
    </div>

      <!-- STEP 4 : Confirmation -->
      <div class="form-step-panel" id="step4">
        <div style="text-align:center; padding:3rem 1rem;">
          <div style="font-size:3.5rem; margin-bottom:1.5rem;">✅</div>
          <h3 style="font-family:'Playfair Display',serif; font-size:1.6rem; color:var(--ink); margin-bottom:1rem;">Demande envoyée !</h3>
          <p style="font-size:.88rem; color:var(--ink-mid); line-height:1.75; margin-bottom:2rem;">Merci pour votre message. Notre équipe vous contactera dans les <strong>24 à 48h</strong>. Vérifiez aussi vos spams.</p>
          <button type="button" class="f-btn-next" onclick="resetForm()" style="max-width:240px; margin:0 auto; display:block;">Nouvelle demande</button>
        </div>
      </div>
    </form>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-top">
    <div class="fcol">
      <div class="fbrand">Sore <span>Sports</span><br>Management</div>
      <p class="ftagline">Agence de management sportif international dédiée à l'accompagnement des talents, clubs et équipes nationales vers le succès mondial.</p>
    </div>
    <div class="fcol">
      <div class="fcol-title">Sore Sports</div>
      <div class="flinks">
        <a href="#">Faites Carrière</a>
        <a href="#">Partenariat</a>
        <a href="#">Représentez-nous</a>
        <a href="#">Accréditation FIFA</a>
        <a href="#">Fédération Burkinabé</a>
      </div>
    </div>
    <div class="fcol">
      <div class="fcol-title">Services</div>
      <div class="flinks">
        <a href="#about">À propos</a>
        <a href="#services">Nos services</a>
        <a href="#process">Notre méthode</a>
        <a href="#team">L'équipe</a>
        <a href="#contact">Contact</a>
      </div>
    </div>
    <div class="fcol">
      <div class="fcol-title">Contact</div>
      <div class="flinks">
        <a href="mailto:contact@sore-sports.com">contact@sore-sports.com</a>
        <a href="tel:+14383996772">+1 (438) 399-6772</a>
        <a href="#">Québec, Canada</a>
        <a href="#">Lun–Ven · 9h–19h</a>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="fcopy">© 2025 Sore Sports Management — Tous droits réservés</div>
    <div class="f-legal">
      <a href="#" class="legal-link">Mentions Légales</a>
      <a href="#" class="legal-link">Confidentialité</a>
      <a href="#" class="legal-link">Cookies</a>
    </div>
    <div class="fcerts"><span class="fcert">Agent FIFA</span><span class="fcert">Fédération Burkinabé</span></div>
  </div>
</footer>

<!-- BACK TO TOP -->
<button class="back-to-top" id="backToTop" onclick="window.scrollTo({top:0,behavior:'smooth'})" title="Retour en haut" aria-label="Retour en haut">
  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
</button>

<style>
.f-legal { display:flex; gap:1.5rem; }
.legal-link { font-size:.65rem; color:rgba(255,255,255,.3); text-decoration:none; transition:color .2s; }
.legal-link:hover { color:#fff; }
</style>

<!-- MODALS -->
<dialog id="modal-nego" class="svc-modal">
  <button class="modal-close" onclick="this.closest('dialog').close()">&times;</button>
  <h3 class="modal-title">Contrat &amp; Négociation</h3>
  <div class="modal-body">
    <p>La phase de négociation est critique dans la carrière d'un sportif. Chez Sore Sports Management, nous mettons notre expertise juridique et commerciale à votre service pour vous garantir les meilleures conditions.</p>
    <ul>
      <li>Analyse des offres et rédaction contractuelle</li>
      <li>Protection de vos droits d'image</li>
      <li>Assistance juridique internationale</li>
    </ul>
  </div>
  <button class="btn-blue" onclick="this.closest('dialog').close(); document.getElementById('contact').scrollIntoView();">Nous contacter</button>
</dialog>

<dialog id="modal-career" class="svc-modal">
  <button class="modal-close" onclick="this.closest('dialog').close()">&times;</button>
  <h3 class="modal-title">Gestion de Carrière</h3>
  <div class="modal-body">
    <p>Un talent brut a besoin d'une orientation claire pour briller. Nous créons avec vous une feuille de route sur le long terme.</p>
    <ul>
      <li>Planification sportive à 3 et 5 ans</li>
      <li>Soutien psychologique et mental</li>
      <li>Pré-retraite et reconversion professionnelle</li>
    </ul>
  </div>
  <button class="btn-blue" onclick="this.closest('dialog').close(); document.getElementById('contact').scrollIntoView();">Gérer ma carrière</button>
</dialog>

<dialog id="modal-events" class="svc-modal">
  <button class="modal-close" onclick="this.closest('dialog').close()">&times;</button>
  <h3 class="modal-title">Organisation d'Événements</h3>
  <div class="modal-body">
    <p>Nous facilitons les rencontres de haut niveau à travers l'organisation d'événements sportifs internationaux.</p>
    <ul>
      <li>Organisation de Matchs Amicaux sous l'égide de la FIFA</li>
      <li>Mise en place de Football Camps pour la détection</li>
      <li>Tournois internationaux et séminaires d'entreprise</li>
    </ul>
  </div>
  <button class="btn-blue" onclick="this.closest('dialog').close(); document.getElementById('contact').scrollIntoView();">Nous contacter</button>
</dialog>

<dialog id="modal-marketing" class="svc-modal">
  <button class="modal-close" onclick="this.closest('dialog').close()">&times;</button>
  <h3 class="modal-title">Marketing &amp; Promotion</h3>
  <div class="modal-body">
    <p>L'image d'un athlète est son capital. Nous développons la vôtre avec les dernières stratégies d'audience numérique.</p>
    <ul>
      <li>Gestion des relations publiques (RP)</li>
      <li>Recherche de sponsoring et partenariats marques</li>
      <li>Gestion des réseaux sociaux et image numérique</li>
    </ul>
  </div>
  <button class="btn-blue" onclick="this.closest('dialog').close(); document.getElementById('contact').scrollIntoView();">Booster mon image</button>
</dialog>

<dialog id="modal-discipline" class="svc-modal">
  <button class="modal-close" onclick="this.closest('dialog').close()">&times;</button>
  <h3 class="modal-title">Demande d'informations : <span id="disc-name" style="color:var(--blue)"></span></h3>
  <div class="modal-body">
    <p>Vous êtes athlète ou club évoluant dans cette discipline ? Laissez-nous vos coordonnées, nos spécialistes vous recontacteront rapidement pour évaluer votre profil.</p>
    <form style="display:flex; flex-direction:column; gap:1rem; margin-top:1.5rem;">
      <input type="text" placeholder="Nom complet" style="padding:.8rem 1rem; border:1px solid var(--border); border-radius:4px; font-family:inherit;">
      <input type="email" placeholder="Adresse email" style="padding:.8rem 1rem; border:1px solid var(--border); border-radius:4px; font-family:inherit;">
      <button type="button" class="btn-blue" style="justify-content:center;" onclick="this.closest('dialog').close()">Envoyer la demande</button>
    </form>
  </div>
</dialog>

<script>
function openDiscipline(name) {
  document.getElementById('disc-name').innerText = name;
  document.querySelectorAll('.pill').forEach(p => p.classList.remove('on'));
  event.target.classList.add('on');
  document.getElementById('modal-discipline').showModal();
}

// Close modals on outside click
document.querySelectorAll('dialog.svc-modal').forEach(dialog => {
  dialog.addEventListener('click', (e) => {
    const r = dialog.getBoundingClientRect();
    if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) dialog.close();
  });
});

// Cursor
const cur=document.getElementById('cur'),cr=document.getElementById('cr');
const isTouchDevice = (('ontouchstart' in window) || (navigator.maxTouchPoints > 0) || (navigator.msMaxTouchPoints > 0));

if (!isTouchDevice && cur && cr) {
  let mx=0,my=0,rx=0,ry=0;
  document.addEventListener('mousemove',e=>{mx=e.clientX;my=e.clientY;});
  (function loop(){
    cur.style.left=mx+'px';cur.style.top=my+'px';
    rx+=(mx-rx)*.14;ry+=(my-ry)*.14;
    cr.style.left=rx+'px';cr.style.top=ry+'px';
    requestAnimationFrame(loop);
  })();
} else if (cur && cr) {
  cur.style.display = 'none';
  cr.style.display = 'none';
}

// Nav scroll & Mobile Menu
const nav=document.getElementById('nav');
addEventListener('scroll',()=>nav.classList.toggle('scrolled',scrollY>60));

const menuToggle=document.getElementById('menuToggle');
if(menuToggle) {
  menuToggle.addEventListener('click', () => {
    document.body.classList.toggle('menu-open');
    const isExpanded = document.body.classList.contains('menu-open');
    menuToggle.setAttribute('aria-expanded', isExpanded);
  });
  
  // Close menu on link click
  document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => {
      document.body.classList.remove('menu-open');
      menuToggle.setAttribute('aria-expanded', 'false');
    });
  });
}

// Reveal on scroll
const io=new IntersectionObserver(e=>{e.forEach(x=>{if(x.isIntersecting){x.target.classList.add('v');io.unobserve(x.target);}});},{threshold:.08,rootMargin:'0px 0px -40px 0px'});
document.querySelectorAll('.r').forEach(el=>io.observe(el));

// Skill bars
const bo=new IntersectionObserver(e=>{e.forEach(x=>{if(x.isIntersecting){x.target.style.width=x.target.dataset.w+'%';bo.unobserve(x.target);}});},{threshold:.5});
document.querySelectorAll('.bar-fill').forEach(b=>bo.observe(b));

// FAQ accordion
document.querySelectorAll('.faq-q').forEach(q=>{
  q.addEventListener('click',()=>{
    const it=q.parentElement,was=it.classList.contains('open');
    document.querySelectorAll('.faq-item').forEach(i=>i.classList.remove('open'));
    if(!was)it.classList.add('open');
  });
});

// Pills
document.querySelectorAll('.pill').forEach(p=>{
  p.addEventListener('click',()=>{document.querySelectorAll('.pill').forEach(x=>x.classList.remove('on'));p.classList.add('on');});
});

// ===== PARALLAX =====
function handleParallax() {
  const sy = window.scrollY;
  // Hero slider parallax
  const heroSlider = document.querySelector('.hero-slider');
  if (heroSlider) heroSlider.style.transform = `translateY(${sy * 0.22}px)`;
  // Vision section parallax background
  const visionBg = document.getElementById('visionBg');
  if (visionBg) {
    const sect = visionBg.closest('section');
    const rect = sect.getBoundingClientRect();
    if (rect.top < window.innerHeight && rect.bottom > 0) {
      visionBg.style.transform = `translateY(${(rect.top / window.innerHeight) * 55}px)`;
    }
  }
  // Why visual parallax
  const whyVisual = document.querySelector('.why-visual');
  if (whyVisual) {
    const rect = whyVisual.getBoundingClientRect();
    if (rect.top < window.innerHeight && rect.bottom > 0) {
      const offset = (rect.top - window.innerHeight / 2) * 0.1;
      whyVisual.style.backgroundPositionY = `calc(center + ${offset}px)`;
    }
  }
  // About image parallax
  const aboutTop = document.querySelector('.about-top');
  if (aboutTop) {
    const rect = aboutTop.getBoundingClientRect();
    if (rect.top < window.innerHeight && rect.bottom > 0) {
      const offset = (rect.top - window.innerHeight / 2) * 0.08;
      aboutTop.style.backgroundPositionY = `calc(center + ${offset}px)`;
    }
  }
}
window.addEventListener('scroll', handleParallax, { passive: true });
handleParallax();

// ===== BACK TO TOP =====
const btt = document.getElementById('backToTop');
window.addEventListener('scroll', () => { btt.classList.toggle('visible', window.scrollY > 500); }, { passive: true });

// ===== MULTI-STEP FORM =====
let currentStep = 1, selectedType = null;

const step3Fields = {
  information: `
    <div class="f-full"><label class="f-label">Service qui vous intéresse</label>
    <select class="f-in" style="cursor:pointer"><option value="">Sélectionnez...</option>
    <option>Contrat &amp; Négociation</option><option>Gestion de Carrière</option>
    <option>Organisation d'Événements</option><option>Marketing &amp; Promotion</option></select></div>
    <div class="f-full"><label class="f-label">Comment avez-vous connu SSM ?</label>
    <select class="f-in" style="cursor:pointer"><option value="">Sélectionnez...</option>
    <option>Réseaux sociaux</option><option>Recommandation</option><option>Recherche Google</option><option>Autre</option></select></div>`,
  candidature: `
    <div class="f-row">
      <div><label class="f-label">Discipline sportive</label><input type="text" class="f-in" placeholder="Ex: Football, Basketball..."></div>
      <div><label class="f-label">Niveau actuel</label>
      <select class="f-in" style="cursor:pointer"><option>Amateur</option><option>Semi-professionnel</option><option>Professionnel</option></select></div>
    </div>
    <div class="f-full"><label class="f-label">Club / Équipe actuel(le)</label><input type="text" class="f-in" placeholder="Nom de votre club"></div>
    <div class="f-full"><label class="f-label">Lien vidéo / profil (optionnel)</label><input type="url" class="f-in" placeholder="https://..."></div>`,
  club: `
    <div class="f-row">
      <div><label class="f-label">Nom du club / fédération</label><input type="text" class="f-in" placeholder="Club Sportif XYZ"></div>
      <div><label class="f-label">Type d'événement</label>
      <select class="f-in" style="cursor:pointer"><option>Match Amical FIFA</option><option>Football Camp</option><option>Tournoi International</option><option>Autre</option></select></div>
    </div>
    <div class="f-full"><label class="f-label">Date souhaitée</label><input type="text" class="f-in" placeholder="Ex: Juillet 2025"></div>`,
  partenariat: `
    <div class="f-full"><label class="f-label">Entreprise / Organisation</label><input type="text" class="f-in" placeholder="Nom de votre entreprise"></div>
    <div class="f-full"><label class="f-label">Type de partenariat</label>
    <select class="f-in" style="cursor:pointer"><option>Sponsoring athlète</option><option>Partenariat événement</option><option>Collaboration médiatique</option><option>Autre</option></select></div>
    <div class="f-full"><label class="f-label">Budget estimé (optionnel)</label><input type="text" class="f-in" placeholder="Ex: 5 000 – 20 000 CAD"></div>`
};

function selectRequestType(btn, type) {
  document.querySelectorAll('.request-type-btn').forEach(b => b.classList.remove('selected'));
  btn.classList.add('selected');
  selectedType = type;
  const nb = document.getElementById('btnStep1Next');
  nb.disabled = false; nb.style.opacity = '1'; nb.style.cursor = 'pointer';
}

function goToStep(n) {
  // Validate Step 2 before going to 3
  if (n === 3 && currentStep === 2) {
    const fields = ['f-prenom', 'f-nom', 'f-email', 'f-pays'].map(id => document.getElementById(id));
    let valid = true;
    fields.forEach(f => {
      if (!f.value.trim()) { f.classList.add('f-error'); valid = false; }
      else { f.classList.remove('f-error'); }
    });
    if (!valid) return;
  }

  if (n === 3 && selectedType) document.getElementById('step3-dynamic').innerHTML = step3Fields[selectedType] || '';
  document.querySelectorAll('.form-step-panel').forEach(p => p.classList.remove('active'));
  document.getElementById('step' + n).classList.add('active');
  document.querySelectorAll('.step-indicator').forEach(ind => {
    const s = parseInt(ind.dataset.step);
    ind.classList.remove('active','done');
    if (s === n) ind.classList.add('active');
    else if (s < n) ind.classList.add('done');
  });
  currentStep = n;
}

// Clear errors on input
document.querySelectorAll('.f-in, .f-ta').forEach(el => {
  el.addEventListener('input', () => el.classList.remove('f-error'));
});

function resetForm() {
  selectedType = null;
  document.querySelectorAll('.request-type-btn').forEach(b => b.classList.remove('selected'));
  const nb = document.getElementById('btnStep1Next');
  if (nb) { nb.disabled = true; nb.style.opacity = '.5'; nb.style.cursor = 'not-allowed'; }
  goToStep(1);
}

// ===== CARD STACK: Interactive swipe/throw logic =====
const svcStack = document.getElementById('svcStack');
if(svcStack) {
  let isAnimatingSvc = false;
  const cfg = { offsetY: 18, scaleStep: 0.06, brightnessStep: 6 };
  
  function updateSvcStack() {
    const cards = Array.from(svcStack.children);
    cards.forEach((card, i) => {
      const scale = 1 - (i * cfg.scaleStep);
      const translateY = i * cfg.offsetY;
      const zIndex = cards.length - i;
      const brightness = 100 - (i * cfg.brightnessStep);
      
      card.style.zIndex = zIndex;
      card.style.transform = `translateY(${translateY}px) scale(${scale})`;
      card.style.filter = `brightness(${brightness}%)`;
      card.style.opacity = i > 3 ? 0 : 1;
    });
  }
  
  svcStack.addEventListener('click', (e) => {
    // If user clicked the button, ignore card throw
    if (e.target.closest('.svc-more')) return;
    
    const card = e.target.closest('.svc');
    if (!card || card !== svcStack.firstElementChild || isAnimatingSvc) return;
    
    isAnimatingSvc = true;
    card.classList.add('throw-out');
    
    setTimeout(() => {
      card.classList.remove('throw-out');
      card.classList.add('no-transition');
      svcStack.appendChild(card);
      updateSvcStack();
      void card.offsetWidth;
      card.classList.remove('no-transition');
      isAnimatingSvc = false;
    }, 600);
  });
  
  updateSvcStack();
}
</script>
</body>
</html>
