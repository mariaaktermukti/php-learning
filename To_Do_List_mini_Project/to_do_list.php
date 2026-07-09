<?php
session_start();

// Initialize task list
if (!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = [];
}

// Add Task
if (isset($_POST['add'])) {
    $task = trim($_POST['task']);

    if (!empty($task)) {
        $_SESSION['tasks'][] = [
            "task" => $task,
            "done" => false
        ];
    }

    header("Location: to_do_list.php");
    exit();
}

// Complete Task
if (isset($_GET['complete'])) {
    $id = $_GET['complete'];

    if (isset($_SESSION['tasks'][$id])) {
        $_SESSION['tasks'][$id]['done'] = true;
    }

    header("Location: to_do_list.php");
    exit();
}

// Delete Task
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    if (isset($_SESSION['tasks'][$id])) {
        unset($_SESSION['tasks'][$id]);
        $_SESSION['tasks'] = array_values($_SESSION['tasks']);
    }

    header("Location: to_do_list.php");
    exit();
}

// Clear completed tasks
if (isset($_GET['clear_completed'])) {
    $_SESSION['tasks'] = array_values(array_filter($_SESSION['tasks'], function ($task) {
        return empty($task['done']);
    }));

    header("Location: to_do_list.php");
    exit();
}

$totalTasks = count($_SESSION['tasks']);
$completedTasks = 0;

foreach ($_SESSION['tasks'] as $taskItem) {
    if (!empty($taskItem['done'])) {
        $completedTasks++;
    }
}

$activeTasks = $totalTasks - $completedTasks;
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Flow - Localhost To-Do List</title>

    <style>
        :root{
            --bg-1:#07111f;
            --bg-2:#0f1f33;
            --panel:#0f172a;
            --panel-soft:#13213a;
            --line:rgba(255,255,255,0.10);
            --text:#e5eefc;
            --muted:#94a3b8;
            --accent:#38bdf8;
            --accent-2:#22c55e;
            --danger:#ef4444;
            --shadow:0 24px 70px rgba(2, 6, 23, 0.45);
        }

        *{
            box-sizing:border-box;
        }

        body{
            margin:0;
            min-height:100vh;
            font-family:Arial, Helvetica, sans-serif;
            color:var(--text);
            background:
                radial-gradient(circle at top left, rgba(56, 189, 248, 0.28), transparent 30%),
                radial-gradient(circle at top right, rgba(34, 197, 94, 0.20), transparent 30%),
                linear-gradient(160deg, var(--bg-1), var(--bg-2));
            display:flex;
            align-items:center;
            justify-content:center;
            padding:24px;
        }

        .container{
            width:min(760px, 100%);
            background:rgba(15, 23, 42, 0.92);
            border:1px solid var(--line);
            padding:28px;
            border-radius:24px;
            box-shadow:var(--shadow);
            backdrop-filter:blur(12px);
        }

        .header{
            display:flex;
            flex-wrap:wrap;
            justify-content:space-between;
            gap:16px;
            align-items:flex-start;
            margin-bottom:22px;
        }

        .eyebrow{
            display:inline-flex;
            align-items:center;
            gap:8px;
            padding:8px 12px;
            border-radius:999px;
            background:rgba(56, 189, 248, 0.12);
            border:1px solid rgba(56, 189, 248, 0.25);
            color:var(--accent);
            font-size:12px;
            font-weight:700;
            letter-spacing:0.08em;
            text-transform:uppercase;
        }

        h1{
            margin:14px 0 8px;
            font-size:clamp(32px, 4vw, 46px);
            line-height:1;
        }

        .subtitle{
            margin:0;
            color:var(--muted);
            max-width:52ch;
            line-height:1.6;
        }

        .stats{
            display:grid;
            grid-template-columns:repeat(3, minmax(0, 1fr));
            gap:12px;
            margin:24px 0;
        }

        .stat-card{
            background:linear-gradient(180deg, rgba(19, 33, 58, 0.95), rgba(15, 23, 42, 0.95));
            border:1px solid var(--line);
            border-radius:18px;
            padding:16px;
        }

        .stat-label{
            display:block;
            color:var(--muted);
            font-size:12px;
            text-transform:uppercase;
            letter-spacing:0.08em;
            margin-bottom:10px;
        }

        .stat-value{
            font-size:28px;
            font-weight:700;
        }

        .stat-card.completed .stat-value{ color:var(--accent-2); }
        .stat-card.pending .stat-value{ color:var(--accent); }
        .stat-card.total .stat-value{ color:#f8fafc; }

        .toolbar{
            display:flex;
            flex-wrap:wrap;
            justify-content:space-between;
            gap:12px;
            align-items:center;
            margin:18px 0 14px;
        }

        .task-form{
            display:flex;
            gap:12px;
            flex-wrap:wrap;
            width:100%;
        }

        input[type=text]{
            flex:1 1 320px;
            padding:16px 18px;
            border-radius:16px;
            border:1px solid rgba(148, 163, 184, 0.22);
            background:rgba(2, 6, 23, 0.55);
            color:white;
            outline:none;
            font-size:16px;
            transition:border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }

        input[type=text]::placeholder{
            color:#64748b;
        }

        input[type=text]:focus{
            border-color:rgba(56, 189, 248, 0.6);
            box-shadow:0 0 0 4px rgba(56, 189, 248, 0.14);
            transform:translateY(-1px);
        }

        .btn{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            padding:14px 18px;
            border:none;
            border-radius:14px;
            color:white;
            text-decoration:none;
            cursor:pointer;
            font-weight:700;
            transition:transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
            white-space:nowrap;
        }

        .btn:hover{
            transform:translateY(-1px);
        }

        .btn-primary{
            background:linear-gradient(135deg, #22c55e, #16a34a);
            box-shadow:0 12px 30px rgba(34, 197, 94, 0.28);
        }

        .btn-primary:hover{
            box-shadow:0 16px 34px rgba(34, 197, 94, 0.34);
        }

        .btn-ghost{
            background:rgba(148, 163, 184, 0.12);
            border:1px solid rgba(148, 163, 184, 0.18);
        }

        .btn-ghost:hover{
            background:rgba(148, 163, 184, 0.18);
        }

        .btn-blue{
            background:linear-gradient(135deg, #38bdf8, #0ea5e9);
            box-shadow:0 12px 28px rgba(14, 165, 233, 0.25);
        }

        .btn-danger{
            background:linear-gradient(135deg, #ef4444, #dc2626);
            box-shadow:0 12px 28px rgba(239, 68, 68, 0.22);
        }

        .btn-small{
            padding:10px 14px;
            border-radius:12px;
            font-size:14px;
        }

        .task-list{
            list-style:none;
            padding:0;
            margin:0;
            display:grid;
            gap:12px;
        }

        .task-item{
            background:linear-gradient(180deg, rgba(19, 33, 58, 0.95), rgba(15, 23, 42, 0.98));
            border:1px solid var(--line);
            border-radius:18px;
            padding:16px 18px;
            display:flex;
            justify-content:space-between;
            gap:16px;
            align-items:center;
            transition:transform 0.2s ease, border-color 0.2s ease;
        }

        .task-item:hover{
            transform:translateY(-1px);
            border-color:rgba(56, 189, 248, 0.22);
        }

        .task-text{
            font-size:16px;
            line-height:1.5;
            word-break:break-word;
        }

        .done{
            text-decoration:line-through;
            color:#64748b;
        }

        .task-actions{
            display:flex;
            gap:8px;
            flex-wrap:wrap;
        }

        .empty-state{
            padding:28px;
            border-radius:20px;
            border:1px dashed rgba(148, 163, 184, 0.24);
            background:rgba(2, 6, 23, 0.28);
            color:var(--muted);
            text-align:center;
            line-height:1.7;
        }

        .footer-note{
            margin-top:18px;
            color:#64748b;
            font-size:13px;
            text-align:center;
        }

        .task-actions .btn,
        .toolbar .btn{
            text-decoration:none;
        }

        button{
            font:inherit;
        }

        @media (max-width: 680px){
            .container{
                padding:20px;
                border-radius:20px;
            }

            .stats{
                grid-template-columns:1fr;
            }

            .task-item{
                flex-direction:column;
                align-items:flex-start;
            }

            .task-actions{
                width:100%;
            }

            .task-actions .btn{
                flex:1 1 auto;
            }
        }
    </style>

</head>

<body>

<div class="container">

<div class="header">
    <div>
        <span class="eyebrow">Localhost Task Studio</span>
        <h1>Task Flow</h1>
        <p class="subtitle">A cleaner to-do list for your local PHP setup. Add tasks, mark them complete, and keep the page tidy with a more modern interface.</p>
    </div>
</div>

<div class="stats">
    <div class="stat-card total">
        <span class="stat-label">Total</span>
        <div class="stat-value"><?php echo $totalTasks; ?></div>
    </div>
    <div class="stat-card pending">
        <span class="stat-label">Pending</span>
        <div class="stat-value"><?php echo $activeTasks; ?></div>
    </div>
    <div class="stat-card completed">
        <span class="stat-label">Completed</span>
        <div class="stat-value"><?php echo $completedTasks; ?></div>
    </div>
</div>

<div class="toolbar">
    <form method="post" class="task-form">
        <input
            type="text"
            name="task"
            placeholder="Add a new task..."
            required>

        <button type="submit" name="add" class="btn btn-primary">Add Task</button>
    </form>

    <a class="btn btn-ghost btn-small" href="?clear_completed=1">Clear Completed</a>
</div>

<hr>

<ul class="task-list">

<?php

if (empty($_SESSION['tasks'])) {
?>

<li class="empty-state">
    No tasks yet. Add your first item above and start building momentum.
</li>

<?php
} else {
    foreach ($_SESSION['tasks'] as $index => $t) {

?>

<li class="task-item">

    <span class="task-text <?php echo $t['done'] ? 'done' : ''; ?>">
    <?php echo htmlspecialchars($t['task']); ?>
    </span>

    <div class="task-actions">

    <?php
    if (!$t['done']) {
    ?>

        <a class="btn btn-blue btn-small" href="?complete=<?php echo $index; ?>">Mark Done</a>

    <?php
    }
    ?>

        <a class="btn btn-danger btn-small" href="?delete=<?php echo $index; ?>">Delete</a>

    </div>

</li>

<?php
    }
}
?>

</ul>

<div class="footer-note">
    Built for local PHP practice. Fresh UI, session storage, and a cleaner task workflow.
</div>

</div>

</body>
</html>