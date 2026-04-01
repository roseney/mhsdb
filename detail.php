<?php
require_once 'db.php';
cekLogin();
$nim = $_GET['nim'] ?? '';
if (!$nim) { header('Location: index.php'); exit; }
$stmt = $pdo->prepare("SELECT m.*, p.nama_prodi, j.nama_jurusan FROM akademik_mahasiswa m JOIN akademik_prodi p ON m.id_prodi=p.id_prodi JOIN akademik_jurusan j ON p.id_jurusan=j.id_jurusan WHERE m.nim=?");
$stmt->execute([$nim]);
$m = $stmt->fetch();
if (!$m) { header('Location: index.php?msg=error'); exit; }
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mahasiswa — SIMAKA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{--biru:#1e3a5f;--biru2:#2d6a9f;--bg:#f0f4f8;--card-bg:#fff;--teks:#1a2b3c;--teks2:#5a7184;--border:#dde5ef;}
        [data-theme="dark"]{--bg:#0f1923;--card-bg:#1a2535;--teks:#e2eaf4;--teks2:#8ba4be;--border:#2a3a4e;}
        *{font-family:'Plus Jakarta Sans',sans-serif;box-sizing:border-box;margin:0;padding:0;}
        body{background:var(--bg);color:var(--teks);min-height:100vh;display:flex;flex-direction:column;transition:background .3s,color .3s;}
        .navbar{background:linear-gradient(135deg,var(--biru),var(--biru2));padding:0 24px;min-height:65px;box-shadow:0 2px 20px rgba(0,0,0,.2);}
        [data-theme="dark"] .navbar{background:linear-gradient(135deg,#0d1b2a,#1a3a5f);}
        .navbar-brand{color:white!important;font-weight:800;font-size:18px;display:flex;align-items:center;gap:10px;}
        .brand-icon{width:38px;height:38px;background:rgba(255,255,255,.2);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;}
        .navbar-toggler{border:1.5px solid rgba(255,255,255,.4);border-radius:8px;padding:5px 9px;}
        .navbar-toggler-icon{background-image:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255,255,255,0.9%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");}
        .navbar-nav .nav-link{color:rgba(255,255,255,.8)!important;font-weight:600;font-size:14px;border-radius:8px;padding:8px 14px!important;}
        .navbar-nav .nav-link:hover{color:white!important;background:rgba(255,255,255,.15);}
        .btn-logout-nav{background:rgba(240,165,0,.9);color:white;border:none;border-radius:8px;padding:7px 14px;font-size:13px;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:5px;}
        .btn-logout-nav:hover{background:#f0a500;color:white;}
        .dark-toggle{background:rgba(255,255,255,.15);border:none;color:white;width:36px;height:36px;border-radius:10px;cursor:pointer;font-size:16px;display:flex;align-items:center;justify-content:center;}
        main{flex:1;padding:32px 0;}
        .container-main{max-width:700px;margin:0 auto;padding:0 20px 40px;}
        .btn-back{color:var(--biru2);text-decoration:none;font-size:14px;font-weight:600;display:inline-flex;align-items:center;gap:5px;margin-bottom:16px;}
        .avatar{width:80px;height:80px;border-radius:20px;background:linear-gradient(135deg,var(--biru),var(--biru2));display:flex;align-items:center;justify-content:center;font-size:32px;color:white;margin-bottom:14px;}
        .detail-card{background:var(--card-bg);border-radius:18px;padding:28px;border:1px solid var(--border);box-shadow:0 4px 20px rgba(30,58,95,.10);transition:background .3s;}
        .name-area{display:flex;align-items:center;gap:16px;margin-bottom:24px;padding-bottom:20px;border-bottom:1px solid var(--border);}
        .name-area h2{font-size:22px;font-weight:800;color:var(--teks);margin-bottom:4px;}
        .nim-big{font-size:13px;font-weight:700;color:var(--biru2);background:#e8f1fb;padding:4px 12px;border-radius:20px;display:inline-block;}
        .info-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
        .info-item label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--teks2);display:block;margin-bottom:5px;}
        .info-item span{font-size:14px;font-weight:600;color:var(--teks);}
        .info-item.full{grid-column:1/-1;}
        .section-divider{font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.8px;color:var(--biru2);margin:20px 0 14px;padding-bottom:8px;border-bottom:2px solid var(--border);}
        .aksi-bar{display:flex;gap:10px;margin-top:24px;flex-wrap:wrap;}
        .btn-aksi{display:inline-flex;align-items:center;gap:6px;border:none;border-radius:10px;padding:10px 20px;font-size:14px;font-weight:700;text-decoration:none;cursor:pointer;transition:all .2s;}
        .btn-edit2{background:#e8f1fb;color:#1a5fa3;}
        .btn-edit2:hover{background:#d0e4f7;color:#1a5fa3;}
        .btn-hapus2{background:#fdf0ef;color:#c0392b;}
        .btn-hapus2:hover{background:#fad7d4;}
        .btn-back2{background:var(--bg);color:var(--teks2);border:1px solid var(--border);}
        .btn-back2:hover{background:var(--border);}
        footer{background:var(--biru);color:rgba(255,255,255,.7);text-align:center;padding:16px;font-size:13px;}
        [data-theme="dark"] footer{background:#0a1520;}
        footer strong{color:white;}
        @media(max-width:576px){.info-grid{grid-template-columns:1fr;}.name-area{flex-direction:column;text-align:center;}}
    </style>
</head>
<body>
<nav class="navbar navbar-expand-md">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php"><div class="brand-icon"><i class="bi bi-mortarboard-fill"></i></div><span class="d-none d-sm-inline">SIMAKA</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav3"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav3">
            <ul class="navbar-nav me-auto ms-3">
                <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-house-fill me-1"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="form.php"><i class="bi bi-person-plus-fill me-1"></i>Tambah</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
                <button class="dark-toggle" onclick="toggleDark()" id="darkBtn">🌙</button>
                <a href="logout.php" class="btn-logout-nav"><i class="bi bi-box-arrow-right"></i></a>
            </div>
        </div>
    </div>
</nav>
<main>
<div class="container-main">
    <a href="index.php" class="btn-back"><i class="bi bi-arrow-left"></i>Kembali ke Dashboard</a>
    <div class="detail-card">
        <div class="name-area">
            <div class="avatar"><i class="bi bi-person-fill"></i></div>
            <div>
                <h2><?=htmlspecialchars($m['nama'])?></h2>
                <span class="nim-big"><?=htmlspecialchars($m['nim'])?></span>
            </div>
        </div>

        <div class="section-divider"><i class="bi bi-mortarboard me-1"></i>Data Akademik</div>
        <div class="info-grid">
            <div class="info-item"><label>Program Studi</label><span><?=htmlspecialchars($m['nama_prodi'])?></span></div>
            <div class="info-item"><label>Jurusan</label><span><?=htmlspecialchars($m['nama_jurusan'])?></span></div>
        </div>

        <div class="section-divider mt-4"><i class="bi bi-person me-1"></i>Data Pribadi</div>
        <div class="info-grid">
            <div class="info-item"><label>Jenis Kelamin</label><span><?=$m['kelamin']==='L'?'👨 Laki-laki':'👩 Perempuan'?></span></div>
            <div class="info-item"><label>Agama</label><span><?=$agamaMap[$m['agama']]??'-'?></span></div>
            <div class="info-item"><label>Tanggal Lahir</label><span><?=$m['tgl_lahir']?date('d F Y',strtotime($m['tgl_lahir'])):'-'?></span></div>
            <div class="info-item"><label>No. HP</label><span><?=htmlspecialchars($m['no_hp']??'-')?></span></div>
            <div class="info-item full"><label>Email</label><span><?=htmlspecialchars($m['email']??'-')?></span></div>
            <div class="info-item full"><label>Alamat</label><span><?=htmlspecialchars($m['alamat']??'-')?></span></div>
        </div>

        <div class="aksi-bar">
            <a href="index.php" class="btn-aksi btn-back2"><i class="bi bi-arrow-left"></i>Kembali</a>
            <a href="form.php?nim=<?=$m['nim']?>" class="btn-aksi btn-edit2"><i class="bi bi-pencil-fill"></i>Edit</a>
            <a href="hapus.php?nim=<?=$m['nim']?>" class="btn-aksi btn-hapus2" onclick="return confirm('Hapus <?=htmlspecialchars(addslashes($m['nama']))?>')"><i class="bi bi-trash-fill"></i>Hapus</a>
        </div>
    </div>
</div>
</main>
<footer><strong>SIMAKA</strong> &copy; <?=date('Y')?></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const html=document.documentElement,darkBtn=document.getElementById('darkBtn');
function toggleDark(){const d=html.getAttribute('data-theme')==='dark';html.setAttribute('data-theme',d?'light':'dark');darkBtn.textContent=d?'🌙':'☀️';localStorage.setItem('theme',d?'light':'dark');}
(function(){const s=localStorage.getItem('theme')||'light';html.setAttribute('data-theme',s);darkBtn.textContent=s==='dark'?'☀️':'🌙';})();
</script>
</body>
</html>
