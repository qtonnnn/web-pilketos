<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header('Location: ../login.php');
    exit();
}
include "../koneksi.php";

// Get student info
$stmt = $pdo->prepare("SELECT s.*, k.nama_kelas, j.nama_jurusan FROM students s JOIN kelas k ON s.kelas_id = k.id JOIN jurusan j ON k.jurusan_id = j.id WHERE s.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - VoteHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <div class="bg-green-800 text-white w-64 py-6 px-4">
            <h2 class="text-2xl font-bold mb-6">VoteHub Siswa</h2>
            <nav>
                <a href="dashboard.php" class="block py-2 px-4 rounded hover:bg-green-700 mb-2">Dashboard</a>
                <a href="../logout.php" class="block py-2 px-4 rounded hover:bg-red-700 mt-6">Logout</a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-6">
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-800">Dashboard Siswa</h1>
                <p class="text-gray-600">Selamat datang, <?php echo $_SESSION['username']; ?>!</p>
                <p class="text-gray-600">Kelas: <?php echo $student ? $student['nama_kelas'] . ' - ' . $student['nama_jurusan'] : 'Tidak ditemukan'; ?></p>
            </div>

            <!-- Voting Status -->
            <div class="bg-white p-6 rounded-lg shadow-md mb-6">
                <h3 class="text-xl font-semibold text-gray-800 mb-4">Status Voting</h3>
                <?php if ($student): ?>
                    <?php if ($student['status_vote'] == 0): ?>
                        <p class="text-green-600">Anda belum melakukan voting.</p>
                        <p class="text-gray-600">Silakan tunggu pemilihan aktif.</p>
                    <?php else: ?>
                        <p class="text-blue-600">Anda telah melakukan voting.</p>
                        <p class="text-gray-600">Terima kasih atas partisipasi Anda.</p>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="text-red-600">Data siswa tidak ditemukan.</p>
                <?php endif; ?>
            </div>

            <!-- Active Elections -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-xl font-semibold text-gray-800 mb-4">Pemilihan Aktif</h3>
                <?php
                $stmt = $pdo->query("SELECT * FROM elections WHERE status = 'berjalan' ORDER BY mulai DESC");
                $elections = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (count($elections) > 0) {
                    foreach ($elections as $election) {
                        echo "<div class='border-l-4 border-green-500 pl-4 py-2 mb-4'>";
                        echo "<h4 class='font-semibold'>{$election['nama_pemilihan']}</h4>";
                        echo "<p class='text-sm text-gray-600'>{$election['deskripsi']}</p>";
                        echo "<p class='text-xs text-gray-400'>Mulai: {$election['mulai']} - Selesai: {$election['selesai']}</p>";
                        if ($student && $student['status_vote'] == 0) {
                            echo "<a href='vote.php?election_id={$election['id']}' class='bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-3 rounded text-sm mt-2 inline-block'>Vote Sekarang</a>";
                        } else {
                            echo "<span class='text-gray-500 text-sm'>Voting telah selesai</span>";
                        }
                        echo "</div>";
                    }
                } else {
                    echo "<p class='text-gray-500'>Tidak ada pemilihan aktif saat ini.</p>";
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>
