<?php
// tasks/view_tasks.php
session_start();
require_once __DIR__ . '/../config/db_connect.php';

$viewer = $_SESSION['user'] ?? null;
if (!$viewer) {
    echo "<p>Please <a href='/intern_portal/auth/login.php'>login</a> to view tasks.</p>";
    return;
}

if ($viewer['role'] === 'admin') {
    $stmt = $pdo->query("SELECT t.*, u.name as intern_name FROM tasks t LEFT JOIN users u ON t.assigned_to = u.id ORDER BY t.deadline ASC");
} else {
    $stmt = $pdo->prepare("SELECT t.*, u.name as intern_name FROM tasks t LEFT JOIN users u ON t.assigned_to = u.id WHERE assigned_to = ? ORDER BY t.deadline ASC");
    $stmt->execute([$viewer['id']]);
}
$tasks = $stmt->fetchAll();
?>

<style>
/* Container */
.container-tasks {
    max-width: 1000px;
    margin: 2rem auto;
    padding: 1rem;
}

/* Table styling with glass effect */
.table {
    width: 100%;
    border-collapse: collapse;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(15px);
    border-radius: 12px;
    overflow: hidden;
    animation: fadeIn 1s ease-out;
}

/* Fade-in animation */
@keyframes fadeIn {
    from {opacity:0; transform: translateY(15px);}
    to {opacity:1; transform: translateY(0);}
}

.table th, .table td {
    padding: 0.8rem 1rem;
    text-align: left;
    color: #fff;
}

.table thead {
    background: rgba(255,255,255,0.12);
    border-bottom: 1px solid rgba(255,255,255,0.2);
}

.table tbody tr {
    border-bottom: 1px solid rgba(255,255,255,0.1);
    transition: transform 0.3s ease, background 0.3s ease;
}

.table tbody tr:hover {
    transform: translateY(-2px);
    background: rgba(255,255,255,0.05);
}

/* Status styling */
.table td:nth-child(3) {
    text-transform: capitalize;
    font-weight: 500;
}

/* Buttons */
.btn {
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color: #fff !important;
    border: none;
    padding: 0.4rem 1rem;
    border-radius: 8px;
    cursor: pointer;
    margin-right: 0.4rem;
    transition: all 0.3s ease;
    font-size: 0.85rem;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(30,82,152,0.3);
}

.btn.ghost {
    background: none;
    border: 2px solid #fff;
    color: #fff !important;
}

.btn.ghost:hover {
    background: #fff;
    color: #1e3c72 !important;
}

/* Responsive adjustments */
@media(max-width: 768px){
    .table th, .table td {
        padding: 0.5rem;
        font-size: 0.85rem;
    }
    .btn {
        margin-top: 0.3rem;
        margin-right: 0.3rem;
    }
}
</style>

<div class="container-tasks">
    <h2 style="color:#fff; margin-bottom:1rem;">Tasks</h2>
    <?php if (empty($tasks)): ?>
        <p style="color:#fff;">No tasks yet.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Assigned To</th>
                    <th>Status</th>
                    <th>Deadline</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($tasks as $t): ?>
                    <tr>
                        <td><?=htmlspecialchars($t['title'])?></td>
                        <td><?=htmlspecialchars($t['intern_name'] ?? '—')?></td>
                        <td><?=htmlspecialchars($t['status'])?></td>
                        <td><?=htmlspecialchars($t['deadline'])?></td>
                        <td class="actions">
                            <?php if ($viewer['role'] === 'admin'): ?>
                                <a href="/intern_portal/tasks/edit_task.php?id=<?=$t['id']?>" class="btn ghost">Edit</a>
                                <a href="/intern_portal/tasks/delete_task.php?id=<?=$t['id']?>" onclick="return confirm('Delete this task?')" class="btn" style="background:#ef4444">Delete</a>
                            <?php endif; ?>
                            <a href="/intern_portal/logs/add_log.php?task_id=<?=$t['id']?>" class="btn">Add Log</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
