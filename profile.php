<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$xml = simplexml_load_file("data.xml");

$total = count($xml->topic);
$done = 0;
$inProgress = 0;
$notStarted = 0;

foreach($xml->topic as $t){
    if($t->status == "Done"){
        $done++;
    }
    elseif($t->status == "In Progress"){
        $inProgress++;
    }
    else{
        $notStarted++;
    }
}

$readiness = ($total > 0) ? round(($done / $total) * 100) : 0;

if($readiness <= 30){
    $level = "Beginner";
}
elseif($readiness <= 60){
    $level = "Improving";
}
elseif($readiness <= 80){
    $level = "Almost Ready";
}
else{
    $level = "Placement Ready";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile - DSA Tracker</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #141e30, #243b55);
            color: white;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(12px);
            padding-top: 30px;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 40px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 15px 25px;
            margin: 10px;
            border-radius: 10px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.15);
        }

        .logout-btn {
            margin: 20px;
            padding: 12px 20px;
            background: #ff4b5c;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            width: 80%;
        }

        .main {
            margin-left: 260px;
            padding: 30px;
        }

        .profile-box {
            background: rgba(255,255,255,0.08);
            padding: 30px;
            border-radius: 20px;
            text-align: center;
            margin-bottom: 30px;
        }

        .avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(to right, #00c6ff, #0072ff);
            border-radius: 50%;
            margin: auto;
            font-size: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 30px;
        }

        .card {
            background: rgba(255,255,255,0.08);
            padding: 20px;
            border-radius: 15px;
            text-align: center;
        }

        .card h2 {
            margin: 10px 0;
            font-size: 32px;
        }

        .progress-box {
            background: rgba(255,255,255,0.08);
            padding: 30px;
            border-radius: 20px;
            margin-top: 30px;
        }

        .progress-bg {
            width: 100%;
            height: 25px;
            background: rgba(255,255,255,0.15);
            border-radius: 20px;
            overflow: hidden;
            margin-top: 15px;
        }

        .progress-bar {
            width: <?php echo $readiness; ?>%;
            height: 100%;
            background: linear-gradient(to right, #00c6ff, #0072ff);
        }

        .badges {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 30px;
        }

        .badge {
            background: rgba(255,255,255,0.08);
            padding: 12px 20px;
            border-radius: 12px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>📘 DSA Tracker</h2>

    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="index.php">📚 Manage Topics</a>
    <a href="add_progress.php">➕ Add Progress</a>
    <a href="profile.php">👤 Profile</a>

    <form action="logout.php" method="post">
        <button class="logout-btn">Logout</button>
    </form>
</div>

<div class="main">

    <div class="profile-box">
        <div class="avatar">
            <?php echo strtoupper(substr($_SESSION['user'],0,1)); ?>
        </div>

        <h1><?php echo $_SESSION['user']; ?></h1>
        <p>Placement Preparation Tracker User</p>
    </div>

    <div class="stats">
        <div class="card">
            <h3>Total Topics</h3>
            <h2><?php echo $total; ?></h2>
        </div>

        <div class="card">
            <h3>Completed</h3>
            <h2><?php echo $done; ?></h2>
        </div>

        <div class="card">
            <h3>In Progress</h3>
            <h2><?php echo $inProgress; ?></h2>
        </div>

        <div class="card">
            <h3>Not Started</h3>
            <h2><?php echo $notStarted; ?></h2>
        </div>
    </div>

    <div class="progress-box">
        <h2>🎯 Placement Readiness Score</h2>
        <h1><?php echo $readiness; ?>%</h1>
        <p>Current Level: <?php echo $level; ?></p>

        <div class="progress-bg">
            <div class="progress-bar"></div>
        </div>
    </div>

    <div class="badges">
        <div class="badge">🏅 Beginner</div>
        <div class="badge">🔥 Consistent Learner</div>
        <div class="badge">📘 DSA Explorer</div>
        <div class="badge">🚀 Placement Ready</div>
    </div>

</div>

</body>
</html>