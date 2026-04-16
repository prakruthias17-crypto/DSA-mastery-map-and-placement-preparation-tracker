<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$xml = simplexml_load_file("data.xml");

$total = count($xml->topic);
$done = 0;
$progressTopics = 0;
$notStarted = 0;

foreach($xml->topic as $t){
    if($t->status == "Done"){
        $done++;
    }
    elseif($t->status == "In Progress"){
        $progressTopics++;
    }
    else{
        $notStarted++;
    }
}

$progress = ($total > 0) ? ($done / $total) * 100 : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - DSA Tracker</title>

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
            box-shadow: 4px 0 10px rgba(0,0,0,0.2);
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

        .main {
            margin-left: 260px;
            padding: 30px;
        }

        .welcome-box {
            background: rgba(255,255,255,0.08);
            padding: 25px;
            border-radius: 20px;
            margin-bottom: 30px;
            backdrop-filter: blur(10px);
        }

        .cards {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .card {
            flex: 1;
            min-width: 200px;
            background: rgba(255,255,255,0.1);
            padding: 20px;
            border-radius: 20px;
            text-align: center;
            backdrop-filter: blur(8px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            margin-bottom: 10px;
            color: #dcdcdc;
        }

        .card h1 {
            margin: 0;
            font-size: 35px;
        }

        .progress-section {
            margin-top: 40px;
            background: rgba(255,255,255,0.08);
            padding: 25px;
            border-radius: 20px;
        }

        .progress-bar-bg {
            width: 100%;
            height: 25px;
            background: rgba(255,255,255,0.15);
            border-radius: 30px;
            overflow: hidden;
            margin-top: 15px;
        }

        .progress-bar {
            height: 100%;
            width: <?php echo $progress; ?>%;
            background: linear-gradient(to right, #00c6ff, #0072ff);
            border-radius: 30px;
        }

        .tips-box {
            margin-top: 40px;
            background: rgba(255,255,255,0.08);
            padding: 25px;
            border-radius: 20px;
        }

        .tips-box ul {
            line-height: 2;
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

        .logout-btn:hover {
            background: #e63946;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>📘 DSA Tracker</h2>

    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="index.php">📚 Manage Topics</a>
    <a href="#">📈 Progress Report</a>
    <a href="#">👤 Profile</a>

</div>

<div class="main">

    <div class="welcome-box">
        <h1>Welcome, <?php echo $_SESSION['user']; ?> 👋</h1>
        <p>Track your DSA preparation, placement subjects and improve your progress daily.</p>
    </div>

    <div class="cards">
        <div class="card">
            <h3>Total Topics</h3>
            <h1><?php echo $total; ?></h1>
        </div>

        <div class="card">
            <h3>Completed</h3>
            <h1><?php echo $done; ?></h1>
        </div>

        <div class="card">
            <h3>In Progress</h3>
            <h1><?php echo $progressTopics; ?></h1>
        </div>

        <div class="card">
            <h3>Not Started</h3>
            <h1><?php echo $notStarted; ?></h1>
        </div>
    </div>

    <div class="progress-section">
        <h2>📊 Overall Progress</h2>
        <p>You have completed <?php echo round($progress); ?>% of your preparation journey.</p>

        <div class="progress-bar-bg">
            <div class="progress-bar"></div>
        </div>
    </div>
    
    <div class="tips-box">
        <h2>💡 Daily Placement Tips</h2>
        <ul>
            <li>Practice at least 2 coding problems daily.</li>
            <li>Revise one aptitude topic every day.</li>
            <li>Spend time on CS core subjects like OS, DBMS, CN.</li>
            <li>Attend mock interviews weekly.</li>
            <li>Update your resume and LinkedIn profile regularly.</li>
        </ul>
    </div>
</div>

<p style="color:#dcdcdc; font-size:16px;">
    Today: <?php echo date("d M Y"); ?>
</p>

</body>
</html>