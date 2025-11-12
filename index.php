<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

require_once 'config.php';

// Handle messages
$message = '';
$messageType = '';

// Cek pesan sukses/error
if (isset($_GET['message'])) {
    if ($_GET['message'] === 'siswa-dihapus') {
        $message = 'Siswa berhasil dihapus!';
        $messageType = 'success';
    }
}

if (isset($_GET['error'])) {
    if ($_GET['error'] === 'delete-failed') {
        $message = 'Gagal menghapus siswa!';
        $messageType = 'error';
    }
}

// Handle filter kelas dan pencarian
$kelas_filter = isset($_GET['kelas']) ? trim($_GET['kelas']) : '';
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

$query = "SELECT * FROM siswa WHERE 1=1";
$params = [];

if ($kelas_filter !== '') {
    $query .= " AND kelas = ?";
    $params[] = $kelas_filter;
}

if ($keyword !== '') {
    $query .= " AND (nama LIKE ? OR nis LIKE ?)";
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
}

$query .= " ORDER BY id DESC";

if (!empty($params)) {
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
} else {
    $stmt = $pdo->query($query);
}
$siswa = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>
    <style>
        /* ======= RESET & DASAR ======= */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", Arial, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #e3f2fd, #f1f8ff);
            color: #333;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 40px 15px;
        }

        /* ======= KONTENER ======= */
        .container {
            width: 100%;
            max-width: 950px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            padding: 30px 35px 40px;
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ======= HEADER ======= */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .welcome {
            font-size: 16px;
            color: #555;
        }

        .btn-logout {
            background: #e74c3c;
            color: #fff;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.2s;
        }

        .btn-logout:hover {
            background: #c0392b;
        }

        h1 {
            text-align: center;
            font-size: 30px;
            color: #2c3e50;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        h1::after {
            content: "";
            display: block;
            width: 70px;
            height: 4px;
            background: linear-gradient(90deg, #3498db, #1abc9c);
            margin: 10px auto 25px;
            border-radius: 2px;
        }

        /* ======= PESAN ======= */
        .message {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 500;
            text-align: center;
            animation: slideDown 0.4s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .message.success {
            background-color: #e9f9ee;
            color: #20744a;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background-color: #fdeaea;
            color: #842029;
            border: 1px solid #f5c2c7;
        }

        /* ======= FORM SEARCH ======= */
        .search-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .search-bar form {
            flex-grow: 1;
            display: flex;
            gap: 8px;
        }

        .search-input {
            flex-grow: 1;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
            outline: none;
            transition: all 0.2s ease;
        }

        .search-input:focus {
            border-color: #3498db;
            box-shadow: 0 0 4px rgba(52, 152, 219, 0.4);
        }

        .btn-search {
            background: #3498db;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 10px 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.25s;
        }

        .btn-search:hover {
            background: #2980b9;
        }

        .btn-reset {
            background: #95a5a6;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 10px 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.25s;
            text-decoration: none;
        }

        .btn-reset:hover {
            background: #7f8c8d;
        }

        /* ======= TOMBOL TAMBAH ======= */
        .btn-primary {
            background: linear-gradient(90deg, #3498db, #1abc9c);
            color: white;
            border-radius: 10px;
            padding: 10px 18px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.25s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(52, 152, 219, 0.3);
        }

        /* ======= TABEL ======= */
        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 12px;
            overflow: hidden;
        }

        thead {
            background: linear-gradient(90deg, #3498db, #1abc9c);
            color: #fff;
        }

        th, td {
            padding: 14px 16px;
            text-align: left;
        }

        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        tbody tr:hover {
            background-color: #ecf6ff;
            transition: 0.2s;
        }

        .btn-edit {
            background: #f1c40f;
            color: #fff;
            padding: 7px 12px;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-edit:hover {
            background: #d4ac0d;
        }

        .btn-delete {
            background: #e74c3c;
            color: #fff;
            padding: 7px 12px;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-delete:hover {
            background: #c0392b;
        }

        .no-data {
            text-align: center;
            color: #888;
            font-style: italic;
            padding: 18px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <a href="dashboard.php" style="background: #95a5a6; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-weight: 500;">← Kembali ke Dashboard</a>
            <div></div>
        </div>
        <h1>Data Siswa<?php echo $kelas_filter ? ' - ' . htmlspecialchars($kelas_filter) : ''; ?></h1>

        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div class="search-bar">
            <form method="get">
                <input type="text" name="keyword" class="search-input" placeholder="Cari berdasarkan nama atau NIS..." value="<?php echo htmlspecialchars($keyword); ?>">
                <button type="submit" class="btn-search">Cari</button>
                <?php if ($keyword !== ''): ?>
                    <a href="index.php" class="btn-reset">Reset</a>
                <?php endif; ?>
            </form>
            <a href="add.php" class="btn-primary">+ Tambah Siswa</a>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>No. HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($siswa) > 0): ?>
                        <?php foreach ($siswa as $s): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($s['id']); ?></td>
                                <td><?php echo htmlspecialchars($s['nis']); ?></td>
                                <td><?php echo htmlspecialchars($s['nama']); ?></td>
                                <td><?php echo htmlspecialchars($s['kelas']); ?></td>
                                <td><?php echo htmlspecialchars($s['no_hp']); ?></td>
                                <td>
                                    <a href="edit.php?id=<?php echo $s['id']; ?>" class="btn-edit">Edit</a>
                                    <a href="delete.php?id=<?php echo $s['id']; ?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus siswa ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="no-data">Data tidak ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
