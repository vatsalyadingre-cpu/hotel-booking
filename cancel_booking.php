<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

requireLogin();

$id      = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "SELECT * FROM bookings WHERE id = $id AND user_id = $user_id");
if (mysqli_num_rows($result) === 0) { header("Location: /my_bookings.php"); exit(); }

mysqli_query($conn, "UPDATE bookings SET status = 'cancelled' WHERE id = $id");
header("Location: /hotel_booking/my_bookings.php?cancelled=1");
exit();
?>
