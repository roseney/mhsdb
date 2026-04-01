<?php
require_once 'db.php';
cekLogin();

$search = trim($_GET['search'] ?? '');
$filter_prodi = $_GET['id_prodi'] ?? '';
$filter_kelamin = $_GET['kelamin'] ?? '';

$where = []; $params = [];
if ($search) {
    $where[] = "(m.nim LIKE ? OR m.nama LIKE ? OR m.email LIKE ?)";
    $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%";
}
if ($filter_prodi) { $where[] = "m.id_prodi = ?"; $params[] = $filter_prodi; }
if ($filter_kelamin) { $where[] = "m.kelamin = ?"; $params[] = $filter_kelamin; }

$sql = "SELECT m.*, p.nama_prodi, j.nama_jurusan FROM akademik_mahasiswa m
        JOIN akademik_prodi p ON m.id_prodi = p.id_prodi
        JOIN akademik_jurusan j ON p.id_jurusan = j.id_jurusan";
if ($where) $sql .= " WHERE " . implode(" AND ", $where);
$sql .= " ORDER BY m.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$mahasiswa = $stmt->fetchAll();

$stat   = $pdo->query("SELECT COUNT(*) as total, SUM(kelamin='L') as laki, SUM(kelamin='P') as perempuan FROM akademik_mahasiswa")->fetch();
$prodiList = $pdo->query("SELECT id_prodi, nama_prodi FROM akademik_prodi ORDER BY nama_prodi")->fetchAll();
$chartProdi = $pdo->query("SELECT p.nama_prodi, COUNT(m.nim) as total FROM akademik_prodi p LEFT JOIN akademik_mahasiswa m ON p.id_prodi=m.id_prodi GROUP BY p.id_prodi ORDER BY total DESC LIMIT 6")->fetchAll();
$chartJurusan = $pdo->query("SELECT j.nama_jurusan, COUNT(m.nim) as total FROM akademik_jurusan j LEFT JOIN akademik_prodi p ON j.id_jurusan=p.id_jurusan LEFT JOIN akademik_mahasiswa m ON p.id_prodi=m.id_prodi GROUP BY j.id_jurusan")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMAKPOLNES — Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{--biru:#1e3a5f;--biru2:#2d6a9f;--biru-muda:#e8f1fb;--aksen:#f0a500;--bg:#f0f4f8;--card-bg:#fff;--teks:#1a2b3c;--teks2:#5a7184;--border:#dde5ef;--shadow:0 4px 20px rgba(30,58,95,.10);}
        [data-theme="dark"]{--bg:#0f1923;--card-bg:#1a2535;--teks:#e2eaf4;--teks2:#8ba4be;--border:#2a3a4e;--biru-muda:#1e3a5f33;--shadow:0 4px 20px rgba(0,0,0,.35);}
        *{font-family:'Plus Jakarta Sans',sans-serif;box-sizing:border-box;margin:0;padding:0;}
        body{background:var(--bg);color:var(--teks);min-height:100vh;display:flex;flex-direction:column;transition:background .3s,color .3s;}

        /* NAVBAR */
        .navbar{background:linear-gradient(135deg,var(--biru),var(--biru2));padding:0 24px;min-height:65px;box-shadow:0 2px 20px rgba(0,0,0,.2);position:sticky;top:0;z-index:1000;}
        [data-theme="dark"] .navbar{background:linear-gradient(135deg,#0d1b2a,#1a3a5f);}
        .navbar-brand{color:white!important;font-weight:800;font-size:18px;display:flex;align-items:center;gap:10px;}
        .brand-icon{width:38px;height:38px;background:rgba(255,255,255,.2);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;}
        .navbar-nav .nav-link{color:rgba(255,255,255,.8)!important;font-weight:600;font-size:14px;border-radius:8px;padding:8px 14px!important;transition:all .2s;}
        .navbar-nav .nav-link:hover,.navbar-nav .nav-link.active{color:white!important;background:rgba(255,255,255,.15);}
        .navbar-toggler{border:1.5px solid rgba(255,255,255,.4);border-radius:8px;padding:5px 9px;}
        .navbar-toggler-icon{background-image:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255,255,255,0.9%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");}
        .user-badge{background:rgba(255,255,255,.15);color:white;border-radius:20px;padding:6px 14px;font-size:13px;font-weight:600;display:flex;align-items:center;gap:6px;}
        .btn-logout-nav{background:rgba(240,165,0,.9);color:white;border:none;border-radius:8px;padding:7px 14px;font-size:13px;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:5px;transition:background .2s;}
        .btn-logout-nav:hover{background:#f0a500;color:white;}
        .dark-toggle{background:rgba(255,255,255,.15);border:none;color:white;width:36px;height:36px;border-radius:10px;cursor:pointer;font-size:16px;display:flex;align-items:center;justify-content:center;transition:background .2s;}
        .dark-toggle:hover{background:rgba(255,255,255,.25);}

        main{flex:1;padding:28px 0;}
        .container-main{max-width:1200px;margin:0 auto;padding:0 20px;}

        @keyframes fadeUp{from{opacity:0;transform:translateY(18px)}to{opacity:1;transform:translateY(0)}}
        .fu{animation:fadeUp .5s ease forwards;opacity:0;}
        .d1{animation-delay:.05s}.d2{animation-delay:.1s}.d3{animation-delay:.15s}
        .d4{animation-delay:.2s}.d5{animation-delay:.25s}.d6{animation-delay:.3s}

        .page-header{margin-bottom:24px;}
        .page-header h1{font-size:24px;font-weight:800;color:var(--biru);}
        [data-theme="dark"] .page-header h1{color:#7fb3e0;}
        .page-header p{color:var(--teks2);font-size:14px;margin-top:2px;}

        /* STAT */
        .stat-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:20px;}
        .stat-card{background:var(--card-bg);border-radius:16px;padding:20px 22px;box-shadow:var(--shadow);border:1px solid var(--border);display:flex;align-items:center;gap:14px;transition:transform .2s,box-shadow .2s,background .3s;}
        .stat-card:hover{transform:translateY(-3px);box-shadow:0 8px 28px rgba(30,58,95,.15);}
        .stat-icon{width:52px;height:52px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0;}
        .si-blue{background:var(--biru-muda);color:var(--biru2);}
        .si-green{background:#e8f8f0;color:#1a7a4a;}
        .si-pink{background:#fdf0f8;color:#a0299a;}
        [data-theme="dark"] .si-green{background:#1a3a2a;color:#4ecb82;}
        [data-theme="dark"] .si-pink{background:#3a1a2e;color:#e080d0;}
        .stat-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:var(--teks2);margin-bottom:5px;}
        .stat-value{font-size:26px;font-weight:800;color:var(--teks);line-height:1;}

        /* CHART */
        .chart-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;}
        .chart-card{background:var(--card-bg);border-radius:16px;padding:20px 22px;box-shadow:var(--shadow);border:1px solid var(--border);transition:background .3s;}
        .chart-card h6{font-weight:700;color:var(--teks);font-size:14px;margin-bottom:16px;}

        /* PANEL */
        .panel{background:var(--card-bg);border-radius:16px;overflow:hidden;box-shadow:var(--shadow);border:1px solid var(--border);transition:background .3s;}
        .panel-header{padding:18px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;}
        .panel-header h5{font-weight:800;color:var(--biru);margin:0;font-size:16px;}
        [data-theme="dark"] .panel-header h5{color:#7fb3e0;}
        .toolbar{display:flex;gap:8px;flex-wrap:wrap;align-items:center;}
        .toolbar .form-control,.toolbar .form-select{border-radius:10px;border:1.5px solid var(--border);font-size:13px;padding:8px 12px;background:var(--bg);color:var(--teks);}
        .toolbar .form-control:focus,.toolbar .form-select:focus{border-color:var(--biru2);box-shadow:0 0 0 3px rgba(45,106,159,.12);}
        .btn-aksi{display:inline-flex;align-items:center;gap:5px;border:none;border-radius:10px;padding:8px 16px;font-size:13px;font-weight:700;text-decoration:none;cursor:pointer;transition:all .2s;}
        .btn-primary2{background:linear-gradient(135deg,var(--biru),var(--biru2));color:white;}
        .btn-primary2:hover{opacity:.9;color:white;transform:translateY(-1px);}
        .btn-secondary2{background:var(--bg);color:var(--teks2);border:1px solid var(--border)!important;}
        .btn-secondary2:hover{background:var(--border);}

        /* TABLE */
        .table-wrap{overflow-x:auto;}
        table{width:100%;border-collapse:collapse;}
        thead th{background:var(--bg);padding:11px 14px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--teks2);border-bottom:1.5px solid var(--border);white-space:nowrap;}
        tbody tr{border-bottom:1px solid var(--border);transition:background .15s;}
        tbody tr:last-child{border-bottom:none;}
        tbody tr:hover{background:var(--biru-muda);}
        tbody td{padding:12px 14px;font-size:13px;vertical-align:middle;color:var(--teks);}
        .nim-badge{font-size:11px;font-weight:700;color:var(--biru2);background:var(--biru-muda);padding:3px 10px;border-radius:20px;white-space:nowrap;}
        .badge-prodi{font-size:11px;font-weight:600;background:var(--bg);color:var(--teks2);padding:3px 10px;border-radius:20px;}
        .badge-l{background:#e8f1fb;color:#1a5fa3;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;}
        .badge-p{background:#fdf0f8;color:#a0299a;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;}
        .aksi-group{display:flex;gap:5px;}
        .btn-edit{background:#e8f1fb;color:#1a5fa3;border:none;border-radius:8px;padding:5px 11px;font-size:12px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:3px;transition:all .2s;}
        .btn-edit:hover{background:#d0e4f7;color:#1a5fa3;transform:translateY(-1px);}
        .btn-detail{background:#e8f8f0;color:#1a7a4a;border:none;border-radius:8px;padding:5px 11px;font-size:12px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:3px;transition:all .2s;}
        .btn-detail:hover{background:#c8f0da;color:#1a7a4a;transform:translateY(-1px);}
        .btn-hapus{background:#fdf0ef;color:#c0392b;border:none;border-radius:8px;padding:5px 11px;font-size:12px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:3px;cursor:pointer;transition:all .2s;}
        .btn-hapus:hover{background:#fad7d4;transform:translateY(-1px);}
        .empty-state{text-align:center;padding:60px 20px;color:var(--teks2);}
        .empty-state i{font-size:52px;margin-bottom:12px;display:block;opacity:.3;}
        .alert{border-radius:12px;font-size:14px;font-weight:500;border:none;}
        .alert-success{background:#e8f8f0;color:#1a7a4a;}
        .alert-danger{background:#fdf0ef;color:#c0392b;}

        footer{background:var(--biru);color:rgba(255,255,255,.7);text-align:center;padding:18px;font-size:13px;}
        [data-theme="dark"] footer{background:#0a1520;}
        footer strong{color:white;}

        @media(max-width:768px){
            .stat-grid{grid-template-columns:1fr;}
            .chart-grid{grid-template-columns:1fr;}
            .panel-header{flex-direction:column;align-items:flex-start;}
            .toolbar{width:100%;}
            .btn-primary2{width:100%;justify-content:center;}
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-md">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <div class="brand-icon"><i class="bi bi-mortarboard-fill"></i></div>
            <span class="d-none d-sm-inline">SIMAKPOLNES</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto ms-3">
                <li class="nav-item"><a class="nav-link active" href="index.php"><i class="bi bi-house-fill me-1"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="form.php"><i class="bi bi-person-plus-fill me-1"></i>Tambah Mahasiswa</a></li>
                <li class="nav-item"><a class="nav-link" href="prodi.php"><i class="bi bi-diagram-3-fill me-1"></i>Prodi & Jurusan</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
                <button class="dark-toggle" onclick="toggleDark()" id="darkBtn">🌙</button>
                <div class="user-badge d-none d-md-flex">
                    <i class="bi bi-person-circle"></i><?=htmlspecialchars($_SESSION['nama_lengkap'])?>
                </div>
                <a href="logout.php" class="btn-logout-nav">
                    <i class="bi bi-box-arrow-right"></i><span class="d-none d-sm-inline">Keluar</span>
                </a>
            </div>
        </div>
    </div>
</nav>

<main>
<div class="container-main">

    <?php
    $msgs=['tambah_ok'=>['success','bi-check-circle-fill','Data mahasiswa berhasil ditambahkan!'],'edit_ok'=>['success','bi-check-circle-fill','Data mahasiswa berhasil diperbarui!'],'hapus_ok'=>['success','bi-trash-fill','Data mahasiswa berhasil dihapus!'],'error'=>['danger','bi-exclamation-circle','Terjadi kesalahan.']];
    if(isset($_GET['msg'])&&isset($msgs[$_GET['msg']])):[$type,$icon,$text]=$msgs[$_GET['msg']];?>
    <div class="alert alert-<?=$type?> d-flex align-items-center gap-2 mb-3 fu d1">
        <i class="bi <?=$icon?>"></i><?=$text?>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    <?php endif;?>

    <div class="page-header fu d1">
        <h1><i class="bi bi-people-fill me-2"></i>Dashboard Mahasiswa</h1>
        <p>Sistem Informasi Manajemen Data Akademik — <?=date('d F Y')?></p>
    </div>

    <!-- Statistik -->
    <div class="stat-grid">
        <div class="stat-card fu d1">
            <div class="stat-icon si-blue"><i class="bi bi-people-fill"></i></div>
            <div><div class="stat-label">Total Mahasiswa</div><div class="stat-value"><?=$stat['total']?></div></div>
        </div>
        <div class="stat-card fu d2">
            <div class="stat-icon si-green"><i class="bi bi-gender-male"></i></div>
            <div><div class="stat-label">Laki-laki</div><div class="stat-value"><?=$stat['laki']?></div></div>
        </div>
        <div class="stat-card fu d3">
            <div class="stat-icon si-pink"><i class="bi bi-gender-female"></i></div>
            <div><div class="stat-label">Perempuan</div><div class="stat-value"><?=$stat['perempuan']?></div></div>
        </div>
    </div>

    <!-- Chart -->
    <div class="chart-grid">
        <div class="chart-card fu d4">
            <h6><i class="bi bi-bar-chart-fill me-2" style="color:var(--biru2)"></i>Mahasiswa per Program Studi</h6>
            <canvas id="chartProdi" height="200"></canvas>
        </div>
        <div class="chart-card fu d5">
            <h6><i class="bi bi-pie-chart-fill me-2" style="color:var(--aksen)"></i>Distribusi per Jurusan</h6>
            <canvas id="chartJurusan" height="200"></canvas>
        </div>
    </div>

    <!-- Tabel -->
    <div class="panel fu d6">
        <div class="panel-header">
            <h5><i class="bi bi-table me-2"></i>Daftar Mahasiswa</h5>
            <div class="toolbar">
                <form method="GET" class="d-flex gap-2 flex-wrap">
                    <input type="text" name="search" class="form-control" placeholder="🔍 NIM / Nama / Email..." value="<?=htmlspecialchars($search)?>" style="min-width:180px;">
                    <select name="id_prodi" class="form-select" style="min-width:150px;" onchange="this.form.submit()">
                        <option value="">Semua Prodi</option>
                        <?php foreach($prodiList as $p):?>
                        <option value="<?=$p['id_prodi']?>" <?=$filter_prodi==$p['id_prodi']?'selected':''?>><?=$p['nama_prodi']?></option>
                        <?php endforeach;?>
                    </select>
                    <select name="kelamin" class="form-select" style="min-width:130px;" onchange="this.form.submit()">
                        <option value="">Semua</option>
                        <option value="L" <?=$filter_kelamin==='L'?'selected':''?>>Laki-laki</option>
                        <option value="P" <?=$filter_kelamin==='P'?'selected':''?>>Perempuan</option>
                    </select>
                    <button type="submit" class="btn-aksi btn-secondary2"><i class="bi bi-search"></i></button>
                    <?php if($search||$filter_prodi||$filter_kelamin):?>
                    <a href="index.php" class="btn-aksi btn-secondary2"><i class="bi bi-x-lg"></i></a>
                    <?php endif;?>
                </form>
                <a href="form.php" class="btn-aksi btn-primary2"><i class="bi bi-plus-lg"></i>Tambah</a>
            </div>
        </div>
        <div class="table-wrap">
            <?php if(empty($mahasiswa)):?>
            <div class="empty-state"><i class="bi bi-inbox"></i><p>Belum ada data mahasiswa.</p></div>
            <?php else:?>
            <table>
                <thead>
                    <tr>
                        <th>#</th><th>NIM</th><th>Nama</th><th>Program Studi</th><th>Jurusan</th>
                        <th>Kelamin</th><th>Agama</th><th>No. HP</th><th>Email</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($mahasiswa as $i=>$m):?>
                <tr>
                    <td style="color:var(--teks2)"><?=$i+1?></td>
                    <td><span class="nim-badge"><?=htmlspecialchars($m['nim'])?></span></td>
                    <td><strong><?=htmlspecialchars($m['nama'])?></strong></td>
                    <td><span class="badge-prodi"><?=htmlspecialchars($m['nama_prodi'])?></span></td>
                    <td style="color:var(--teks2);font-size:12px;"><?=htmlspecialchars($m['nama_jurusan'])?></td>
                    <td><?=$m['kelamin']==='L'?'<span class="badge-l"><i class="bi bi-gender-male"></i> L</span>':'<span class="badge-p"><i class="bi bi-gender-female"></i> P</span>'?></td>
                    <td style="font-size:12px;"><?=$agamaMap[$m['agama']]??'-'?></td>
                    <td style="font-size:12px;"><?=htmlspecialchars($m['no_hp']??'-')?></td>
                    <td style="font-size:12px;"><?=htmlspecialchars($m['email']??'-')?></td>
                    <td>
                        <div class="aksi-group">
                            <a href="detail.php?nim=<?=$m['nim']?>" class="btn-detail"><i class="bi bi-eye-fill"></i></a>
                            <a href="form.php?nim=<?=$m['nim']?>" class="btn-edit"><i class="bi bi-pencil-fill"></i></a>
                            <a href="hapus.php?nim=<?=$m['nim']?>" class="btn-hapus" onclick="return confirm('Hapus <?=htmlspecialchars(addslashes($m['nama']))?>')"><i class="bi bi-trash-fill"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach;?>
                </tbody>
            </table>
            <?php endif;?>
        </div>
    </div>
</div>
</main>

<footer><strong>SIMAKPOLNES</strong> — Sistem Informasi Manajemen Data Akademik Mahasiswa &copy; <?=date('Y')?></footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const html=document.documentElement,darkBtn=document.getElementById('darkBtn');
function toggleDark(){const d=html.getAttribute('data-theme')==='dark';html.setAttribute('data-theme',d?'light':'dark');darkBtn.textContent=d?'🌙':'☀️';localStorage.setItem('theme',d?'light':'dark');updateCharts();}
(function(){const s=localStorage.getItem('theme')||'light';html.setAttribute('data-theme',s);darkBtn.textContent=s==='dark'?'☀️':'🌙';})();
const isDark=()=>html.getAttribute('data-theme')==='dark';
const tc=()=>isDark()?'#8ba4be':'#5a7184';
const gc=()=>isDark()?'#2a3a4e':'#dde5ef';
const palette=['#2d6a9f','#1a7a4a','#b7860a','#c0392b','#8e44ad','#16a085','#d35400','#2980b9'];

const prodiLabels=<?=json_encode(array_column($chartProdi,'nama_prodi'))?>;
const prodiData=<?=json_encode(array_column($chartProdi,'total'))?>;
const jurusanLabels=<?=json_encode(array_column($chartJurusan,'nama_jurusan'))?>;
const jurusanData=<?=json_encode(array_column($chartJurusan,'total'))?>;

let cP,cJ;
function buatCharts(){
    cP=new Chart(document.getElementById('chartProdi'),{
        type:'bar',
        data:{labels:prodiLabels,datasets:[{data:prodiData,backgroundColor:palette,borderRadius:8,borderSkipped:false}]},
        options:{responsive:true,plugins:{legend:{display:false}},scales:{x:{ticks:{color:tc(),font:{family:'Plus Jakarta Sans',size:10}},grid:{display:false}},y:{ticks:{color:tc(),stepSize:1},grid:{color:gc()},beginAtZero:true}}}
    });
    cJ=new Chart(document.getElementById('chartJurusan'),{
        type:'doughnut',
        data:{labels:jurusanLabels,datasets:[{data:jurusanData,backgroundColor:palette,borderWidth:0,hoverOffset:8}]},
        options:{responsive:true,cutout:'62%',plugins:{legend:{position:'bottom',labels:{color:tc(),font:{family:'Plus Jakarta Sans',size:12},padding:12}}}}
    });
}
function updateCharts(){
    [cP,cJ].forEach(c=>{
        if(!c)return;
        if(c.options.plugins?.legend?.labels)c.options.plugins.legend.labels.color=tc();
        ['x','y'].forEach(ax=>{if(c.options.scales?.[ax]){c.options.scales[ax].ticks.color=tc();if(c.options.scales[ax].grid)c.options.scales[ax].grid.color=gc();}});
        c.update();
    });
}
window.addEventListener('DOMContentLoaded',buatCharts);
</script>
</body>
</html>
