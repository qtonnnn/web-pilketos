<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header('Location: ../login.php');
    exit();
}
include "../koneksi.php";

// Get election ID from URL
$election_id = isset($_GET['election_id']) ? (int)$_GET['election_id'] : 0;

if (!$election_id) {
    header('Location: dashboard.php');
    exit();
}

// Check if election is active
$stmt = $pdo->prepare("SELECT * FROM elections WHERE id = ? AND status = 'berjalan'");
$stmt->execute([$election_id]);
$election = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$election) {
    header('Location: dashboard.php');
    exit();
}

// Get student info
$stmt = $pdo->prepare("SELECT * FROM students WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    header('Location: dashboard.php');
    exit();
}

// Check if student has already voted
if ($student['status_vote'] == 1) {
    header('Location: dashboard.php');
    exit();
}

// Handle vote submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['candidate_id'])) {
    $candidate_id = (int)$_POST['candidate_id'];

    // Verify candidate exists for this election
    $stmt = $pdo->prepare("SELECT * FROM candidates WHERE id = ? AND election_id = ?");
    $stmt->execute([$candidate_id, $election_id]);
    $candidate = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($candidate) {
        // Insert vote
        $stmt = $pdo->prepare("INSERT INTO votes (election_id, student_id, candidate_id) VALUES (?, ?, ?)");
        $stmt->execute([$election_id, $student['id'], $candidate_id]);

        // Update student status
        $stmt = $pdo->prepare("UPDATE students SET status_vote = 1 WHERE id = ?");
        $stmt->execute([$student['id']]);

        // Redirect to dashboard with success message
        header('Location: dashboard.php?success=1');
        exit();
    }
}

// Get candidates for this election
$stmt = $pdo->prepare("SELECT * FROM candidates WHERE election_id = ? ORDER BY nomor_urut");
$stmt->execute([$election_id]);
$candidates = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vote - <?php echo htmlspecialchars($election['nama_pemilihan']); ?> - VoteHub</title>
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
                <h1 class="text-3xl font-bold text-gray-800">Voting</h1>
                <p class="text-gray-600"><?php echo htmlspecialchars($election['nama_pemilihan']); ?></p>
                <p class="text-gray-600"><?php echo htmlspecialchars($election['deskripsi']); ?></p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($candidates as $candidate): ?>
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <div class="text-center mb-4">
                            <?php if ($candidate['foto']): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($candidate['foto']); ?>" alt="Foto Kandidat" class="w-24 h-24 rounded-full mx-auto mb-4 object-cover">
                            <?php else: ?>
                                <div class="w-24 h-24 bg-gray-300 rounded-full mx-auto mb-4 flex items-center justify-center">
                                    <span class="text-gray-600">No Photo</span>
                                </div>
                            <?php endif; ?>
                            <h3 class="text-lg font-semibold">No. <?php echo $candidate['nomor_urut']; ?></h3>
                        </div>
                        <div class="text-center mb-4">
                            <p class="font-bold"><?php echo htmlspecialchars($candidate['ketua_nama']); ?></p>
                            <p class="text-gray-600">&</p>
                            <p class="font-bold"><?php echo htmlspecialchars($candidate['wakil_nama']); ?></p>
                        </div>
                        <?php if ($candidate['visi']): ?>
                            <div class="mb-4">
                                <h4 class="font-semibold">Visi:</h4>
                                <p class="text-sm text-gray-600"><?php echo htmlspecialchars($candidate['visi']); ?></p>
                            </div>
                        <?php endif; ?>
                        <?php if ($candidate['misi']): ?>
                            <div class="mb-4">
                                <h4 class="font-semibold">Misi:</h4>
                                <p class="text-sm text-gray-600"><?php echo htmlspecialchars($candidate['misi']); ?></p>
                            </div>
                        <?php endif; ?>
                        <form method="POST" action="" class="text-center">
                            <input type="hidden" name="candidate_id" value="<?php echo $candidate['id']; ?>">
                            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin memilih kandidat ini?')"
                                    class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded w-full">
                                Pilih Kandidat Ini
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (count($candidates) == 0): ?>
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
                    Belum ada kandidat untuk pemilihan ini.
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
