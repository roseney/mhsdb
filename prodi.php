<?php
require_once 'db.php';
cekLogin();
$jurusan = $pdo->query("SELECT j.*, COUNT(p.id_prodi) as jml_prodi FROM akademik_jurusan j LEFT JOIN akademik_prodi p ON j.id_jurusan=p.id_jurusan GROUP BY j.id_jurusan ORDER BY j.nama_jurusan")->fetchAll();
$prodi = $pdo->query("SELECT p.*, j.nama_jurusan, COUNT(m.nim) as jml_mhs FROM akademik_prodi p JOIN akademik_jurusan j ON p.id_jurusan=j.id_jurusan LEFT JOIN akademik_mahasiswa m ON p.id_prodi=m.id_prodi GROUP BY p.id_prodi ORDER BY j.nama_jurusan, p.nama_prodi")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prodi & Jurusan — SIMAKA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{--biru:#1e3a5f;--biru2:#2d6a9f;--bg:#f0f4f8;--card-bg:#fff;--teks:#1a2b3c;--teks2:#5a7184;--border:#dde5ef;--shadow:0 4px 20px rgba(30,58,95,.10);}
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
        .navbar-nav .nav-link:hover,.navbar-nav .nav-link.active{color:white!important;background:rgba(255,255,255,.15);}
        .btn-logout-nav{background:rgba(240,165,0,.9);color:white;border:none;border-radius:8px;padding:7px 14px;font-size:13px;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:5px;}
        .btn-logout-nav:hover{background:#f0a500;color:white;}
        .dark-toggle{background:rgba(255,255,255,.15);border:none;color:white;width:36px;height:36px;border-radius:10px;cursor:pointer;font-size:16px;display:flex;align-items:center;justify-content:center;}
        main{flex:1;padding:28px 0;}
        .container-main{max-width:1100px;margin:0 auto;padding:0 20px;}
        .page-title{font-size:24px;font-weight:800;color:var(--biru);margin-bottom:4px;}
        [data-theme="dark"] .page-title{color:#7fb3e0;}
        .grid2{display:grid;grid-template-columns:1fr 2fr;gap:20px;}
        .panel{background:var(--card-bg);border-radius:16px;overflow:hidden;box-shadow:var(--shadow);border:1px solid var(--border);transition:background .3s;}
        .panel-header{padding:16px 20px;border-bottom:1px solid var(--border);background:var(--card-bg);}
        .panel-header h5{font-weight:800;color:var(--biru);margin:0;font-size:15px;}
        [data-theme="dark"] .panel-header h5{color:#7fb3e0;}
        table{width:100%;border-collapse:collapse;}
        thead th{background:var(--bg);padding:10px 14px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--teks2);border-bottom:1.5px solid var(--border);}
        tbody tr{border-bottom:1px solid var(--border);transition:background .15s;}
        tbody tr:last-child{border-bottom:none;}
        tbody tr:hover{background:var(--bg);}
        tbody td{padding:12px 14px;font-size:13px;color:var(--teks);vertical-align:middle;}
        .badge-count{background:var(--biru2);color:white;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;}
        .badge-prodi{background:#e8f1fb;color:#1a5fa3;font-size:11px;font-weight:600;padding:3px 10px;border-radius:20px;}
        footer{background:var(--biru);color:rgba(255,255,255,.7);text-align:center;padding:16px;font-size:13px;}
        [data-theme="dark"] footer{background:#0a1520;}
        footer strong{color:white;}
        @media(max-width:768px){.grid2{grid-template-columns:1fr;}}
    </style>
</head>
<body>
<nav class="navbar navbar-expand-md">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php"><div class="brand-icon"><i class="bi bi-mortarboard-fill"></i></div><span class="d-none d-sm-inline">SIMAKA</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav4"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav4">
            <ul class="navbar-nav me-auto ms-3">
                <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-house-fill me-1"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="form.php"><i class="bi bi-person-plus-fill me-1"></i>Tambah Mahasiswa</a></li>
                <li class="nav-item"><a class="nav-link active" href="prodi.php"><i class="bi bi-diagram-3-fill me-1"></i>Prodi & Jurusan</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
                <button class="dark-toggle" onclick="toggleDark()" id="darkBtn">🌙</button>
                <a href="logout.php" class="btn-logout-nav"><i class="bi bi-box-arrow-right"></i><span class="d-none d-sm-inline">Keluar</span></a>
            </div>
        </div>
    </div>
</nav>
<main>
<div class="container-main">
    <div class="mb-4">
        <h1 class="page-title"><i class="bi bi-diagram-3-fill me-2"></i>Prodi & Jurusan</h1>
        <p style="color:var(--teks2);font-size:14px;">Daftar program studi dan jurusan yang tersedia</p>
    </div>
    <div class="grid2">
        <!-- Jurusan -->
        <div class="panel">
            <div class="panel-header"><h5><i class="bi bi-building me-2"></i>Daftar Jurusan</h5></div>
            <table>
                <thead><tr><th>#</th><th>Nama Jurusan</th><th>Prodi</th></tr></thead>
                <tbody>
                <?php foreach($jurusan as $i=>$j):?>
                <tr>
                    <td style="color:var(--teks2)"><?=$i+1?></td>
                    <td><strong><?=htmlspecialchars($j['nama_jurusan'])?></strong></td>
                    <td><span class="badge-count"><?=$j['jml_prodi']?></span></td>
                </tr>
                <?php endforeach;?>
                </tbody>
            </table>
        </div>
        <!-- Prodi -->
        <div class="panel">
            <div class="panel-header"><h5><i class="bi bi-mortarboard me-2"></i>Daftar Program Studi</h5></div>
            <table>
                <thead><tr><th>#</th><th>Program Studi</th><th>Jurusan</th><th>Mahasiswa</th></tr></thead>
                <tbody>
                <?php foreach($prodi as $i=>$p):?>
                <tr>
                    <td style="color:var(--teks2)"><?=$i+1?></td>
                    <td><span class="badge-prodi"><?=htmlspecialchars($p['nama_prodi'])?></span></td>
                    <td style="color:var(--teks2);font-size:12px;"><?=htmlspecialchars($p['nama_jurusan'])?></td>
                    <td><span class="badge-count"><?=$p['jml_mhs']?></span></td>
                </tr>
                <?php endforeach;?>
                </tbody>
            </table>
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
