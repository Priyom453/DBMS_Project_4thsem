<?php
require_once 'includes/db.php';
if(isLoggedIn()){ header('Location:'.(isAdmin()?'admin/index.php':'user/index.php')); exit; }
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $u=trim($_POST['username']??''); $p=trim($_POST['password']??'');
    if($u&&$p){
        $hash=hash('sha256',$p);
        $stmt=$conn->prepare("SELECT user_id,username,role FROM users WHERE username=? AND password=? AND is_active=1");
        $stmt->bind_param('ss',$u,$hash); $stmt->execute();
        $row=$stmt->get_result()->fetch_assoc();
        if($row){
            $_SESSION['user_id']=$row['user_id'];
            $_SESSION['username']=$row['username'];
            $_SESSION['role']=$row['role'];
            header('Location:'.($row['role']==='admin'?'admin/index.php':'user/index.php')); exit;
        } else $error='Incorrect username or password.';
    } else $error='Please fill in all fields.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>CineDB — Sign In</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,700;0,900;1,700&display=swap');
*{box-sizing:border-box;margin:0;padding:0;}
body{min-height:100vh;display:flex;font-family:'Inter',sans-serif;background:#0a0a0a;overflow:hidden;}

/* KEYFRAMES */
@keyframes gridMove{0%{transform:translateY(0)}100%{transform:translateY(60px)}}
@keyframes orbFloat{0%,100%{transform:translate(0,0)}50%{transform:translate(20px,-20px)}}
@keyframes fadeUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
@keyframes fadeRight{from{opacity:0;transform:translateX(-20px)}to{opacity:1;transform:translateX(0)}}
@keyframes slideInRight{from{opacity:0;transform:translateX(40px)}to{opacity:1;transform:translateX(0)}}
@keyframes scaleIn{from{opacity:0;transform:scale(.96)}to{opacity:1;transform:scale(1)}}
@keyframes pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.05)}}
@keyframes shimmerBg{0%,100%{opacity:.04}50%{opacity:.07}}

/* BG */
.bg{position:fixed;inset:0;z-index:0;}
.bg-grid{position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.03) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.03) 1px,transparent 1px);background-size:60px 60px;animation:gridMove 20s linear infinite;}
.orb{position:absolute;border-radius:50%;filter:blur(80px);animation:orbFloat 8s ease-in-out infinite;}
.o1{width:400px;height:400px;background:rgba(255,255,255,.04);top:-100px;left:-100px;animation:orbFloat 8s ease-in-out infinite,shimmerBg 4s ease-in-out infinite;}
.o2{width:300px;height:300px;background:rgba(255,255,255,.03);bottom:-80px;right:500px;animation:orbFloat 10s ease-in-out 3s infinite;}

/* LAYOUT */
.left{flex:1;display:flex;align-items:center;justify-content:center;padding:60px;position:relative;z-index:1;animation:fadeRight .7s cubic-bezier(.16,1,.3,1) both;}
.right{width:500px;flex-shrink:0;background:#0a0a0a;border-left:1px solid #222;display:flex;align-items:center;justify-content:center;padding:60px;position:relative;overflow:hidden;animation:slideInRight .6s cubic-bezier(.16,1,.3,1) both;}
.right::before{content:'';position:absolute;top:-200px;right:-200px;width:500px;height:500px;background:rgba(229,9,20,.03);border-radius:50%;animation:orbFloat 12s ease-in-out infinite;}

/* BRAND */
.brand{text-align:center;margin-bottom:48px;animation:fadeUp .6s cubic-bezier(.16,1,.3,1) both;}
.bi{font-size:72px;display:block;margin-bottom:16px;animation:pulse 3s ease-in-out infinite;}
@keyframes pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.05)}}
.brand h1{font-family:'Playfair Display',serif;font-size:56px;color:#fff;margin-bottom:8px;letter-spacing:-.02em;}
.brand p{color:rgba(255,255,255,.4);font-size:13px;letter-spacing:.2em;text-transform:uppercase;}

/* FEATURES */
.feats{display:flex;flex-direction:column;gap:14px;}
.feat{display:flex;align-items:center;gap:12px;animation:fadeUp .7s cubic-bezier(.16,1,.3,1) both;}
.feat:nth-child(1){animation-delay:.1s}.feat:nth-child(2){animation-delay:.18s}
.feat:nth-child(3){animation-delay:.26s}.feat:nth-child(4){animation-delay:.34s}
.feat:nth-child(5){animation-delay:.42s}
@keyframes fadeUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
.fi{width:38px;height:38px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.1);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;transition:background .3s ease,transform .25s cubic-bezier(.16,1,.3,1);}
.feat:hover .fi{background:rgba(255,255,255,.13);transform:scale(1.1);}
.ft{color:rgba(255,255,255,.5);font-size:13px;line-height:1.4;transition:color .2s ease;}
.feat:hover .ft{color:rgba(255,255,255,.7);}
.ft b{color:rgba(255,255,255,.85);display:block;font-size:13px;font-weight:600;margin-bottom:1px;}

/* FORM */
.fw{width:100%;max-width:360px;position:relative;z-index:1;animation:fadeUp .5s cubic-bezier(.16,1,.3,1) .1s both;}
.fw h2{font-family:'Playfair Display',serif;font-size:30px;color:#fff;margin-bottom:4px;letter-spacing:-.02em;}
.fw .sub{color:#555;font-size:14px;margin-bottom:28px;}
.tabs{display:flex;margin-bottom:28px;border-bottom:2px solid #222;}
.tabs a{padding:10px 20px 10px 0;color:#555;text-decoration:none;font-size:14px;font-weight:500;border-bottom:2px solid transparent;margin-bottom:-2px;transition:color .2s ease,border-color .2s ease;}
.tabs a:hover{color:#aaa;}
.tabs a.active{color:#fff;border-bottom-color:#e50914;}
.field{margin-bottom:18px;animation:fadeUp .5s cubic-bezier(.16,1,.3,1) both;}
.field:nth-child(1){animation-delay:.18s}.field:nth-child(2){animation-delay:.26s}
.field label{display:block;font-size:11px;font-weight:700;color:#666;margin-bottom:6px;letter-spacing:.06em;text-transform:uppercase;}
.field input{width:100%;background:#1a1a1a;border:2px solid #333;border-radius:10px;color:#fff;font:inherit;font-size:14px;padding:12px 16px;outline:none;transition:all .25s cubic-bezier(.16,1,.3,1);}
.field input:focus{border-color:#e50914;background:#222;box-shadow:0 0 0 4px rgba(229,9,20,.1);transform:translateY(-1px);}
.field input::placeholder{color:#444;}
.btn{width:100%;padding:14px;border:none;border-radius:10px;cursor:pointer;font:inherit;font-size:15px;font-weight:700;background:#e50914;color:#fff;transition:all .25s cubic-bezier(.16,1,.3,1);letter-spacing:.02em;animation:fadeUp .5s cubic-bezier(.16,1,.3,1) .32s both;}
.btn:hover{transform:translateY(-2px);box-shadow:0 10px 30px rgba(229,9,20,.3);}
.btn:active{transform:translateY(0);box-shadow:none;}
.error{background:#fff5f5;border:1px solid #fed7d7;color:#c53030;padding:11px 14px;border-radius:10px;margin-bottom:16px;font-size:13px;display:flex;align-items:center;gap:8px;animation:scaleIn .3s cubic-bezier(.16,1,.3,1) both;}
@keyframes scaleIn{from{opacity:0;transform:scale(.96)}to{opacity:1;transform:scale(1)}}
.demo{margin-top:22px;padding:16px;background:#1a1a1a;border:1px solid #2a2a2a;border-radius:10px;font-size:12px;color:#777;line-height:2.2;animation:fadeUp .5s cubic-bezier(.16,1,.3,1) .4s both;transition:background .2s ease;}
.demo:hover{background:#222;}
.demo b{color:#fff;font-weight:600;}
.demo-title{font-size:11px;font-weight:700;color:#666;text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px;display:block;}

@media(max-width:768px){.left{display:none;}.right{width:100%;min-height:100vh;padding:40px 24px;}}
</style>
</head>
<body>
<div class="bg"><div class="bg-grid"></div><div class="orb o1"></div><div class="orb o2"></div></div>

<div class="left">
  <div>
    <div class="brand">
      <span class="bi">🎬</span>
      <h1>CineDB</h1>
      <p>Movie & Series Database</p>
    </div>
    <div class="feats">
      <div class="feat"><div class="fi">🔥</div><div class="ft"><b>Trending Movies & Series</b>See what everyone is watching right now</div></div>
      <div class="feat"><div class="fi">📺</div><div class="ft"><b>Series Tracker</b>Follow your favorite shows episode by episode</div></div>
      <div class="feat"><div class="fi">⭐</div><div class="ft"><b>Rate & Review</b>Share your thoughts with the community</div></div>
      <div class="feat"><div class="fi">🎟</div><div class="ft"><b>Book Tickets</b>Reserve your seats instantly online</div></div>
      <div class="feat"><div class="fi">❤️</div><div class="ft"><b>Watchlist & Favorites</b>Save movies and series to watch later</div></div>
    </div>
  </div>
</div>

<div class="right">
  <div class="fw">
    <h2>Welcome back</h2>
    <p class="sub">Sign in to your CineDB account</p>
    <div class="tabs">
      <a href="login.php" class="active">Sign In</a>
      <a href="signup.php">Create Account</a>
    </div>
    <?php if($error): ?>
    <div class="error">⚠ <?=htmlspecialchars($error)?></div>
    <?php endif; ?>
    <form method="POST">
      <div class="field">
        <label>Username</label>
        <input name="username" placeholder="Enter your username" required autofocus value="<?=htmlspecialchars($_POST['username']??'')?>">
      </div>
      <div class="field">
        <label>Password</label>
        <input name="password" type="password" placeholder="Enter your password" required>
      </div>
      <button class="btn" type="submit">Sign In →</button>
    </form>
    <div class="demo">
      <span class="demo-title">Demo Accounts</span>
      👑 Admin: <b>admin</b> / <b>admin123</b><br>
      👤 User: <b>john</b> / <b>john123</b>
    </div>
  </div>
</div>
</body>
</html>
