<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}
include "../koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - VoteHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <div class="bg-blue-800 text-white w-64 py-6 px-4">
            <h2 class="text-2xl font-bold mb-6">VoteHub Admin</h2>
            <nav>
                <a href="dashboard.php" class="block py-2 px-4 rounded hover:bg-blue-700 mb-2">Dashboard</a>
                <a href="list_vote.php" class="block py-2 px-4 rounded hover:bg-blue-700 mb-2">List Vote</a>
                <a href="tabel_siswa_pemilih.php" class="block py-2 px-4 rounded hover:bg-blue-700 mb-2">Siswa Pemilih</a>
                <a href="event/index.php" class="block py-2 px-4 rounded hover:bg-blue-700 mb-2">Event</a>
                <a href="jurusan/index.php" class="block py-2 px-4 rounded hover:bg-blue-700 mb-2">Jurusan</a>
                <a href="kandidat/index.php" class="block py-2 px-4 rounded hover:bg-blue-700 mb-2">Kandidat</a>
                <a href="kelas/index.php" class="block py-2 px-4 rounded hover:bg-blue-700 mb-2">Kelas</a>
                <a href="siswa/index.php" class="block py-2 px-4 rounded hover:bg-blue-700 mb-2">Siswa</a>
                <a href="../logout.php" class="block py-2 px-4 rounded hover:bg-red-700 mt-6">Logout</a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-6">
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-800">Dashboard Admin</h1>
                <p class="text-gray-600">Selamat datang, <?php echo $_SESSION['username']; ?>!</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <?php
                // Count total siswa
                $stmt = $pdo->query("SELECT COUNT(*) as total FROM students");
                $totalSiswa = $stmt->fetch()['total'];

                // Count total kandidat
                $stmt = $pdo->query("SELECT COUNT(*) as total FROM candidates");
                $totalKandidat = $stmt->fetch()['total'];

                // Count total event
                $stmt = $pdo->query("SELECT COUNT(*) as total FROM elections");
                $totalEvent = $stmt->fetch()['total'];

                // Count total votes
                $stmt = $pdo->query("SELECT COUNT(*) as total FROM votes");
                $totalVotes = $stmt->fetch()['total'];
                ?>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-lg font-semibold text-gray-800">Total Siswa</h3>
                    <p class="text-3xl font-bold text-blue-600"><?php echo $totalSiswa; ?></p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-lg font-semibold text-gray-800">Total Kandidat</h3>
                    <p class="text-3xl font-bold text-green-600"><?php echo $totalKandidat; ?></p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-lg font-semibold text-gray-800">Total Event</h3>
                    <p class="text-3xl font-bold text-purple-600"><?php echo $totalEvent; ?></p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-lg font-semibold text-gray-800">Total Votes</h3>
                    <p class="text-3xl font-bold text-red-600"><?php echo $totalVotes; ?></p>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-xl font-semibold text-gray-800 mb-4">Aktivitas Terbaru</h3>
                <div class="space-y-4">
                    <?php
                    // Get recent votes
                    $stmt = $pdo->query("SELECT v.*, s.nama as siswa_nama, CONCAT(c.ketua_nama, ' & ', c.wakil_nama) as kandidat_nama, e.nama_pemilihan as event_nama
                                        FROM votes v
                                        JOIN students s ON v.student_id = s.id
                                        JOIN candidates c ON v.candidate_id = c.id
                                        JOIN elections e ON v.election_id = e.id
                                        ORDER BY v.waktu_vote DESC LIMIT 5");
                    $recentVotes = $stmt->fetchAll();

                    if (count($recentVotes) > 0) {
                        foreach ($recentVotes as $vote) {
                            echo "<div class='border-l-4 border-blue-500 pl-4 py-2'>";
                            echo "<p class='text-sm text-gray-600'>{$vote['siswa_nama']} memilih {$vote['kandidat_nama']} untuk {$vote['event_nama']}</p>";
                            echo "<p class='text-xs text-gray-400'>{$vote['waktu_vote']}</p>";
                            echo "</div>";
                        }
                    } else {
                        echo "<p class='text-gray-500'>Belum ada aktivitas voting.</p>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
