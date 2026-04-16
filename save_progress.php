<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

if(isset($_POST['save_progress'])){

    $oldTopic = $_POST['old_topic'];
    $newTopic = $_POST['topic_name'];
    $category = $_POST['category'];
    $status = $_POST['status'];

    $xml = simplexml_load_file("data.xml");

    foreach($xml->topic as $topic){

        if((string)$topic->name == $oldTopic){

            $topic->name = $newTopic;
            $topic->category = $category;
            $topic->status = $status;

            break;
        }
    }

    $xml->asXML("data.xml");

    header("Location: index.php");
}
?>