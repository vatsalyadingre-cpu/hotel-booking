<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id) {
    // Also cancel any bookings for this room
    mysqli_query($conn, "UPDATE bookings SET status='cancelled' WHERE room_id=$id");
    mysqli_query($conn, "DELETE FROM rooms WHERE id=$id");
}
header("Location: rooms.php?deleted=1");
exit();
?>
