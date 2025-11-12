<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

require_once 'config.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis = trim($_POST['nis']);
    $nama = trim($_POST['nama']);
    $kelas = trim($_POST['kelas']);
    $no_hp = trim($_POST['no_hp']);

    // Validation
    if (empty($nis) || empty($nama) || empty($kelas) || empty($no_hp)) {
        $message = 'Semua field harus diisi!';
        $messageType = 'error';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO siswa (nis, nama, kelas, no_hp) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nis, $nama, $kelas, $no_hp]);
            $message = 'Siswa berhasil ditambahkan!';
            $messageType = 'success';
        } catch(PDOException $e) {
            if ($e->getCode() == 23000) { // Duplicate entry
                $message = 'NIS sudah ada dalam database!';
            } else {
                $message = 'Terjadi kesalahan: ' . $e->getMessage();
            }
            $messageType = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Tambah Siswa Baru</h1>

        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="form">
            <div class="form-group">
                <label for="nis">NIS:</label>
                <input type="text" id="nis" name="nis" required maxlength="20">
            </div>

            <div class="form-group">
                <label for="nama">Nama:</label>
                <input type="text" id="nama" name="nama" required maxlength="100">
            </div>

            <div class="form-group">
                <label for="kelas">Kelas:</label>
                <input type="text" id="kelas" name="kelas" required maxlength="20" placeholder="Contoh: X RPL, XI RPL, XII RPL">
            </div>

            <div class="form-group">
                <label for="no_hp">No. HP:</label>
                <input type="text" id="no_hp" name="no_hp" required maxlength="15">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</body>
</html>
