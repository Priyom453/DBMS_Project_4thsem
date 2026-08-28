<?php
require_once 'includes/db.php';
if(isLoggedIn()){ header('Location:'.(isAdmin()?'admin/index.php':'user/index.php')); exit; }
$error=''; $success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $u=trim($_POST['username']??'');
    $e=trim($_POST['email']??'');
    $p=trim($_POST['password']??'');
    $c=trim($_POST['confirm']??'');
    if(!$u||!$e||!$p||!$c) $error='All fields are required.';
    elseif(strlen($u)<3) $error='Username must be at least 3 characters.';
    elseif(!filter_var($e,FILTER_VALIDATE_EMAIL)) $error='Please enter a valid email address.';
    elseif($p!==$c) $error='Passwords do not match.';
    elseif(strlen($p)<6) $error='Password must be at least 6 characters.';
    else{
        $hash=hash('sha256',$p);
        $stmt=$conn->prepare("INSERT INTO users (username,email,password,role) VALUES (?,?,?,'user')");
        $stmt->bind_param('sss',$u,$e,$hash);
        if($stmt->execute()){
            $uid=$conn->insert_id;
            $conn->query("INSERT IGNORE INTO user_badges (user_id,badge_name,badge_icon) VALUES ($uid,'First Login','🎬')");
            $success='Account created successfully! You can now sign in.';
        } else {
            $error='Username or email already taken. Try a different one.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>CineDB — Create Account</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,700;0,900;1,700&display=swap');
*{box-sizing:border-box;margin:0;padding:0;}
body{min-height:100vh;display:flex;font-family:'Inter',sans-serif;background:#0a0a0a;}

/* BG */
.bg{position:fixed;inset:0;z-index:0;}
.bg-grid{position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.03) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.03) 1px,transparent 1px);background-size:60px 60px;}
.orb{position:absolute;border-radius:50%;filter:blur(80px);animation:orbFloat 8s ease-in-out infinite;}
.o1{width:400px;height:400px;background:rgba(255,255,255,.04);top:-100px;left:-100px;}
.o2{width:300px;height:300px;background:rgba(255,255,255,.03);bottom:-80px;right:500px;animation-delay:3s;}
@keyframes orbFloat{0%,100%{transform:translate(0,0)}50%{transform:translate(20px,-20px)}}

/* LAYOUT */
.left{flex:1;display:flex;align-items:center;justify-content:center;padding:60px;position:relative;z-index:1;}
.right{width:500px;flex-shrink:0;background:#0a0a0a;border-left:1px solid #222;display:flex;align-items:center;justify-content:center;padding:48px 60px;position:relative;overflow:hidden;min-height:100vh;}
.right::before{content:'';position:absolute;top:-200px;right:-200px;width:500px;height:500px;background:rgba(0,0,0,.03);border-radius:50%;}

/* BRAND */
.brand{text-align:center;margin-bottom:40px;}
.bi{font-size:64px;display:block;margin-bottom:14px;}
.brand h1{font-family:'Playfair Display',serif;font-size:52px;color:#fff;margin-bottom:8px;letter-spacing:-.02em;}
.brand p{color:rgba(255,255,255,.4);font-size:13px;letter-spacing:.2em;text-transform:uppercase;}

/* PERKS */
.perks{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
.perk{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);border-radius:12px;padding:16px;animation:fadeUp .7s ease both;}
.perk:nth-child(1){animation-delay:.1s}.perk:nth-child(2){animation-delay:.2s}
.perk:nth-child(3){animation-delay:.3s}.perk:nth-child(4){animation-delay:.4s}
@keyframes fadeUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
.perk-icon{font-size:24px;margin-bottom:8px;display:block;}
.perk h4{font-size:13px;font-weight:600;color:#fff;margin-bottom:3px;}
.perk p{font-size:12px;color:rgba(255,255,255,.4);line-height:1.5;}

/* FORM */
.fw{width:100%;max-width:360px;position:relative;z-index:1;}
.fw h2{font-family:'Playfair Display',serif;font-size:28px;color:#fff;margin-bottom:4px;letter-spacing:-.02em;}
.fw .sub{color:#555;font-size:14px;margin-bottom:24px;}
.tabs{display:flex;margin-bottom:24px;border-bottom:2px solid #222;}
.tabs a{padding:10px 20px 10px 0;color:#555;text-decoration:none;font-size:14px;font-weight:500;border-bottom:2px solid transparent;margin-bottom:-2px;transition:all .2s;}
.tabs a.active{color:#fff;border-bottom-color:#e50914;}
.field{margin-bottom:14px;}
.field label{display:block;font-size:11px;font-weight:700;color:#666;margin-bottom:5px;letter-spacing:.06em;text-transform:uppercase;}
.field input{width:100%;background:#1a1a1a;border:2px solid #333;border-radius:10px;color:#fff;font:inherit;font-size:14px;padding:11px 16px;outline:none;transition:all .2s;}
.field input:focus{border-color:#e50914;background:#222;box-shadow:0 0 0 4px rgba(229,9,20,.1);}
.field input::placeholder{color:#444;}
.field input.valid{border-color:#46d369;}
.field input.invalid{border-color:#e50914;}
.hint{font-size:11px;color:#555;margin-top:4px;}
.btn{width:100%;padding:13px;border:none;border-radius:10px;cursor:pointer;font:inherit;font-size:15px;font-weight:700;background:#e50914;color:#fff;transition:all .25s;letter-spacing:.02em;margin-top:4px;}
.btn:hover{transform:translateY(-2px);box-shadow:0 10px 30px rgba(229,9,20,.3);}
.btn:active{transform:translateY(0);}
.error{background:rgba(229,9,20,.1);border:1px solid rgba(229,9,20,.3);color:#ff6b6b;padding:11px 14px;border-radius:10px;margin-bottom:14px;font-size:13px;display:flex;align-items:center;gap:8px;}
.success{background:rgba(70,211,105,.1);border:1px solid rgba(70,211,105,.3);color:#46d369;padding:14px;border-radius:10px;margin-bottom:14px;font-size:13px;}
.success a{color:#46d369;font-weight:700;text-decoration:underline;}
.signin-link{text-align:center;margin-top:18px;font-size:13px;color:#555;}
.signin-link a{color:#e50914;font-weight:600;text-decoration:none;}
.signin-link a:hover{text-decoration:underline;}

@media(max-width:768px){.left{display:none;}.right{width:100%;padding:40px 24px;}}
</style>
</head>
<body>
<div class="bg"><div class="bg-grid"></div><div class="orb o1"></div><div class="orb o2"></div></div>

<div class="left">
  <div>
    <div class="brand">
      <span class="bi">🎬</span>
      <h1>CineDB</h1>
      <p>Join the community</p>
    </div>
    <div class="perks">
      <div class="perk">
        <span class="perk-icon">🔥</span>
        <h4>Trending Feed</h4>
        <p>Discover what's hot in movies and series</p>
      </div>
      <div class="perk">
        <span class="perk-icon">📺</span>
        <h4>Series Tracker</h4>
        <p>Track episodes and seasons you've watched</p>
      </div>
      <div class="perk">
        <span class="perk-icon">⭐</span>
        <h4>Rate & Review</h4>
        <p>Share your opinion with the community</p>
      </div>
      <div class="perk">
        <span class="perk-icon">🎟</span>
        <h4>Book Tickets</h4>
        <p>Reserve cinema seats with one click</p>
      </div>
      <div class="perk">
        <span class="perk-icon">❤️</span>
        <h4>Watchlist</h4>
        <p>Save movies and series to watch later</p>
      </div>
      <div class="perk">
        <span class="perk-icon">🏆</span>
        <h4>Earn Badges</h4>
        <p>Climb the leaderboard as top critic</p>
      </div>
    </div>
  </div>
</div>

<div class="right">
  <div class="fw">
    <h2>Create account</h2>
    <p class="sub">Join CineDB and start exploring</p>
    <div class="tabs">
      <a href="login.php">Sign In</a>
      <a href="signup.php" class="active">Create Account</a>
    </div>

    <?php if($error): ?>
    <div class="error">⚠ <?=htmlspecialchars($error)?></div>
    <?php endif; ?>

    <?php if($success): ?>
    <div class="success">
      ✓ <?=htmlspecialchars($success)?>
      <br><br><a href="login.php">→ Sign In Now</a>
    </div>
    <?php else: ?>

    <form method="POST" id="signup-form">
      <div class="field">
        <label>Username</label>
        <input name="username" id="f-username" placeholder="Choose a username" required
          value="<?=htmlspecialchars($_POST['username']??'')?>" oninput="validateUsername(this)">
        <div class="hint" id="h-username">At least 3 characters</div>
      </div>
      <div class="field">
        <label>Email</label>
        <input name="email" type="email" id="f-email" placeholder="Your email address" required
          value="<?=htmlspecialchars($_POST['email']??'')?>" oninput="validateEmail(this)">
      </div>
      <div class="field">
        <label>Password</label>
        <input name="password" type="password" id="f-password" placeholder="At least 6 characters" required oninput="validatePassword(this)">
        <div class="hint" id="h-password">At least 6 characters</div>
      </div>
      <div class="field">
        <label>Confirm Password</label>
        <input name="confirm" type="password" id="f-confirm" placeholder="Repeat your password" required oninput="validateConfirm(this)">
        <div class="hint" id="h-confirm"></div>
      </div>
      <button class="btn" type="submit">Create Account →</button>
    </form>

    <div class="signin-link">Already have an account? <a href="login.php">Sign in</a></div>

    <?php endif; ?>
  </div>
</div>

<script>
function validateUsername(el){
  const v=el.value.trim();
  if(v.length>=3){el.classList.add('valid');el.classList.remove('invalid');document.getElementById('h-username').textContent='✓ Looks good';}
  else{el.classList.remove('valid');el.classList.add('invalid');document.getElementById('h-username').textContent='At least 3 characters';}
}
function validateEmail(el){
  const v=el.value.trim();const ok=/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
  if(ok){el.classList.add('valid');el.classList.remove('invalid');}
  else{el.classList.remove('valid');el.classList.add('invalid');}
}
function validatePassword(el){
  const v=el.value;
  if(v.length>=6){el.classList.add('valid');el.classList.remove('invalid');document.getElementById('h-password').textContent='✓ Strong enough';}
  else{el.classList.remove('valid');el.classList.add('invalid');document.getElementById('h-password').textContent='At least 6 characters';}
  validateConfirm(document.getElementById('f-confirm'));
}
function validateConfirm(el){
  const p=document.getElementById('f-password').value;
  if(el.value&&el.value===p){el.classList.add('valid');el.classList.remove('invalid');document.getElementById('h-confirm').textContent='✓ Passwords match';}
  else if(el.value){el.classList.remove('valid');el.classList.add('invalid');document.getElementById('h-confirm').textContent='Passwords do not match';}
}
</script>
</body>
</html>
