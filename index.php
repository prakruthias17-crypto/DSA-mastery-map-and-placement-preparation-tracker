<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$xml = simplexml_load_file("data.xml");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Topics - DSA Tracker</title>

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

        .main {
            margin-left: 260px;
            padding: 30px;
        }

        h1 {
            margin-bottom: 20px;
        }

        #searchInput {
            width: 300px;
            padding: 12px;
            border: none;
            border-radius: 10px;
            outline: none;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            overflow: hidden;
        }

        th {
            background: rgba(255,255,255,0.12);
            padding: 15px;
            font-size: 16px;
        }

        td {
            padding: 15px;
            text-align: center;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        tr:hover {
            background: rgba(255,255,255,0.05);
        }

        select {
            padding: 8px;
            border: none;
            border-radius: 8px;
            outline: none;
        }

        button {
            padding: 8px 12px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(to right, #00c6ff, #0072ff);
            color: white;
            cursor: pointer;
        }

        button:hover {
            opacity: 0.9;
        }

        .done {
            color: #00ff9d;
            font-weight: bold;
        }

        .progress-status {
            color: #ffd166;
            font-weight: bold;
        }

        .not-started {
            color: #ff6b6b;
            font-weight: bold;
        }

        .delete-btn {
            text-decoration: none;
            background: #ff4b5c;
            color: white;
            padding: 8px 12px;
            border-radius: 8px;
        }

        .delete-btn:hover {
            background: #e63946;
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
    <h1>📚 Manage Topics</h1>

    <input type="text" id="searchInput" placeholder="Search Topic...">

    <table>
        <tr>
            <th>Topic</th>
            <th>Category</th>
            <th>Status</th>
            <th>Update</th>
            <th>Delete</th>
        </tr>

        <?php foreach($xml->topic as $t) { ?>
        <tr>
            <td><?php echo $t->name; ?></td>
            <td><?php echo $t->category; ?></td>

            <td class="
            <?php 
            if($t->status == 'Done') echo 'done';
            elseif($t->status == 'In Progress') echo 'progress-status';
            else echo 'not-started';
            ?>">
                <?php echo $t->status; ?>
            </td>

            <td>
                <form method="post" action="update.php">
                    <input type="hidden" name="topic" value="<?php echo $t->name; ?>">

                    <select name="status">
                        <option>Not Started</option>
                        <option>In Progress</option>
                        <option>Done</option>
                    </select>

                    <button type="submit">Update</button>
                </form>
            </td>

            <td>
                <a class="delete-btn"
                   href="delete.php?topic=<?php echo $t->name; ?>"
                   onclick="return confirm('Are you sure you want to delete this topic?')">
                   Delete
                </a>
            </td>
        </tr>
        <?php } ?>

    </table>
</div>

<script>
document.getElementById("searchInput").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("table tr");

    rows.forEach((row, index) => {
        if(index === 0) return;

        let text = row.innerText.toLowerCase();

        if(text.includes(filter)){
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
});
</script>

</body>
</html>