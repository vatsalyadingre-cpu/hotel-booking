<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id) {
    $room = mysqli_fetch_assoc(mysqli_query($conn, "SELECT available FROM rooms WHERE id=$id"));
    $new  = $room['available'] ? 0 : 1;
    mysqli_query($conn, "UPDATE rooms SET available=$new WHERE id=$id");
}
header("Location: rooms.php?toggled=1");
exit();
?>
