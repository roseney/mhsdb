<?php
require_once 'db.php';
cekLogin();
$nim = $_GET['nim'] ?? '';
if ($nim) {
    $pdo->prepare("DELETE FROM akademik_mahasiswa WHERE nim = ?")->execute([$nim]);
    header('Location: index.php?msg=hapus_ok');
} else {
    header('Location: index.php?msg=error');
}
exit;
?>
