<?php require_once '../includes/db.php'; requireLogin(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>CineDB</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400;1,700&display=swap');

:root{
  --black:#141414;--dark:#1a1a1a;--dark2:#222;--dark3:#2a2a2a;
  --white:#ffffff;--off:#1f1f1f;--light:#2a2a2a;--border:#333;
  --gray:#999;--gray2:#bbb;
  --red:#e50914;--red2:#f40612;--red-dark:#b00710;
  --green:#46d369;--amber:#f5a623;--blue:#0071eb;
  --r:16px;--r2:12px;--r3:8px;
  --shadow:0 1px 3px rgba(0,0,0,.4),0 4px 12px rgba(0,0,0,.3);
  --shadow-md:0 4px 6px rgba(0,0,0,.4),0 10px 30px rgba(0,0,0,.5);
  --shadow-lg:0 10px 15px rgba(0,0,0,.5),0 20px 60px rgba(0,0,0,.6);
  --shadow-xl:0 25px 50px rgba(0,0,0,.7);
}
*{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;}
body{background:#141414;color:#fff;font-family:'Inter',sans-serif;font-size:14px;}

@keyframes fadeIn{from{opacity:0}to{opacity:1}}
@keyframes fadeUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
@keyframes fadeDown{from{opacity:0;transform:translateY(-12px)}to{opacity:1;transform:translateY(0)}}
@keyframes fadeLeft{from{opacity:0;transform:translateX(-16px)}to{opacity:1;transform:translateX(0)}}
@keyframes fadeRight{from{opacity:0;transform:translateX(16px)}to{opacity:1;transform:translateX(0)}}
@keyframes scaleIn{from{opacity:0;transform:scale(.94)}to{opacity:1;transform:scale(1)}}
@keyframes scaleUp{from{opacity:0;transform:scale(.96) translateY(10px)}to{opacity:1;transform:scale(1) translateY(0)}}
@keyframes shimmer{0%{background-position:-200% 0}100%{background-position:200% 0}}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-6px)}}
@keyframes floatSlow{0%,100%{transform:translateY(0)}50%{transform:translateY(-4px)}}
@keyframes spin{to{transform:rotate(360deg)}}
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.6}}
@keyframes slideInRight{from{opacity:0;transform:translateX(30px)}to{opacity:1;transform:translateX(0)}}
@keyframes bounceIn{0%{opacity:0;transform:scale(.8)}60%{transform:scale(1.04)}100%{opacity:1;transform:scale(1)}}
@keyframes toastIn{from{opacity:0;transform:translateY(12px) scale(.96)}to{opacity:1;transform:translateY(0) scale(1)}}

.anim-fade{animation:fadeIn .4s ease both;}
.anim-up{animation:fadeUp .5s cubic-bezier(.16,1,.3,1) both;}
.anim-up-1{animation:fadeUp .5s cubic-bezier(.16,1,.3,1) .06s both;}
.anim-up-2{animation:fadeUp .5s cubic-bezier(.16,1,.3,1) .12s both;}
.anim-up-3{animation:fadeUp .5s cubic-bezier(.16,1,.3,1) .18s both;}
.anim-up-4{animation:fadeUp .5s cubic-bezier(.16,1,.3,1) .24s both;}
.anim-left{animation:fadeLeft .5s cubic-bezier(.16,1,.3,1) both;}
.anim-right{animation:fadeRight .5s cubic-bezier(.16,1,.3,1) both;}
.anim-scale{animation:scaleIn .35s cubic-bezier(.16,1,.3,1) both;}
.anim-bounce{animation:bounceIn .5s cubic-bezier(.16,1,.3,1) both;}

/* Page transition */
.pg.active{animation:fadeUp .4s cubic-bezier(.16,1,.3,1) both;}

/* Stagger children */
.stagger>*{animation:fadeUp .5s cubic-bezier(.16,1,.3,1) both;}
.stagger>*:nth-child(1){animation-delay:.04s}
.stagger>*:nth-child(2){animation-delay:.08s}
.stagger>*:nth-child(3){animation-delay:.12s}
.stagger>*:nth-child(4){animation-delay:.16s}
.stagger>*:nth-child(5){animation-delay:.20s}
.stagger>*:nth-child(6){animation-delay:.24s}

/* Smooth hover on all interactive cards */
.mc{transition:transform .3s cubic-bezier(.16,1,.3,1),box-shadow .3s cubic-bezier(.16,1,.3,1),border-color .3s ease;}
.trend-card{transition:transform .3s cubic-bezier(.16,1,.3,1);}
.lb-item{transition:transform .25s cubic-bezier(.16,1,.3,1),box-shadow .25s ease,border-color .25s ease;}
.lb-item:hover{transform:translateX(4px);}
.nc{transition:transform .25s cubic-bezier(.16,1,.3,1),box-shadow .25s ease;}
.poll-card{transition:box-shadow .25s ease;}
.rev-card{transition:background .2s ease,transform .2s ease;}
.rev-card:hover{transform:translateX(2px);}
.show-row{transition:border-color .2s ease,background .2s ease;}
.show-row:hover{background:var(--off);}
.cast-card{transition:transform .25s cubic-bezier(.16,1,.3,1);}
.cast-card:hover{transform:translateY(-4px);}
.cast-photo{transition:border-color .2s ease,box-shadow .2s ease;}
.cast-card:hover .cast-photo{border-color:var(--black);box-shadow:0 4px 12px rgba(0,0,0,.12);}
.dm-btn{transition:transform .2s ease,background .2s ease,border-color .2s ease,box-shadow .2s ease;}
.dm-btn:hover{box-shadow:0 4px 12px rgba(0,0,0,.1);}
.btn{transition:transform .2s cubic-bezier(.16,1,.3,1),box-shadow .2s ease,background .2s ease;}
.btn:hover{box-shadow:0 4px 14px rgba(0,0,0,.1);}
.nb{transition:color .15s ease,background .15s ease,transform .15s ease;}
.nb:hover{transform:translateY(-1px);}
.nb.active{transform:none;}
.sp{transition:border-color .2s ease,background .2s ease,transform .2s ease;}
.sp:hover{transform:translateY(-2px);}
.gfb{transition:all .2s cubic-bezier(.16,1,.3,1);}
.gfb.active{transform:scale(1.04);}
.mp-icon{transition:transform .2s cubic-bezier(.16,1,.3,1),background .15s ease,box-shadow .2s ease;}
.mp-icon:hover{box-shadow:0 4px 12px rgba(0,0,0,.15);}
.hero-card{transition:transform .35s cubic-bezier(.16,1,.3,1),box-shadow .35s ease;}
.hero-card:hover{transform:translateY(-10px)!important;box-shadow:0 20px 40px rgba(0,0,0,.5);}
.pst{transition:transform .2s ease,background .2s ease;}
.pst{background:#222;border-radius:var(--r3);padding:12px;text-align:center;transition:transform .2s,background .2s;}
.pst:hover{transform:translateY(-2px);background:#2a2a2a;}
.bdg{transition:transform .2s ease,background .2s ease;}
.bdg:hover{background:#e50914;border-color:#e50914;color:#fff;}
.seat-t{transition:border-color .2s ease,background .2s ease,transform .2s cubic-bezier(.16,1,.3,1);}
.seat-t:hover{transform:translateY(-2px);}
.seat-t.sel{transform:translateY(-2px);}
.num-ctrl button{transition:background .15s ease,color .15s ease,transform .15s ease;}
.num-ctrl button:hover{transform:scale(1.12);}
.tab-btn{transition:color .2s ease,border-color .2s ease;}

/* Modal animations */
.ov.open .dm{animation:scaleUp .35s cubic-bezier(.16,1,.3,1) both;}
.ov.open .bm{animation:scaleUp .35s cubic-bezier(.16,1,.3,1) both;}
.ov.open .actor-mo{animation:scaleUp .35s cubic-bezier(.16,1,.3,1) both;}

/* Toast */
#toast.show{animation:toastIn .3s cubic-bezier(.16,1,.3,1) both;}

/* Skeleton shimmer */
.skeleton{background:linear-gradient(90deg,var(--off) 25%,var(--light) 50%,var(--off) 75%);background-size:200% 100%;animation:shimmer 1.6s ease-in-out infinite;}

/* Smooth image load */
.mp img,.trend-poster img,.dm-head img{transition:transform .4s cubic-bezier(.16,1,.3,1),opacity .3s ease;}
.mp img{opacity:0;animation:fadeIn .4s ease .1s both;}
.trend-poster img{opacity:0;animation:fadeIn .4s ease .1s both;}

/* Header slide down */
header{animation:fadeDown .4s cubic-bezier(.16,1,.3,1) both;}

/* Search focus animation */
.hs input{transition:all .3s cubic-bezier(.16,1,.3,1);}
.hs input:focus{transform:none;box-shadow:0 0 0 3px rgba(10,10,10,.06),0 4px 16px rgba(0,0,0,.06);}

/* Hero stats count up feel */
.hstat .v{animation:bounceIn .6s cubic-bezier(.16,1,.3,1) both;}
.hstat:nth-child(1) .v{animation-delay:.2s}
.hstat:nth-child(2) .v{animation-delay:.3s}
.hstat:nth-child(3) .v{animation-delay:.4s}
.hstat:nth-child(4) .v{animation-delay:.5s}

/* Floating hero cards */
.hc1{animation:floatSlow 5s ease-in-out infinite;}
.hc2{animation:floatSlow 5s ease-in-out .8s infinite;}
.hc3{animation:floatSlow 5s ease-in-out 1.6s infinite;}

/* Poll bar fill animation */
.popt-fill{transition:width .8s cubic-bezier(.16,1,.3,1);}
.popt-bar{transition:border-color .2s ease,transform .15s ease;}
.popt-bar:hover{transform:scaleX(1.01);}

/* Watchlist/Favorites empty state */
.empty-icon{animation:floatSlow 4s ease-in-out infinite;}

/* Episode rows */
.ep-row{transition:background .2s ease,transform .15s ease;}
.ep-row:hover{transform:translateX(4px);}

/* Compare win highlight */
.cmp-win{animation:bounceIn .4s cubic-bezier(.16,1,.3,1) both;}

/* HEADER */
header{background:rgba(20,20,20,.97);border-bottom:1px solid #2a2a2a;padding:0 28px;height:58px;display:flex;align-items:center;gap:16px;position:sticky;top:0;z-index:100;backdrop-filter:blur(20px);}
.logo{font-family:'Playfair Display',serif;font-size:22px;color:#e50914;white-space:nowrap;flex-shrink:0;font-weight:700;letter-spacing:-.02em;text-shadow:0 0 20px rgba(229,9,20,.4);}
.logo em{font-style:italic;color:rgba(255,255,255,.5);}
.hs{flex:1;max-width:380px;position:relative;}
.hs input{width:100%;background:rgba(255,255,255,.08);border:1.5px solid rgba(255,255,255,.12);border-radius:24px;color:#fff;font:inherit;font-size:13px;padding:8px 16px 8px 38px;outline:none;transition:all .25s;}
.hs input:focus{background:rgba(255,255,255,.14);border-color:rgba(229,9,20,.6);box-shadow:0 0 0 3px rgba(229,9,20,.12);}
.hs input::placeholder{color:rgba(255,255,255,.3);}
.hs-icon{position:absolute;left:12px;top:50%;transform:translateY(-50%);font-size:13px;pointer-events:none;opacity:.5;}
nav{display:flex;gap:1px;margin-left:auto;flex-wrap:wrap;}
.nb{background:none;border:none;color:rgba(255,255,255,.6);font:inherit;font-size:13px;font-weight:500;padding:6px 12px;border-radius:20px;cursor:pointer;transition:all .2s;white-space:nowrap;}
.nb:hover{color:#fff;background:rgba(255,255,255,.1);transform:translateY(-1px);}
.nb.active{color:#fff;background:#e50914;font-weight:600;}
.um{display:flex;align-items:center;gap:8px;flex-shrink:0;}
.av{width:32px;height:32px;border-radius:50%;background:#e50914;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;color:#fff;cursor:pointer;transition:transform .2s;}
.av:hover{transform:scale(1.08);}
.lo{color:rgba(255,255,255,.4);text-decoration:none;font-size:12px;font-weight:500;transition:color .2s;}
.lo:hover{color:#e50914;}

/* MAIN */
main{max-width:1300px;margin:0 auto;padding:32px 20px;}
.pg{display:none;}.pg.active{display:block;animation:fadeUp .4s cubic-bezier(.16,1,.3,1) both;}

/* HERO */
.hero{background:linear-gradient(135deg,#1a0000 0%,#2d0000 40%,#141414 100%);border-radius:24px;padding:52px 56px;margin-bottom:44px;position:relative;overflow:hidden;border:1px solid rgba(229,9,20,.15);}
.hero::before{content:'';position:absolute;inset:0;background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");opacity:.4;pointer-events:none;}
.hero-content{position:relative;z-index:1;max-width:580px;}
.hero-tag{display:inline-flex;align-items:center;gap:6px;background:rgba(229,9,20,.15);border:1px solid rgba(229,9,20,.3);border-radius:20px;padding:4px 12px;font-size:11px;color:rgba(255,255,255,.85);font-weight:500;letter-spacing:.06em;text-transform:uppercase;margin-bottom:18px;}
.hero h1{font-family:'Playfair Display',serif;font-size:48px;color:#fff;line-height:1.08;letter-spacing:-.03em;margin-bottom:14px;}
.hero h1 em{font-style:italic;color:rgba(255,255,255,.35);}
.hero p{color:rgba(255,255,255,.55);font-size:15px;line-height:1.65;margin-bottom:32px;}
.hero-stats{display:flex;gap:36px;}
.hstat .v{font-family:'Playfair Display',serif;font-size:30px;font-weight:700;color:#fff;line-height:1;}
.hstat .l{font-size:11px;color:rgba(255,255,255,.35);margin-top:4px;text-transform:uppercase;letter-spacing:.08em;}
.hero-deco{position:absolute;right:0;top:0;bottom:0;width:340px;display:flex;align-items:center;justify-content:center;gap:12px;overflow:hidden;}
.hero-card{flex-shrink:0;width:110px;border-radius:14px;overflow:hidden;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;font-size:44px;box-shadow:0 8px 32px rgba(0,0,0,.4);animation:float 4s ease-in-out infinite;cursor:pointer;}
.hc1{height:155px;animation-delay:0s;}.hc2{height:185px;animation-delay:.8s;}.hc3{height:155px;animation-delay:1.6s;}

/* TABS */
.tab-row{display:flex;gap:8px;margin-bottom:20px;border-bottom:2px solid #2a2a2a;padding-bottom:0;}
.tab-btn{background:none;border:none;border-bottom:2px solid transparent;margin-bottom:-2px;padding:8px 16px;font:inherit;font-size:13px;font-weight:600;color:#666;cursor:pointer;transition:all .2s;}
.tab-btn.active{color:#fff;border-bottom-color:#e50914;}

/* SECTION HEAD */
.sh{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:8px;}
.sh h2{font-family:'Playfair Display',serif;font-size:22px;font-weight:700;letter-spacing:-.02em;color:#fff;}
.sh .see-all{font-size:13px;font-weight:500;color:#555;cursor:pointer;transition:color .2s;}
.sh .see-all:hover{color:#e50914;}

/* GENRE FILTER */
.gf{display:flex;gap:7px;flex-wrap:wrap;margin-bottom:24px;}
.gfb{background:#1f1f1f;border:1.5px solid #333;color:#888;padding:6px 16px;border-radius:24px;font:inherit;font-size:12px;font-weight:600;cursor:pointer;transition:all .2s;}
.gfb:hover{border-color:#666;color:#fff;}
.gfb.active{background:#e50914;border-color:#e50914;color:#fff;}

/* TRENDING STRIP */
.trend-scroll{display:flex;gap:16px;overflow-x:auto;padding-bottom:6px;margin-bottom:44px;scrollbar-width:none;}
.trend-scroll::-webkit-scrollbar{display:none;}
.trend-card{flex-shrink:0;width:156px;cursor:pointer;transition:transform .25s cubic-bezier(.16,1,.3,1);}
.trend-card:hover{transform:translateY(-6px);}
.trend-poster{width:156px;height:215px;border-radius:var(--r);overflow:hidden;position:relative;background:#1f1f1f;box-shadow:var(--shadow-md);}
.trend-poster img{width:100%;height:100%;object-fit:cover;}
.trend-poster .ep{width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:52px;}
.trend-num{position:absolute;bottom:-4px;left:-5px;font-family:'Playfair Display',serif;font-size:80px;font-weight:900;color:rgba(255,255,255,.9);line-height:1;text-shadow:0 2px 8px rgba(0,0,0,.6);}
.trend-badge{position:absolute;top:8px;right:8px;background:rgba(229,9,20,.85);backdrop-filter:blur(8px);color:#fff;font-size:10px;font-weight:700;padding:3px 8px;border-radius:20px;}
.trend-type{position:absolute;top:8px;left:8px;background:rgba(37,99,235,.85);color:#fff;font-size:9px;font-weight:700;padding:2px 7px;border-radius:20px;letter-spacing:.04em;}
.trend-info{padding:10px 0 0;}
.trend-info h3{font-size:13px;font-weight:600;margin-bottom:3px;line-height:1.3;color:#fff;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;}
.trend-info .yr{font-size:11px;color:#555;}

/* MOVIE/SERIES GRID */
.mg{display:grid;grid-template-columns:repeat(auto-fill,minmax(195px,1fr));gap:20px;margin-bottom:44px;}
.mc{background:#1a1a1a;border:1.5px solid #2a2a2a;border-radius:var(--r);overflow:hidden;cursor:pointer;transition:all .3s cubic-bezier(.16,1,.3,1);}
.mc:hover{transform:translateY(-6px) scale(1.02);border-color:#e50914;box-shadow:0 20px 40px rgba(229,9,20,.2),var(--shadow-xl);}
.mp{height:255px;position:relative;overflow:hidden;background:#222;}
.mp img{width:100%;height:100%;object-fit:cover;transition:transform .4s;}
.mc:hover .mp img{transform:scale(1.06);}
.mp .ep2{width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:60px;background:#1f1f1f;}
.mp-ov{position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.85) 0%,rgba(0,0,0,.2) 50%,transparent 100%);opacity:0;transition:opacity .3s;display:flex;flex-direction:column;justify-content:flex-end;padding:14px;}
.mc:hover .mp-ov{opacity:1;}
.mp-ov-btn{background:#e50914;border:none;border-radius:8px;padding:8px;font-size:12px;font-weight:700;cursor:pointer;color:#fff;width:100%;}
.mst{position:absolute;top:10px;left:10px;font-size:10px;font-weight:700;padding:3px 9px;border-radius:20px;letter-spacing:.04em;}
.st-Released{background:rgba(70,211,105,.15);color:#46d369;}
.st-Upcoming{background:rgba(245,166,35,.15);color:#f5a623;}
.st-Ongoing{background:rgba(0,113,235,.15);color:#0071eb;}
.st-Ended{background:rgba(153,153,153,.15);color:#999;}
.st-Cancelled{background:rgba(229,9,20,.15);color:#e50914;}
.series-badge{position:absolute;bottom:10px;left:10px;background:rgba(37,99,235,.85);color:#fff;font-size:9px;font-weight:700;padding:2px 7px;border-radius:20px;}
.mp-icons{position:absolute;top:10px;right:10px;display:flex;flex-direction:column;gap:5px;}
.mp-icon{width:28px;height:28px;border-radius:50%;background:rgba(0,0,0,.7);border:none;cursor:pointer;font-size:13px;display:flex;align-items:center;justify-content:center;transition:all .2s;backdrop-filter:blur(8px);}
.mp-icon:hover{background:rgba(229,9,20,.8);transform:scale(1.15);}
.mp-icon.on-fav{background:rgba(229,9,20,.7);}
.mp-icon.on-wl{background:rgba(0,113,235,.7);}
.mi{padding:14px;background:#1a1a1a;}
.mi h3{font-size:14px;font-weight:600;margin-bottom:4px;line-height:1.3;color:#fff;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;}
.mi .yr{font-size:11px;color:#555;margin-bottom:8px;}
.mi .rt{display:flex;align-items:center;gap:5px;}
.mi .stars{color:#f5a623;font-size:12px;}
.mi .rv{font-size:12px;font-weight:700;color:#fff;}
.mi .rc{font-size:11px;color:#555;}
.gm{display:flex;flex-wrap:wrap;gap:3px;margin-top:8px;}
.gmt{background:#222;border:1px solid #333;padding:2px 7px;border-radius:20px;font-size:10px;font-weight:500;color:#777;}

/* DETAIL MODAL */
.ov{display:none;position:fixed;inset:0;background:rgba(0,0,0,.75);z-index:200;align-items:center;justify-content:center;backdrop-filter:blur(10px);}
.ov.open{display:flex;animation:fadeIn .2s ease;}
.dm{background:#181818;border-radius:24px;width:780px;max-width:95vw;max-height:92vh;overflow-y:auto;box-shadow:0 0 0 1px #333,var(--shadow-xl);position:relative;animation:scaleIn .3s cubic-bezier(.16,1,.3,1);}
.dm-head{height:280px;position:relative;overflow:hidden;border-radius:24px 24px 0 0;background:#111;}
.dm-head img{width:100%;height:100%;object-fit:cover;}
.dm-head .ep3{width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:80px;}
.dm-overlay{position:absolute;inset:0;background:linear-gradient(to bottom,rgba(0,0,0,.1) 0%,rgba(0,0,0,.7) 100%);}
.dm-head-content{position:absolute;bottom:20px;left:26px;right:60px;}
.dm-head-content h2{font-family:'Playfair Display',serif;font-size:28px;color:var(--white);letter-spacing:-.02em;}
.dm-close{position:absolute;top:14px;right:14px;background:rgba(0,0,0,.6);border:1px solid rgba(255,255,255,.2);color:#fff;width:32px;height:32px;border-radius:50%;cursor:pointer;font-size:15px;display:flex;align-items:center;justify-content:center;transition:all .2s;}
.dm-close:hover{background:#e50914;border-color:#e50914;transform:scale(1.1);}
.dm-body{padding:22px 26px 28px;background:#181818;}
.dm-chips{display:flex;flex-wrap:wrap;gap:7px;margin-bottom:14px;}
.chip{background:#222;border:1px solid #333;border-radius:20px;padding:4px 12px;font-size:12px;color:#888;}
.chip b{color:#fff;}
.dm-rating{display:flex;align-items:center;gap:10px;margin-bottom:14px;}
.dm-stars{color:#f5a623;font-size:22px;}
.dm-score{font-family:'Playfair Display',serif;font-size:34px;font-weight:700;color:#fff;}
.dm-rcnt{font-size:13px;color:#666;}
.dm-genres{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:14px;}
.dg{background:#e50914;color:#fff;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:600;}
.dm-desc{font-size:14px;color:#aaa;line-height:1.75;margin-bottom:20px;}
.dm-actions{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:22px;}
.dm-btn{display:inline-flex;align-items:center;gap:6px;padding:9px 18px;border-radius:24px;font:inherit;font-size:13px;font-weight:600;cursor:pointer;transition:all .2s;border:1.5px solid transparent;}
.dm-btn:hover{transform:translateY(-1px);}
.dm-btn-dark{background:#e50914;color:#fff;border-color:#e50914;}
.dm-btn-outline{background:#141414;color:#fff;border-color:var(--border);}
.dm-btn-outline{background:transparent;color:#fff;border-color:#444;}
.dm-btn-outline:hover{border-color:#fff;background:rgba(255,255,255,.08);}
.dm-divider{height:1px;background:#2a2a2a;margin:20px 0;}

/* CAST */
.cast-scroll{display:flex;gap:12px;overflow-x:auto;padding-bottom:6px;margin-bottom:10px;scrollbar-width:none;}
.cast-scroll::-webkit-scrollbar{display:none;}
.cast-card{flex-shrink:0;width:80px;text-align:center;cursor:pointer;}
.cast-photo{width:64px;height:64px;border-radius:50%;overflow:hidden;background:#222;margin:0 auto 6px;border:2px solid #333;transition:border-color .2s,box-shadow .2s;}
.cast-photo img{width:100%;height:100%;object-fit:cover;}
.cast-photo .cp-em{width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:24px;}
.cast-name{font-size:11px;font-weight:600;color:#fff;line-height:1.3;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;}
.cast-role{font-size:10px;color:#555;margin-top:2px;}

/* EPISODES */
.ep-season{margin-bottom:16px;}
.ep-season h4{font-size:13px;font-weight:700;color:#666;text-transform:uppercase;letter-spacing:.06em;margin-bottom:10px;display:flex;align-items:center;gap:8px;}
.ep-row{display:flex;align-items:center;gap:12px;padding:10px 14px;background:#222;border-radius:var(--r3);margin-bottom:6px;transition:background .2s,transform .15s;}
.ep-row:hover{background:#2a2a2a;transform:translateX(4px);}
.ep-num{font-family:'Playfair Display',serif;font-size:18px;font-weight:700;color:#444;width:32px;flex-shrink:0;text-align:center;}
.ep-info{flex:1;}
.ep-info h5{font-size:13px;font-weight:600;margin-bottom:2px;color:#fff;}
.ep-info p{font-size:11px;color:#555;}
.ep-dur{font-size:11px;color:#555;flex-shrink:0;}

/* SHOWTIMES */
.show-sect h3,.rev-sect h3{font-size:16px;font-weight:700;margin-bottom:14px;color:#fff;}
.show-row{border:1.5px solid #2a2a2a;border-radius:var(--r2);padding:14px 16px;margin-bottom:9px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;transition:border-color .2s,background .2s;}
.show-row:hover{border-color:#e50914;background:rgba(229,9,20,.04);}
.show-meta{display:flex;gap:12px;flex-wrap:wrap;}
.sm2{font-size:12px;color:#777;}
.sm2 b{color:#fff;}
.show-prices{display:flex;gap:7px;}
.sp{border:1.5px solid #333;border-radius:var(--r3);padding:6px 11px;text-align:center;cursor:pointer;transition:all .2s;background:transparent;}
.sp:hover{border-color:#e50914;background:rgba(229,9,20,.1);transform:translateY(-2px);}
.sp .sl{font-size:10px;color:#555;display:block;}
.sp .sr{font-size:13px;font-weight:700;color:#fff;}

/* REVIEWS */
.rev-card{background:#222;border-radius:var(--r2);padding:14px;margin-bottom:9px;transition:background .2s,transform .2s;}
.rev-card:hover{background:#2a2a2a;transform:translateX(2px);}
.rh{display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;}
.rn{font-weight:600;font-size:13px;color:#fff;}
.rs{font-weight:700;font-size:13px;color:#f5a623;}
.rt2{color:#aaa;font-size:13px;line-height:1.5;}
.rd{color:#555;font-size:11px;margin-top:5px;}
.rev-form{background:#222;border-radius:var(--r2);padding:16px;margin-top:14px;}
.rev-form h4{font-size:13px;font-weight:700;margin-bottom:12px;color:#fff;}
.rf-r{display:flex;gap:8px;margin-bottom:9px;}
.rf-r input{flex:1;background:#2a2a2a;border:1.5px solid #333;border-radius:var(--r3);color:#fff;font:inherit;font-size:13px;padding:9px 12px;outline:none;transition:all .2s;}
.rf-r input:focus{border-color:#e50914;}
textarea.rft{width:100%;background:#2a2a2a;border:1.5px solid #333;border-radius:var(--r3);color:#fff;font:inherit;font-size:13px;padding:9px 12px;outline:none;resize:vertical;min-height:68px;margin-bottom:9px;}
textarea.rft:focus{border-color:#e50914;}

/* BOOKING MODAL */
.bm{background:#181818;border-radius:22px;width:440px;max-width:95vw;box-shadow:0 0 0 1px #333,var(--shadow-xl);animation:scaleIn .3s cubic-bezier(.16,1,.3,1);}
.bm-h{padding:20px 24px 16px;border-bottom:1px solid #2a2a2a;display:flex;align-items:center;justify-content:space-between;}
.bm-h h2{font-family:'Playfair Display',serif;font-size:20px;color:#fff;}
.bm-body{padding:20px 24px;}
.seat-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:9px;margin-bottom:18px;}
.seat-t{border:2px solid #333;border-radius:var(--r2);padding:13px;text-align:center;cursor:pointer;transition:all .2s;background:transparent;}
.seat-t:hover{border-color:#666;}
.seat-t.sel{border-color:#e50914;background:rgba(229,9,20,.1);}
.seat-t .sn{font-weight:700;font-size:13px;margin-bottom:4px;color:#fff;}
.seat-t .sp2{font-size:15px;font-weight:800;color:#e50914;}
.num-r{display:flex;align-items:center;gap:12px;margin-bottom:16px;}
.num-r label{font-size:11px;font-weight:700;color:#555;text-transform:uppercase;letter-spacing:.06em;}
.num-ctrl{display:flex;align-items:center;gap:8px;}
.num-ctrl button{width:30px;height:30px;border-radius:50%;background:#222;border:1.5px solid #333;cursor:pointer;font-size:16px;font-weight:700;color:#fff;display:flex;align-items:center;justify-content:center;transition:all .2s;}
.num-ctrl button:hover{background:#e50914;color:#fff;border-color:#e50914;}
.num-ctrl span{font-size:18px;font-weight:700;min-width:24px;text-align:center;color:#fff;}
.total{background:linear-gradient(135deg,#e50914,#b00710);border-radius:var(--r2);padding:16px;text-align:center;margin-bottom:16px;}
.total .tl{font-size:10px;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.1em;}
.total .tv{font-family:'Playfair Display',serif;font-size:34px;font-weight:700;color:var(--white);}
.bm-f{padding:0 24px 22px;display:flex;gap:8px;}

/* ACTOR MODAL */
.actor-mo{background:#181818;border-radius:22px;width:600px;max-width:95vw;max-height:90vh;overflow-y:auto;box-shadow:0 0 0 1px #333,var(--shadow-xl);padding:0;animation:scaleIn .3s cubic-bezier(.16,1,.3,1);}
.actor-head{height:160px;background:linear-gradient(135deg,#1a0000,#2d0000);border-radius:22px 22px 0 0;display:flex;align-items:center;gap:24px;padding:24px 28px;position:relative;}
.actor-photo-big{width:100px;height:100px;border-radius:50%;overflow:hidden;border:3px solid rgba(255,255,255,.2);flex-shrink:0;}
.actor-photo-big img{width:100%;height:100%;object-fit:cover;}
.actor-photo-big .ap-em{width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:40px;background:rgba(229,9,20,.1);}
.actor-head-info h2{font-family:'Playfair Display',serif;font-size:26px;color:#fff;margin-bottom:4px;}
.actor-head-info p{color:rgba(255,255,255,.5);font-size:13px;}
.actor-body{padding:24px 28px;background:#181818;}

/* POLLS */
.poll-card{background:#1a1a1a;border:1.5px solid #2a2a2a;border-radius:var(--r);padding:22px;margin-bottom:14px;transition:border-color .2s;}
.poll-card h3{font-size:16px;font-weight:700;margin-bottom:16px;color:#fff;}
.popt{margin-bottom:8px;cursor:pointer;}
.popt-bar{height:36px;background:#222;border-radius:var(--r3);overflow:hidden;border:1.5px solid #333;position:relative;transition:all .2s;}
.popt-bar:hover{border-color:#e50914;}
.popt-fill{height:100%;background:rgba(229,9,20,.25);transition:width .8s cubic-bezier(.16,1,.3,1);}
.popt.voted .popt-fill{background:rgba(229,9,20,.4);}
.popt-text{position:absolute;inset:0;display:flex;align-items:center;justify-content:space-between;padding:0 13px;font-size:13px;font-weight:500;color:#fff;}

/* LEADERBOARD */
.lb-item{display:flex;align-items:center;gap:14px;background:#1a1a1a;border:1.5px solid #2a2a2a;border-radius:var(--r2);padding:14px 18px;margin-bottom:10px;transition:all .2s;}
.lb-item:hover{border-color:#e50914;transform:translateX(4px);box-shadow:0 4px 20px rgba(229,9,20,.15);}
.lb-rank{font-family:'Playfair Display',serif;font-size:22px;font-weight:700;width:30px;text-align:center;color:#fff;}
.lb-av{width:36px;height:36px;border-radius:50%;background:#e50914;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;}
.lb-info{flex:1;}
.lb-info h4{font-size:14px;font-weight:600;margin-bottom:2px;color:#fff;}
.lb-info p{font-size:12px;color:#555;}

/* NEWS */
.news-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:14px;}
.nc{background:#1a1a1a;border:1.5px solid #2a2a2a;border-radius:var(--r);padding:18px;transition:all .2s;}
.nc:hover{box-shadow:0 8px 24px rgba(229,9,20,.15);transform:translateY(-2px);border-color:#e50914;}
.nc-tag{display:inline-flex;align-items:center;gap:4px;background:rgba(229,9,20,.15);border:1px solid rgba(229,9,20,.3);border-radius:20px;padding:2px 10px;font-size:11px;color:#e50914;margin-bottom:9px;}
.nc h4{font-size:15px;font-weight:700;margin-bottom:7px;line-height:1.4;color:#fff;}
.nc p{color:#888;font-size:13px;line-height:1.6;}
.nc small{color:#555;font-size:11px;margin-top:9px;display:block;}

/* PROFILE */
.prof-layout{display:grid;grid-template-columns:260px 1fr;gap:22px;}
.prof-card{background:#1a1a1a;border:1.5px solid #2a2a2a;border-radius:var(--r);padding:26px;text-align:center;position:sticky;top:76px;}
.prof-av{width:72px;height:72px;border-radius:50%;background:#e50914;color:#fff;display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:700;margin:0 auto 14px;box-shadow:0 4px 20px rgba(229,9,20,.4);}
.prof-card h2{font-family:'Playfair Display',serif;font-size:20px;margin-bottom:4px;color:#fff;}
.prof-stats{display:grid;grid-template-columns:1fr 1fr;gap:9px;margin-top:16px;}
.pst{background:var(--off);border-radius:var(--r3);padding:12px;text-align:center;}
.pst .v{font-family:'Playfair Display',serif;font-size:22px;font-weight:700;color:#fff;}
.pst .l{font-size:10px;color:#555;margin-top:2px;text-transform:uppercase;letter-spacing:.06em;}
.badges{display:flex;flex-wrap:wrap;gap:5px;margin-top:14px;justify-content:center;}
.bdg{background:#222;border:1px solid #333;border-radius:20px;padding:4px 11px;font-size:12px;color:#aaa;transition:all .2s;}

/* COUNTDOWN */
.cd{display:flex;gap:7px;margin-top:9px;}
.cdu{background:#e50914;border-radius:var(--r3);padding:7px 10px;text-align:center;min-width:48px;}
.cdu .cv{font-family:'Playfair Display',serif;font-size:18px;font-weight:700;color:#fff;line-height:1;}
.cdu .cl{font-size:9px;color:rgba(255,255,255,.4);text-transform:uppercase;margin-top:2px;}

/* COMPARE */
.cmp-wrap{background:#1a1a1a;border:1.5px solid #2a2a2a;border-radius:var(--r);overflow:hidden;}
.cmp-wrap table{width:100%;border-collapse:collapse;}
.cmp-wrap thead th{background:#e50914;color:#fff;padding:14px 18px;font-size:13px;font-weight:600;text-align:center;}
.cmp-wrap thead th:first-child{background:#222;color:#666;font-size:11px;text-align:left;text-transform:uppercase;letter-spacing:.08em;}
.cmp-wrap tbody td{padding:12px 18px;border-bottom:1px solid #2a2a2a;text-align:center;color:#aaa;}
.cmp-wrap tbody td:first-child{text-align:left;font-weight:600;color:#666;}
.cmp-wrap tbody tr:hover td{background:#222;}
.cmp-win{color:#46d369!important;font-weight:700!important;}

/* BUTTONS */
.btn{display:inline-flex;align-items:center;gap:5px;border:1.5px solid transparent;border-radius:24px;cursor:pointer;font:inherit;font-size:13px;font-weight:600;padding:8px 18px;transition:all .2s;white-space:nowrap;}
.btn:hover{transform:translateY(-1px);}
.btn-dark{background:#e50914;color:#fff;}
.btn-outline{background:#141414;color:#fff;border-color:var(--border);}
.btn-dark:hover{background:#f40612;box-shadow:0 4px 16px rgba(229,9,20,.4);}
.btn-outline{background:transparent;color:#fff;border-color:#444;}
.btn-outline:hover{border-color:#fff;background:rgba(255,255,255,.08);}
.btn-sm{padding:5px 13px;font-size:12px;}
.btn-danger{background:rgba(229,9,20,.15);color:#e50914;border-color:rgba(229,9,20,.3);}

/* TABLE */
.tw{background:#1a1a1a;border:1.5px solid #2a2a2a;border-radius:var(--r);overflow:hidden;overflow-x:auto;}
table{width:100%;border-collapse:collapse;font-size:13px;}
thead th{background:#111;color:#555;font-size:10px;text-transform:uppercase;letter-spacing:.1em;font-weight:700;padding:11px 14px;text-align:left;border-bottom:1.5px solid #2a2a2a;}
tbody tr{border-bottom:1px solid #222;transition:background .1s;}
tbody tr:last-child{border-bottom:none;}
tbody tr:hover{background:#222;}
td{padding:11px 14px;vertical-align:middle;color:#aaa;}
.badge{display:inline-block;padding:3px 9px;border-radius:20px;font-size:11px;font-weight:600;}
.bg2{background:rgba(70,211,105,.1);color:#46d369;}
.bo2{background:rgba(245,166,35,.1);color:#f5a623;}
.br2{background:rgba(229,9,20,.1);color:#e50914;}
.bb2{background:#222;color:#888;border:1px solid #333;}

/* EMPTY */
.empty{text-align:center;padding:72px 20px;grid-column:1/-1;}
.empty-icon{font-size:52px;display:block;margin-bottom:16px;animation:float 4s ease-in-out infinite;}
.empty h3{font-family:'Playfair Display',serif;font-size:22px;margin-bottom:8px;color:#fff;}
.empty p{color:#555;font-size:14px;}

/* TOAST */
#toast{position:fixed;bottom:28px;right:28px;padding:12px 20px;border-radius:var(--r2);font-size:13px;font-weight:600;opacity:0;transition:all .3s cubic-bezier(.16,1,.3,1);z-index:999;display:flex;align-items:center;gap:8px;box-shadow:var(--shadow-xl);transform:translateY(8px);}
#toast.show{opacity:1;transform:translateY(0);}
#toast.ok{background:#e50914;color:#fff;}
#toast.err{background:#333;color:#fff;border:1px solid #e50914;}

.ld,.em{text-align:center;color:#555;padding:48px;font-size:14px;}
::-webkit-scrollbar{width:5px;height:5px;}
::-webkit-scrollbar-track{background:#111;}
::-webkit-scrollbar-thumb{background:#333;border-radius:3px;}
::-webkit-scrollbar-thumb:hover{background:#e50914;}

@media(max-width:900px){.hero-deco{display:none;}.prof-layout{grid-template-columns:1fr;}.hero{padding:36px 24px;}.hero h1{font-size:36px;}}
@media(max-width:640px){header{padding:0 14px;gap:8px;}.nb span{display:none;}}
</style>
</head>
<body>

<header>
  <div class="logo">Cine<em>DB</em></div>
  <div class="hs">
    <span class="hs-icon">🔍</span>
    <input id="hs" placeholder="Search movies, series, directors…" oninput="liveSearch(this.value)">
  </div>
  <nav>
    <button class="nb active" onclick="sp('home',this)">Home</button>
    <button class="nb" onclick="sp('movies',this)">🎬 Movies</button>
    <button class="nb" onclick="sp('series',this)">📺 Series</button>
    <button class="nb" onclick="sp('watchlist',this)">❤ Watchlist</button>
    <button class="nb" onclick="sp('favorites',this)">⭐ Favorites</button>
    <button class="nb" onclick="sp('bookings',this)">🎟 Bookings</button>
    <button class="nb" onclick="sp('polls',this)">Polls</button>
    <button class="nb" onclick="sp('news',this)">News</button>
    <button class="nb" onclick="sp('leaderboard',this)">🏆</button>
    <button class="nb" onclick="sp('profile',this)">Profile</button>
  </nav>
  <div class="um">
    <div class="av"><?=strtoupper(substr($_SESSION['username'],0,1))?></div>
    <a href="../includes/logout.php" class="lo">Logout</a>
  </div>
</header>

<main>

<!-- HOME -->
<div class="pg active" id="pg-home">
  <div class="hero">
    <div class="hero-content">
      <div class="hero-tag">🎬 Welcome, <?=htmlspecialchars($_SESSION['username'])?></div>
      <h1>Your Cinema<br><em>Universe</em></h1>
      <p>Discover trending films and series, build your watchlist, rate and book tickets.</p>
      <div class="hero-stats">
        <div class="hstat"><div class="v" id="h-total">—</div><div class="l">Movies</div></div>
        <div class="hstat"><div class="v" id="h-series">—</div><div class="l">Series</div></div>
        <div class="hstat"><div class="v" id="h-rev">—</div><div class="l">Reviews</div></div>
        <div class="hstat"><div class="v" id="h-avg">—</div><div class="l">Avg Rating</div></div>
      </div>
    </div>
    <div class="hero-deco" id="hero-deco"></div>
  </div>
  <div class="sh"><h2>🔥 Trending Now</h2><span class="see-all" onclick="sp('movies',document.querySelector('[onclick*=movies]'))">See all →</span></div>
  <div class="trend-scroll" id="trend-strip"><div class="ld">Loading…</div></div>
  <div class="sh"><h2>📺 Trending Series</h2><span class="see-all" onclick="sp('series',document.querySelector('[onclick*=series]'))">See all →</span></div>
  <div class="trend-scroll" id="series-trend-strip"><div class="ld">Loading…</div></div>
  <div class="sh"><h2>⭐ Top Rated Movies</h2></div>
  <div class="mg" id="top-mg"><div class="ld">Loading…</div></div>
</div>

<!-- MOVIES -->
<div class="pg" id="pg-movies">
  <div class="sh"><h2>🎬 All Movies</h2><span id="mc" style="color:var(--gray);font-size:13px;font-weight:400"></span></div>
  <div class="gf" id="gf"></div>
  <div class="mg" id="mg"><div class="ld">Loading…</div></div>
</div>

<!-- SERIES -->
<div class="pg" id="pg-series">
  <div class="sh"><h2>📺 All Series</h2><span id="sc" style="color:var(--gray);font-size:13px;font-weight:400"></span></div>
  <div class="gf" id="sgf"></div>
  <div class="mg" id="smg"><div class="ld">Loading…</div></div>
</div>

<!-- WATCHLIST -->
<div class="pg" id="pg-watchlist">
  <div class="sh"><h2>❤ My Watchlist</h2></div>
  <div class="tab-row">
    <button class="tab-btn active" onclick="switchWLTab('movies',this)">🎬 Movies</button>
    <button class="tab-btn" onclick="switchWLTab('series',this)">📺 Series</button>
  </div>
  <div class="mg" id="wl-mg"></div>
  <div class="mg" id="swl-mg" style="display:none"></div>
</div>

<!-- FAVORITES -->
<div class="pg" id="pg-favorites">
  <div class="sh"><h2>⭐ My Favorites</h2></div>
  <div class="tab-row">
    <button class="tab-btn active" onclick="switchFavTab('movies',this)">🎬 Movies</button>
    <button class="tab-btn" onclick="switchFavTab('series',this)">📺 Series</button>
  </div>
  <div class="mg" id="fav-mg"></div>
  <div class="mg" id="sfav-mg" style="display:none"></div>
</div>

<!-- BOOKINGS -->
<div class="pg" id="pg-bookings">
  <div class="sh"><h2>🎟 My Bookings</h2></div>
  <div class="tw"><table><thead><tr><th>Ref</th><th>Movie</th><th>Cinema</th><th>Date</th><th>Time</th><th>Seats</th><th>Type</th><th>Total</th><th>Status</th><th></th></tr></thead>
  <tbody id="bk-tb"><tr><td colspan="10" class="ld">Loading…</td></tr></tbody></table></div>
</div>

<!-- POLLS -->
<div class="pg" id="pg-polls">
  <div class="sh"><h2>🗳 Polls</h2></div>
  <div id="polls-list"><div class="ld">Loading…</div></div>
</div>

<!-- NEWS -->
<div class="pg" id="pg-news">
  <div class="sh"><h2>📰 Movie News</h2></div>
  <div class="news-grid" id="news-list"><div class="ld">Loading…</div></div>
</div>

<!-- LEADERBOARD -->
<div class="pg" id="pg-leaderboard">
  <div class="sh"><h2>🏆 Top Critics</h2></div>
  <div id="lb-list"><div class="ld">Loading…</div></div>
</div>

<!-- PROFILE -->
<div class="pg" id="pg-profile">
  <div class="sh"><h2>My Profile</h2></div>
  <div class="prof-layout" id="prof-layout"><div class="ld">Loading…</div></div>
</div>

<!-- COMPARE -->
<div class="pg" id="pg-compare">
  <div class="sh"><h2>⚔ Compare Movies</h2></div>
  <div style="display:flex;gap:12px;margin-bottom:20px;flex-wrap:wrap;align-items:flex-end">
    <div><p style="font-size:11px;font-weight:700;color:var(--gray);text-transform:uppercase;letter-spacing:.08em;margin-bottom:6px">Movie 1</p><select id="cmp1" style="background:var(--off);border:1.5px solid var(--border);border-radius:var(--r2);color:var(--black);font:inherit;font-size:13px;padding:9px 14px;outline:none;width:250px"><option value="">— select —</option></select></div>
    <div><p style="font-size:11px;font-weight:700;color:var(--gray);text-transform:uppercase;letter-spacing:.08em;margin-bottom:6px">Movie 2</p><select id="cmp2" style="background:var(--off);border:1.5px solid var(--border);border-radius:var(--r2);color:var(--black);font:inherit;font-size:13px;padding:9px 14px;outline:none;width:250px"><option value="">— select —</option></select></div>
    <button class="btn btn-dark" onclick="doCompare()">Compare →</button>
  </div>
  <div id="cmp-result"></div>
</div>

</main>

<!-- MOVIE DETAIL MODAL -->
<div class="ov" id="det-ov" onclick="if(event.target===this)closeDet()">
<div class="dm">
  <button class="dm-close" onclick="closeDet()">✕</button>
  <div class="dm-head" id="dm-head"><div class="ep3" id="d-emoji">🎬</div><div class="dm-overlay"></div><div class="dm-head-content"><h2 id="d-title">—</h2></div></div>
  <div class="dm-body">
    <div class="dm-chips" id="d-chips"></div>
    <div style="margin-bottom:12px;font-size:13px;color:var(--gray2)">🎭 <b id="d-dir" style="cursor:pointer;text-decoration:underline;color:var(--black)" onclick="showDir()">—</b></div>
    <div class="dm-rating"><span class="dm-stars" id="d-stars">☆☆☆☆☆</span><span class="dm-score" id="d-score">0</span><span class="dm-rcnt" id="d-cnt">/10</span></div>
    <div class="dm-genres" id="d-genres"></div>
    <p class="dm-desc" id="d-desc"></p>
    <div class="dm-actions">
      <button class="dm-btn dm-btn-dark btn-sm" id="fav-btn" onclick="toggleFav()">⭐ Favorite</button>
      <button class="dm-btn dm-btn-outline btn-sm" id="wl-btn" onclick="toggleWL()">❤ Watchlist</button>
      <button class="dm-btn dm-btn-outline btn-sm" id="trailer-btn" onclick="openTrailer()" style="display:none">▶ Trailer</button>
    </div>
    <div class="dm-divider"></div>
    <div class="show-sect"><h3>🎤 Cast</h3><div class="cast-scroll" id="d-cast"></div></div>
    <div class="dm-divider"></div>
    <div class="show-sect"><h3>🎟 Book Tickets</h3><div id="d-shows"></div></div>
    <div class="dm-divider"></div>
    <div class="rev-sect">
      <h3>Reviews <span id="d-revcnt" style="color:var(--gray);font-size:13px;font-weight:400"></span></h3>
      <div id="d-revs"></div>
      <div class="rev-form" id="rev-form">
        <h4>Write a Review</h4>
        <div class="rf-r"><input id="rf-sc" type="number" step="0.5" min="0.5" max="10" placeholder="Score 0.5–10"></div>
        <textarea class="rft" id="rf-txt" placeholder="Share your thoughts…"></textarea>
        <button class="btn btn-dark btn-sm" onclick="submitRev()">Submit Review</button>
      </div>
    </div>
  </div>
</div>
</div>

<!-- SERIES DETAIL MODAL -->
<div class="ov" id="ser-ov" onclick="if(event.target===this)closeSerDet()">
<div class="dm">
  <button class="dm-close" onclick="closeSerDet()">✕</button>
  <div class="dm-head" id="sdm-head"><div class="ep3">📺</div><div class="dm-overlay"></div><div class="dm-head-content"><h2 id="sd-title">—</h2></div></div>
  <div class="dm-body">
    <div class="dm-chips" id="sd-chips"></div>
    <div class="dm-rating"><span class="dm-stars" id="sd-stars">☆☆☆☆☆</span><span class="dm-score" id="sd-score">0</span><span class="dm-rcnt" id="sd-cnt">/10</span></div>
    <div class="dm-genres" id="sd-genres"></div>
    <p class="dm-desc" id="sd-desc"></p>
    <div class="dm-actions">
      <button class="dm-btn dm-btn-dark btn-sm" id="sfav-btn" onclick="toggleSerFav()">⭐ Favorite</button>
      <button class="dm-btn dm-btn-outline btn-sm" id="swl-btn" onclick="toggleSerWL()">❤ Watchlist</button>
      <button class="dm-btn dm-btn-outline btn-sm" id="strailer-btn" onclick="openSerTrailer()" style="display:none">▶ Trailer</button>
    </div>
    <div class="dm-divider"></div>
    <div class="show-sect"><h3>🎤 Cast</h3><div class="cast-scroll" id="sd-cast"></div></div>
    <div class="dm-divider"></div>
    <div class="show-sect"><h3>📋 Episodes</h3><div id="sd-episodes"></div></div>
    <div class="dm-divider"></div>
    <div class="rev-sect">
      <h3>Reviews <span id="sd-revcnt" style="color:var(--gray);font-size:13px;font-weight:400"></span></h3>
      <div id="sd-revs"></div>
      <div class="rev-form" id="srev-form">
        <h4>Write a Review</h4>
        <div class="rf-r"><input id="srf-sc" type="number" step="0.5" min="0.5" max="10" placeholder="Score 0.5–10"></div>
        <textarea class="rft" id="srf-txt" placeholder="Share your thoughts…"></textarea>
        <button class="btn btn-dark btn-sm" onclick="submitSerRev()">Submit Review</button>
      </div>
    </div>
  </div>
</div>
</div>

<!-- BOOKING MODAL -->
<div class="ov" id="bk-ov" onclick="if(event.target===this)closeBk()">
<div class="bm">
  <div class="bm-h"><h2>Book Tickets</h2><button onclick="closeBk()" style="background:none;border:none;cursor:pointer;font-size:18px;color:var(--gray)">✕</button></div>
  <div class="bm-body">
    <p style="font-weight:700;font-size:15px;margin-bottom:3px" id="bk-movie">—</p>
    <p style="color:var(--gray);font-size:13px;margin-bottom:16px" id="bk-show">—</p>
    <p style="font-size:10px;font-weight:700;color:var(--gray);text-transform:uppercase;letter-spacing:.08em;margin-bottom:9px">Select Seat Type</p>
    <div class="seat-grid">
      <div class="seat-t sel" id="st-n" onclick="selSeat('Normal')"><div class="sn">Normal</div><div class="sp2" id="p-n">$—</div></div>
      <div class="seat-t" id="st-v" onclick="selSeat('VIP')"><div class="sn">VIP</div><div class="sp2" id="p-v">$—</div></div>
      <div class="seat-t" id="st-p" onclick="selSeat('Premium')"><div class="sn">Premium</div><div class="sp2" id="p-p">$—</div></div>
    </div>
    <div class="num-r">
      <label>Seats</label>
      <div class="num-ctrl">
        <button onclick="chgNum(-1)">−</button>
        <span id="bk-num">1</span>
        <button onclick="chgNum(1)">+</button>
      </div>
    </div>
    <div class="total"><div class="tl">Total Amount</div><div class="tv" id="bk-total">$0</div></div>
  </div>
  <div class="bm-f">
    <button class="btn btn-outline" style="flex:1" onclick="closeBk()">Cancel</button>
    <button class="btn btn-dark" style="flex:2" onclick="confirmBk()">✓ Confirm Booking</button>
  </div>
</div>
</div>

<!-- ACTOR MODAL -->
<div class="ov" id="actor-ov" onclick="if(event.target===this)this.classList.remove('open')">
<div class="actor-mo">
  <div class="actor-head" id="actor-head">
    <div class="actor-photo-big"><div class="ap-em">🎤</div></div>
    <div class="actor-head-info"><h2 id="act-name">—</h2><p id="act-meta">—</p></div>
    <button onclick="document.getElementById('actor-ov').classList.remove('open')" style="position:absolute;top:14px;right:14px;background:rgba(255,255,255,.15);border:none;color:#fff;width:30px;height:30px;border-radius:50%;cursor:pointer;font-size:15px;display:flex;align-items:center;justify-content:center">✕</button>
  </div>
  <div class="actor-body" id="actor-body"><div class="ld">Loading…</div></div>
</div>
</div>

<!-- DIRECTOR MODAL -->
<div class="ov" id="dir-ov" onclick="if(event.target===this)this.classList.remove('open')">
<div class="actor-mo">
  <button onclick="document.getElementById('dir-ov').classList.remove('open')" style="position:absolute;top:14px;right:14px;background:rgba(0,0,0,.1);border:none;width:30px;height:30px;border-radius:50%;cursor:pointer;font-size:15px;display:flex;align-items:center;justify-content:center;z-index:1">✕</button>
  <div id="dir-content"><div class="ld">Loading…</div></div>
</div>
</div>

<div id="toast"></div>

<script>
const A='api.php';
let allMovs=[],allSeries=[],curMovId=null,curSerId=null,curShow=null,curSeat='Normal',curNum=1,curSD={},curDirId=null;
const PALETTES=['#1a1a2e','#16213e','#0f3460','#1b2430','#2b2d42','#1a1a1a','#162032','#1f1f2e'];
const EMOJIS=['🎬','🎭','🎪','🎥','🎞','🍿','🌟','🏆'];
const SER_EMOJIS=['📺','🎭','🌟','🎬','🍿','📡','🎞','🎪'];

/* UTILS */
function toast(m,t='ok'){const el=document.getElementById('toast');el.textContent=m;el.className=`show ${t}`;setTimeout(()=>{el.className='';},3200);}
function stars(r,n=5){r=parseFloat(r)||0;const f=Math.round(r/2);return'★'.repeat(f)+'☆'.repeat(n-f);}
function fmt(n){n=parseInt(n)||0;if(n>=1e9)return'$'+(n/1e9).toFixed(2)+'B';if(n>=1e6)return'$'+(n/1e6).toFixed(1)+'M';return n>0?'$'+n.toLocaleString():'—';}
function sbadge(s){const c={Released:'bg2',Upcoming:'bo2',Cancelled:'br2',Confirmed:'bg2',Ongoing:'bb2',Ended:'bb2',Housefull:'br2'};return`<span class="badge ${c[s]||'bb2'}">${s}</span>`;}
async function api(action,body=null){const o=body?{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(body)}:{};return(await fetch(`${A}?action=${action}`,o)).json();}
function poster(m,i,cls='ep2'){return m.poster?`<img src="${m.poster}" alt="${m.title}" onerror="this.parentNode.innerHTML='<div class=\\'${cls}\\'>${EMOJIS[i%EMOJIS.length]}</div>'" loading="lazy">`:`<div class="${cls}">${EMOJIS[i%EMOJIS.length]}</div>`;}
function serPoster(s,i,cls='ep2'){return s.poster?`<img src="${s.poster}" alt="${s.title}" onerror="this.parentNode.innerHTML='<div class=\\'${cls}\\'>${SER_EMOJIS[i%SER_EMOJIS.length]}</div>'" loading="lazy">`:`<div class="${cls}">${SER_EMOJIS[i%SER_EMOJIS.length]}</div>`;}

/* NAV */
function sp(id,btn){
  document.querySelectorAll('.pg').forEach(p=>p.classList.remove('active'));
  document.querySelectorAll('.nb').forEach(b=>b.classList.remove('active'));
  document.getElementById('pg-'+id).classList.add('active');
  if(btn)btn.classList.add('active');
  const map={movies:loadMovies,series:loadSeriesPage,watchlist:loadWatchlist,favorites:loadFavorites,bookings:loadMyBk,polls:loadPolls,news:loadNews,leaderboard:loadLB,profile:loadProfile,compare:initCmp};
  if(map[id])map[id]();
}

/* HOME */
async function loadHome(){
  const [all,ser,tr,strend,top]=await Promise.all([api('list'),api('seriesList'),api('trending'),api('seriesTrending'),api('topRated')]);
  allMovs=all; allSeries=ser;
  const rated=all.filter(m=>parseFloat(m.avg_rating)>0);
  document.getElementById('h-total').textContent=all.length;
  document.getElementById('h-series').textContent=ser.length;
  document.getElementById('h-rev').textContent=all.reduce((s,m)=>s+parseInt(m.rating_count||0),0);
  document.getElementById('h-avg').textContent=rated.length?(rated.reduce((s,m)=>s+parseFloat(m.avg_rating),0)/rated.length).toFixed(1):'—';
  // Hero deco
  document.getElementById('hero-deco').innerHTML=all.slice(0,3).map((m,i)=>`
    <div class="hero-card ${['hc1','hc2','hc3'][i]}" onclick="openDet(${m.movie_id})" style="background:${PALETTES[i%PALETTES.length]}">
      ${m.poster?`<img src="${m.poster}" style="width:100%;height:100%;object-fit:cover" onerror="this.style.display='none'">`:`${EMOJIS[i%EMOJIS.length]}`}
    </div>`).join('');
  renderTrending(tr,'trend-strip','movie');
  renderTrending(strend,'series-trend-strip','series');
  renderGrid(top,'top-mg',6);
}

/* TRENDING */
function renderTrending(items,elId,type){
  const el=document.getElementById(elId);
  if(!items.length){el.innerHTML='<div class="em">Nothing here yet</div>';return;}
  el.innerHTML=items.map((m,i)=>`
    <div class="trend-card anim-up" style="animation-delay:${i*.05}s" onclick="${type==='series'?`openSerDet(${m.series_id})`:`openDet(${m.movie_id})`}">
      <div class="trend-poster" style="background:${PALETTES[i%PALETTES.length]}">
        ${type==='series'?serPoster(m,i,'ep'):poster(m,i,'ep')}
        <span class="trend-num">${i+1}</span>
        <div class="trend-badge">⭐ ${m.avg_rating||0}</div>
        ${type==='series'?`<div class="trend-type">SERIES</div>`:''}
      </div>
      <div class="trend-info">
        <h3>${m.title}</h3>
        <div class="yr">${type==='series'?(m.start_year||'')+(m.end_year?' – '+m.end_year:''):m.release_year||''}</div>
      </div>
    </div>`).join('');
}

/* MOVIES */
function renderGrid(movies,gridId,limit=999,type='movie'){
  const g=document.getElementById(gridId);
  if(gridId==='mg') document.getElementById('mc').textContent=movies.length+' movies';
  if(gridId==='smg') document.getElementById('sc').textContent=movies.length+' series';
  if(!movies.length){g.innerHTML=`<div class="empty"><span class="empty-icon">${type==='series'?'📺':'🎬'}</span><h3>Nothing found</h3><p>Try a different search or filter</p></div>`;return;}
  g.innerHTML=movies.slice(0,limit).map((m,i)=>{
    const gs=m.genres?m.genres.split(', ').slice(0,2).map(x=>`<span class="gmt">${x}</span>`).join(''):'';
    const isSeries=type==='series';
    const id=isSeries?m.series_id:m.movie_id;
    const yr=isSeries?(m.start_year||'')+(m.end_year?' – '+m.end_year:''):m.release_year||'';
    const extra=isSeries?`<span class="badge bb2" style="font-size:9px">${m.season_count||0} seasons · ${m.episode_count||0} eps</span>`:'';
    return`<div class="mc anim-up" style="animation-delay:${Math.min(i*.04,.3)}s" onclick="${isSeries?`openSerDet(${id})`:`openDet(${id})`}">
      <div class="mp" style="background:${PALETTES[i%PALETTES.length]}">
        ${isSeries?serPoster(m,i):poster(m,i)}
        <div class="mp-ov"><button class="mp-ov-btn">View Details</button></div>
        <span class="mst st-${m.status}">${m.status}</span>
        ${isSeries?`<span class="series-badge">SERIES</span>`:''}
        <div class="mp-icons">
          <button class="mp-icon" title="Favorite" onclick="event.stopPropagation();${isSeries?`qSerFav(${id},this)`:`qFav(${id},this)`}">⭐</button>
          <button class="mp-icon" title="Watchlist" onclick="event.stopPropagation();${isSeries?`qSerWL(${id},this)`:`qWL(${id},this)`}">❤</button>
        </div>
      </div>
      <div class="mi">
        <h3>${m.title}</h3>
        <div class="yr">${yr}</div>
        <div class="rt"><span class="stars">${stars(m.avg_rating)}</span><span class="rv">${m.avg_rating||0}</span><span class="rc">(${m.rating_count||0})</span></div>
        <div class="gm">${gs}${extra?'<span style="margin-left:4px">'+extra+'</span>':''}</div>
      </div>
    </div>`;
  }).join('');
}

/* MOVIES PAGE */
async function loadMovies(){if(!allMovs.length)allMovs=await api('list');renderGrid(allMovs,'mg');loadGF();}
async function loadGF(){
  const gs=await api('genres');
  const f=document.getElementById('gf');
  f.innerHTML='<button class="gfb active" onclick="filterG(\'\',this)">All</button>';
  gs.forEach(g=>{const b=document.createElement('button');b.className='gfb';b.textContent=g.name;b.onclick=function(){filterG(g.name,this,'movie');};f.appendChild(b);});
}
function filterG(g,btn,type='movie'){
  const gfId=type==='series'?'sgf':'gf';
  document.querySelectorAll(`#${gfId} .gfb`).forEach(b=>b.classList.remove('active'));
  btn.classList.add('active');
  if(type==='series'){
    if(!g){renderGrid(allSeries,'smg',999,'series');return;}
    renderGrid(allSeries.filter(m=>m.genres&&m.genres.includes(g)),'smg',999,'series');
  } else {
    if(!g){renderGrid(allMovs,'mg');return;}
    renderGrid(allMovs.filter(m=>m.genres&&m.genres.includes(g)),'mg');
  }
}

/* SERIES PAGE */
async function loadSeriesPage(){
  if(!allSeries.length) allSeries=await api('seriesList');
  renderGrid(allSeries,'smg',999,'series');
  loadSGF();
}
async function loadSGF(){
  const gs=await api('genres');
  const f=document.getElementById('sgf');
  f.innerHTML='<button class="gfb active" onclick="filterG(\'\',this,\'series\')">All</button>';
  gs.forEach(g=>{const b=document.createElement('button');b.className='gfb';b.textContent=g.name;b.onclick=function(){filterG(g.name,this,'series');};f.appendChild(b);});
}

/* LIVE SEARCH */
let st;
function liveSearch(v){
  clearTimeout(st);
  st=setTimeout(()=>{
    if(!v.trim()) return;
    const kw=v.toLowerCase();
    const pg=document.getElementById('pg-movies').classList.contains('active')?'movies':
              document.getElementById('pg-series').classList.contains('active')?'series':'movies';
    if(pg==='series'){
      sp('series',document.querySelector('[onclick*=series]'));
      renderGrid(allSeries.filter(m=>m.title.toLowerCase().includes(kw)||(m.genres&&m.genres.toLowerCase().includes(kw))),'smg',999,'series');
    } else {
      sp('movies',document.querySelector('[onclick*=movies]'));
      renderGrid(allMovs.filter(m=>m.title.toLowerCase().includes(kw)||(m.director&&m.director.toLowerCase().includes(kw))||(m.genres&&m.genres.toLowerCase().includes(kw))),'mg');
    }
  },280);
}

/* CAST RENDERER */
function renderCast(cast,elId){
  const el=document.getElementById(elId);
  if(!cast||!cast.length){el.innerHTML='<p style="color:var(--gray);font-size:13px">No cast info.</p>';return;}
  el.innerHTML=cast.map(a=>`
    <div class="cast-card" onclick="openActor(${a.actor_id})">
      <div class="cast-photo">${a.photo?`<img src="${a.photo}" onerror="this.parentNode.innerHTML='<div class=\\'cp-em\\'>🎤</div>'">`:'<div class="cp-em">🎤</div>'}</div>
      <div class="cast-name">${a.name}</div>
      <div class="cast-role">${a.role_name||''}</div>
    </div>`).join('');
}

/* MOVIE DETAIL */
async function openDet(id){
  curMovId=id; curSerId=null;
  document.getElementById('det-ov').classList.add('open');
  document.getElementById('d-revs').innerHTML='<div class="ld">Loading…</div>';
  document.getElementById('d-shows').innerHTML='<div style="color:var(--gray);font-size:13px">Checking…</div>';
  document.getElementById('d-cast').innerHTML='<div class="ld">Loading…</div>';
  let m;
  try{m=await api('get&id='+id);if(m.error){document.getElementById('d-shows').innerHTML=`<p style="color:var(--red);font-size:13px">Error: ${m.error}</p>`;return;}}
  catch(e){document.getElementById('d-shows').innerHTML='<p style="color:var(--red);font-size:13px">Failed to load.</p>';return;}
  const idx=allMovs.findIndex(x=>x.movie_id==id);
  curDirId=m.director_id;
  const dh=document.getElementById('dm-head');
  if(m.poster){dh.innerHTML=`<img src="${m.poster}" style="width:100%;height:100%;object-fit:cover"><div class="dm-overlay"></div><div class="dm-head-content"><h2>${m.title}</h2></div><button class="dm-close" onclick="closeDet()">✕</button>`;}
  else{dh.style.background=PALETTES[idx>=0?idx%PALETTES.length:0];dh.innerHTML=`<div class="ep3">${EMOJIS[idx>=0?idx%EMOJIS.length:0]}</div><div class="dm-overlay"></div><div class="dm-head-content"><h2>${m.title}</h2></div><button class="dm-close" onclick="closeDet()">✕</button>`;}
  document.getElementById('d-chips').innerHTML=[m.release_year?`<span class="chip"><b>${m.release_year}</b></span>`:'',m.duration_min?`<span class="chip">${m.duration_min}min</span>`:'',m.language?`<span class="chip">${m.language}</span>`:'',m.certificate?`<span class="chip">${m.certificate}</span>`:'',(m.status&&m.status!='Released')?`<span class="chip">${m.status}</span>`:''].filter(Boolean).join('');
  document.getElementById('d-dir').textContent=m.director||'Unknown Director';
  document.getElementById('d-stars').textContent=stars(m.avg_rating);
  document.getElementById('d-score').textContent=m.avg_rating||0;
  document.getElementById('d-cnt').textContent=`/10 (${m.rating_count||0} reviews)`;
  document.getElementById('d-genres').innerHTML=(m.genres?m.genres.split(', '):[]).map(g=>`<span class="dg">${g}</span>`).join('');
  document.getElementById('d-desc').textContent=m.description||'No description available.';
  document.getElementById('fav-btn').textContent=m.in_favorites?'⭐ Unfavorite':'⭐ Favorite';
  document.getElementById('wl-btn').textContent=m.in_watchlist?'❤ Remove':'❤ Watchlist';
  const tb=document.getElementById('trailer-btn');
  if(m.trailer_url){tb.style.display='inline-flex';tb.dataset.url=m.trailer_url;}else tb.style.display='none';
  // Cast
  renderCast(m.cast,'d-cast');
  // Showtimes
  const sh=m.showtimes||[];
  document.getElementById('d-shows').innerHTML=!sh.length?'<p style="color:var(--gray);font-size:13px">No upcoming shows.</p>':sh.map(s=>`
    <div class="show-row">
      <div class="show-meta">
        <span class="sm2">🏛 <b>${s.cinema_name}</b></span>
        <span class="sm2">📅 <b>${s.show_date}</b></span>
        <span class="sm2">⏰ <b>${s.show_time}</b></span>
        <span class="sm2">💺 <b>${s.seats_available}</b> left</span>
      </div>
      <div class="show-prices">
        <div class="sp" onclick="event.stopPropagation();openBk(${s.showtime_id},'${m.title}','${s.show_date} ${s.show_time}','${s.cinema_name}',${s.price_normal},${s.price_vip},${s.price_premium},'Normal')"><span class="sl">Normal</span><span class="sr">$${s.price_normal}</span></div>
        <div class="sp" onclick="event.stopPropagation();openBk(${s.showtime_id},'${m.title}','${s.show_date} ${s.show_time}','${s.cinema_name}',${s.price_normal},${s.price_vip},${s.price_premium},'VIP')"><span class="sl">VIP</span><span class="sr">$${s.price_vip}</span></div>
        <div class="sp" onclick="event.stopPropagation();openBk(${s.showtime_id},'${m.title}','${s.show_date} ${s.show_time}','${s.cinema_name}',${s.price_normal},${s.price_vip},${s.price_premium},'Premium')"><span class="sl">Premium</span><span class="sr">$${s.price_premium}</span></div>
      </div>
    </div>`).join('');
  // Reviews
  const revs=m.reviews||[];
  document.getElementById('d-revcnt').textContent=revs.length?`(${revs.length})`:'';
  document.getElementById('d-revs').innerHTML=!revs.length?'<p style="color:var(--gray);font-size:13px;margin-bottom:10px">No reviews yet.</p>':revs.map(r=>`<div class="rev-card"><div class="rh"><span class="rn">${r.reviewer}</span><span class="rs">⭐ ${r.score}/10</span></div><div class="rt2">${r.review_text||'<em style="color:var(--gray)">No text</em>'}</div><div class="rd">${r.rated_at?r.rated_at.substring(0,10):''}</div></div>`).join('');
  if(m.already_reviewed) document.getElementById('rev-form').innerHTML='<p style="color:var(--green);font-size:13px;font-weight:600">✓ You already reviewed this movie.</p>';
  else{document.getElementById('rf-sc').value='';document.getElementById('rf-txt').value='';}
}
function closeDet(){document.getElementById('det-ov').classList.remove('open');curMovId=null;}
function openTrailer(){const u=document.getElementById('trailer-btn').dataset.url;if(u)window.open(u,'_blank');}
async function submitRev(){
  if(!curMovId)return;
  const score=parseFloat(document.getElementById('rf-sc').value);
  const text=document.getElementById('rf-txt').value.trim();
  if(!score||score<0.5||score>10){toast('Enter a valid score (0.5–10)','err');return;}
  const r=await api('addRating',{movieId:curMovId,score,reviewText:text});
  if(r.success){toast('Review submitted! ✓');openDet(curMovId);}else toast(r.error||'Error','err');
}

/* SERIES DETAIL */
async function openSerDet(id){
  curSerId=id; curMovId=null;
  document.getElementById('ser-ov').classList.add('open');
  document.getElementById('sd-revs').innerHTML='<div class="ld">Loading…</div>';
  document.getElementById('sd-cast').innerHTML='<div class="ld">Loading…</div>';
  document.getElementById('sd-episodes').innerHTML='<div class="ld">Loading…</div>';
  const s=await api('getSeries&id='+id);
  const idx=allSeries.findIndex(x=>x.series_id==id);
  const dh=document.getElementById('sdm-head');
  if(s.poster){dh.innerHTML=`<img src="${s.poster}" style="width:100%;height:100%;object-fit:cover"><div class="dm-overlay"></div><div class="dm-head-content"><h2>${s.title}</h2></div><button class="dm-close" onclick="closeSerDet()">✕</button>`;}
  else{dh.style.background=PALETTES[idx>=0?idx%PALETTES.length:0];dh.innerHTML=`<div class="ep3">${SER_EMOJIS[idx>=0?idx%SER_EMOJIS.length:0]}</div><div class="dm-overlay"></div><div class="dm-head-content"><h2>${s.title}</h2></div><button class="dm-close" onclick="closeSerDet()">✕</button>`;}
  document.getElementById('sd-chips').innerHTML=[s.start_year?`<span class="chip"><b>${s.start_year}${s.end_year?' – '+s.end_year:' – Present'}</b></span>`:'',s.language?`<span class="chip">${s.language}</span>`:'',s.certificate?`<span class="chip">${s.certificate}</span>`:'',s.episode_count?`<span class="chip">${s.episode_count} Episodes</span>`:'',s.season_count?`<span class="chip">${s.season_count} Seasons</span>`:'',`<span class="chip">${s.status}</span>`].filter(Boolean).join('');
  document.getElementById('sd-stars').textContent=stars(s.avg_rating);
  document.getElementById('sd-score').textContent=s.avg_rating||0;
  document.getElementById('sd-cnt').textContent=`/10 (${s.rating_count||0} reviews)`;
  document.getElementById('sd-genres').innerHTML=(s.genres?s.genres.split(', '):[]).map(g=>`<span class="dg">${g}</span>`).join('');
  document.getElementById('sd-desc').textContent=s.description||'No description available.';
  document.getElementById('sfav-btn').textContent=s.in_favorites?'⭐ Unfavorite':'⭐ Favorite';
  document.getElementById('swl-btn').textContent=s.in_watchlist?'❤ Remove':'❤ Watchlist';
  const stb=document.getElementById('strailer-btn');
  if(s.trailer_url){stb.style.display='inline-flex';stb.dataset.url=s.trailer_url;}else stb.style.display='none';
  // Cast
  renderCast(s.cast,'sd-cast');
  // Episodes by season
  const eps=s.episodes||[];
  if(!eps.length){document.getElementById('sd-episodes').innerHTML='<p style="color:var(--gray);font-size:13px">No episodes added yet.</p>';}
  else{
    const seasons={};
    eps.forEach(e=>{if(!seasons[e.season])seasons[e.season]=[];seasons[e.season].push(e);});
    document.getElementById('sd-episodes').innerHTML=Object.keys(seasons).map(sn=>`
      <div class="ep-season">
        <h4>Season ${sn} <span style="font-size:11px;color:var(--gray);font-weight:400;text-transform:none;letter-spacing:0">${seasons[sn].length} episodes</span></h4>
        ${seasons[sn].map(e=>`
          <div class="ep-row">
            <div class="ep-num">${e.episode_no}</div>
            <div class="ep-info"><h5>${e.title||'Episode '+e.episode_no}</h5><p>${e.air_date||''}</p></div>
            <div class="ep-dur">${e.duration_min?e.duration_min+'min':''}</div>
          </div>`).join('')}
      </div>`).join('');
  }
  // Reviews
  const revs=s.reviews||[];
  document.getElementById('sd-revcnt').textContent=revs.length?`(${revs.length})`:'';
  document.getElementById('sd-revs').innerHTML=!revs.length?'<p style="color:var(--gray);font-size:13px;margin-bottom:10px">No reviews yet.</p>':revs.map(r=>`<div class="rev-card"><div class="rh"><span class="rn">${r.reviewer}</span><span class="rs">⭐ ${r.score}/10</span></div><div class="rt2">${r.review_text||''}</div><div class="rd">${r.rated_at?r.rated_at.substring(0,10):''}</div></div>`).join('');
  if(s.already_reviewed) document.getElementById('srev-form').innerHTML='<p style="color:var(--green);font-size:13px;font-weight:600">✓ You already reviewed this series.</p>';
  else{document.getElementById('srf-sc').value='';document.getElementById('srf-txt').value='';}
}
function closeSerDet(){document.getElementById('ser-ov').classList.remove('open');curSerId=null;}
function openSerTrailer(){const u=document.getElementById('strailer-btn').dataset.url;if(u)window.open(u,'_blank');}
async function submitSerRev(){
  if(!curSerId)return;
  const score=parseFloat(document.getElementById('srf-sc').value);
  const text=document.getElementById('srf-txt').value.trim();
  if(!score||score<0.5||score>10){toast('Enter a valid score (0.5–10)','err');return;}
  const r=await api('addSeriesRating',{seriesId:curSerId,score,reviewText:text});
  if(r.success){toast('Review submitted! ✓');openSerDet(curSerId);}else toast(r.error||'Error','err');
}

/* FAVORITES & WATCHLIST - MOVIES */
async function toggleFav(){if(!curMovId)return;const r=await api('toggleFavorite',{movieId:curMovId});if(r.success){toast(r.action==='added'?'Added to favorites! ⭐':'Removed');document.getElementById('fav-btn').textContent=r.action==='added'?'⭐ Unfavorite':'⭐ Favorite';}else toast('Error','err');}
async function toggleWL(){if(!curMovId)return;const r=await api('toggleWatchlist',{movieId:curMovId});if(r.success){toast(r.action==='added'?'Added to watchlist! ❤':'Removed');document.getElementById('wl-btn').textContent=r.action==='added'?'❤ Remove':'❤ Watchlist';}else toast('Error','err');}
async function qFav(mid,btn){const r=await api('toggleFavorite',{movieId:mid});if(r.success){toast(r.action==='added'?'Added to favorites! ⭐':'Removed');btn.classList.toggle('on-fav',r.action==='added');}else toast('Error','err');}
async function qWL(mid,btn){const r=await api('toggleWatchlist',{movieId:mid});if(r.success){toast(r.action==='added'?'Added to watchlist! ❤':'Removed');btn.classList.toggle('on-wl',r.action==='added');}else toast('Error','err');}

/* FAVORITES & WATCHLIST - SERIES */
async function toggleSerFav(){if(!curSerId)return;const r=await api('toggleSeriesFavorite',{seriesId:curSerId});if(r.success){toast(r.action==='added'?'Added to favorites! ⭐':'Removed');document.getElementById('sfav-btn').textContent=r.action==='added'?'⭐ Unfavorite':'⭐ Favorite';}else toast('Error','err');}
async function toggleSerWL(){if(!curSerId)return;const r=await api('toggleSeriesWatchlist',{seriesId:curSerId});if(r.success){toast(r.action==='added'?'Added to watchlist! ❤':'Removed');document.getElementById('swl-btn').textContent=r.action==='added'?'❤ Remove':'❤ Watchlist';}else toast('Error','err');}
async function qSerFav(sid,btn){const r=await api('toggleSeriesFavorite',{seriesId:sid});if(r.success){toast(r.action==='added'?'Added to favorites! ⭐':'Removed');btn.classList.toggle('on-fav',r.action==='added');}else toast('Error','err');}
async function qSerWL(sid,btn){const r=await api('toggleSeriesWatchlist',{seriesId:sid});if(r.success){toast(r.action==='added'?'Added to watchlist! ❤':'Removed');btn.classList.toggle('on-wl',r.action==='added');}else toast('Error','err');}

/* WATCHLIST PAGE */
async function loadWatchlist(){
  const [mv,sv]=await Promise.all([api('watchlist'),api('seriesWatchlist')]);
  const gm=document.getElementById('wl-mg');
  const gs=document.getElementById('swl-mg');
  if(!mv.length) gm.innerHTML='<div class="empty"><span class="empty-icon">❤</span><h3>No movies in watchlist</h3><p>Tap ❤ on any movie</p></div>';
  else gm.innerHTML=mv.map((m,i)=>cardHTML(m,i,'wl','movie')).join('');
  if(!sv.length) gs.innerHTML='<div class="empty"><span class="empty-icon">📺</span><h3>No series in watchlist</h3><p>Tap ❤ on any series</p></div>';
  else gs.innerHTML=sv.map((s,i)=>cardHTML(s,i,'wl','series')).join('');
}

function switchWLTab(type,btn){
  document.querySelectorAll('#pg-watchlist .tab-btn').forEach(b=>b.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById('wl-mg').style.display=type==='movies'?'grid':'none';
  document.getElementById('swl-mg').style.display=type==='series'?'grid':'none';
}

/* FAVORITES PAGE */
async function loadFavorites(){
  const [mv,sv]=await Promise.all([api('favorites'),api('seriesFavorites')]);
  const gm=document.getElementById('fav-mg');
  const gs=document.getElementById('sfav-mg');
  if(!mv.length) gm.innerHTML='<div class="empty"><span class="empty-icon">⭐</span><h3>No favorite movies</h3><p>Tap ⭐ on any movie</p></div>';
  else gm.innerHTML=mv.map((m,i)=>cardHTML(m,i,'fav','movie')).join('');
  if(!sv.length) gs.innerHTML='<div class="empty"><span class="empty-icon">⭐</span><h3>No favorite series</h3><p>Tap ⭐ on any series</p></div>';
  else gs.innerHTML=sv.map((s,i)=>cardHTML(s,i,'fav','series')).join('');
}

function switchFavTab(type,btn){
  document.querySelectorAll('#pg-favorites .tab-btn').forEach(b=>b.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById('fav-mg').style.display=type==='movies'?'grid':'none';
  document.getElementById('sfav-mg').style.display=type==='series'?'grid':'none';
}

function cardHTML(m,i,type,kind){
  const gs=m.genres?m.genres.split(', ').slice(0,2).map(x=>`<span class="gmt">${x}</span>`).join(''):'';
  const isSeries=kind==='series';
  const id=isSeries?m.series_id:m.movie_id;
  const yr=isSeries?(m.start_year||'')+(m.end_year?' – '+m.end_year:''):m.release_year||'';
  return`<div class="mc anim-up" style="animation-delay:${Math.min(i*.05,.3)}s" onclick="${isSeries?`openSerDet(${id})`:`openDet(${id})`}">
    <div class="mp" style="background:${PALETTES[i%PALETTES.length]}">
      ${isSeries?serPoster(m,i):poster(m,i)}
      <div class="mp-ov"><button class="mp-ov-btn">View Details</button></div>
      <span class="mst st-${m.status}">${m.status}</span>
      ${isSeries?`<span class="series-badge">SERIES</span>`:''}
      <div class="mp-icons">
        <button class="mp-icon ${type==='fav'?'on-fav':'on-wl'}" onclick="event.stopPropagation();${type==='fav'?(isSeries?`qSerFav(${id},this)`:`qFav(${id},this)`):(isSeries?`qSerWL(${id},this)`:`qWL(${id},this)`)}">${type==='fav'?'⭐':'❤'}</button>
      </div>
    </div>
    <div class="mi">
      <h3>${m.title}</h3>
      <div class="yr">${yr}</div>
      <div class="rt"><span class="stars">${stars(m.avg_rating)}</span><span class="rv">${m.avg_rating||0}</span><span class="rc">(${m.rating_count||0})</span></div>
      <div class="gm">${gs}</div>
    </div>
  </div>`;
}

/* ACTOR PROFILE */
async function openActor(id){
  document.getElementById('actor-ov').classList.add('open');
  document.getElementById('actor-body').innerHTML='<div class="ld">Loading…</div>';
  document.getElementById('act-name').textContent='Loading…';
  document.getElementById('act-meta').textContent='';
  const d=await api('actorProfile&id='+id);
  const a=d.actor;
  document.getElementById('act-name').textContent=a.name;
  document.getElementById('act-meta').textContent=[a.nationality,a.birth_year?'Born '+a.birth_year:''].filter(Boolean).join(' · ');
  const ph=document.querySelector('.actor-photo-big');
  ph.innerHTML=a.photo?`<img src="${a.photo}" style="width:100%;height:100%;object-fit:cover" onerror="this.parentNode.innerHTML='<div class=\\'ap-em\\'>🎤</div>'">`:'<div class="ap-em">🎤</div>';
  document.getElementById('actor-body').innerHTML=`
    ${a.bio?`<p style="color:var(--gray2);font-size:14px;line-height:1.7;margin-bottom:22px;padding:14px;background:var(--off);border-radius:var(--r3)">${a.bio}</p>`:''}
    ${d.movies&&d.movies.length?`<h3 style="font-size:15px;font-weight:700;margin-bottom:12px">🎬 Movies</h3>${d.movies.map(m=>`
      <div style="display:flex;align-items:center;gap:10px;padding:10px 13px;background:var(--off);border-radius:var(--r3);margin-bottom:6px;cursor:pointer" onclick="document.getElementById('actor-ov').classList.remove('open');openDet(${m.movie_id})">
        ${m.poster?`<img src="${m.poster}" style="width:34px;height:46px;object-fit:cover;border-radius:5px">`:`<div style="width:34px;height:46px;background:var(--dark);border-radius:5px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:13px">🎬</div>`}
        <div style="flex:1"><div style="font-weight:600;font-size:13px">${m.title}</div><div style="font-size:11px;color:var(--gray)">${m.release_year}${m.role_name?' · as '+m.role_name:''}</div></div>
        <div style="font-weight:700;font-size:13px">⭐ ${m.avg_rating||'—'}</div>
      </div>`).join('')}`:''}
    ${d.series&&d.series.length?`<h3 style="font-size:15px;font-weight:700;margin:18px 0 12px">📺 Series</h3>${d.series.map(s=>`
      <div style="display:flex;align-items:center;gap:10px;padding:10px 13px;background:var(--off);border-radius:var(--r3);margin-bottom:6px;cursor:pointer" onclick="document.getElementById('actor-ov').classList.remove('open');openSerDet(${s.series_id})">
        ${s.poster?`<img src="${s.poster}" style="width:34px;height:46px;object-fit:cover;border-radius:5px">`:`<div style="width:34px;height:46px;background:var(--dark);border-radius:5px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:13px">📺</div>`}
        <div style="flex:1"><div style="font-weight:600;font-size:13px">${s.title}</div><div style="font-size:11px;color:var(--gray)">${s.start_year||''}${s.role_name?' · as '+s.role_name:''}</div></div>
        <div style="font-weight:700;font-size:13px">⭐ ${s.avg_rating||'—'}</div>
      </div>`).join('')}`:''}`;
}

/* DIRECTOR PROFILE */
async function showDir(){
  if(!curDirId)return;
  document.getElementById('dir-ov').classList.add('open');
  const d=await api('directorProfile&id='+curDirId);
  const dir=d.director,mv=d.movies,st=d.stats;
  document.getElementById('dir-content').innerHTML=`
    <div style="height:120px;background:var(--dark);border-radius:22px 22px 0 0;display:flex;align-items:center;padding:24px 28px;gap:16px;position:relative">
      <div style="font-size:52px">🎭</div>
      <div><h2 style="font-family:'Playfair Display',serif;font-size:24px;color:#fff;margin-bottom:4px">${dir.name}</h2><p style="color:rgba(255,255,255,.5);font-size:13px">${dir.nationality||''} ${dir.birth_year?'· Born '+dir.birth_year:''}</p></div>
      <button onclick="document.getElementById('dir-ov').classList.remove('open')" style="position:absolute;top:14px;right:14px;background:rgba(255,255,255,.15);border:none;color:#fff;width:30px;height:30px;border-radius:50%;cursor:pointer;font-size:15px;display:flex;align-items:center;justify-content:center">✕</button>
    </div>
    <div style="padding:24px 28px">
      ${dir.bio?`<p style="color:var(--gray2);font-size:14px;line-height:1.7;margin-bottom:20px;padding:14px;background:var(--off);border-radius:var(--r3)">${dir.bio}</p>`:''}
      <div style="display:flex;gap:12px;margin-bottom:22px">
        <div style="flex:1;background:var(--off);border-radius:var(--r3);padding:14px;text-align:center"><div style="font-family:'Playfair Display',serif;font-size:24px;font-weight:700">${st.total||0}</div><div style="font-size:10px;color:var(--gray);text-transform:uppercase;letter-spacing:.08em;margin-top:3px">Movies</div></div>
        <div style="flex:1;background:var(--off);border-radius:var(--r3);padding:14px;text-align:center"><div style="font-family:'Playfair Display',serif;font-size:24px;font-weight:700">${st.avg_r||'—'}</div><div style="font-size:10px;color:var(--gray);text-transform:uppercase;letter-spacing:.08em;margin-top:3px">Avg Rating</div></div>
        <div style="flex:1;background:var(--off);border-radius:var(--r3);padding:14px;text-align:center"><div style="font-family:'Playfair Display',serif;font-size:22px;font-weight:700">${fmt(st.total_box)}</div><div style="font-size:10px;color:var(--gray);text-transform:uppercase;letter-spacing:.08em;margin-top:3px">Box Office</div></div>
      </div>
      <h3 style="font-size:15px;font-weight:700;margin-bottom:12px">Filmography</h3>
      ${mv.map(m=>`<div style="display:flex;align-items:center;justify-content:space-between;padding:10px 13px;background:var(--off);border-radius:var(--r3);margin-bottom:6px;cursor:pointer" onclick="document.getElementById('dir-ov').classList.remove('open');openDet(${m.movie_id})">
        <div style="display:flex;align-items:center;gap:10px">
          ${m.poster?`<img src="${m.poster}" style="width:34px;height:46px;object-fit:cover;border-radius:5px">`:`<div style="width:34px;height:46px;background:var(--dark);border-radius:5px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:13px">🎬</div>`}
          <div><div style="font-weight:600;font-size:13px">${m.title}</div><div style="font-size:11px;color:var(--gray)">${m.release_year}</div></div>
        </div>
        <div style="font-weight:700;font-size:13px">⭐ ${m.avg_rating||'—'}</div>
      </div>`).join('')}
    </div>`;
}

/* BOOKING */
function openBk(sid,movie,showInfo,cinema,pn,pv,pp,defaultSeat='Normal'){
  curShow=sid;curSD={pn:parseFloat(pn),pv:parseFloat(pv),pp:parseFloat(pp)};
  curSeat=defaultSeat;curNum=1;
  document.getElementById('bk-movie').textContent=movie;
  document.getElementById('bk-show').textContent=`${cinema} · ${showInfo}`;
  document.getElementById('p-n').textContent='$'+pn;
  document.getElementById('p-v').textContent='$'+pv;
  document.getElementById('p-p').textContent='$'+pp;
  document.getElementById('bk-num').textContent=1;
  ['st-n','st-v','st-p'].forEach(id=>document.getElementById(id).classList.remove('sel'));
  document.getElementById('st-'+(defaultSeat==='VIP'?'v':defaultSeat==='Premium'?'p':'n')).classList.add('sel');
  calcTotal();
  document.getElementById('bk-ov').classList.add('open');
}
function selSeat(t){curSeat=t;['st-n','st-v','st-p'].forEach(id=>document.getElementById(id).classList.remove('sel'));document.getElementById('st-'+(t==='VIP'?'v':t==='Premium'?'p':'n')).classList.add('sel');calcTotal();}
function chgNum(d){curNum=Math.max(1,Math.min(10,curNum+d));document.getElementById('bk-num').textContent=curNum;calcTotal();}
function calcTotal(){const p=curSeat==='VIP'?curSD.pv:curSeat==='Premium'?curSD.pp:curSD.pn;document.getElementById('bk-total').textContent='$'+(p*curNum).toLocaleString();}
function closeBk(){document.getElementById('bk-ov').classList.remove('open');}
async function confirmBk(){
  if(!curShow){toast('No showtime selected','err');return;}
  const r=await api('book',{showtimeId:parseInt(curShow),seatType:curSeat,numSeats:parseInt(curNum)});
  if(r.success){
    toast('Booking confirmed! 🎟');closeBk();
    setTimeout(()=>{alert(`🎟 Booking Confirmed!\n\nRef: ${r.bookingRef}\nSeat: ${curSeat} × ${curNum}\nTotal: $${r.totalPrice}\n\nEnjoy the movie!`);},300);
    if(curMovId) openDet(curMovId);
  } else toast(r.error||'Booking failed','err');
}

/* MY BOOKINGS */
async function loadMyBk(){
  const bk=await api('myBookings');
  const tb=document.getElementById('bk-tb');
  if(!bk.length){tb.innerHTML='<tr><td colspan="10" class="em">No bookings yet</td></tr>';return;}
  tb.innerHTML=bk.map(b=>`<tr>
    <td style="font-weight:700;font-size:12px">${b.booking_ref}</td>
    <td style="font-weight:600">${b.movie_title}</td>
    <td style="color:var(--gray)">${b.cinema_name}</td>
    <td>${b.show_date}</td><td>${b.show_time}</td>
    <td><b>${b.num_seats}</b></td>
    <td><span class="badge bb2">${b.seat_type}</span></td>
    <td style="font-weight:700">$${b.total_price}</td>
    <td>${sbadge(b.booking_status)}</td>
    <td>${b.booking_status==='Confirmed'?`<button class="btn btn-danger btn-sm" onclick="cancelBk(${b.booking_id})">Cancel</button>`:''}</td>
  </tr>`).join('');
}
async function cancelBk(id){if(!confirm('Cancel this booking?'))return;const r=await api('cancelBooking',{bookingId:id});if(r.success){toast('Booking cancelled');loadMyBk();}else toast('Error','err');}

/* POLLS */
async function loadPolls(){
  const polls=await api('polls');
  const el=document.getElementById('polls-list');
  if(!polls.length){el.innerHTML='<div class="empty"><span class="empty-icon">🗳</span><h3>No active polls</h3></div>';return;}
  el.innerHTML=polls.map(p=>{
    const total=p.options.reduce((s,o)=>s+parseInt(o.vote_count||0),0);
    return`<div class="poll-card"><h3>🗳 ${p.question}</h3>${p.options.map(o=>{
      const pct=total>0?Math.round(parseInt(o.vote_count)/total*100):0;
      const isV=p.user_voted&&p.voted_option==o.option_id;
      return`<div class="popt ${isV?'voted':''}" onclick="${p.user_voted?'':`vote(${p.poll_id},${o.option_id})`}"><div class="popt-bar"><div class="popt-fill" style="width:${pct}%"></div><div class="popt-text"><span>${o.option_text||o.mt||'Option'} ${isV?'✓':''}</span><span style="font-weight:700">${pct}%</span></div></div></div>`;
    }).join('')}<small style="color:var(--gray);font-size:12px">${total} votes · ${p.user_voted?'You voted':'Click to vote'}</small></div>`;
  }).join('');
}
async function vote(pid,oid){const r=await api('vote',{pollId:pid,optionId:oid});if(r.success){toast('Vote cast! ✓');loadPolls();}else toast(r.error||'Error','err');}

/* NEWS */
async function loadNews(){
  const news=await api('news');
  const el=document.getElementById('news-list');
  if(!news.length){el.innerHTML='<div class="empty" style="grid-column:1/-1"><span class="empty-icon">📰</span><h3>No news yet</h3></div>';return;}
  el.innerHTML=news.map(n=>`<div class="nc anim-up"><div class="nc-tag">🎬 ${n.movie_title||'General'}</div><h4>${n.title}</h4><p>${n.content||''}</p><small>By ${n.username||'admin'} · ${n.posted_at?n.posted_at.substring(0,10):''}</small></div>`).join('');
}

/* LEADERBOARD */
async function loadLB(){
  const lb=await api('leaderboard');
  const el=document.getElementById('lb-list');
  const m=['🥇','🥈','🥉'];
  el.innerHTML=lb.map((u,i)=>`<div class="lb-item anim-up" style="animation-delay:${i*.06}s">
    <div class="lb-rank">${m[i]||i+1}</div>
    <div class="lb-av">${u.username?u.username[0].toUpperCase():'?'}</div>
    <div class="lb-info"><h4>${u.username}</h4><p>${u.review_count} reviews · ${u.movies_reviewed} movies</p></div>
    <div style="text-align:right"><div style="font-weight:800;font-size:16px">⭐ ${u.avg_score||0}</div><div style="font-size:11px;color:var(--gray)">avg score</div></div>
  </div>`).join('');
}

/* PROFILE */
async function loadProfile(){
  const d=await api('profile');
  const p=d.profile,rr=d.recent_reviews,bd=d.badges;
  document.getElementById('prof-layout').innerHTML=`
    <div class="prof-card anim-up">
      <div class="prof-av">${p.username?p.username[0].toUpperCase():'?'}</div>
      <h2>${p.username}</h2><p style="color:var(--gray);font-size:13px">${p.email}</p>
      <p style="color:var(--gray);font-size:12px;margin-top:5px">Since ${p.created_at?p.created_at.substring(0,10):'—'}</p>
      <div class="prof-stats">
        <div class="pst"><div class="v">${p.review_count||0}</div><div class="l">Movie Reviews</div></div>
        <div class="pst"><div class="v">${p.series_review_count||0}</div><div class="l">Series Reviews</div></div>
        <div class="pst"><div class="v">${p.watchlist_count||0}</div><div class="l">Watchlist</div></div>
        <div class="pst"><div class="v">${p.favorites_count||0}</div><div class="l">Favorites</div></div>
        <div class="pst"><div class="v">${p.booking_count||0}</div><div class="l">Bookings</div></div>
        <div class="pst"><div class="v">${p.avg_score||'—'}</div><div class="l">Avg Score</div></div>
      </div>
      ${bd&&bd.length?`<div class="badges">${bd.map(b=>`<span class="bdg">${b.badge_icon} ${b.badge_name}</span>`).join('')}</div>`:''}
    </div>
    <div class="anim-up-1">
      <div class="sh" style="margin-bottom:16px"><h2>Recent Reviews</h2></div>
      ${rr&&rr.length?rr.map(r=>`<div class="rev-card" style="cursor:pointer;margin-bottom:10px" onclick="openDet(${r.movie_id})">
        <div class="rh">
          <div style="display:flex;align-items:center;gap:10px">
            ${r.poster?`<img src="${r.poster}" style="width:32px;height:44px;object-fit:cover;border-radius:5px">`:`<div style="width:32px;height:44px;background:var(--dark);border-radius:5px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:13px">🎬</div>`}
            <span class="rn">${r.title}</span>
          </div>
          <span class="rs">⭐ ${r.score}</span>
        </div>
        <div class="rt2">${r.review_text||'—'}</div>
        <div class="rd">${r.rated_at?r.rated_at.substring(0,10):''}</div>
      </div>`).join(''):'<div class="em">No reviews yet</div>'}
    </div>`;
}

/* COMPARE */
async function initCmp(){
  if(!allMovs.length) allMovs=await api('list');
  [document.getElementById('cmp1'),document.getElementById('cmp2')].forEach(s=>{
    s.innerHTML='<option value="">— select —</option>';
    allMovs.forEach(m=>{const o=document.createElement('option');o.value=m.movie_id;o.textContent=`${m.title} (${m.release_year})`;s.appendChild(o);});
  });
}
async function doCompare(){
  const id1=document.getElementById('cmp1').value,id2=document.getElementById('cmp2').value;
  if(!id1||!id2){toast('Select 2 movies','err');return;}
  const d=await api(`compare&id1=${id1}&id2=${id2}`);
  const m1=d.movie1,m2=d.movie2;
  const w=(v1,v2,hi=true)=>{const a=parseFloat(v1)||0,b=parseFloat(v2)||0;if(a===b)return['',''];return hi?(a>b?['cmp-win','']:['','cmp-win']):(a<b?['cmp-win','']:['','cmp-win']);};
  const row=(l,v1,v2,hi=true)=>{const[c1,c2]=w(v1,v2,hi);return`<tr><td>${l}</td><td class="${c1}">${v1||'—'}</td><td class="${c2}">${v2||'—'}</td></tr>`;};
  document.getElementById('cmp-result').innerHTML=`<div class="cmp-wrap"><table>
    <thead><tr><th>Category</th><th>${m1.title}</th><th>${m2.title}</th></tr></thead>
    <tbody>
      ${row('Year',m1.release_year,m2.release_year,false)}
      ${row('Duration',m1.duration_min+'min',m2.duration_min+'min',false)}
      ${row('Rating',m1.avg_rating,m2.avg_rating)}
      ${row('Reviews',m1.rating_count,m2.rating_count)}
      ${row('Box Office',m1.box_office,m2.box_office)}
      ${row('Views',m1.view_count,m2.view_count)}
      <tr><td>Director</td><td>${m1.director||'—'}</td><td>${m2.director||'—'}</td></tr>
      <tr><td>Genres</td><td>${m1.genres||'—'}</td><td>${m2.genres||'—'}</td></tr>
    </tbody>
  </table></div>`;
}

/* INIT */
loadHome();
</script>
</body>
</html>
