<?php
$xml = simplexml_load_file("data.xml");

$topic = $_POST['topic'];
$status = $_POST['status'];

foreach ($xml->topic as $t) {
    if ($t->name == $topic) {
        $t->status = $status;
    }
}

$xml->asXML("data.xml");

header("Location: index.php");
?>