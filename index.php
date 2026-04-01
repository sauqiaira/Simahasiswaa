<?php
require_once __DIR__ . '/includes/auth.php';
if (isLoggedIn()) { header('Location: app.php'); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>SiMahasiswa — Login</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'Plus Jakarta Sans',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;
background:linear-gradient(135deg,#1a56db 0%,#1e3a8a 60%,#0f172a 100%);padding:1rem;}
.card{background:#fff;border-radius:16px;padding:2.5rem 2rem;width:100%;max-width:380px;box-shadow:0 24px 60px rgba(0,0,0,.3);}
.logo{text-align:center;margin-bottom:1.75rem;}
.logo .icon{font-size:2.5rem;display:block;margin-bottom:.5rem;}
.logo h1{font-size:1.4rem;font-weight:800;color:#1a56db;}
.logo p{font-size:.82rem;color:#64748b;margin-top:.2rem;}
label{display:block;font-size:.78rem;font-weight:700;color:#64748b;margin-bottom:.35rem;text-transform:uppercase;letter-spacing:.5px;}
input{width:100%;padding:.6rem .85rem;border:1.5px solid #e2e8f0;border-radius:8px;font-size:.9rem;font-family:inherit;transition:border-color .2s;margin-bottom:1rem;}
input:focus{outline:none;border-color:#1a56db;}
.btn{width:100%;background:#1a56db;color:#fff;border:none;padding:.7rem;border-radius:8px;font-size:.95rem;font-weight:700;cursor:pointer;transition:background .2s;margin-top:.25rem;}
.btn:hover{background:#1239a0;}
.btn:disabled{opacity:.6;cursor:not-allowed;}
.error{background:#fee2e2;color:#dc2626;font-size:.82rem;padding:.5rem .8rem;border-radius:7px;margin-bottom:.75rem;display:none;}
.hint{margin-top:1.2rem;text-align:center;font-size:.78rem;color:#64748b;background:#f8fafc;border-radius:8px;padding:.7rem;}
.spinner{display:inline-block;width:14px;height:14px;border:2px solid rgba(255,255,255,.4);border-top-color:#fff;border-radius:50%;animation:spin .7s linear infinite;margin-right:6px;vertical-align:middle;}
@keyframes spin{to{transform:rotate(360deg)}}
</style>
</head>
<body>
<div class="card">
  <div class="logo">
    <span class="icon">🎓</span>
    <h1>SiMahasiswa</h1>
    <p>Sistem Informasi Akademik</p>
  </div>
  <div class="error" id="err"></div>
  <div>
    <label>Username</label>
    <input type="text" id="username" placeholder="Masukkan username..." autocomplete="username"/>
    <label>Password</label>
    <input type="password" id="password" placeholder="Masukkan password..." autocomplete="current-password"
           onkeydown="if(event.key==='Enter')doLogin()"/>
    <button class="btn" id="btnLogin" onclick="doLogin()">Masuk &rarr;</button>
  </div>
  <div class="hint">
    &nbsp;👤 <strong>admin</strong> / 🔑 <strong>password</strong><br/>
    &nbsp;👤 <strong>operator</strong> / 🔑 <strong>password</strong>
  </div>
</div>
<script>
async function doLogin() {
  const btn = document.getElementById('btnLogin');
  const err = document.getElementById('err');
  const username = document.getElementById('username').value.trim();
  const password = document.getElementById('password').value;
  if (!username || !password) { showErr('Username dan password wajib diisi'); return; }
  btn.disabled = true;
  btn.innerHTML = '<span class="spinner"></span>Memproses...';
  err.style.display = 'none';
  const fd = new FormData();
  fd.append('action','login'); fd.append('username',username); fd.append('password',password);
  try {
    const res = await fetch('api.php',{method:'POST',body:fd});
    const data = await res.json();
    if (data.success) { window.location.href='app.php'; }
    else showErr(data.message);
  } catch(e) { showErr('Terjadi kesalahan koneksi'); }
  btn.disabled=false; btn.innerHTML='Masuk &rarr;';
}
function showErr(msg){const e=document.getElementById('err');e.textContent=msg;e.style.display='block';}
</script>
</body>
</html>
