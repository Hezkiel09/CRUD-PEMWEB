<?php
include_once '../Database/conn.php';

$id = $_POST['id'];
$title = addslashes(trim($_POST['title']));
$content = addslashes(trim($_POST['content']));

if (!$title || !$content) {
    header("Location: edit.php?id=$id&invalid=1");
    exit;
}

$sql = "UPDATE post SET title = '$title', content = '$content' WHERE id = $id";
$mysqli->query($sql);

header('Location: .');
exit;
