<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user info
$user = mysqli_query($conn, "SELECT name FROM users WHERE id='$user_id'");
$user_data = mysqli_fetch_assoc($user);

// Get all tasks
$data = mysqli_query($conn, "SELECT * FROM tasks WHERE user_id='$user_id' ORDER BY deadline ASC");

// Get statistics
$todo_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tasks WHERE user_id='$user_id' AND status='todo'"));
$progress_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tasks WHERE user_id='$user_id' AND status='progress'"));
$done_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tasks WHERE user_id='$user_id' AND status='done'"));
$total_count = $todo_count + $progress_count + $done_count;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TaskMate</title>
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
                <a href="index.php" class="active">
                    <span>📊 Dashboard</span>
                </a>
                <a href="kanban.php">
                    <span>📌 Kanban</span>
                </a>
                <a href="../task/create.php">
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
                    <h1>Dashboard</h1>
                    <p>Selamat datang kembali, <strong><?= htmlspecialchars($user_data['name']) ?></strong> 👋</p>
                </div>
                <a href="../task/create.php" class="btn btn-primary">
                    ✚ Tambah Task Baru
                </a>
            </div>

            <!-- STATISTICS -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card fade-in">
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <div style="
                                width: 60px;
                                height: 60px;
                                background: linear-gradient(135deg, #667eea, #764ba2);
                                border-radius: 10px;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                font-size: 30px;
                            ">📋</div>
                            <div>
                                <p style="color: #999; margin: 0; font-size: 12px;">Total Tasks</p>
                                <h3 style="margin: 0; color: #333;"><?= $total_count ?></h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card fade-in">
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <div style="
                                width: 60px;
                                height: 60px;
                                background: linear-gradient(135deg, #667eea, #764ba2);
                                border-radius: 10px;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                font-size: 30px;
                            ">📝</div>
                            <div>
                                <p style="color: #999; margin: 0; font-size: 12px;">To Do</p>
                                <h3 style="margin: 0; color: #667eea;"><?= $todo_count ?></h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card fade-in">
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <div style="
                                width: 60px;
                                height: 60px;
                                background: linear-gradient(135deg, #f59e0b, #d97706);
                                border-radius: 10px;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                font-size: 30px;
                            ">⚡</div>
                            <div>
                                <p style="color: #999; margin: 0; font-size: 12px;">Progress</p>
                                <h3 style="margin: 0; color: #d97706;"><?= $progress_count ?></h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card fade-in">
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <div style="
                                width: 60px;
                                height: 60px;
                                background: linear-gradient(135deg, #10b981, #059669);
                                border-radius: 10px;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                font-size: 30px;
                            ">✓</div>
                            <div>
                                <p style="color: #999; margin: 0; font-size: 12px;">Selesai</p>
                                <h3 style="margin: 0; color: #059669;"><?= $done_count ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TASKS LIST -->
            <div style="margin-top: 40px;">
                <h2 style="margin-bottom: 25px; color: #333;">📝 Daftar Task</h2>

                <?php if($total_count == 0) { ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">📭</div>
                        <h3>Tidak ada task</h3>
                        <p>Mulai dengan membuat task baru untuk meningkatkan produktivitas Anda</p>
                        <a href="../task/create.php" class="btn btn-primary" style="margin-top: 20px;">Buat Task Pertama</a>
                    </div>
                <?php } else { ?>
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Judul Task</th>
                                    <th>Status</th>
                                    <th>Progress</th>
                                    <th>Deadline</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = mysqli_fetch_assoc($data)) { ?>
                                <tr data-task-id="<?= $row['id'] ?>">
                                    <td>
                                        <strong><?= htmlspecialchars($row['title']) ?></strong>
                                    </td>
                                    <td>
                                        <?php 
                                        $status_colors = [
                                            'todo' => 'badge-todo',
                                            'progress' => 'badge-progress',
                                            'done' => 'badge-done'
                                        ];
                                        $status_labels = [
                                            'todo' => '📝 To Do',
                                            'progress' => '⚡ Progress',
                                            'done' => '✓ Done'
                                        ];
                                        ?>
                                        <span class="badge <?= $status_colors[$row['status']] ?>">
                                            <?= $status_labels[$row['status']] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="progress" style="width: 100px;">
                                            <?php 
                                            $progress = 0;
                                            if($row['status']=='todo') $progress = 10;
                                            elseif($row['status']=='progress') $progress = 50;
                                            else $progress = 100;
                                            ?>
                                            <div class="progress-bar" style="width: <?= $progress ?>%"></div>
                                        </div>
                                        <small><?= $progress ?>%</small>
                                    </td>
                                    <td>
                                        <small><?= date('d M Y', strtotime($row['deadline'])) ?></small>
                                    </td>
                                    <td>
                                        <a href="../task/update.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                                        <button onclick="deleteTask(<?= $row['id'] ?>)" class="btn btn-danger btn-sm">🗑️ Hapus</button>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                <?php } ?>
            </div>
        </main>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>