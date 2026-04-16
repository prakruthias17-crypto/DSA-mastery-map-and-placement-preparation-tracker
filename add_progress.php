<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

if(isset($_POST['add_progress'])){

    $topicName = $_POST['topic_name'];
    $category = $_POST['category'];
    $status = $_POST['status'];

    $xml = simplexml_load_file("data.xml");

    $newTopic = $xml->addChild("topic");
    $newTopic->addChild("name", $topicName);
    $newTopic->addChild("category", $category);
    $newTopic->addChild("status", $status);

    $xml->asXML("data.xml");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Progress - DSA Tracker</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #141e30, #243b55);
            color: white;
        }

        .container {
            width: 500px;
            margin: 50px auto;
            background: rgba(255,255,255,0.08);
            padding: 30px;
            border-radius: 20px;
            backdrop-filter: blur(12px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 8px;
            font-size: 15px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            outline: none;
            background: rgba(255,255,255,0.15);
            color: white;
            font-size: 15px;
        }

        select option {
            color: black;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 25px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(to right, #00c6ff, #0072ff);
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            transform: scale(1.02);
        }

        .back-btn {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #dcdcdc;
            text-decoration: none;
        }

        .back-btn:hover {
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>➕ Add New Progress</h1>

    <form method="post">

        <label>Topic Name</label>
        <input type="text" name="topic_name" placeholder="Enter Topic Name" required>

        <label>Category</label>
        <select name="category" required>
            <option value="">Select Category</option>
            <option>DSA</option>
            <option>Aptitude</option>
            <option>Core Subject</option>
            <option>Mock Interview</option>
        </select>

        <label>Status</label>
        <select name="status" required>
            <option value="">Select Status</option>
            <option>Not Started</option>
            <option>In Progress</option>
            <option>Done</option>
        </select>

        <button type="submit" name="add_progress">Add Progress</button>
    </form>

    <a href="index.php" class="back-btn">⬅ Back to Dashboard</a>
</div>

</body>
</html>