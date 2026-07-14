<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Get task
$data = mysqli_query($conn, "SELECT * FROM tasks WHERE id='$id' AND user_id='$user_id'");
if(mysqli_num_rows($data) == 0) {
    header("Location: ../dashboard/index.php");
    exit();
}
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){
    $title = $_POST['title'];
    $status = $_POST['status'];
    $deadline = $_POST['deadline'];

    // Validasi
    $errors = [];
    if(empty($title)) $errors[] = "Judul task harus diisi!";
    if(empty($deadline)) $errors[] = "Deadline harus diisi!";

    if(empty($errors)) {
        mysqli_query($conn, "UPDATE tasks SET title='$title', status='$status', deadline='$deadline' WHERE id='$id'");
        $success = "Task berhasil diperbarui!";
        header("refresh:1;url=../dashboard/index.php");
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task - TaskMate</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="main-layout">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <img src="../assets/img/logo.png" alt="TaskMate Logo" style="width:100%; height:100%; object-fit: contain;">
                </div>
                <div>
                    <div class="sidebar-title">TaskMate</div>
                </div>
            </div>

            <nav class="sidebar-nav">
                <a href="../dashboard/index.php">
                    <span>📊 Dashboard</span>
                </a>
                <a href="../dashboard/kanban.php">
                    <span>📌 Kanban</span>
                </a>
                <a href="create.php">
                    <span>✚ Tambah Task</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <button onclick="toggleDarkMode()" class="sidebar-nav" style="width: 100%;">
                    <span>🌙 Dark Mode</span>
                </button>
                <a href="../auth/logout.php" class="sidebar-nav" style="margin-top: 10px; width: 100%; text-align: center;">
                    <span>🚪 Logout</span>
                </a>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <!-- PAGE HEADER -->
            <div class="page-header">
                <div>
                    <h1>Edit Task</h1>
                    <p>Perbarui informasi task Anda ✏️</p>
                </div>
                <a href="../dashboard/index.php" class="btn btn-secondary">
                    ← Kembali
                </a>
            </div>

            <div style="max-width: 600px;">
                <?php if(isset($errors) && !empty($errors)) { ?>
                    <div class="alert alert-danger">
                        <ul style="margin: 0; padding-left: 20px;">
                            <?php foreach($errors as $error) { ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php } ?>
                        </ul>
                    </div>
                <?php } ?>

                <?php if(isset($success)) { ?>
                    <div class="alert alert-success">
                        ✓ <?= htmlspecialchars($success) ?>
                    </div>
                <?php } ?>

                <div class="form-card">
                    <form method="POST">
                        <div class="form-group">
                            <label for="title">Judul Task</label>
                            <input 
                                type="text" 
                                id="title" 
                                name="title" 
                                class="form-control" 
                                value="<?= htmlspecialchars($row['title']) ?>"
                                placeholder="Masukkan judul task..."
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status" class="form-control" required>
                                <option value="todo" <?= $row['status'] == 'todo' ? 'selected' : '' ?>>📝 To Do (Belum Dikerjakan)</option>
                                <option value="progress" <?= $row['status'] == 'progress' ? 'selected' : '' ?>>⚡ Progress (Sedang Dikerjakan)</option>
                                <option value="done" <?= $row['status'] == 'done' ? 'selected' : '' ?>>✓ Done (Selesai)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="deadline">Deadline</label>
                            <input 
                                type="date" 
                                id="deadline" 
                                name="deadline" 
                                class="form-control"
                                value="<?= $row['deadline'] ?>"
                                required
                            >
                        </div>

                        <div style="display: flex; gap: 10px;">
                            <button type="submit" name="update" class="btn btn-primary" style="flex: 1;">
                                💾 Update Task
                            </button>
                            <a href="../dashboard/index.php" class="btn btn-secondary" style="flex: 1; text-align: center;">
                                ✕ Batal
                            </a>
                        </div>
                    </form>
                </div>

                <!-- TIPS -->
                <div style="margin-top: 30px; padding: 20px; background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1)); border-radius: 12px; border-left: 4px solid #667eea;">
                    <p style="margin: 0; color: #667eea;">
                        💡 <strong>Tip:</strong> Perbarui status task secara berkala untuk tetap produktif!
                    </p>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>