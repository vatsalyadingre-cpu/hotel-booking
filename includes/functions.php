<?php
function sanitize($conn, $data) {
    return mysqli_real_escape_string($conn, trim(htmlspecialchars($data)));
}

function getAllRooms($conn) {
    return mysqli_query($conn, "SELECT * FROM rooms ORDER BY created_at DESC");
}

function getRoomById($conn, $id) {
    $id = (int)$id;
    $result = mysqli_query($conn, "SELECT * FROM rooms WHERE id = $id");
    return mysqli_fetch_assoc($result);
}

function getBookingsByUser($conn, $user_id) {
    $user_id = (int)$user_id;
    return mysqli_query($conn, "
        SELECT b.*, r.room_name, r.room_type, r.price_per_night, r.image
        FROM bookings b
        JOIN rooms r ON b.room_id = r.id
        WHERE b.user_id = $user_id
        ORDER BY b.created_at DESC
    ");
}

function getAllBookings($conn) {
    return mysqli_query($conn, "
        SELECT b.*, r.room_name, r.room_type, u.full_name, u.email
        FROM bookings b
        JOIN rooms r ON b.room_id = r.id
        JOIN users u ON b.user_id = u.id
        ORDER BY b.created_at DESC
    ");
}

function isRoomAvailable($conn, $room_id, $check_in, $check_out) {
    $room_id = (int)$room_id;
    $check_in = mysqli_real_escape_string($conn, $check_in);
    $check_out = mysqli_real_escape_string($conn, $check_out);
    $result = mysqli_query($conn, "
        SELECT id FROM bookings
        WHERE room_id = $room_id
        AND status != 'cancelled'
        AND (
            (check_in <= '$check_in' AND check_out > '$check_in') OR
            (check_in < '$check_out' AND check_out >= '$check_out') OR
            (check_in >= '$check_in' AND check_out <= '$check_out')
        )
    ");
    return mysqli_num_rows($result) === 0;
}

function calculateNights($check_in, $check_out) {
    $d1 = new DateTime($check_in);
    $d2 = new DateTime($check_out);
    return $d1->diff($d2)->days;
}
?>
