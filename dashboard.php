<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

require_once 'config.php';

// Get statistics
try {
    // Count total students
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM siswa");
    $total_siswa = $stmt->fetch()['total'];

    // Count by class
    $stmt = $pdo->query("SELECT kelas, COUNT(*) as count FROM siswa GROUP BY kelas ORDER BY kelas");
    $kelas_stats = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get all unique classes for navigation
    $stmt = $pdo->query("SELECT DISTINCT kelas FROM siswa ORDER BY kelas");
    $all_kelas = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch(PDOException $e) {
    $total_siswa = 0;
    $kelas_stats = [];
    $all_kelas = [];
}

// Function to get color class based on class name
function getClassColor($kelas) {
    $colors = ['blue', 'red', 'green', 'purple', 'orange', 'teal', 'pink', 'indigo'];
    $hash = crc32($kelas);
    return $colors[abs($hash) % count($colors)];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Manajemen Siswa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
        }

        .sidebar {
            width: 250px;
            background: white;
            min-height: 100vh;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            padding: 30px 20px;
            position: fixed;
            left: 0;
            top: 0;
            overflow-y: auto;
        }

        .sidebar h1 {
            color: #2c3e50;
            font-size: 1.8em;
            margin-bottom: 30px;
            text-align: center;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .sidebar-btn {
            background: linear-gradient(45deg, #3498db, #2980b9);
            color: white;
            padding: 12px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
            text-align: center;
            display: block;
        }

        .sidebar-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
        }

        .sidebar-btn.danger {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
        }

        .sidebar-btn.danger:hover {
            box-shadow: 0 6px 20px rgba(231, 76, 60, 0.4);
        }

        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
            box-sizing: border-box;
        }

        .dashboard {
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
            box-sizing: border-box;
        }



        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card.total {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .stat-number {
            font-size: 3em;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 1.2em;
            opacity: 0.9;
        }

        .class-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .class-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            text-decoration: none;
            color: #333;
            position: relative;
            overflow: hidden;
        }

        .class-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.15);
        }

        /* Dynamic color classes for class cards */
        .class-card.blue {
            border-left: 5px solid #3498db;
        }

        .class-card.blue::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #3498db, #2980b9);
        }

        .class-card.red {
            border-left: 5px solid #e74c3c;
        }

        .class-card.red::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #e74c3c, #c0392b);
        }

        .class-card.green {
            border-left: 5px solid #27ae60;
        }

        .class-card.green::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #27ae60, #229954);
        }

        .class-card.purple {
            border-left: 5px solid #9b59b6;
        }

        .class-card.purple::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #9b59b6, #8e44ad);
        }

        .class-card.orange {
            border-left: 5px solid #e67e22;
        }

        .class-card.orange::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #e67e22, #d35400);
        }

        .class-card.teal {
            border-left: 5px solid #16a085;
        }

        .class-card.teal::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #16a085, #27ae60);
        }

        .class-card.pink {
            border-left: 5px solid #e91e63;
        }

        .class-card.pink::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #e91e63, #c2185b);
        }

        .class-card.indigo {
            border-left: 5px solid #3f51b5;
        }

        .class-card.indigo::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #3f51b5, #303f9f);
        }

        .class-name {
            font-size: 1.5em;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .class-count {
            font-size: 2em;
            color: #3498db;
            font-weight: bold;
        }

        .welcome-section {
            background: white;
            border-radius: 15px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .welcome-section h2 {
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .welcome-section p {
            color: #7f8c8d;
            font-size: 1.1em;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
                padding: 20px;
            }

            .sidebar h1 {
                font-size: 1.5em;
                margin-bottom: 20px;
            }

            .sidebar-nav {
                flex-direction: row;
                flex-wrap: wrap;
                gap: 10px;
            }

            .sidebar-btn {
                padding: 10px 16px;
                font-size: 14px;
                flex: 1;
                min-width: 120px;
            }

            .main-content {
                margin-left: 0;
                padding: 10px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .class-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h1>🚌 Sistem Manajemen Siswa</h1>
        <div class="sidebar-nav">
            <?php foreach ($all_kelas as $kelas): ?>
            <a href="index.php?kelas=<?php echo urlencode($kelas); ?>" class="sidebar-btn"><?php echo htmlspecialchars($kelas); ?></a>
            <?php endforeach; ?>
            <a href="add.php" class="sidebar-btn">➕ Tambah</a>
            <a href="logout.php" class="sidebar-btn danger">🚪 Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="dashboard">
            <div class="welcome-section">
                <h2>Selamat Datang di Dashboard Siswa</h2>
                <p>Kelola data siswa RPL dengan mudah dan efisien</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card total">
                    <div class="stat-number"><?php echo $total_siswa; ?></div>
                    <div class="stat-label">Total Siswa</div>
                </div>

                <?php foreach ($kelas_stats as $stat): ?>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stat['count']; ?></div>
                    <div class="stat-label">Kelas <?php echo htmlspecialchars($stat['kelas']); ?></div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="class-grid">
                <?php foreach ($kelas_stats as $stat): ?>
                <a href="index.php?kelas=<?php echo urlencode($stat['kelas']); ?>" class="class-card <?php echo getClassColor($stat['kelas']); ?>">
                    <div class="class-name"><?php echo htmlspecialchars($stat['kelas']); ?></div>
                    <div class="class-count"><?php echo $stat['count']; ?></div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <script>
        // Add click effect to class cards
        document.querySelectorAll('.class-card').forEach(card => {
            card.addEventListener('click', function(e) {
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });
    </script>
</body>
</html>
