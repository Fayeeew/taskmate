<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user = mysqli_query($conn, "SELECT name FROM users WHERE id='$user_id'");
$user_data = mysqli_fetch_assoc($user);

// Get tasks
$todo = mysqli_query($conn, "SELECT * FROM tasks WHERE user_id='$user_id' AND status='todo'");
$progress = mysqli_query($conn, "SELECT * FROM tasks WHERE user_id='$user_id' AND status='progress'");
$done = mysqli_query($conn, "SELECT * FROM tasks WHERE user_id='$user_id' AND status='done'");

$todo_count = mysqli_num_rows($todo);
$progress_count = mysqli_num_rows($progress);
$done_count = mysqli_num_rows($done);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kanban - TaskMate</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="main-layout">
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
                <a href="index.php"><span>📊 Dashboard</span></a>
                <a href="kanban.php" class="active"><span>📌 Kanban</span></a>
                <a href="../task/create.php"><span>✚ Tambah Task</span></a>
            </nav>

            <div class="sidebar-footer">
                <button onclick="toggleDarkMode()" class="sidebar-nav" style="width: 100%;"><span>🌙 Dark Mode</span></button>
                <a href="../auth/logout.php" class="sidebar-nav logout-btn"><span>🚪 Logout</span></a>
            </div>
        </aside>

        <main class="main-content">
            <div class="page-header">
                <div>
                    <h1>Kanban Board</h1>
                    <p>Seret task untuk mengubah status 📌</p>
                </div>
                <a href="index.php" class="btn btn-secondary">← Dashboard</a>
            </div>

            <div class="kanban-container">
                <!-- TODO -->
                <div class="kanban-column todo" ondrop="drop(event, 'todo')" ondragover="allowDrop(event)" ondragleave="dragLeave(event)">
                    <h3>📝 To Do (<?= $todo_count ?>)</h3>
                    <div class="kanban-tasks">
                        <?php 
                        $todo = mysqli_query($conn, "SELECT * FROM tasks WHERE user_id='$user_id' AND status='todo'");
                        while($row = mysqli_fetch_assoc($todo)) { 
                        ?>
                            <div class="kanban-task todo" draggable="true" ondragstart="dragStart(event)" ondragend="dragEnd(event)" id="task<?= $row['id'] ?>">
                                <strong><?= htmlspecialchars($row['title']) ?></strong>
                                <p class="kanban-task-deadline">📅 <?= date('d M Y', strtotime($row['deadline'])) ?></p>
                                <div class="kanban-task-actions">
                                    <a href="../task/update.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">✏️ Edit</a>
                                    <button onclick="deleteTask(<?= $row['id'] ?>)" class="btn btn-sm btn-danger">🗑️ Hapus</button>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <!-- PROGRESS -->
                <div class="kanban-column progress" ondrop="drop(event, 'progress')" ondragover="allowDrop(event)" ondragleave="dragLeave(event)">
                    <h3>⚡ Progress (<?= $progress_count ?>)</h3>
                    <div class="kanban-tasks">
                        <?php 
                        $progress = mysqli_query($conn, "SELECT * FROM tasks WHERE user_id='$user_id' AND status='progress'");
                        while($row = mysqli_fetch_assoc($progress)) { 
                        ?>
                            <div class="kanban-task progress" draggable="true" ondragstart="dragStart(event)" ondragend="dragEnd(event)" id="task<?= $row['id'] ?>">
                                <strong><?= htmlspecialchars($row['title']) ?></strong>
                                <p class="kanban-task-deadline">📅 <?= date('d M Y', strtotime($row['deadline'])) ?></p>
                                <div class="kanban-task-actions">
                                    <a href="../task/update.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">✏️ Edit</a>
                                    <button onclick="deleteTask(<?= $row['id'] ?>)" class="btn btn-sm btn-danger">🗑️ Hapus</button>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <!-- DONE -->
                <div class="kanban-column done" ondrop="drop(event, 'done')" ondragover="allowDrop(event)" ondragleave="dragLeave(event)">
                    <h3>✓ Selesai (<?= $done_count ?>)</h3>
                    <div class="kanban-tasks">
                        <?php 
                        $done = mysqli_query($conn, "SELECT * FROM tasks WHERE user_id='$user_id' AND status='done'");
                        while($row = mysqli_fetch_assoc($done)) { 
                        ?>
                            <div class="kanban-task done" draggable="true" ondragstart="dragStart(event)" ondragend="dragEnd(event)" id="task<?= $row['id'] ?>">
                                <strong><?= htmlspecialchars($row['title']) ?></strong>
                                <p class="kanban-task-deadline">📅 <?= date('d M Y', strtotime($row['deadline'])) ?></p>
                                <div class="kanban-task-actions">
                                    <a href="../task/update.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">✏️ Edit</a>
                                    <button onclick="deleteTask(<?= $row['id'] ?>)" class="btn btn-sm btn-danger">🗑️ Hapus</button>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>