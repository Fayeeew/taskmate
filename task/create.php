<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $status = $_POST['status'];
    $deadline = $_POST['deadline'];
    $user_id = $_SESSION['user_id'];

    // Validasi
    $errors = [];
    if(empty($title)) $errors[] = "Judul task harus diisi!";
    if(empty($deadline)) $errors[] = "Deadline harus diisi!";
    if(strtotime($deadline) < strtotime('today')) $errors[] = "Deadline tidak boleh di masa lalu!";

    if(empty($errors)) {
        mysqli_query($conn, "INSERT INTO tasks VALUES(NULL, '$user_id', '$title', '$status', '$deadline')");
        $success = "Task berhasil ditambahkan!";
        header("refresh:1;url=../dashboard/index.php");
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Task - TaskMate</title>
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
                <a href="create.php" class="active">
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
                    <h1>Tambah Task Baru</h1>
                    <p>Buat task untuk meningkatkan produktivitas Anda ✨</p>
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
                                placeholder="Masukkan judul task..."
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status" class="form-control" required>
                                <option value="todo">📝 To Do (Belum Dikerjakan)</option>
                                <option value="progress">⚡ Progress (Sedang Dikerjakan)</option>
                                <option value="done">✓ Done (Selesai)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="deadline">Deadline</label>
                            <input 
                                type="date" 
                                id="deadline" 
                                name="deadline" 
                                class="form-control"
                                required
                            >
                        </div>

                        <div style="display: flex; gap: 10px;">
                            <button type="submit" name="submit" class="btn btn-primary" style="flex: 1;">
                                💾 Simpan Task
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
                        💡 <strong>Tip:</strong> Gunakan deadline yang jelas dan realistic untuk meningkatkan produktivitas Anda!
                    </p>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>