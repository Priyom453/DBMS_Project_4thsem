<?php require_once '../includes/db.php'; requireAdmin(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>CineDB Admin</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700;900&display=swap');
:root{--bg:#141414;--white:#1a1a1a;--off:#222;--light:#2a2a2a;--black:#e50914;--dark:#111;--dark2:#333;--gray:#888;--gray2:#aaa;--gray3:#ccc;--green:#46d369;--red:#e50914;--blue:#0071eb;--amber:#f5a623;--shadow:0 1px 3px rgba(0,0,0,.06),0 4px 16px rgba(0,0,0,.04);--shadow-lg:0 4px 24px rgba(0,0,0,.1);--r:14px;--r2:10px;--r3:8px;}
*{box-sizing:border-box;margin:0;padding:0;}
body{background:#141414;color:#fff;font-family:'Inter',sans-serif;font-size:14px;min-height:100vh;display:flex;}

/* SIDEBAR */
.sb{width:220px;flex-shrink:0;background:#0a0a0a;min-height:100vh;display:flex;flex-direction:column;position:fixed;left:0;top:0;bottom:0;z-index:50;border-right:1px solid #222;}
.sb-logo{padding:24px 18px 18px;border-bottom:1px solid rgba(255,255,255,.08);}
.sb-logo h1{font-family:'Playfair Display',serif;font-size:20px;color:#e50914;margin-bottom:2px;text-shadow:0 0 20px rgba(229,9,20,.3);}
.sb-logo p{font-size:10px;color:rgba(255,255,255,.3);letter-spacing:.15em;text-transform:uppercase;}
.sb-badge{display:inline-block;background:rgba(255,255,255,.1);color:rgba(255,255,255,.6);font-size:9px;font-weight:700;padding:2px 8px;border-radius:20px;margin-top:6px;letter-spacing:.06em;}
nav{flex:1;padding:12px 10px;overflow-y:auto;}
.nl{font-size:9px;color:rgba(255,255,255,.25);letter-spacing:.15em;text-transform:uppercase;padding:10px 8px 4px;}
.nb{display:flex;align-items:center;gap:8px;width:100%;padding:8px 10px;background:none;border:none;color:rgba(255,255,255,.5);font:inherit;font-size:13px;border-radius:var(--r3);cursor:pointer;transition:all .15s;text-align:left;margin-bottom:1px;}
.nb .ic{font-size:15px;width:20px;text-align:center;}
.nb:hover{background:rgba(255,255,255,.07);color:rgba(255,255,255,.8);}
.nb.active{background:rgba(255,255,255,.12);color:#fff;font-weight:500;}
.sb-foot{padding:14px;border-top:1px solid rgba(255,255,255,.08);}
.sb-user{display:flex;align-items:center;gap:10px;margin-bottom:10px;}
.sb-av{width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;color:#fff;flex-shrink:0;}
.sb-info span{display:block;font-size:13px;color:#fff;font-weight:500;}
.sb-info small{font-size:10px;color:rgba(255,255,255,.35);}
.lo-btn{display:block;width:100%;text-align:center;background:rgba(220,38,38,.15);border:1px solid rgba(220,38,38,.2);color:rgba(255,100,100,.8);padding:7px;border-radius:var(--r3);text-decoration:none;font-size:12px;font-weight:500;transition:all .15s;}
.lo-btn:hover{background:rgba(220,38,38,.25);}

/* MAIN */
.mn{margin-left:220px;flex:1;min-height:100vh;background:#141414;}
.topbar{background:#0a0a0a;border-bottom:1px solid #222;padding:0 28px;height:56px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:40;box-shadow:var(--shadow);}
.topbar h2{font-size:16px;font-weight:700;color:#fff;}
.topbar-right{display:flex;gap:10px;}
.cnt{padding:24px 28px;max-width:1400px;background:#141414;min-height:100vh;}
.pg{display:none;animation:fadeIn .25s ease;}.pg.active{display:block;}
@keyframes fadeIn{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:translateY(0)}}

/* STATS */
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(155px,1fr));gap:14px;margin-bottom:24px;}
.stat{background:#1a1a1a;border:1.5px solid #2a2a2a;border-radius:var(--r);padding:20px;position:relative;overflow:hidden;transition:box-shadow .2s,border-color .2s;}
.stat:hover{box-shadow:0 8px 24px rgba(229,9,20,.15);border-color:#e50914;}
.stat::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;}
.s1::before{background:linear-gradient(90deg,#0a0a0a,#333);}
.s2::before{background:linear-gradient(90deg,var(--green),#15803d);}
.s3::before{background:linear-gradient(90deg,var(--blue),#1d4ed8);}
.s4::before{background:linear-gradient(90deg,var(--amber),#b45309);}
.s5::before{background:linear-gradient(90deg,#7c3aed,#6d28d9);}
.s6::before{background:linear-gradient(90deg,#0891b2,#0e7490);}
.s7::before{background:linear-gradient(90deg,#e11d48,#be123c);}
.s8::before{background:linear-gradient(90deg,#059669,#047857);}
.stat-icon{font-size:22px;margin-bottom:10px;}
.stat-val{font-family:'Playfair Display',serif;font-size:26px;font-weight:700;color:#fff;line-height:1;}
.stat-lbl{font-size:11px;color:#666;margin-top:4px;text-transform:uppercase;letter-spacing:.04em;}

/* CHARTS */
.charts{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px;}
.chart-card{background:#1a1a1a;border:1.5px solid #2a2a2a;border-radius:var(--r);padding:20px;}
.chart-card h3{font-size:13px;font-weight:700;color:#666;text-transform:uppercase;letter-spacing:.06em;margin-bottom:16px;}

/* SECTION HEAD */
.sh{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;flex-wrap:wrap;gap:10px;}
.sh h3{font-size:16px;font-weight:700;color:#fff;}
.sh .acts{display:flex;gap:8px;flex-wrap:wrap;}

/* FILTERS */
.flt{background:#1a1a1a;border:1.5px solid #2a2a2a;border-radius:var(--r);padding:16px 20px;margin-bottom:16px;display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;}
.ff{display:flex;flex-direction:column;gap:4px;}
.ff label{font-size:10px;font-weight:700;color:#666;letter-spacing:.08em;text-transform:uppercase;}
input,select,textarea{background:#222;border:1.5px solid #333;border-radius:var(--r3);color:#fff;font:inherit;font-size:13px;padding:8px 12px;outline:none;transition:all .15s;}
input:focus,select:focus,textarea:focus{border-color:#e50914;background:#2a2a2a;}
input::placeholder{color:#555;}

/* TABLE */
.tw{background:#1a1a1a;border:1.5px solid #2a2a2a;border-radius:var(--r);overflow:hidden;overflow-x:auto;}
table{width:100%;border-collapse:collapse;font-size:13px;color:#aaa;}
thead th{background:#111;color:#555;font-size:10px;text-transform:uppercase;letter-spacing:.1em;font-weight:700;padding:11px 14px;text-align:left;border-bottom:1.5px solid #2a2a2a;white-space:nowrap;}
tbody tr{border-bottom:1px solid #222;transition:background .1s;}
tbody tr:last-child{border-bottom:none;}
tbody tr:hover{background:#222;}
td{padding:11px 14px;vertical-align:middle;color:#aaa;}

/* BADGES */
.badge{display:inline-block;padding:3px 9px;border-radius:20px;font-size:11px;font-weight:600;}
.bg{background:rgba(70,211,105,.1);color:#46d369;border:1px solid rgba(70,211,105,.2);}
.bo{background:rgba(245,166,35,.1);color:#f5a623;border:1px solid rgba(245,166,35,.2);}
.br{background:rgba(229,9,20,.1);color:#e50914;border:1px solid rgba(229,9,20,.2);}
.bb{background:#222;color:#888;border:1px solid #333;}
.bp{background:rgba(124,58,237,.1);color:#a78bfa;border:1px solid rgba(124,58,237,.2);}
.stars{color:#f59e0b;letter-spacing:-1px;font-size:12px;}
.gt{display:flex;flex-wrap:wrap;gap:3px;}
.g{background:var(--off);border:1px solid var(--light);padding:1px 6px;border-radius:20px;font-size:10px;color:var(--gray2);}

/* BUTTONS */
.btn{display:inline-flex;align-items:center;gap:5px;border:1.5px solid transparent;border-radius:24px;cursor:pointer;font:inherit;font-size:13px;font-weight:600;padding:7px 16px;transition:all .2s;white-space:nowrap;}
.btn:hover{transform:translateY(-1px);}
.btn:active{transform:translateY(0);}
.btn-dark{background:#e50914;color:#fff;border-color:#e50914;}
.btn-dark:hover{background:#f40612;box-shadow:0 4px 16px rgba(229,9,20,.4);}
.btn-outline{background:transparent;color:#fff;border-color:#444;}
.btn-outline:hover{border-color:#fff;background:rgba(255,255,255,.08);}
.btn-red{background:rgba(229,9,20,.1);color:#e50914;border-color:rgba(229,9,20,.3);}
.btn-red:hover{background:#e50914;color:#fff;}
.btn-blue{background:rgba(0,113,235,.1);color:#0071eb;border-color:rgba(0,113,235,.3);}
.btn-sm{padding:4px 11px;font-size:12px;}

/* MODAL */
.ov{display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:200;align-items:center;justify-content:center;backdrop-filter:blur(6px);}
.ov.open{display:flex;animation:ovIn .2s ease;}
@keyframes ovIn{from{opacity:0}to{opacity:1}}
.mo{background:#181818;border:1.5px solid #2a2a2a;border-radius:20px;width:640px;max-width:95vw;max-height:90vh;overflow-y:auto;box-shadow:0 0 0 1px #333,0 20px 60px rgba(0,0,0,.6);animation:moIn .25s ease;}
@keyframes moIn{from{opacity:0;transform:scale(.97)}to{opacity:1;transform:scale(1)}}
.mh{padding:22px 26px 18px;border-bottom:1px solid #2a2a2a;display:flex;align-items:center;justify-content:space-between;}
.mh h2{font-family:'Playfair Display',serif;font-size:20px;color:#fff;}
.mclose{background:#222;border:1.5px solid #333;color:#888;width:30px;height:30px;border-radius:50%;cursor:pointer;font-size:15px;display:flex;align-items:center;justify-content:center;transition:all .15s;}
.mclose:hover{background:#e50914;color:#fff;border-color:#e50914;}
.mb{padding:22px 26px;background:#181818;}
.mf{padding:14px 26px 22px;display:flex;gap:10px;justify-content:flex-end;border-top:1px solid #2a2a2a;background:#181818;}
.fg2{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
.fg2 .full{grid-column:1/-1;}
.fg{display:flex;flex-direction:column;gap:5px;}
.fg label{font-size:11px;font-weight:700;color:#666;letter-spacing:.04em;}
.fg input,.fg select,.fg textarea{width:100%;}
.fg textarea{resize:vertical;min-height:72px;}
.gcb-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:6px;margin-top:3px;}
.gcb{display:flex;align-items:center;gap:6px;cursor:pointer;padding:7px 9px;border-radius:var(--r3);border:1.5px solid #333;background:#222;transition:all .15s;}
.gcb:hover{border-color:#e50914;}
.gcb input[type=checkbox]{accent-color:var(--black);width:13px;height:13px;}
.gcb.ck{border-color:#e50914;background:rgba(229,9,20,.1);}
.gcb span{font-size:12px;color:#aaa;}
.dr{display:flex;gap:8px;align-items:flex-end;}
.dr select{flex:1;}

/* POSTER UPLOAD */
.poster-upload{border:2px dashed #333;border-radius:var(--r2);padding:20px;text-align:center;cursor:pointer;transition:all .2s;background:#222;}
.poster-upload:hover{border-color:#e50914;background:#2a2a2a;}
.poster-upload input[type=file]{display:none;}
.poster-preview{width:80px;height:110px;border-radius:var(--r3);overflow:hidden;margin:0 auto 10px;background:#2a2a2a;display:flex;align-items:center;justify-content:center;font-size:30px;}
.poster-preview img{width:100%;height:100%;object-fit:cover;}

/* TOAST */
#toast{position:fixed;bottom:24px;right:24px;padding:12px 20px;border-radius:var(--r2);font-size:13px;font-weight:600;opacity:0;transition:all .3s;z-index:999;display:flex;align-items:center;gap:8px;box-shadow:var(--shadow-lg);}
#toast.show{opacity:1;transform:translateY(-4px);}
#toast.ok{background:#e50914;color:#fff;}
#toast.err{background:#333;color:#fff;border:1px solid #e50914;}

/* AUDIT */
.op{font-weight:700;font-size:11px;padding:2px 7px;border-radius:4px;}
.op-INSERT{background:rgba(70,211,105,.1);color:#46d369;}
.op-UPDATE{background:rgba(245,166,35,.1);color:#f5a623;}
.op-DELETE{background:rgba(229,9,20,.1);color:#e50914;}

/* NEWS & POLL CARDS */
.card-list{display:flex;flex-direction:column;gap:12px;}
.ncard{background:#1a1a1a;border:1.5px solid #2a2a2a;border-radius:var(--r2);padding:16px;}
.ncard h4{font-size:14px;font-weight:700;margin-bottom:6px;color:#fff;}
.ncard p{color:#888;font-size:13px;line-height:1.5;}
.ncard small{color:#555;font-size:11px;margin-top:6px;display:block;}
.poll-opt-bar{height:32px;background:#222;border-radius:var(--r3);overflow:hidden;border:1px solid #333;position:relative;margin-bottom:7px;}
.poll-fill{height:100%;background:rgba(229,9,20,.3);transition:width .5s;}
.poll-label{position:absolute;inset:0;display:flex;align-items:center;justify-content:space-between;padding:0 12px;font-size:12px;font-weight:500;color:#fff;}

/* POSTER CELL */
.pthumbn{width:36px;height:48px;border-radius:5px;object-fit:cover;background:var(--off);}

.ld,.em{text-align:center;color:#555;padding:40px;font-size:14px;}
::-webkit-scrollbar{width:5px;}::-webkit-scrollbar-track{background:#111;}::-webkit-scrollbar-thumb{background:#333;border-radius:3px;}
::-webkit-scrollbar-thumb:hover{background:#e50914;}
</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sb">
  <div class="sb-logo">
    <h1>CineDB</h1>
    <p>Management System</p>
    <div class="sb-badge">ADMIN PANEL</div>
  </div>
  <nav>
    <div class="nl">Overview</div>
    <button class="nb active" onclick="sp('dashboard',this)"><span class="ic">📊</span>Dashboard</button>
    <div class="nl">Movies</div>
    <button class="nb" onclick="sp('movies',this)"><span class="ic">🎬</span>All Movies</button>
    <button class="nb" onclick="sp('search',this)"><span class="ic">🔍</span>Search</button>
    <button class="nb" onclick="sp('compare',this)"><span class="ic">⚔</span>Compare</button>
    <div class="nl">Series</div>
    <button class="nb" onclick="sp('series',this)"><span class="ic">📺</span>All Series</button>
    <button class="nb" onclick="sp('episodes',this)"><span class="ic">🎞</span>Episodes</button>
    <div class="nl">Content</div>
    <button class="nb" onclick="sp('ratings',this)"><span class="ic">⭐</span>Ratings</button>
    <button class="nb" onclick="sp('directors',this)"><span class="ic">🎭</span>Directors</button>
    <button class="nb" onclick="sp('actors',this)"><span class="ic">🎤</span>Actors</button>
    <button class="nb" onclick="sp('boxoffice',this)"><span class="ic">💰</span>Box Office</button>
    <div class="nl">Booking</div>
    <button class="nb" onclick="sp('showtimes',this)"><span class="ic">🎟</span>Showtimes</button>
    <button class="nb" onclick="sp('bookings',this)"><span class="ic">📋</span>All Bookings</button>
    <button class="nb" onclick="sp('cinemas',this)"><span class="ic">🏛</span>Cinemas</button>
    <div class="nl">Community</div>
    <button class="nb" onclick="sp('polls',this)"><span class="ic">🗳</span>Polls</button>
    <button class="nb" onclick="sp('news',this)"><span class="ic">📰</span>News Feed</button>
    <button class="nb" onclick="sp('leaderboard',this)"><span class="ic">🏆</span>Leaderboard</button>
    <div class="nl">System</div>
    <button class="nb" onclick="sp('users',this)"><span class="ic">👥</span>Users</button>
    <button class="nb" onclick="sp('audit',this)"><span class="ic">📋</span>Audit Log</button>
  </nav>
  <div class="sb-foot">
    <div class="sb-user">
      <div class="sb-av"><?=strtoupper(substr($_SESSION['username'],0,1))?></div>
      <div class="sb-info"><span><?=htmlspecialchars($_SESSION['username'])?></span><small>Administrator</small></div>
    </div>
    <a href="../includes/logout.php" class="lo-btn">⏻ Sign Out</a>
  </div>
</div>

<!-- MAIN -->
<div class="mn">
<div class="topbar">
  <h2 id="pt">Dashboard</h2>
  <div class="topbar-right">
    <button class="btn btn-outline btn-sm" onclick="sp('movies',document.querySelector('[onclick*=movies]'))">＋ Add Movie</button>
    <button class="btn btn-dark btn-sm" onclick="openAddMov()">Quick Add</button>
  </div>
</div>

<div class="cnt">

<!-- DASHBOARD -->
<div class="pg active" id="pg-dashboard">
  <div class="stats">
    <div class="stat s1"><div class="stat-icon">🎬</div><div class="stat-val" id="s-total">—</div><div class="stat-lbl">Total Movies</div></div>
    <div class="stat s2"><div class="stat-icon">✅</div><div class="stat-val" id="s-rel">—</div><div class="stat-lbl">Released</div></div>
    <div class="stat s3"><div class="stat-icon">🔜</div><div class="stat-val" id="s-up">—</div><div class="stat-lbl">Upcoming</div></div>
    <div class="stat s4"><div class="stat-icon">⭐</div><div class="stat-val" id="s-avg">—</div><div class="stat-lbl">Avg Rating</div></div>
    <div class="stat s5"><div class="stat-icon">💰</div><div class="stat-val" id="s-box">—</div><div class="stat-lbl">Box Office</div></div>
    <div class="stat s6"><div class="stat-icon">👥</div><div class="stat-val" id="s-users">—</div><div class="stat-lbl">Users</div></div>
    <div class="stat s7"><div class="stat-icon">🎟</div><div class="stat-val" id="s-bk">—</div><div class="stat-lbl">Bookings</div></div>
    <div class="stat s8"><div class="stat-icon">💵</div><div class="stat-val" id="s-rev">—</div><div class="stat-lbl">Revenue</div></div>
  </div>
  <div class="charts">
    <div class="chart-card"><h3>Movies by Genre</h3><canvas id="genreChart" height="220"></canvas></div>
    <div class="chart-card"><h3>Box Office by Year</h3><canvas id="yearChart" height="220"></canvas></div>
  </div>
  <div class="sh"><h3>🔥 Trending Movies</h3></div>
  <div class="tw"><table><thead><tr><th>Rank</th><th>Poster</th><th>Title</th><th>Year</th><th>Director</th><th>Rating</th><th>Views</th><th>Score</th></tr></thead>
  <tbody id="trend-tb"><tr><td colspan="8" class="ld">Loading…</td></tr></tbody></table></div>
</div>

<!-- MOVIES -->
<div class="pg" id="pg-movies">
  <div class="sh"><h3>All Movies</h3>
    <div class="acts">
      <button class="btn btn-outline btn-sm" onclick="openDirMod()">＋ Director</button>
      <button class="btn btn-dark" onclick="openAddMov()">＋ Add Movie</button>
    </div>
  </div>
  <div class="tw"><table><thead><tr><th>Poster</th><th>Title</th><th>Year</th><th>Director</th><th>Genres</th><th>Cert</th><th>Rating</th><th>Box Office</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody id="mov-tb"><tr><td colspan="10" class="ld">Loading…</td></tr></tbody></table></div>
</div>

<!-- SEARCH -->
<div class="pg" id="pg-search">
  <div class="sh"><h3>Search & Filter</h3></div>
  <div class="flt">
    <div class="ff"><label>Keyword</label><input id="s-kw" placeholder="Title / director" style="width:180px"></div>
    <div class="ff"><label>Status</label><select id="s-st" style="width:120px"><option value="">All</option><option>Released</option><option>Upcoming</option><option>Cancelled</option></select></div>
    <div class="ff"><label>Genre</label><select id="s-gn" style="width:120px"><option value="">All</option></select></div>
    <div class="ff"><label>Year From</label><input id="s-yf" type="number" placeholder="1990" style="width:85px"></div>
    <div class="ff"><label>Year To</label><input id="s-yt" type="number" placeholder="2026" style="width:85px"></div>
    <button class="btn btn-dark" onclick="doSearch()">Search</button>
    <button class="btn btn-outline" onclick="clearSrch()">Clear</button>
  </div>
  <div class="tw"><table><thead><tr><th>Poster</th><th>Title</th><th>Year</th><th>Director</th><th>Genres</th><th>Rating</th><th>Box Office</th><th>Status</th></tr></thead>
  <tbody id="srch-tb"><tr><td colspan="8" class="em">Enter criteria above</td></tr></tbody></table></div>
</div>

<!-- RATINGS -->
<div class="pg" id="pg-ratings">
  <div class="sh"><h3>Ratings & Reviews</h3></div>
  <div class="flt" style="align-items:flex-end">
    <div class="ff"><label>Movie</label><select id="r-sel" style="width:260px" onchange="loadRatings()"><option value="">— choose —</option></select></div>
    <button class="btn btn-dark" onclick="openRatMod()">＋ Add Review</button>
  </div>
  <div class="tw"><table><thead><tr><th>#</th><th>Reviewer</th><th>Score</th><th>Review</th><th>Date</th><th></th></tr></thead>
  <tbody id="rat-tb"><tr><td colspan="6" class="em">Select a movie</td></tr></tbody></table></div>
</div>

<!-- BOX OFFICE -->
<div class="pg" id="pg-boxoffice">
  <div class="sh"><h3>💰 Box Office Top 10</h3></div>
  <div class="tw"><table><thead><tr><th>Rank</th><th>Poster</th><th>Title</th><th>Year</th><th>Director</th><th>Gross (USD)</th><th>Rating</th><th>Status</th></tr></thead>
  <tbody id="box-tb"><tr><td colspan="8" class="ld">Loading…</td></tr></tbody></table></div>
</div>

<!-- DIRECTORS -->
<div class="pg" id="pg-directors">
  <div class="sh"><h3>Directors</h3><button class="btn btn-dark" onclick="openDirMod()">＋ Add Director</button></div>
  <div class="tw"><table><thead><tr><th>#</th><th>Name</th><th>Nationality</th><th>Birth Year</th><th>Movies</th></tr></thead>
  <tbody id="dir-tb"><tr><td colspan="5" class="ld">Loading…</td></tr></tbody></table></div>
</div>

<!-- ACTORS -->
<div class="pg" id="pg-actors">
  <div class="sh"><h3>🎤 Actors</h3><button class="btn btn-dark" onclick="openActorMod()">＋ Add Actor</button></div>
  <div class="tw"><table><thead><tr><th>Photo</th><th>Name</th><th>Nationality</th><th>Birth Year</th><th>Movies</th><th>Actions</th></tr></thead>
  <tbody id="actor-tb"><tr><td colspan="6" class="ld">Loading…</td></tr></tbody></table></div>
</div>

<!-- ACTOR CAST MODAL (assign actor to movie) -->
<div class="ov" id="cast-mod">
<div class="mo" style="width:480px">
  <div class="mh"><h2>Assign to Movie</h2><button class="mclose" onclick="cm('cast-mod')">✕</button></div>
  <div class="mb"><div class="fg2">
    <div class="fg full"><label>Movie *</label><select id="cast-mov" style="width:100%"><option value="">— select —</option></select></div>
    <div class="fg full"><label>Role Name</label><input id="cast-role" placeholder="e.g. Bruce Wayne"></div>
  </div></div>
  <div class="mf"><button class="btn btn-outline" onclick="cm('cast-mod')">Cancel</button><button class="btn btn-dark" onclick="saveCast()">Assign</button></div>
</div></div>

<!-- SERIES -->
<div class="pg" id="pg-series">
  <div class="sh"><h3>📺 All Series</h3><button class="btn btn-dark" onclick="openAddSeries()">＋ Add Series</button></div>
  <div class="tw"><table><thead><tr><th>Poster</th><th>Title</th><th>Years</th><th>Genres</th><th>Seasons</th><th>Episodes</th><th>Rating</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody id="series-tb"><tr><td colspan="9" class="ld">Loading…</td></tr></tbody></table></div>
</div>

<!-- EPISODES -->
<div class="pg" id="pg-episodes">
  <div class="sh"><h3>🎞 Episodes</h3><button class="btn btn-dark" onclick="openAddEpisode()">＋ Add Episode</button></div>
  <div class="flt">
    <div class="ff"><label>Series</label><select id="ep-ser-sel" style="width:280px" onchange="loadEpisodes()"><option value="">— select series —</option></select></div>
  </div>
  <div class="tw"><table><thead><tr><th>Season</th><th>Ep #</th><th>Title</th><th>Air Date</th><th>Duration</th><th>Actions</th></tr></thead>
  <tbody id="ep-tb"><tr><td colspan="6" class="em">Select a series above</td></tr></tbody></table></div>
</div>

<!-- COMPARE -->
<div class="pg" id="pg-compare">
  <div class="sh"><h3>⚔ Compare Movies</h3></div>
  <div class="flt">
    <div class="ff"><label>Movie 1</label><select id="cmp1" style="width:240px"><option value="">— select —</option></select></div>
    <div class="ff"><label>Movie 2</label><select id="cmp2" style="width:240px"><option value="">— select —</option></select></div>
    <button class="btn btn-dark" onclick="doCompare()">Compare</button>
  </div>
  <div id="cmp-result"></div>
</div>

<!-- SHOWTIMES -->
<div class="pg" id="pg-showtimes">
  <div class="sh"><h3>Showtimes</h3><button class="btn btn-dark" onclick="openShowMod()">＋ Add Showtime</button></div>
  <div class="tw"><table><thead><tr><th>#</th><th>Movie</th><th>Cinema</th><th>Date</th><th>Time</th><th>Seats Left</th><th>Normal</th><th>VIP</th><th>Premium</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody id="show-tb"><tr><td colspan="11" class="ld">Loading…</td></tr></tbody></table></div>
</div>

<!-- BOOKINGS -->
<div class="pg" id="pg-bookings">
  <div class="sh"><h3>All Bookings</h3></div>
  <div class="tw"><table><thead><tr><th>Ref</th><th>User</th><th>Movie</th><th>Cinema</th><th>Date</th><th>Seats</th><th>Type</th><th>Total</th><th>Status</th></tr></thead>
  <tbody id="book-tb"><tr><td colspan="9" class="ld">Loading…</td></tr></tbody></table></div>
</div>

<!-- CINEMAS -->
<div class="pg" id="pg-cinemas">
  <div class="sh"><h3>Cinemas</h3><button class="btn btn-dark" onclick="openCinMod()">＋ Add Cinema</button></div>
  <div class="tw"><table><thead><tr><th>#</th><th>Name</th><th>Location</th><th>Total Seats</th><th>Actions</th></tr></thead>
  <tbody id="cin-tb"><tr><td colspan="5" class="ld">Loading…</td></tr></tbody></table></div>
</div>

<!-- POLLS -->
<div class="pg" id="pg-polls">
  <div class="sh"><h3>Polls</h3><button class="btn btn-dark" onclick="openPollMod()">＋ Create Poll</button></div>
  <div class="card-list" id="polls-list"><div class="ld">Loading…</div></div>
</div>

<!-- NEWS -->
<div class="pg" id="pg-news">
  <div class="sh"><h3>News Feed</h3><button class="btn btn-dark" onclick="openNewsMod()">＋ Post News</button></div>
  <div class="card-list" id="news-list"><div class="ld">Loading…</div></div>
</div>

<!-- LEADERBOARD -->
<div class="pg" id="pg-leaderboard">
  <div class="sh"><h3>🏆 Leaderboard</h3></div>
  <div class="tw"><table><thead><tr><th>Rank</th><th>Username</th><th>Reviews</th><th>Movies Reviewed</th><th>Avg Score</th></tr></thead>
  <tbody id="lb-tb"><tr><td colspan="5" class="ld">Loading…</td></tr></tbody></table></div>
</div>

<!-- USERS -->
<div class="pg" id="pg-users">
  <div class="sh"><h3>Users</h3></div>
  <div class="tw"><table><thead><tr><th>#</th><th>Username</th><th>Email</th><th>Role</th><th>Joined</th></tr></thead>
  <tbody id="usr-tb"><tr><td colspan="5" class="ld">Loading…</td></tr></tbody></table></div>
</div>

<!-- AUDIT LOG -->
<div class="pg" id="pg-audit">
  <div class="sh"><h3>Audit Log <small style="font-size:12px;font-weight:400;color:var(--gray)">— MySQL triggers</small></h3>
    <button class="btn btn-outline btn-sm" onclick="loadAudit()">↻ Refresh</button>
  </div>
  <div class="tw"><table><thead><tr><th>ID</th><th>Op</th><th>Table</th><th>Record</th><th>Old Data</th><th>New Data</th><th>Time</th></tr></thead>
  <tbody id="aud-tb"><tr><td colspan="7" class="ld">Loading…</td></tr></tbody></table></div>
</div>

</div></div><!-- /cnt /mn -->

<!-- MOVIE MODAL -->
<div class="ov" id="mov-mod">
<div class="mo">
  <div class="mh"><h2 id="mm-title">Add Movie</h2><button class="mclose" onclick="cm('mov-mod')">✕</button></div>
  <div class="mb"><input type="hidden" id="f-id">
    <div class="fg2">
      <div class="fg full"><label>Title *</label><input id="f-title" placeholder="Movie title"></div>
      <div class="fg"><label>Release Year *</label><input id="f-year" type="number" placeholder="2024"></div>
      <div class="fg"><label>Release Date</label><input id="f-rdate" type="date"></div>
      <div class="fg"><label>Duration (min)</label><input id="f-dur" type="number" placeholder="120"></div>
      <div class="fg"><label>Language</label><input id="f-lang" placeholder="English"></div>
      <div class="fg"><label>Certificate</label><select id="f-cert"><option>U</option><option>PG</option><option>12A</option><option>15</option><option>18</option></select></div>
      <div class="fg"><label>Status</label><select id="f-status"><option>Released</option><option>Upcoming</option><option>Cancelled</option></select></div>
      <div class="fg"><label>Box Office (USD)</label><input id="f-box" type="number" placeholder="0"></div>
      <div class="fg full"><label>Director</label><div class="dr"><select id="f-dir"><option value="0">— select —</option></select><button class="btn btn-blue btn-sm" onclick="openDirMod(true)">＋ New</button></div></div>
      <div class="fg full"><label>Trailer URL</label><input id="f-trailer" placeholder="https://youtube.com/watch?v=..."></div>
      <div class="fg full"><label>Description</label><textarea id="f-desc" placeholder="Short synopsis…"></textarea></div>
      <div class="fg full"><label>Genres</label><div class="gcb-grid" id="gcbs"></div></div>
      <!-- POSTER UPLOAD -->
      <div class="fg full">
        <label>Movie Poster</label>
        <div class="poster-upload" onclick="document.getElementById('poster-file').click()" id="poster-drop">
          <div class="poster-preview" id="poster-prev"><span>🎬</span></div>
          <p style="font-size:13px;color:var(--gray2);margin-bottom:4px">Click to upload poster</p>
          <p style="font-size:11px;color:var(--gray)">JPG, PNG, WebP · Max 5MB</p>
          <input type="file" id="poster-file" accept="image/*" onchange="previewPoster(this)">
        </div>
        <div id="poster-status" style="font-size:12px;color:var(--gray);margin-top:6px"></div>
      </div>
    </div>
  </div>
  <div class="mf"><button class="btn btn-outline" onclick="cm('mov-mod')">Cancel</button><button class="btn btn-dark" onclick="saveMov()">💾 Save Movie</button></div>
</div></div>

<!-- DIRECTOR MODAL -->
<div class="ov" id="dir-mod">
<div class="mo" style="width:440px">
  <div class="mh"><h2>Add Director</h2><button class="mclose" onclick="cm('dir-mod')">✕</button></div>
  <div class="mb"><div class="fg2">
    <div class="fg full"><label>Full Name *</label><input id="d-name" placeholder="Director name"></div>
    <div class="fg"><label>Nationality</label><input id="d-nat" placeholder="e.g. American"></div>
    <div class="fg"><label>Birth Year</label><input id="d-by" type="number" placeholder="1970"></div>
    <div class="fg full"><label>Bio</label><textarea id="d-bio" placeholder="Short biography…"></textarea></div>
  </div></div>
  <div class="mf"><button class="btn btn-outline" onclick="cm('dir-mod')">Cancel</button><button class="btn btn-dark" onclick="saveDir()">Save Director</button></div>
</div></div>

<!-- RATING MODAL -->
<div class="ov" id="rat-mod">
<div class="mo" style="width:460px">
  <div class="mh"><h2>Add Review</h2><button class="mclose" onclick="cm('rat-mod')">✕</button></div>
  <div class="mb"><div class="fg2">
    <div class="fg"><label>Reviewer *</label><input id="rf-name" placeholder="Name"></div>
    <div class="fg"><label>Score (0.5–10) *</label><input id="rf-score" type="number" step="0.5" min="0.5" max="10"></div>
    <div class="fg full"><label>Review</label><textarea id="rf-text"></textarea></div>
  </div></div>
  <div class="mf"><button class="btn btn-outline" onclick="cm('rat-mod')">Cancel</button><button class="btn btn-dark" onclick="saveRat()">Submit</button></div>
</div></div>

<!-- SHOWTIME MODAL -->
<div class="ov" id="show-mod">
<div class="mo" style="width:500px">
  <div class="mh"><h2>Add Showtime</h2><button class="mclose" onclick="cm('show-mod')">✕</button></div>
  <div class="mb"><div class="fg2">
    <div class="fg full"><label>Movie *</label><select id="sm-mov" style="width:100%"><option value="">— select —</option></select></div>
    <div class="fg full"><label>Cinema *</label><select id="sm-cin" style="width:100%"><option value="">— select —</option></select></div>
    <div class="fg"><label>Show Date *</label><input id="sm-date" type="date"></div>
    <div class="fg"><label>Show Time *</label><input id="sm-time" type="time"></div>
    <div class="fg"><label>Total Seats</label><input id="sm-seats" type="number" placeholder="100"></div>
    <div class="fg"><label>Normal Price (₹)</label><input id="sm-pn" type="number" placeholder="150"></div>
    <div class="fg"><label>VIP Price (₹)</label><input id="sm-pv" type="number" placeholder="300"></div>
    <div class="fg"><label>Premium Price (₹)</label><input id="sm-pp" type="number" placeholder="500"></div>
  </div></div>
  <div class="mf"><button class="btn btn-outline" onclick="cm('show-mod')">Cancel</button><button class="btn btn-dark" onclick="saveShow()">Save</button></div>
</div></div>

<!-- CINEMA MODAL -->
<div class="ov" id="cin-mod">
<div class="mo" style="width:420px">
  <div class="mh"><h2>Add Cinema</h2><button class="mclose" onclick="cm('cin-mod')">✕</button></div>
  <div class="mb"><div class="fg2">
    <div class="fg full"><label>Cinema Name *</label><input id="cn-name" placeholder="e.g. PVR Cinemas"></div>
    <div class="fg full"><label>Location</label><input id="cn-loc" placeholder="e.g. Mall Road, Delhi"></div>
    <div class="fg full"><label>Total Seats</label><input id="cn-seats" type="number" placeholder="100"></div>
  </div></div>
  <div class="mf"><button class="btn btn-outline" onclick="cm('cin-mod')">Cancel</button><button class="btn btn-dark" onclick="saveCin()">Save</button></div>
</div></div>

<!-- ACTOR MODAL -->
<div class="ov" id="actor-mod">
<div class="mo" style="width:500px">
  <div class="mh"><h2 id="actor-mod-title">Add Actor</h2><button class="mclose" onclick="cm('actor-mod')">✕</button></div>
  <div class="mb"><input type="hidden" id="act-id">
    <div class="fg2">
      <div class="fg full"><label>Full Name *</label><input id="act-name" placeholder="Actor name"></div>
      <div class="fg"><label>Nationality</label><input id="act-nat" placeholder="e.g. American"></div>
      <div class="fg"><label>Birth Year</label><input id="act-by" type="number" placeholder="1980"></div>
      <div class="fg full"><label>Bio</label><textarea id="act-bio" placeholder="Short biography…"></textarea></div>
      <div class="fg full">
        <label>Actor Photo</label>
        <div class="poster-upload" onclick="document.getElementById('actor-photo-file').click()" id="actor-photo-drop">
          <div class="poster-preview" id="actor-photo-prev"><span>🎤</span></div>
          <p style="font-size:13px;color:var(--gray2);margin-bottom:4px">Click to upload photo</p>
          <p style="font-size:11px;color:var(--gray)">JPG, PNG, WebP · Max 5MB</p>
          <input type="file" id="actor-photo-file" accept="image/*" onchange="previewActorPhoto(this)">
        </div>
        <div id="actor-photo-status" style="font-size:12px;color:var(--gray);margin-top:6px"></div>
      </div>
    </div>
  </div>
  <div class="mf"><button class="btn btn-outline" onclick="cm('actor-mod')">Cancel</button><button class="btn btn-dark" onclick="saveActor()">💾 Save Actor</button></div>
</div></div>

<!-- SERIES MODAL -->
<div class="ov" id="series-mod">
<div class="mo">
  <div class="mh"><h2 id="ser-mod-title">Add Series</h2><button class="mclose" onclick="cm('series-mod')">✕</button></div>
  <div class="mb"><input type="hidden" id="ser-id">
    <div class="fg2">
      <div class="fg full"><label>Title *</label><input id="ser-title" placeholder="Series title"></div>
      <div class="fg"><label>Start Year</label><input id="ser-sy" type="number" placeholder="2024"></div>
      <div class="fg"><label>End Year</label><input id="ser-ey" type="number" placeholder="Leave blank if ongoing"></div>
      <div class="fg"><label>Language</label><input id="ser-lang" placeholder="English"></div>
      <div class="fg"><label>Certificate</label><select id="ser-cert"><option>U</option><option>PG</option><option>12A</option><option>15</option><option>18</option></select></div>
      <div class="fg"><label>Status</label><select id="ser-status"><option>Ongoing</option><option>Ended</option><option>Upcoming</option><option>Cancelled</option></select></div>
      <div class="fg full"><label>Trailer URL</label><input id="ser-trailer" placeholder="https://youtube.com/watch?v=..."></div>
      <div class="fg full"><label>Description</label><textarea id="ser-desc" placeholder="Series synopsis…"></textarea></div>
      <div class="fg full"><label>Genres</label><div class="gcb-grid" id="ser-gcbs"></div></div>
      <div class="fg full">
        <label>Series Poster</label>
        <div class="poster-upload" onclick="document.getElementById('series-poster-file').click()">
          <div class="poster-preview" id="series-poster-prev"><span>📺</span></div>
          <p style="font-size:13px;color:var(--gray2);margin-bottom:4px">Click to upload poster</p>
          <p style="font-size:11px;color:var(--gray)">JPG, PNG, WebP · Max 5MB</p>
          <input type="file" id="series-poster-file" accept="image/*" onchange="previewSeriesPoster(this)">
        </div>
        <div id="series-poster-status" style="font-size:12px;color:var(--gray);margin-top:6px"></div>
      </div>
    </div>
  </div>
  <div class="mf"><button class="btn btn-outline" onclick="cm('series-mod')">Cancel</button><button class="btn btn-dark" onclick="saveSeries()">💾 Save Series</button></div>
</div></div>

<!-- EPISODE MODAL -->
<div class="ov" id="ep-mod">
<div class="mo" style="width:480px">
  <div class="mh"><h2 id="ep-mod-title">Add Episode</h2><button class="mclose" onclick="cm('ep-mod')">✕</button></div>
  <div class="mb"><input type="hidden" id="ep-id">
    <div class="fg2">
      <div class="fg full"><label>Series *</label><select id="ep-ser" style="width:100%"><option value="">— select —</option></select></div>
      <div class="fg"><label>Season *</label><input id="ep-season" type="number" placeholder="1" min="1"></div>
      <div class="fg"><label>Episode # *</label><input id="ep-num" type="number" placeholder="1" min="1"></div>
      <div class="fg full"><label>Episode Title</label><input id="ep-title" placeholder="e.g. Pilot"></div>
      <div class="fg"><label>Air Date</label><input id="ep-date" type="date"></div>
      <div class="fg"><label>Duration (min)</label><input id="ep-dur" type="number" placeholder="45"></div>
      <div class="fg full"><label>Description</label><textarea id="ep-desc" placeholder="Episode description…" style="min-height:60px"></textarea></div>
    </div>
  </div>
  <div class="mf"><button class="btn btn-outline" onclick="cm('ep-mod')">Cancel</button><button class="btn btn-dark" onclick="saveEpisode()">💾 Save Episode</button></div>
</div></div>

<!-- POLL MODAL -->
<div class="ov" id="poll-mod">
<div class="mo" style="width:500px">
  <div class="mh"><h2>Create Poll</h2><button class="mclose" onclick="cm('poll-mod')">✕</button></div>
  <div class="mb">
    <div class="fg" style="margin-bottom:16px"><label>Poll Question *</label><input id="pl-q" placeholder="e.g. Best Nolan film?"></div>
    <p style="font-size:11px;font-weight:700;color:var(--gray2);text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px">Options</p>
    <div id="pl-opts">
      <div class="poll-opt-row" style="display:flex;gap:8px;margin-bottom:8px"><select class="opt-mov" style="width:180px"><option value="">Custom text</option></select><input class="opt-txt" placeholder="Option text" style="flex:1"></div>
      <div class="poll-opt-row" style="display:flex;gap:8px;margin-bottom:8px"><select class="opt-mov" style="width:180px"><option value="">Custom text</option></select><input class="opt-txt" placeholder="Option text" style="flex:1"></div>
      <div class="poll-opt-row" style="display:flex;gap:8px;margin-bottom:8px"><select class="opt-mov" style="width:180px"><option value="">Custom text</option></select><input class="opt-txt" placeholder="Option text" style="flex:1"></div>
    </div>
  </div>
  <div class="mf"><button class="btn btn-outline" onclick="cm('poll-mod')">Cancel</button><button class="btn btn-dark" onclick="savePoll()">Create</button></div>
</div></div>

<!-- NEWS MODAL -->
<div class="ov" id="news-mod">
<div class="mo" style="width:480px">
  <div class="mh"><h2>Post News</h2><button class="mclose" onclick="cm('news-mod')">✕</button></div>
  <div class="mb"><div class="fg2">
    <div class="fg full"><label>Headline *</label><input id="nw-title" placeholder="News headline…"></div>
    <div class="fg full"><label>Related Movie</label><select id="nw-mov" style="width:100%"><option value="0">— none —</option></select></div>
    <div class="fg full"><label>Content</label><textarea id="nw-content" style="min-height:100px"></textarea></div>
  </div></div>
  <div class="mf"><button class="btn btn-outline" onclick="cm('news-mod')">Cancel</button><button class="btn btn-dark" onclick="saveNews()">Post</button></div>
</div></div>

<div id="toast"></div>

<script>
const A='api.php';
let allG=[],allMov=[],fromMov=false;
let gChart,yChart;

const ptitles={dashboard:'Dashboard',movies:'All Movies',series:'All Series',episodes:'Episodes',search:'Search & Filter',ratings:'Ratings',boxoffice:'Box Office',directors:'Directors',actors:'Actors',compare:'Compare Movies',showtimes:'Showtimes',bookings:'All Bookings',cinemas:'Cinemas',polls:'Polls',news:'News Feed',leaderboard:'Leaderboard',users:'Users',audit:'Audit Log'};

function toast(m,t='ok'){const el=document.getElementById('toast');el.textContent=m;el.className=`show ${t}`;setTimeout(()=>el.className='',3000);}
function fmt(n){n=parseInt(n)||0;if(n>=1e9)return'$'+(n/1e9).toFixed(2)+'B';if(n>=1e6)return'$'+(n/1e6).toFixed(1)+'M';return n>0?'$'+n.toLocaleString():'—';}
function stars(r){r=parseFloat(r)||0;const f=Math.round(r/2);return'★'.repeat(f)+'☆'.repeat(5-f);}
function sbadge(s){const c={Released:'bg',Upcoming:'bo',Cancelled:'br',Housefull:'br',Confirmed:'bg',Archived:'bp'};return`<span class="badge ${c[s]||'bb'}">${s}</span>`;}
function pt(p){return p?`<img src="${p}" class="pthumbn" onerror="this.style.display='none'">`:`<div class="pthumbn" style="display:flex;align-items:center;justify-content:center;font-size:16px">🎬</div>`;}
function gt(g){if(!g)return'—';return g.split(', ').map(x=>`<span class="g">${x}</span>`).join('');}
async function api(action,body=null){const url=`${A}?action=${action}`;const o=body?{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(body)}:{};return(await fetch(url,o)).json();}
function cm(id){document.getElementById(id).classList.remove('open');}
document.querySelectorAll('.ov').forEach(o=>o.addEventListener('click',e=>{if(e.target===o)o.classList.remove('open');}));

function sp(id,btn){
  document.querySelectorAll('.pg').forEach(p=>p.classList.remove('active'));
  document.querySelectorAll('.nb').forEach(b=>b.classList.remove('active'));
  document.getElementById('pg-'+id).classList.add('active');
  if(btn)btn.classList.add('active');
  document.getElementById('pt').textContent=ptitles[id]||id;
  if(id==='boxoffice')loadBox();
  if(id==='audit')loadAudit();
  if(id==='ratings'){loadRatMovSel();}
  if(id==='users')loadUsers();
  if(id==='directors')loadDirs();
  if(id==='showtimes')loadShows();
  if(id==='bookings')loadBookings();
  if(id==='cinemas')loadCinemas();
  if(id==='polls')loadPolls();
  if(id==='news')loadNews();
  if(id==='leaderboard')loadLB();
  if(id==='series')loadSeriesAdmin();
  if(id==='episodes'){loadEpSerSel();loadEpisodes();}
  if(id==='actors')loadActors();
  if(id==='compare')initCmp();
  if(id==='search')initSrchGenres();
  if(id==='dashboard')loadDash();
  if(id==='movies')loadMovies();
}

/* DASHBOARD */
async function loadDash(){
  const [s,mv,tr,gs,ys]=await Promise.all([api('stats'),api('list'),api('trending'),api('genreStats'),api('yearlyBox')]);
  allMov=mv;
  document.getElementById('s-total').textContent=s.total||0;
  document.getElementById('s-rel').textContent=s.released||0;
  document.getElementById('s-up').textContent=s.upcoming||0;
  document.getElementById('s-avg').textContent=s.avgR||'—';
  document.getElementById('s-box').textContent=fmt(s.box);
  document.getElementById('s-users').textContent=s.users||0;
  document.getElementById('s-bk').textContent=s.bookings||0;
  document.getElementById('s-rev').textContent=s.revenue?'₹'+parseFloat(s.revenue).toLocaleString():'₹0';
  // Trending table
  document.getElementById('trend-tb').innerHTML=tr.map((m,i)=>`<tr>
    <td style="font-weight:800;font-size:16px;text-align:center">${['🥇','🥈','🥉'][i]||i+1}</td>
    <td>${pt(m.poster)}</td>
    <td style="font-weight:600">${m.title}</td>
    <td>${m.release_year}</td>
    <td style="color:var(--gray2)">${m.director||'—'}</td>
    <td><span class="stars">${stars(m.avg_rating)}</span> <b>${m.avg_rating||0}</b></td>
    <td style="color:var(--gray2)">${parseInt(m.view_count||0).toLocaleString()}</td>
    <td><b style="color:var(--amber)">${m.trending_score?parseFloat(m.trending_score).toFixed(1):'—'}</b></td>
  </tr>`).join('');
  // Charts
  if(gChart)gChart.destroy(); if(yChart)yChart.destroy();
  gChart=new Chart(document.getElementById('genreChart').getContext('2d'),{type:'doughnut',data:{labels:gs.map(g=>g.name),datasets:[{data:gs.map(g=>g.count),backgroundColor:['#0a0a0a','#333','#666','#999','#bbb','#ddd','#444','#222','#555','#888'],borderWidth:0}]},options:{plugins:{legend:{labels:{color:'#666',font:{size:11}}}},cutout:'65%'}});
  yChart=new Chart(document.getElementById('yearChart').getContext('2d'),{type:'bar',data:{labels:ys.map(y=>y.release_year),datasets:[{data:ys.map(y=>y.total),backgroundColor:'rgba(10,10,10,.7)',borderRadius:4}]},options:{plugins:{legend:{display:false}},scales:{y:{ticks:{color:'#aaa',callback:v=>v>=1e9?(v/1e9).toFixed(1)+'B':v>=1e6?(v/1e6).toFixed(0)+'M':v},grid:{color:'rgba(0,0,0,.04)'}},x:{ticks:{color:'#aaa'},grid:{display:false}}}}});
}

/* MOVIES */
async function loadMovies(){
  allMov=await api('list');
  const tb=document.getElementById('mov-tb');
  if(!allMov.length){tb.innerHTML='<tr><td colspan="10" class="em">No movies</td></tr>';return;}
  tb.innerHTML=allMov.map((m,i)=>`<tr>
    <td>${pt(m.poster)}</td>
    <td style="font-weight:600;max-width:180px">${m.title}</td>
    <td>${m.release_year}</td>
    <td style="color:var(--gray2)">${m.director||'—'}</td>
    <td><div class="gt">${gt(m.genres)}</div></td>
    <td><span class="badge bb">${m.certificate||'PG'}</span></td>
    <td><span class="stars">${stars(m.avg_rating)}</span> <b>${m.avg_rating||0}</b><span style="color:var(--gray);font-size:11px"> (${m.rating_count||0})</span></td>
    <td style="font-weight:600">${fmt(m.box_office)}</td>
    <td>${sbadge(m.status)}</td>
    <td style="white-space:nowrap">
      <button class="btn btn-outline btn-sm" onclick="openEditMov(${m.movie_id})">✏ Edit</button>
      <button class="btn btn-blue btn-sm" onclick="uploadPoster(${m.movie_id},'${m.title.replace(/'/g,"\\'")}')">📷</button>
      <button class="btn btn-red btn-sm" onclick="delMov(${m.movie_id},'${m.title.replace(/'/g,"\\'")}')">🗑</button>
    </td></tr>`).join('');
}

/* POSTER UPLOAD */
let curPosterMovId=null;
function previewPoster(input){
  const file=input.files[0]; if(!file)return;
  const prev=document.getElementById('poster-prev');
  const reader=new FileReader();
  reader.onload=e=>{prev.innerHTML=`<img src="${e.target.result}">`;}
  reader.readAsDataURL(file);
  document.getElementById('poster-status').textContent='Ready to upload after saving movie.';
}

function uploadPoster(id,title){
  curPosterMovId=id;
  const input=document.createElement('input');input.type='file';input.accept='image/*';
  input.onchange=async()=>{
    const file=input.files[0];if(!file)return;
    const fd=new FormData();fd.append('poster',file);fd.append('movie_id',id);
    toast('Uploading poster…');
    const res=await fetch(`${A}`,{method:'POST',body:fd});
    const d=await res.json();
    if(d.success){toast('Poster uploaded! ✓');loadMovies();}
    else toast('Upload failed: '+(d.error||'unknown'),'err');
  };
  input.click();
}

async function uploadPosterAfterSave(movieId){
  const file=document.getElementById('poster-file').files[0];
  if(!file||!movieId)return;
  const fd=new FormData();fd.append('poster',file);fd.append('movie_id',movieId);
  const res=await fetch(`${A}`,{method:'POST',body:fd});
  const d=await res.json();
  if(d.success)toast('Poster uploaded! ✓');
}

/* ADD/EDIT MOVIE */
async function openAddMov(){
  document.getElementById('mm-title').textContent='Add Movie';
  document.getElementById('f-id').value='';
  ['f-title','f-year','f-dur','f-box','f-desc','f-trailer','f-rdate'].forEach(id=>document.getElementById(id).value='');
  document.getElementById('f-lang').value='English';document.getElementById('f-status').value='Released';document.getElementById('f-cert').value='PG';
  document.getElementById('poster-prev').innerHTML='<span>🎬</span>';
  document.getElementById('poster-file').value='';
  document.getElementById('poster-status').textContent='';
  await loadGCBs([]);await loadDirSel(0);
  sp('movies',document.querySelector('[onclick*=movies]'));
  document.getElementById('mov-mod').classList.add('open');
}

async function openEditMov(id){
  document.getElementById('mm-title').textContent='Edit Movie';
  const m=await api('get&id='+id);
  document.getElementById('f-id').value=m.movie_id;
  document.getElementById('f-title').value=m.title;
  document.getElementById('f-year').value=m.release_year;
  document.getElementById('f-dur').value=m.duration_min||'';
  document.getElementById('f-lang').value=m.language||'English';
  document.getElementById('f-status').value=m.status;
  document.getElementById('f-cert').value=m.certificate||'PG';
  document.getElementById('f-box').value=m.box_office||0;
  document.getElementById('f-desc').value=m.description||'';
  document.getElementById('f-trailer').value=m.trailer_url||'';
  document.getElementById('f-rdate').value=m.release_date||'';
  const prev=document.getElementById('poster-prev');
  prev.innerHTML=m.poster?`<img src="${m.poster}">`:'<span>🎬</span>';
  document.getElementById('poster-status').textContent=m.poster?'Current poster shown above':'No poster yet';
  await loadGCBs(m.genre_ids||[]);await loadDirSel(m.director_id);
  document.getElementById('mov-mod').classList.add('open');
}

async function loadGCBs(sel=[]){
  if(!allG.length)allG=await api('genres');
  const c=document.getElementById('gcbs');
  c.innerHTML=allG.map(g=>`<label class="gcb ${sel.includes(parseInt(g.genre_id))?'ck':''}" id="gcb-${g.genre_id}"><input type="checkbox" value="${g.genre_id}" ${sel.includes(parseInt(g.genre_id))?'checked':''} onchange="this.closest('.gcb').classList.toggle('ck',this.checked)"><span>${g.name}</span></label>`).join('');
}

async function loadDirSel(sel=0){
  const dirs=await api('directors');
  const s=document.getElementById('f-dir');
  s.innerHTML='<option value="0">— select —</option>';
  dirs.forEach(d=>{const o=document.createElement('option');o.value=d.director_id;o.textContent=d.name;if(d.director_id==sel)o.selected=true;s.appendChild(o);});
}

async function saveMov(){
  const id=document.getElementById('f-id').value;
  const gids=[...document.querySelectorAll('#gcbs input:checked')].map(c=>parseInt(c.value));
  const body={movieId:id?parseInt(id):0,title:document.getElementById('f-title').value.trim(),releaseYear:parseInt(document.getElementById('f-year').value),durationMin:parseInt(document.getElementById('f-dur').value)||0,language:document.getElementById('f-lang').value||'English',directorId:parseInt(document.getElementById('f-dir').value)||0,status:document.getElementById('f-status').value,certificate:document.getElementById('f-cert').value,boxOffice:parseInt(document.getElementById('f-box').value)||0,description:document.getElementById('f-desc').value.trim(),trailerUrl:document.getElementById('f-trailer').value.trim(),releaseDate:document.getElementById('f-rdate').value,genreIds:gids};
  if(!body.title||!body.releaseYear){toast('Title and year required','err');return;}
  const res=await api(id?'update':'add',body);
  if(res.success||res.movieId){
    const movieId=res.movieId||body.movieId;
    if(document.getElementById('poster-file').files[0])await uploadPosterAfterSave(movieId);
    toast(id?'Movie updated!':'Movie added!');cm('mov-mod');loadMovies();
  } else toast('Error: '+(res.error||'unknown'),'err');
}

async function delMov(id,title){
  if(!confirm(`Delete "${title}"? Cannot be undone!`))return;
  const r=await api('delete',{movieId:id});
  if(r.success){toast('Movie deleted');loadMovies();}else toast('Failed','err');
}

/* SEARCH */
async function initSrchGenres(){
  if(!allG.length)allG=await api('genres');
  const s=document.getElementById('s-gn');s.innerHTML='<option value="">All</option>';
  allG.forEach(g=>{const o=document.createElement('option');o.value=g.name;o.textContent=g.name;s.appendChild(o);});
}

async function doSearch(){
  const url=`${A}?action=search&q=${encodeURIComponent(document.getElementById('s-kw').value)}&status=${document.getElementById('s-st').value}&genre=${document.getElementById('s-gn').value}&yearFrom=${document.getElementById('s-yf').value}&yearTo=${document.getElementById('s-yt').value}`;
  const mv=await fetch(url).then(r=>r.json());
  const tb=document.getElementById('srch-tb');
  if(!mv.length){tb.innerHTML='<tr><td colspan="8" class="em">No results</td></tr>';return;}
  tb.innerHTML=mv.map((m,i)=>`<tr><td>${pt(m.poster)}</td><td style="font-weight:600">${m.title}</td><td>${m.release_year}</td><td style="color:var(--gray2)">${m.director||'—'}</td><td><div class="gt">${gt(m.genres)}</div></td><td><span class="stars">${stars(m.avg_rating)}</span> ${m.avg_rating||0}</td><td>${fmt(m.box_office)}</td><td>${sbadge(m.status)}</td></tr>`).join('');
}

function clearSrch(){['s-kw','s-yf','s-yt'].forEach(id=>document.getElementById(id).value='');document.getElementById('s-st').value='';document.getElementById('s-gn').value='';document.getElementById('srch-tb').innerHTML='<tr><td colspan="8" class="em">Enter criteria above</td></tr>';}

/* DIRECTORS */
function openDirMod(fromM=false){fromMov=fromM;['d-name','d-nat','d-by','d-bio'].forEach(id=>document.getElementById(id).value='');document.getElementById('dir-mod').classList.add('open');}
async function saveDir(){
  const name=document.getElementById('d-name').value.trim();if(!name){toast('Name required','err');return;}
  const r=await api('addDirector',{name,nationality:document.getElementById('d-nat').value.trim(),birthYear:parseInt(document.getElementById('d-by').value)||0,bio:document.getElementById('d-bio').value.trim()});
  if(r.success){toast(`"${name}" added!`);cm('dir-mod');if(fromMov)await loadDirSel(r.directorId);loadDirs();}else toast('Error','err');
}
async function loadDirs(){
  const dirs=await api('directors');const tb=document.getElementById('dir-tb');
  const movMap={};allMov.forEach(m=>{if(m.director_id)movMap[m.director_id]=(movMap[m.director_id]||0)+1;});
  tb.innerHTML=dirs.map((d,i)=>`<tr><td style="color:var(--gray)">${i+1}</td><td style="font-weight:600">${d.name}</td><td style="color:var(--gray2)">${d.nationality||'—'}</td><td style="color:var(--gray2)">${d.birth_year||'—'}</td><td><span class="badge bb">${movMap[d.director_id]||0} films</span></td></tr>`).join('');
}

/* RATINGS */
async function loadRatMovSel(){const mv=await api('list');const s=document.getElementById('r-sel');const cur=s.value;s.innerHTML='<option value="">— choose —</option>';mv.forEach(m=>{const o=document.createElement('option');o.value=m.movie_id;o.textContent=`${m.title} (${m.release_year})`;if(m.movie_id==cur)o.selected=true;s.appendChild(o);});}
async function loadRatings(){const id=document.getElementById('r-sel').value;const tb=document.getElementById('rat-tb');if(!id){tb.innerHTML='<tr><td colspan="6" class="em">Select a movie</td></tr>';return;}const rs=await api('ratings&id='+id);if(!rs.length){tb.innerHTML='<tr><td colspan="6" class="em">No reviews yet</td></tr>';return;}tb.innerHTML=rs.map((r,i)=>`<tr><td style="color:var(--gray)">${i+1}</td><td style="font-weight:500">${r.reviewer}</td><td><span class="stars">${stars(r.score)}</span> <b>${r.score}</b></td><td style="color:var(--gray2);max-width:240px">${r.review_text||'—'}</td><td style="color:var(--gray);font-size:12px">${r.rated_at?r.rated_at.substring(0,10):''}</td><td><button class="btn btn-red btn-sm" onclick="delRat(${r.rating_id})">✕</button></td></tr>`).join('');}
function openRatMod(){if(!document.getElementById('r-sel').value){toast('Select a movie first','err');return;}['rf-name','rf-score','rf-text'].forEach(id=>document.getElementById(id).value='');document.getElementById('rat-mod').classList.add('open');}
async function saveRat(){const body={movieId:parseInt(document.getElementById('r-sel').value),reviewer:document.getElementById('rf-name').value.trim(),score:parseFloat(document.getElementById('rf-score').value),reviewText:document.getElementById('rf-text').value.trim()};if(!body.reviewer||!body.score){toast('Name & score required','err');return;}const r=await api('addRating',body);if(r.success){toast('Review added! Trigger updated avg ✓');cm('rat-mod');loadRatings();}else toast('Error','err');}
async function delRat(id){if(!confirm('Delete?'))return;const r=await api('deleteRating',{ratingId:id});if(r.success){toast('Deleted');loadRatings();}else toast('Failed','err');}

/* BOX OFFICE */
async function loadBox(){const mv=await api('topBox');const tb=document.getElementById('box-tb');const m=['🥇','🥈','🥉'];tb.innerHTML=mv.map((mo,i)=>`<tr><td style="font-size:20px;text-align:center">${m[i]||`<b>${i+1}</b>`}</td><td>${pt(mo.poster)}</td><td style="font-weight:600">${mo.title}</td><td>${mo.release_year}</td><td style="color:var(--gray2)">${mo.director||'—'}</td><td style="font-weight:700">${fmt(mo.box_office)}</td><td><span class="stars">${stars(mo.avg_rating)}</span> ${mo.avg_rating||0}</td><td>${sbadge(mo.status)}</td></tr>`).join('');}

/* SHOWTIMES */
async function loadShows(){const sh=await api('showtimes');const tb=document.getElementById('show-tb');if(!sh.length){tb.innerHTML='<tr><td colspan="11" class="em">No showtimes</td></tr>';return;}tb.innerHTML=sh.map((s,i)=>`<tr><td style="color:var(--gray)">${i+1}</td><td style="font-weight:600">${s.title}</td><td style="color:var(--gray2)">${s.cinema_name}</td><td>${s.show_date}</td><td>${s.show_time}</td><td><span class="badge ${s.seats_available>20?'bg':s.seats_available>0?'bo':'br'}">${s.seats_available}/${s.seats_total}</span></td><td>₹${s.price_normal}</td><td>₹${s.price_vip}</td><td>₹${s.price_premium}</td><td>${sbadge(s.status)}</td><td style="display:flex;gap:5px"><button class="btn btn-sm btn-outline" onclick="toggleST(${s.showtime_id},'${s.status}')">${s.status==='Active'?'Deactivate':'Activate'}</button><button class="btn btn-sm btn-red" onclick="deleteST(${s.showtime_id})">Remove</button></td></tr>`).join('');}
async function deleteST(id){if(!confirm('Delete this showtime?'))return;const r=await api('deleteShowtime',{showtimeId:id});if(r.success){toast('Showtime removed');loadShows();}else toast(r.error||'Error','err');}
async function toggleST(id,status){const r=await api('toggleShowtime',{showtimeId:id});if(r.success){toast(r.newStatus==='Active'?'Activated ✓':'Deactivated');loadShows();}else toast('Error','err');}

async function openShowMod(){
  const [mv,cn]=await Promise.all([api('list'),api('cinemas')]);
  const ms=document.getElementById('sm-mov');const cs=document.getElementById('sm-cin');
  ms.innerHTML='<option value="">— movie —</option>';mv.forEach(m=>{const o=document.createElement('option');o.value=m.movie_id;o.textContent=m.title;ms.appendChild(o);});
  cs.innerHTML='<option value="">— cinema —</option>';cn.forEach(c=>{const o=document.createElement('option');o.value=c.cinema_id;o.textContent=c.name;cs.appendChild(o);});
  document.getElementById('show-mod').classList.add('open');
}
async function saveShow(){const body={movieId:parseInt(document.getElementById('sm-mov').value),cinemaId:parseInt(document.getElementById('sm-cin').value),showDate:document.getElementById('sm-date').value,showTime:document.getElementById('sm-time').value,seats:parseInt(document.getElementById('sm-seats').value)||100,priceNormal:parseFloat(document.getElementById('sm-pn').value)||150,priceVip:parseFloat(document.getElementById('sm-pv').value)||300,pricePremium:parseFloat(document.getElementById('sm-pp').value)||500};if(!body.movieId||!body.cinemaId||!body.showDate||!body.showTime){toast('All fields required','err');return;}const r=await api('addShowtime',body);if(r.success){toast('Showtime added!');cm('show-mod');loadShows();}else toast('Error','err');}

/* BOOKINGS */
async function loadBookings(){const bk=await api('allBookings');const tb=document.getElementById('book-tb');if(!bk.length){tb.innerHTML='<tr><td colspan="9" class="em">No bookings</td></tr>';return;}tb.innerHTML=bk.map(b=>`<tr><td style="font-weight:700;font-size:12px">${b.booking_ref}</td><td style="font-weight:500">${b.username}</td><td>${b.movie_title}</td><td style="color:var(--gray2)">${b.cinema_name}</td><td>${b.show_date}</td><td><b>${b.num_seats}</b></td><td><span class="badge bp">${b.seat_type}</span></td><td style="font-weight:700">₹${b.total_price}</td><td>${sbadge(b.booking_status)}</td></tr>`).join('');}

/* CINEMAS */
async function loadCinemas(){const cn=await api('cinemas');const tb=document.getElementById('cin-tb');tb.innerHTML=cn.map((c,i)=>`<tr><td style="color:var(--gray)">${i+1}</td><td style="font-weight:600">${c.name}</td><td style="color:var(--gray2)">${c.location||'—'}</td><td>${c.total_seats}</td><td><button class="btn btn-sm btn-red" onclick="deleteCinema(${c.cinema_id})">Remove</button></td></tr>`).join('');}
async function deleteCinema(id){if(!confirm('Delete this cinema? This will fail if it has showtimes.'))return;const r=await api('deleteCinema',{cinemaId:id});if(r.success){toast('Cinema removed');loadCinemas();}else toast(r.error||'Error','err');}
function openCinMod(){['cn-name','cn-loc','cn-seats'].forEach(id=>document.getElementById(id).value='');document.getElementById('cin-mod').classList.add('open');}
async function saveCin(){const name=document.getElementById('cn-name').value.trim();if(!name){toast('Name required','err');return;}const r=await api('addCinema',{name,location:document.getElementById('cn-loc').value.trim(),seats:parseInt(document.getElementById('cn-seats').value)||100});if(r.success){toast('Cinema added!');cm('cin-mod');loadCinemas();}else toast('Error','err');}

/* POLLS */
async function loadPolls(){
  const polls=await api('polls');const el=document.getElementById('polls-list');
  if(!polls.length){el.innerHTML='<div class="em">No polls yet</div>';return;}
  el.innerHTML=polls.map(p=>{const total=p.options.reduce((s,o)=>s+parseInt(o.vote_count||0),0);
    return`<div class="ncard"><h4>🗳 ${p.question}</h4>${p.options.map(o=>{const pct=total>0?Math.round((o.vote_count/total)*100):0;return`<div class="poll-opt-bar"><div class="poll-fill" style="width:${pct}%"></div><div class="poll-label"><span>${o.option_text||o.mt||'Option'}</span><span><b>${o.vote_count}</b> votes (${pct}%)</span></div></div>`;}).join('')}<small>Total votes: ${total}</small></div>`;
  }).join('');
}

async function openPollMod(){
  const mv=await api('list');
  document.querySelectorAll('.opt-mov').forEach(s=>{s.innerHTML='<option value="">Custom text</option>';mv.forEach(m=>{const o=document.createElement('option');o.value=m.movie_id;o.textContent=m.title;s.appendChild(o);});});
  document.querySelectorAll('.opt-txt').forEach(i=>i.value='');
  document.getElementById('pl-q').value='';
  document.getElementById('poll-mod').classList.add('open');
}

async function savePoll(){
  const q=document.getElementById('pl-q').value.trim();if(!q){toast('Question required','err');return;}
  const opts=[...document.querySelectorAll('.poll-opt-row')].map(row=>{const mid=row.querySelector('.opt-mov').value;const txt=row.querySelector('.opt-txt').value.trim();const title=mid?row.querySelector(`.opt-mov option[value="${mid}"]`)?.textContent:'';return{movieId:parseInt(mid)||0,text:txt||title};}).filter(o=>o.text||o.movieId);
  if(opts.length<2){toast('At least 2 options required','err');return;}
  const r=await api('addPoll',{question:q,options:opts});
  if(r.success){toast('Poll created!');cm('poll-mod');loadPolls();}else toast('Error','err');
}

/* NEWS */
async function loadNews(){const news=await api('news');const el=document.getElementById('news-list');if(!news.length){el.innerHTML='<div class="em">No news yet</div>';return;}el.innerHTML=news.map(n=>`<div class="ncard"><h4>📰 ${n.title}</h4>${n.movie_title?`<p style="color:var(--amber);font-size:12px;margin-bottom:5px">🎬 ${n.movie_title}</p>`:''}<p>${n.content||''}</p><small>${n.username||'admin'} · ${n.posted_at?n.posted_at.substring(0,10):''}</small></div>`).join('');}

async function openNewsMod(){const mv=await api('list');const s=document.getElementById('nw-mov');s.innerHTML='<option value="0">— none —</option>';mv.forEach(m=>{const o=document.createElement('option');o.value=m.movie_id;o.textContent=m.title;s.appendChild(o);});document.getElementById('nw-title').value='';document.getElementById('nw-content').value='';document.getElementById('news-mod').classList.add('open');}
async function saveNews(){const title=document.getElementById('nw-title').value.trim();if(!title){toast('Title required','err');return;}const r=await api('addNews',{title,content:document.getElementById('nw-content').value.trim(),movieId:parseInt(document.getElementById('nw-mov').value)||0});if(r.success){toast('News posted!');cm('news-mod');loadNews();}else toast('Error','err');}

/* LEADERBOARD */
async function loadLB(){const lb=await api('leaderboard');const tb=document.getElementById('lb-tb');const m=['🥇','🥈','🥉'];tb.innerHTML=lb.map((u,i)=>`<tr><td style="font-size:20px;text-align:center">${m[i]||`<b>${i+1}</b>`}</td><td style="font-weight:600">${u.username}</td><td><span class="badge bg">${u.review_count} reviews</span></td><td style="color:var(--gray2)">${u.movies_reviewed}</td><td><b>${u.avg_score||0}</b></td></tr>`).join('');}

/* USERS */
async function loadUsers(){const us=await api('users');const tb=document.getElementById('usr-tb');tb.innerHTML=us.map((u,i)=>`<tr><td style="color:var(--gray)">${i+1}</td><td style="font-weight:500">${u.username}</td><td style="color:var(--gray2)">${u.email}</td><td>${u.role==='admin'?'<span class="badge br">Admin</span>':'<span class="badge bb">User</span>'}</td><td style="color:var(--gray);font-size:12px">${u.created_at?u.created_at.substring(0,10):''}</td></tr>`).join('');}

/* AUDIT */
async function loadAudit(){const logs=await api('auditLog');const tb=document.getElementById('aud-tb');tb.innerHTML=logs.map(l=>`<tr><td style="color:var(--gray)">${l.log_id}</td><td><span class="op op-${l.operation}">${l.operation}</span></td><td><span class="badge bb">${l.table_name}</span></td><td style="color:var(--gray2)">#${l.record_id}</td><td style="color:var(--gray);font-size:11px;max-width:200px;word-break:break-all">${l.old_data||'—'}</td><td style="color:var(--gray);font-size:11px;max-width:200px;word-break:break-all">${l.new_data||'—'}</td><td style="color:var(--gray);font-size:11px;white-space:nowrap">${l.changed_at?l.changed_at.substring(0,16):''}</td></tr>`).join('');}

/* COMPARE */
async function initCmp(){if(!allMov.length)allMov=await api('list');[document.getElementById('cmp1'),document.getElementById('cmp2')].forEach(s=>{s.innerHTML='<option value="">— select —</option>';allMov.forEach(m=>{const o=document.createElement('option');o.value=m.movie_id;o.textContent=`${m.title} (${m.release_year})`;s.appendChild(o);});});}
async function doCompare(){
  const id1=document.getElementById('cmp1').value,id2=document.getElementById('cmp2').value;
  if(!id1||!id2){toast('Select 2 movies','err');return;}
  const d=await api(`compareMovies&id1=${id1}&id2=${id2}`);
  const m1=d.movie1,m2=d.movie2;
  const win=(v1,v2,hi=true)=>{const a=parseFloat(v1)||0,b=parseFloat(v2)||0;if(a===b)return['',''];return hi?(a>b?['cmp-win','']:['','cmp-win']):(a<b?['cmp-win','']:['','cmp-win']);};
  const row=(lbl,v1,v2,hi=true)=>{const[c1,c2]=win(v1,v2,hi);return`<tr><td style="color:var(--gray2);font-weight:600">${lbl}</td><td class="${c1}" style="text-align:center;font-weight:500">${v1||'—'}</td><td class="${c2}" style="text-align:center;font-weight:500">${v2||'—'}</td></tr>`;};
  document.getElementById('cmp-result').innerHTML=`<style>.cmp-win{color:var(--green);font-weight:700!important;}</style>
    <div class="tw"><table><thead style="background:var(--black);color:#fff"><tr><th style="background:var(--off);color:var(--gray2)">Category</th><th style="text-align:center">${m1.title}</th><th style="text-align:center">${m2.title}</th></tr></thead>
    <tbody>${row('Year',m1.release_year,m2.release_year,false)}${row('Duration',m1.duration_min,m2.duration_min,false)}${row('Rating',m1.avg_rating,m2.avg_rating)}${row('Reviews',m1.rating_count,m2.rating_count)}${row('Box Office',m1.box_office,m2.box_office)}${row('Views',m1.view_count,m2.view_count)}
    <tr><td style="color:var(--gray2);font-weight:600">Director</td><td style="text-align:center">${m1.director||'—'}</td><td style="text-align:center">${m2.director||'—'}</td></tr>
    <tr><td style="color:var(--gray2);font-weight:600">Genres</td><td style="text-align:center;font-size:12px">${m1.genres||'—'}</td><td style="text-align:center;font-size:12px">${m2.genres||'—'}</td></tr>
    </tbody></table></div>`;
}

/* ACTORS */
let curActorId=null;
async function loadActors(){
  const actors=await api('actors');
  const tb=document.getElementById('actor-tb');
  if(!actors.length){tb.innerHTML='<tr><td colspan="6" class="em">No actors yet</td></tr>';return;}
  tb.innerHTML=actors.map((a,i)=>`<tr>
    <td>${a.photo?`<img src="${a.photo}" style="width:36px;height:48px;object-fit:cover;border-radius:5px" onerror="this.style.display='none'">`:`<div style="width:36px;height:48px;background:var(--off);border-radius:5px;display:flex;align-items:center;justify-content:center;font-size:18px">🎤</div>`}</td>
    <td style="font-weight:600">${a.name}</td>
    <td style="color:var(--gray2)">${a.nationality||'—'}</td>
    <td>${a.birth_year||'—'}</td>
    <td><span class="badge bb">${a.movie_count||0} movies</span></td>
    <td style="display:flex;gap:5px">
      <button class="btn btn-sm btn-blue" onclick="openAssignCast(${a.actor_id},'${a.name.replace(/'/g,"\\'")}')">＋ Assign</button>
      <button class="btn btn-sm btn-outline" onclick="editActor(${a.actor_id})">Edit</button>
      <button class="btn btn-sm btn-red" onclick="deleteActor(${a.actor_id})">Remove</button>
    </td>
  </tr>`).join('');
}

function openActorMod(){
  curActorId=null;
  document.getElementById('actor-mod-title').textContent='Add Actor';
  ['act-name','act-nat','act-bio'].forEach(id=>document.getElementById(id).value='');
  document.getElementById('act-by').value='';
  document.getElementById('act-id').value='';
  document.getElementById('actor-photo-prev').innerHTML='<span>🎤</span>';
  document.getElementById('actor-photo-status').textContent='';
  document.getElementById('actor-mod').classList.add('open');
}

async function editActor(id){
  const actors=await api('actors');
  const a=actors.find(x=>x.actor_id==id);
  if(!a)return;
  curActorId=id;
  document.getElementById('actor-mod-title').textContent='Edit Actor';
  document.getElementById('act-id').value=id;
  document.getElementById('act-name').value=a.name||'';
  document.getElementById('act-nat').value=a.nationality||'';
  document.getElementById('act-by').value=a.birth_year||'';
  document.getElementById('act-bio').value=a.bio||'';
  document.getElementById('actor-photo-prev').innerHTML=a.photo?`<img src="${a.photo}" style="width:100%;height:100%;object-fit:cover">`:'<span>🎤</span>';
  document.getElementById('actor-photo-status').textContent='';
  document.getElementById('actor-mod').classList.add('open');
}

function previewActorPhoto(input){
  const file=input.files[0];if(!file)return;
  const reader=new FileReader();
  reader.onload=e=>{document.getElementById('actor-photo-prev').innerHTML=`<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover">`;};
  reader.readAsDataURL(file);
}

async function saveActor(){
  const name=document.getElementById('act-name').value.trim();
  if(!name){toast('Name required','err');return;}
  const id=document.getElementById('act-id').value;
  const body={name,nationality:document.getElementById('act-nat').value.trim(),birthYear:parseInt(document.getElementById('act-by').value)||0,bio:document.getElementById('act-bio').value.trim(),actorId:parseInt(id)||0};
  const r=await api(id?'updateActor':'addActor',body);
  if(r.success){
    // Upload photo if selected
    const file=document.getElementById('actor-photo-file').files[0];
    const aid=id||r.actorId;
    if(file&&aid){
      document.getElementById('actor-photo-status').textContent='Uploading photo…';
      const fd=new FormData();fd.append('actor_photo',file);fd.append('actor_id',aid);
      const up=await fetch('api.php?action=uploadActorPhoto',{method:'POST',body:fd});
      const ur=await up.json();
      if(ur.success)document.getElementById('actor-photo-status').textContent='Photo uploaded ✓';
      else document.getElementById('actor-photo-status').textContent='Photo upload failed';
    }
    toast(id?'Actor updated!':'Actor added!');cm('actor-mod');loadActors();
  } else toast(r.error||'Error','err');
}

async function deleteActor(id){
  if(!confirm('Delete this actor?'))return;
  const r=await api('deleteActor',{actorId:id});
  if(r.success){toast('Actor removed');loadActors();}
  else toast(r.error||'Error','err');
}

async function openAssignCast(actorId,actorName){
  curActorId=actorId;
  const mv=await api('list');
  const s=document.getElementById('cast-mov');
  s.innerHTML='<option value="">— select movie —</option>';
  mv.forEach(m=>{const o=document.createElement('option');o.value=m.movie_id;o.textContent=`${m.title} (${m.release_year})`;s.appendChild(o);});
  document.getElementById('cast-role').value='';
  document.querySelector('#cast-mod .mh h2').textContent=`Assign ${actorName} to Movie`;
  document.getElementById('cast-mod').classList.add('open');
}

async function saveCast(){
  const movieId=parseInt(document.getElementById('cast-mov').value);
  const role=document.getElementById('cast-role').value.trim();
  if(!movieId){toast('Select a movie','err');return;}
  if(!curActorId){toast('No actor selected','err');return;}
  const r=await api('assignActor',{actorId:curActorId,movieId,roleName:role});
  if(r.success){toast('Actor assigned to movie! ✓');cm('cast-mod');}
  else toast(r.error||'Error','err');
}

/* SERIES */
let allSeriesList=[];
async function loadSeriesAdmin(){
  allSeriesList=await api('seriesList');
  const tb=document.getElementById('series-tb');
  if(!allSeriesList.length){tb.innerHTML='<tr><td colspan="9" class="em">No series yet</td></tr>';return;}
  tb.innerHTML=allSeriesList.map(s=>`<tr>
    <td>${s.poster?`<img src="${s.poster}" class="pthumbn" onerror="this.style.display='none'">`:`<div class="pthumbn" style="display:flex;align-items:center;justify-content:center;font-size:16px">📺</div>`}</td>
    <td style="font-weight:600">${s.title}</td>
    <td style="color:var(--gray2)">${s.start_year||'—'}${s.end_year?' – '+s.end_year:''}</td>
    <td><div class="gt">${gt(s.genres)}</div></td>
    <td style="text-align:center">${s.season_count||0}</td>
    <td style="text-align:center">${s.episode_count||0}</td>
    <td><b>${s.avg_rating||0}</b> <span style="color:var(--gray);font-size:11px">(${s.rating_count||0})</span></td>
    <td>${sbadge(s.status)}</td>
    <td style="white-space:nowrap;display:flex;gap:5px">
      <button class="btn btn-outline btn-sm" onclick="openEditSeries(${s.series_id})">✏ Edit</button>
      <button class="btn btn-blue btn-sm" onclick="uploadSeriesPoster(${s.series_id})">📷</button>
      <button class="btn btn-red btn-sm" onclick="deleteSeries(${s.series_id})">🗑</button>
    </td>
  </tr>`).join('');
}

async function openAddSeries(){
  document.getElementById('ser-mod-title').textContent='Add Series';
  document.getElementById('ser-id').value='';
  ['ser-title','ser-lang','ser-trailer','ser-desc'].forEach(id=>document.getElementById(id).value='');
  document.getElementById('ser-sy').value='';document.getElementById('ser-ey').value='';
  document.getElementById('ser-status').value='Ongoing';
  document.getElementById('series-poster-prev').innerHTML='<span>📺</span>';
  document.getElementById('series-poster-status').textContent='';
  // Load genres
  if(!allG.length)allG=await api('genres');
  document.getElementById('ser-gcbs').innerHTML=allG.map(g=>`<label class="gcb"><input type="checkbox" value="${g.genre_id}"><span>${g.name}</span></label>`).join('');
  document.querySelectorAll('#ser-gcbs .gcb').forEach(l=>l.addEventListener('change',function(){this.classList.toggle('ck',this.querySelector('input').checked);}));
  document.getElementById('series-mod').classList.add('open');
}

async function openEditSeries(id){
  const s=allSeriesList.find(x=>x.series_id==id);if(!s)return;
  document.getElementById('ser-mod-title').textContent='Edit Series';
  document.getElementById('ser-id').value=id;
  document.getElementById('ser-title').value=s.title||'';
  document.getElementById('ser-sy').value=s.start_year||'';
  document.getElementById('ser-ey').value=s.end_year||'';
  document.getElementById('ser-lang').value=s.language||'English';
  document.getElementById('ser-cert').value=s.certificate||'PG';
  document.getElementById('ser-status').value=s.status||'Ongoing';
  document.getElementById('ser-trailer').value=s.trailer_url||'';
  document.getElementById('ser-desc').value=s.description||'';
  document.getElementById('series-poster-prev').innerHTML=s.poster?`<img src="${s.poster}" style="width:100%;height:100%;object-fit:cover">`:'<span>📺</span>';
  document.getElementById('series-poster-status').textContent='';
  if(!allG.length)allG=await api('genres');
  const serGenres=s.genres?s.genres.split(', '):[];
  document.getElementById('ser-gcbs').innerHTML=allG.map(g=>{const ck=serGenres.includes(g.name);return`<label class="gcb ${ck?'ck':''}"><input type="checkbox" value="${g.genre_id}" ${ck?'checked':''}><span>${g.name}</span></label>`;}).join('');
  document.querySelectorAll('#ser-gcbs .gcb').forEach(l=>l.addEventListener('change',function(){this.classList.toggle('ck',this.querySelector('input').checked);}));
  document.getElementById('series-mod').classList.add('open');
}

function previewSeriesPoster(input){
  const file=input.files[0];if(!file)return;
  const reader=new FileReader();
  reader.onload=e=>{document.getElementById('series-poster-prev').innerHTML=`<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover">`;};
  reader.readAsDataURL(file);
}

async function saveSeries(){
  const title=document.getElementById('ser-title').value.trim();
  if(!title){toast('Title required','err');return;}
  const id=document.getElementById('ser-id').value;
  const genreIds=[...document.querySelectorAll('#ser-gcbs input:checked')].map(i=>parseInt(i.value));
  const body={title,startYear:parseInt(document.getElementById('ser-sy').value)||0,endYear:parseInt(document.getElementById('ser-ey').value)||0,language:document.getElementById('ser-lang').value||'English',certificate:document.getElementById('ser-cert').value,status:document.getElementById('ser-status').value,trailerUrl:document.getElementById('ser-trailer').value,description:document.getElementById('ser-desc').value,genreIds,seriesId:parseInt(id)||0};
  const r=await api(id?'updateSeries':'addSeries',body);
  if(r.success){
    const sid=id||r.seriesId;
    const file=document.getElementById('series-poster-file').files[0];
    if(file&&sid){
      document.getElementById('series-poster-status').textContent='Uploading poster…';
      const fd=new FormData();fd.append('series_poster',file);fd.append('series_id',sid);
      const up=await fetch('api.php?action=uploadSeriesPoster',{method:'POST',body:fd});
      const ur=await up.json();
      document.getElementById('series-poster-status').textContent=ur.success?'Poster uploaded ✓':'Upload failed';
    }
    toast(id?'Series updated!':'Series added!');cm('series-mod');loadSeriesAdmin();
  } else toast(r.error||'Error','err');
}

async function deleteSeries(id){
  if(!confirm('Delete this series and all its episodes?'))return;
  const r=await api('deleteSeries',{seriesId:id});
  if(r.success){toast('Series deleted');loadSeriesAdmin();}
  else toast(r.error||'Error','err');
}

let curSeriesPosterId=null;
function uploadSeriesPoster(id){curSeriesPosterId=id;document.getElementById('series-poster-file').click();}

/* EPISODES */
async function loadEpSerSel(){
  if(!allSeriesList.length)allSeriesList=await api('seriesList');
  const s=document.getElementById('ep-ser-sel');
  const cur=s.value;
  s.innerHTML='<option value="">— select series —</option>';
  allSeriesList.forEach(sr=>{const o=document.createElement('option');o.value=sr.series_id;o.textContent=sr.title;s.appendChild(o);});
  if(cur)s.value=cur;
}

async function loadEpisodes(){
  const sid=document.getElementById('ep-ser-sel').value;
  const tb=document.getElementById('ep-tb');
  if(!sid){tb.innerHTML='<tr><td colspan="6" class="em">Select a series above</td></tr>';return;}
  const eps=await api('episodes&seriesId='+sid);
  if(!eps.length){tb.innerHTML='<tr><td colspan="6" class="em">No episodes yet. Click + Add Episode.</td></tr>';return;}
  tb.innerHTML=eps.map(e=>`<tr>
    <td><span class="badge bb">S${e.season}</span></td>
    <td style="font-weight:700;text-align:center">E${e.episode_no}</td>
    <td style="font-weight:600">${e.title||'Episode '+e.episode_no}</td>
    <td style="color:var(--gray2)">${e.air_date||'—'}</td>
    <td>${e.duration_min?e.duration_min+'min':'—'}</td>
    <td><button class="btn btn-red btn-sm" onclick="deleteEpisode(${e.episode_id})">Remove</button></td>
  </tr>`).join('');
}

async function openAddEpisode(){
  if(!allSeriesList.length)allSeriesList=await api('seriesList');
  document.getElementById('ep-mod-title').textContent='Add Episode';
  document.getElementById('ep-id').value='';
  ['ep-title','ep-desc'].forEach(id=>document.getElementById(id).value='');
  document.getElementById('ep-season').value=1;
  document.getElementById('ep-num').value='';
  document.getElementById('ep-date').value='';
  document.getElementById('ep-dur').value=45;
  const s=document.getElementById('ep-ser');
  s.innerHTML='<option value="">— select —</option>';
  allSeriesList.forEach(sr=>{const o=document.createElement('option');o.value=sr.series_id;o.textContent=sr.title;s.appendChild(o);});
  const cur=document.getElementById('ep-ser-sel').value;
  if(cur)s.value=cur;
  document.getElementById('ep-mod').classList.add('open');
}

async function saveEpisode(){
  const sid=parseInt(document.getElementById('ep-ser').value);
  const season=parseInt(document.getElementById('ep-season').value);
  const epNum=parseInt(document.getElementById('ep-num').value);
  if(!sid||!season||!epNum){toast('Series, Season and Episode # required','err');return;}
  const body={seriesId:sid,season,episodeNo:epNum,title:document.getElementById('ep-title').value.trim(),airDate:document.getElementById('ep-date').value,durationMin:parseInt(document.getElementById('ep-dur').value)||45,description:document.getElementById('ep-desc').value.trim()};
  const r=await api('addEpisode',body);
  if(r.success){toast('Episode added!');cm('ep-mod');loadEpisodes();}
  else toast(r.error||'Error','err');
}

async function deleteEpisode(id){
  if(!confirm('Delete this episode?'))return;
  const r=await api('deleteEpisode',{episodeId:id});
  if(r.success){toast('Episode removed');loadEpisodes();}
  else toast('Error','err');
}

/* INIT */
loadDash();
</script>
</body></html>
