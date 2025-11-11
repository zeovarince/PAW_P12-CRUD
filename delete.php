<?php
include 'db.php';
$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT photo FROM students WHERE id=$id");
$data = mysqli_fetch_assoc($result);
if ($data['photo'] && file_exists('uploads/' . $data['photo'])) {
    unlink('uploads/' . $data['photo']);
}

mysqli_query($conn, "DELETE FROM students WHERE id=$id");
header('Location: index.php');
exit();
?>