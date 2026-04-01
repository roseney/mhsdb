<?php
require_once 'db.php';
cekLogin();

$nim_edit = $_GET['nim'] ?? '';
$data = null;
$mode = 'tambah';
$errors = [];

if ($nim_edit) {
    $stmt = $pdo->prepare("SELECT * FROM akademik_mahasiswa WHERE nim = ?");
    $stmt->execute([$nim_edit]);
    $data = $stmt->fetch();
    if (!$data) { header('Location: index.php?msg=error'); exit; }
    $mode = 'edit';
}

$prodiList   = $pdo->query("SELECT p.*, j.nama_jurusan FROM akademik_prodi p JOIN akademik_jurusan j ON p.id_jurusan=j.id_jurusan ORDER BY j.nama_jurusan, p.nama_prodi")->fetchAll();
$jurusanList = $pdo->query("SELECT * FROM akademik_jurusan ORDER BY nama_jurusan")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim      = trim($_POST['nim'] ?? '');
    $nama     = trim($_POST['nama'] ?? '');
    $tgl_lahir= $_POST['tgl_lahir'] ?? '';
    $alamat   = trim($_POST['alamat'] ?? '');
    $agama    = $_POST['agama'] ?? '';
    $kelamin  = $_POST['kelamin'] ?? '';
    $no_hp    = trim($_POST['no_hp'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $id_prodi = intval($_POST['id_prodi'] ?? 0);

    if (empty($nim))    $errors[] = 'NIM wajib diisi.';
    if (strlen($nim)>9) $errors[] = 'NIM maksimal 9 karakter.';
    if (empty($nama))   $errors[] = 'Nama wajib diisi.';
    if (empty($kelamin))$errors[] = 'Jenis kelamin wajib dipilih.';
    if (empty($agama))  $errors[] = 'Agama wajib dipilih.';
    if ($id_prodi <= 0) $errors[] = 'Program studi wajib dipilih.';
    if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';

    if (empty($errors)) {
        $cek = $pdo->prepare("SELECT nim FROM akademik_mahasiswa WHERE nim = ? AND nim != ?");
        $cek->execute([$nim, $nim_edit]);
        if ($cek->fetch()) $errors[] = 'NIM sudah terdaftar.';
    }

    if (empty($errors)) {
        if ($mode === 'tambah') {
            $stmt = $pdo->prepare("INSERT INTO akademik_mahasiswa (nim,nama,tgl_lahir,alamat,agama,kelamin,no_hp,email,id_prodi) VALUES (?,?,?,?,?,?,?,?,?)");
            $stmt->execute([$nim,$nama,$tgl_lahir?:null,$alamat,$agama,$kelamin,$no_hp,$email,$id_prodi]);
            header('Location: index.php?msg=tambah_ok'); exit;
        } else {
            $stmt = $pdo->prepare("UPDATE akademik_mahasiswa SET nim=?,nama=?,tgl_lahir=?,alamat=?,agama=?,kelamin=?,no_hp=?,email=?,id_prodi=? WHERE nim=?");
            $stmt->execute([$nim,$nama,$tgl_lahir?:null,$alamat,$agama,$kelamin,$no_hp,$email,$id_prodi,$nim_edit]);
            header('Location: index.php?msg=edit_ok'); exit;
        }
    }
    $data = compact('nim','nama','tgl_lahir','alamat','agama','kelamin','no_hp','email','id_prodi');
}
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$mode==='edit'?'Edit':'Tambah'?> Mahasiswa — SIMAKA</title>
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
        .navbar-nav .nav-link{color:rgba(255,255,255,.8)!important;font-weight:600;font-size:14px;border-radius:8px;padding:8px 14px!important;transition:all .2s;}
        .navbar-nav .nav-link:hover{color:white!important;background:rgba(255,255,255,.15);}
        .btn-logout-nav{background:rgba(240,165,0,.9);color:white;border:none;border-radius:8px;padding:7px 14px;font-size:13px;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:5px;}
        .btn-logout-nav:hover{background:#f0a500;color:white;}
        .dark-toggle{background:rgba(255,255,255,.15);border:none;color:white;width:36px;height:36px;border-radius:10px;cursor:pointer;font-size:16px;display:flex;align-items:center;justify-content:center;}
        main{flex:1;padding:32px 0;}
        .container-main{max-width:780px;margin:0 auto;padding:0 20px 40px;}
        .page-title{font-size:22px;font-weight:800;color:var(--biru);margin-bottom:20px;}
        [data-theme="dark"] .page-title{color:#7fb3e0;}
        .card{background:var(--card-bg);border-radius:18px;padding:28px;border:1px solid var(--border);box-shadow:var(--shadow);transition:background .3s;}
        .section-title{font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.8px;color:var(--biru2);margin-bottom:14px;padding-bottom:8px;border-bottom:2px solid var(--border);}
        .form-label{font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--teks2);margin-bottom:7px;}
        .form-control,.form-select{border-radius:12px;border:1.5px solid var(--border);padding:11px 14px;font-size:14px;color:var(--teks);background:var(--bg);transition:all .2s;}
        .form-control:focus,.form-select:focus{border-color:var(--biru2);box-shadow:0 0 0 3px rgba(45,106,159,.12);background:var(--card-bg);}
        .form-control::placeholder{color:var(--teks2);opacity:.6;}
        .btn-submit{background:linear-gradient(135deg,var(--biru),var(--biru2));color:white;border:none;border-radius:12px;padding:13px;font-size:15px;font-weight:700;width:100%;transition:opacity .2s;}
        .btn-submit:hover{opacity:.9;}
        .btn-back{color:var(--biru2);text-decoration:none;font-size:14px;font-weight:600;display:inline-flex;align-items:center;gap:5px;margin-bottom:16px;}
        .btn-back:hover{color:var(--biru);}
        .alert-danger{background:#fdf0ef;color:#c0392b;border:none;border-radius:12px;font-size:14px;}
        footer{background:var(--biru);color:rgba(255,255,255,.7);text-align:center;padding:16px;font-size:13px;}
        [data-theme="dark"] footer{background:#0a1520;}
        footer strong{color:white;}
        .radio-group{display:flex;gap:10px;flex-wrap:wrap;}
        .radio-btn input{display:none;}
        .radio-btn label{padding:9px 18px;border:1.5px solid var(--border);border-radius:10px;cursor:pointer;font-size:13px;font-weight:600;color:var(--teks2);transition:all .2s;display:flex;align-items:center;gap:5px;}
        .radio-btn input:checked+label{border-color:var(--biru2);background:var(--biru2);color:white;}
    </style>
</head>
<body>
<nav class="navbar navbar-expand-md">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <div class="brand-icon"><i class="bi bi-mortarboard-fill"></i></div>
            <span class="d-none d-sm-inline">SIMAKA</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav2">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav2">
            <ul class="navbar-nav me-auto ms-3">
                <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-house-fill me-1"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="form.php"><i class="bi bi-person-plus-fill me-1"></i>Tambah Mahasiswa</a></li>
                <li class="nav-item"><a class="nav-link" href="prodi.php"><i class="bi bi-diagram-3-fill me-1"></i>Prodi & Jurusan</a></li>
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
    <a href="index.php" class="btn-back"><i class="bi bi-arrow-left"></i>Kembali</a>
    <h1 class="page-title">
        <?=$mode==='edit'?'<i class="bi bi-pencil-fill me-2"></i>Edit Data Mahasiswa':'<i class="bi bi-person-plus-fill me-2"></i>Tambah Mahasiswa Baru'?>
    </h1>

    <div class="card">
        <?php if(!empty($errors)):?>
        <div class="alert alert-danger mb-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><strong>Perbaiki:</strong>
            <ul class="mb-0 mt-1"><?php foreach($errors as $e) echo "<li>$e</li>";?></ul>
        </div>
        <?php endif;?>

        <form method="POST">
            <!-- Data Akademik -->
            <div class="section-title"><i class="bi bi-mortarboard me-1"></i>Data Akademik</div>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label">NIM *</label>
                    <input type="text" name="nim" class="form-control" placeholder="202100001" maxlength="9"
                           value="<?=htmlspecialchars($data['nim']??'')?>" <?=$mode==='edit'?'':'required'?>>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Program Studi *</label>
                    <select name="id_prodi" class="form-select" required>
                        <option value="">-- Pilih Program Studi --</option>
                        <?php
                        $lastJurusan = '';
                        foreach($prodiList as $p):
                            if($lastJurusan !== $p['nama_jurusan']):
                                if($lastJurusan) echo '</optgroup>';
                                echo '<optgroup label="'.$p['nama_jurusan'].'">';
                                $lastJurusan = $p['nama_jurusan'];
                            endif;
                        ?>
                        <option value="<?=$p['id_prodi']?>" <?=($data['id_prodi']??'')==$p['id_prodi']?'selected':''?>><?=$p['nama_prodi']?></option>
                        <?php endforeach; if($lastJurusan) echo '</optgroup>';?>
                    </select>
                </div>
            </div>

            <!-- Data Pribadi -->
            <div class="section-title"><i class="bi bi-person me-1"></i>Data Pribadi</div>
            <div class="row g-3 mb-4">
                <div class="col-md-12">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" name="nama" class="form-control" placeholder="Nama lengkap mahasiswa"
                           value="<?=htmlspecialchars($data['nama']??'')?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" class="form-control"
                           value="<?=htmlspecialchars($data['tgl_lahir']??'')?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jenis Kelamin *</label>
                    <div class="radio-group">
                        <div class="radio-btn">
                            <input type="radio" name="kelamin" id="laki" value="L" <?=($data['kelamin']??'')==='L'?'checked':''?>>
                            <label for="laki"><i class="bi bi-gender-male"></i>Laki-laki</label>
                        </div>
                        <div class="radio-btn">
                            <input type="radio" name="kelamin" id="perempuan" value="P" <?=($data['kelamin']??'')==='P'?'checked':''?>>
                            <label for="perempuan"><i class="bi bi-gender-female"></i>Perempuan</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Agama *</label>
                    <select name="agama" class="form-select" required>
                        <option value="">-- Pilih Agama --</option>
                        <?php foreach(['I'=>'Islam','K'=>'Kristen','P'=>'Protestan','H'=>'Hindu','B'=>'Buddha','L'=>'Lainnya'] as $k=>$v):?>
                        <option value="<?=$k?>" <?=($data['agama']??'')===$k?'selected':''?>><?=$v?></option>
                        <?php endforeach;?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">No. HP</label>
                    <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx"
                           value="<?=htmlspecialchars($data['no_hp']??'')?>">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="mahasiswa@email.com"
                           value="<?=htmlspecialchars($data['email']??'')?>">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap..."><?=htmlspecialchars($data['alamat']??'')?></textarea>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <i class="bi bi-<?=$mode==='edit'?'floppy-fill':'person-check-fill'?> me-2"></i>
                <?=$mode==='edit'?'Simpan Perubahan':'Tambah Data Mahasiswa'?>
            </button>
        </form>
    </div>
</div>
</main>

<footer><strong>SIMAKA</strong> — Sistem Informasi Manajemen Data Akademik &copy; <?=date('Y')?></footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const html=document.documentElement,darkBtn=document.getElementById('darkBtn');
function toggleDark(){const d=html.getAttribute('data-theme')==='dark';html.setAttribute('data-theme',d?'light':'dark');darkBtn.textContent=d?'🌙':'☀️';localStorage.setItem('theme',d?'light':'dark');}
(function(){const s=localStorage.getItem('theme')||'light';html.setAttribute('data-theme',s);darkBtn.textContent=s==='dark'?'☀️':'🌙';})();
</script>
</body>
</html>
