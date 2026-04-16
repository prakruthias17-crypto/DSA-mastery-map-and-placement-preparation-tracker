<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

if(isset($_GET['topic'])){

    $topicName = $_GET['topic'];

    $xml = simplexml_load_file("data.xml");

    $index = 0;

    foreach($xml->topic as $topic){
        if((string)$topic->name == $topicName){
            unset($xml->topic[$index]);
            break;
        }
        $index++;
    }

    $xml->asXML("data.xml");

    header("Location: index.php");
}
?>