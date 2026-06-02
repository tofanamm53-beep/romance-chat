<?php
session_start();
try{$db=new PDO('sqlite:'.dirname(__FILE__).'/chat.db');$db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
$db->exec("CREATE TABLE IF NOT EXISTS users(id INTEGER PRIMARY KEY AUTOINCREMENT,username TEXT UNIQUE NOT NULL,password TEXT NOT NULL,role TEXT DEFAULT 'member',custom_color TEXT DEFAULT '#ffffff',animated_name TEXT DEFAULT 'none',last_active DATETIME DEFAULT CURRENT_TIMESTAMP)");
$db->exec("CREATE TABLE IF NOT EXISTS messages(id INTEGER PRIMARY KEY AUTOINCREMENT,user_id INTEGER NOT NULL,message TEXT NOT NULL,timestamp DATETIME DEFAULT CURRENT_TIMESTAMP)");
$c=$db->query("SELECT id FROM users WHERE username='SuperOwner'");
if(!$c->fetch()){
$db->exec("INSERT INTO users(username,password,role,custom_color,animated_name)VALUES('SuperOwner','".md5('SuperOwner@123')."','super_owner','#ff0000','glow')");
$db->exec("INSERT INTO users(username,password,role,custom_color,animated_name)VALUES('Owner','".md5('Owner@123')."','owner','#ff00ff','rainbow')");
}
}catch(PDOException $e){die('فشل الاتصال');}

if(isset($_POST['login'])){$s=$db->prepare("SELECT*FROM users WHERE username=?AND password=?");$s->execute([$_POST['username'],md5($_POST['password'])]);$u=$s->fetch(PDO::FETCH_ASSOC);if($u){$_SESSION['user_id']=$u['id'];$_SESSION['username']=$u['username'];$_SESSION['role']=$u['role'];header("Location:?chat");exit;}else $e='خطأ';}
if(isset($_POST['reg'])){$s=$db->prepare("SELECT id FROM users WHERE username=?");$s->execute([$_POST['username']]);if($s->fetch())$e='موجود';else{$db->prepare("INSERT INTO users(username,password,role)VALUES(?,?,'member')")->execute([$_POST['username'],md5($_POST['password'])]);$suc='تم التسجيل';}}
if(isset($_POST['send'])&&isset($_SESSION['user_id'])){$db->prepare("INSERT INTO messages(user_id,message,timestamp)VALUES(?,?,datetime('now'))")->execute([$_SESSION['user_id'],$_POST['msg']]);header("Location:?chat");}
if(isset($_GET['out'])){session_destroy();header("Location:.");}
?>
<!DOCTYPE html><html dir="rtl" lang="ar"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>دردشة رومانسية</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Tahoma,'Segoe UI',sans-serif;background:linear-gradient(135deg,#0f0c29,#302b63,#24243e);color:#fff;min-height:100vh}
@keyframes r{0%{color:#f00}16%{color:#f80}33%{color:#ff0}50%{color:#0f0}66%{color:#08f}83%{color:#80f}100%{color:#f00}}
@keyframes g{0%,100%{text-shadow:0 0 5px currentColor}50%{text-shadow:0 0 20px currentColor,0 0 30px currentColor}}
.ra{animation:r 3s linear infinite;display:inline-block}
.gl{animation:g 2s ease-in-out infinite;display:inline-block}
.box{max-width:450px;margin:50px auto;background:rgba(255,255,255,.05);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,.1);border-radius:20px;padding:30px;text-align:center}
.box h1{color:#ff4d6d;margin-bottom:5px;font-size:28px}
.box p{color:#aaa;margin-bottom:20px}
input,select{width:100%;padding:12px 15px;margin:8px 0;background:rgba(255,255,255,.1);border:none;border-radius:10px;color:#fff;font-size:14px;font-family:inherit;box-sizing:border-box}
input:focus{outline:none;background:rgba(255,255,255,.2)}
input[type=submit],button{width:100%;padding:12px;background:linear-gradient(45deg,#ff4d6d,#ff9a9e);border:none;border-radius:10px;color:#fff;font-size:16px;cursor:pointer;margin:5px 0;transition:.3s;font-family:inherit}
.btn-sm{width:auto;padding:6px 12px;font-size:12px}
.btn-sec{background:rgba(255,255,255,.1)}
.err{background:rgba(255,23,68,.2);border:1px solid #ff1744;padding:10px;border-radius:10px;margin:10px 0}
.suc{background:rgba(0,200,83,.2);border:1px solid #00c853;padding:10px;border-radius:10px;margin:10px 0}
h2{color:#ff4d6d;margin-bottom:15px}
a{color:#ff4d6d;text-decoration:none;display:block;margin-top:10px;cursor:pointer}
.cht{display:grid;grid-template-rows:auto auto 1fr auto;height:100vh}
.hdr{background:rgba(0,0,0,.3);padding:15px 20px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid rgba(255,255,255,.1)}
.hdr h1{font-size:18px;color:#ff4d6d}
.ui{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.role-bdg{padding:2px 8px;border-radius:4px;font-size:11px;font-weight:bold;border:1px solid}
.role-bdg.super_owner{background:rgba(255,0,0,.2);color:red;border-color:red}
.role-bdg.owner{background:rgba(255,0,255,.2);color:magenta;border-color:magenta}
.role-bdg.admin{background:rgba(255,0,68,.2);color:#ff0044;border-color:#ff0044}
.role-bdg.mod{background:rgba(255,102,0,.2);color:#ff6600;border-color:#ff6600}
.role-bdg.vip{background:rgba(255,215,0,.2);color:gold;border-color:gold}
.role-bdg.diamond{background:rgba(0,191,255,.2);color:deepskyblue;border-color:deepskyblue}
.role-bdg.member{background:rgba(0,255,136,.2);color:#0f0;border-color:#0f0}
.onl{background:rgba(0,0,0,.2);padding:10px 20px;font-size:13px;color:#aaa;border-bottom:1px solid rgba(255,255,255,.05)}
.msgs{flex:1;overflow-y:auto;padding:20px;display:flex;flex-direction:column;gap:10px}
.msg{background:rgba(255,255,255,.05);padding:12px 15px;border-radius:10px;animation:fi .3s}
@keyframes fi{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
.mu{display:flex;align-items:center;gap:8px;margin-bottom:8px;font-weight:bold}
.mt{font-size:11px;color:#666;margin-top:5px}
.inp{background:rgba(0,0,0,.3);padding:15px 20px;border-top:1px solid rgba(255,255,255,.1)}
.inp form{display:flex;gap:10px}
.inp input{flex:1;margin:0}
.inp button{width:auto;margin:0;padding:12px 20px}
.adm{max-width:900px;margin:20px auto;padding:20px}
table{width:100%;border-collapse:collapse;margin-top:15px}
th,td{padding:10px;text-align:center;border-bottom:1px solid rgba(255,255,255,.1);font-size:14px}
th{color:#aaa}
.lk{margin-top:15px;display:flex;gap:10px;justify-content:center;flex-wrap:wrap}
.lk a{background:rgba(255,255,255,.1);padding:8px 15px;border-radius:8px;font-size:13px;display:inline-block}
@media(max-width:600px){.box{margin:20px;padding:20px}}
</style></head><body>

<?php if(!isset($_GET['chat'])&&!isset($_SESSION['user_id'])): ?>
<div class="box"><h1>❤️ دردشة رومانسية</h1><p>منصة المواعدة والدردشة</p>
<?php if(isset($e))echo"<div class='err'>$e</div>";if(isset($suc))echo"<div class='suc'>$suc</div>";?>
<form method="POST"><input type="text" name="username" placeholder="👤 اسم المستخدم" required><input type="password" name="password" placeholder="🔒 كلمة المرور" required><input type="submit" name="login" value="دخول"></form>
<div class="lk"><a href="#" onclick="document.getElementById('regBox').style.display='block';return false">تسجيل جديد</a><a href="#" onclick="document.getElementById('roleBox').style.display='block';return false">الرتب</a></div></div>
<div id="regBox" class="box" style="display:none;margin-top:20px"><h2>تسجيل جديد</h2><form method="POST"><input type="text" name="username" placeholder="👤 اسم المستخدم" required><input type="password" name="password" placeholder="🔒 كلمة المرور" required><input type="submit" name="reg" value="تسجيل"></form><a onclick="document.getElementById('regBox').style.display='none';return false">رجوع</a></div>
<div id="roleBox" class="box" style="display:none;margin-top:20px"><h2>الرتب المتاحة</h2>
<p style="display:flex;flex-wrap:wrap;gap:10px;justify-content:center"><?php
$rl=[['ضيف','#888'],['عضو','#0f0'],['مميز','gold'],['ماسي','deepskyblue'],['مشرف','#ff6600'],['إدمن','#ff0044'],['أونر','magenta'],['سوبر','red']];
foreach($rl as$r)echo"<span style='display:inline-block;padding:10px 15px;border-radius:10px;border:1px solid {$r[1]};color:{$r[1]};font-weight:bold'>{$r[0]}</span>";
?></p><a onclick="document.getElementById('roleBox').style.display='none';return false">رجوع</a></div>

<?php else:
$u=$_SESSION;
$msgs=$db->query("SELECT m.*,us.username,us.role,us.custom_color,us.animated_name FROM messages m JOIN users us ON m.user_id=us.id ORDER BY m.timestamp DESC LIMIT 50")->fetchAll(PDO::FETCH_ASSOC);
$msgs=array_reverse($msgs);
$on=$db->query("SELECT username,role,custom_color FROM users WHERE last_active>datetime('now','-5 minutes')")->fetchAll(PDO::FETCH_ASSOC);
$cc=['guest'=>'#888','member'=>'#0f0','vip'=>'gold','diamond'=>'deepskyblue','mod'=>'#ff6600','admin'=>'#ff0044','owner'=>'magenta','super_owner'=>'red'];
?>
<div class="cht">
<div class="hdr"><h1>💬 دردشة رومانسية</h1><div class="ui"><span class="<?=($u['animated_name']=='rainbow'?'ra':($u['animated_name']=='glow'?'gl':''))?>" style="color:<?=$u['custom_color']?:$cc[$u['role']]??'#fff'?>"><?=$u['username']?></span><span class="role-bdg <?=$u['role']?>"><?=$u['role']?></span><?php if(in_array($u['role'],['admin','owner','super_owner'])):?><a href="?admin=1" style="display:inline;padding:5px 10px;background:rgba(255,255,255,.1);border-radius:5px;font-size:13px">⚙️</a><?php endif;?><a href="?out=1" style="display:inline;padding:5px 10px;background:rgba(255,23,68,.2);border-radius:5px;font-size:13px">🚪</a></div></div>
<div class="onl">👥 المتصلون: <?php foreach($on as$o):?><span style="color:<?=$o['custom_color']?:$cc[$o['role']]??'#fff'?>;margin-left:5px"><?=$o['username']?></span><?php endforeach;?></div>
<div class="msgs"><?php foreach($msgs as$m):$cl=$m['custom_color']?:$cc[$m['role']]??'#fff';?>
<div class="msg"><div class="mu"><span class="<?=($m['animated_name']=='rainbow'?'ra':($m['animated_name']=='glow'?'gl':''))?>" style="color:<?=$cl?>"><?=$m['username']?></span><span class="role-bdg <?=$m['role']?>"><?=$m['role']?></span></div><div><?=htmlspecialchars($m['message'])?></div><div class="mt"><?=$m['timestamp']?></div></div>
<?php endforeach;?></div>
<div class="inp"><form method="POST"><input type="text" name="msg" placeholder="اكتب رسالتك..." required><button type="submit" name="send">إرسال</button></form></div></div>
<script>
let l=document.getElementById('msgBox')||document.querySelector('.msgs');
if(l)setInterval(function(){fetch('?fetch=1').then(r=>r.text()).then(d=>{if(d.trim().length>0)l.innerHTML=d}).catch(()=>{})},3000);
</script>
<?php if(isset($_GET['admin'])&&in_array($u['role'],['admin','owner','super_owner'])):
$all=$db->query("SELECT*FROM users ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
if(isset($_POST['upgrade'])){$tid=intval($_POST['uid']);$nr=$_POST['nr'];$v=['member','vip','diamond','mod','admin'];if(in_array($nr,$v))$db->prepare("UPDATE users SET role=? WHERE id=? AND role NOT IN('owner','super_owner')")->execute([$nr,$tid]);header("Location:?admin=1");}
?>
<div class="adm"><h2>⚙️ لوحة التحكم</h2><a href="?chat=1" style="display:inline">⬅ العودة</a>
<table><tr><th>ID</th><th>المستخدم</th><th>الرتبة</th><th>اللون</th><th>الإجراءات</th></tr>
<?php foreach($all as$x):?>
<tr><td>#<?=$x['id']?></td><td style="color:<?=$x['custom_color']?:$cc[$x['role']]??'#fff'?>"><?=$x['username']?></td><td><span class="role-bdg <?=$x['role']?>"><?=$x['role']?></span></td><td><span style="color:<?=$x['custom_color']?:'#fff'?>">&#9632;</span></td>
<td><?php if(!in_array($x['role'],['owner','super_owner'])):?><form method="POST" style="display:flex;gap:5px"><input type="hidden" name="uid" value="<?=$x['id']?>"><select name="nr" style="width:auto;padding:5px;margin:0"><?php foreach(['member'=>'عضو','vip'=>'مميز','diamond'=>'ماسي','mod'=>'مشرف','admin'=>'إدمن'] as$kv=>$nv):?><option value="<?=$kv?>" <?=$x['role']==$kv?'selected':''?>><?=$nv?></option><?php endforeach;?></select><button type="submit" name="upgrade" class="btn-sm" style="background:#00c853;width:auto">تغيير</button></form><?php endif;?></td></tr>
<?php endforeach;?></table></div>
<?php endif;endif;?>
</body></html>
