<?php
$pageTitle = 'Book Room';
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

requireLogin();

$room_id   = isset($_GET['room_id'])  ? (int)$_GET['room_id']  : (isset($_POST['room_id'])  ? (int)$_POST['room_id']  : 0);
$check_in  = isset($_GET['check_in']) ? $_GET['check_in']  : (isset($_POST['check_in'])  ? $_POST['check_in']  : '');
$check_out = isset($_GET['check_out'])? $_GET['check_out'] : (isset($_POST['check_out']) ? $_POST['check_out'] : '');

$room = getRoomById($conn, $room_id);
if (!$room || !$room['available']) { header("Location: /rooms.php"); exit(); }

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm'])) {
    $check_in  = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $notes     = mysqli_real_escape_string($conn, $_POST['notes'] ?? '');
    $user_id   = $_SESSION['user_id'];

    if (!isRoomAvailable($conn, $room_id, $check_in, $check_out)) {
        $error = 'Sorry, this room is not available for the selected dates.';
    } else {
        $nights = calculateNights($check_in, $check_out);
        $total  = $nights * $room['price_per_night'];
        $ci = mysqli_real_escape_string($conn, $check_in);
        $co = mysqli_real_escape_string($conn, $check_out);
        mysqli_query($conn, "INSERT INTO bookings (user_id, room_id, check_in, check_out, total_price, notes, status)
                             VALUES ($user_id, $room_id, '$ci', '$co', $total, '$notes', 'pending')");
        $success = 'Booking confirmed! We will review and confirm shortly.';
    }
}

$nights = ($check_in && $check_out) ? calculateNights($check_in, $check_out) : 0;
$total  = $nights * $room['price_per_night'];

include 'includes/header.php';
?>

<section class="section-pad">
    <div class="container" style="max-width:700px;">
        <p class="section-label">Reservation</p>
        <h1 style="font-family:var(--font-display);font-size:2.5rem;color:var(--white);margin-bottom:2rem;">
            Confirm <em>Booking</em>
        </h1>

        <?php if ($error): ?>
        <div class="alert-custom alert-error-custom mb-3"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
        <div class="alert-custom alert-success-custom mb-3">
            <?php echo $success; ?> <a href="/my_bookings.php">View bookings →</a>
        </div>
        <?php endif; ?>

        <div class="booking-wrap">
            <div class="room-summary">
                <h4><?php echo htmlspecialchars($room['room_name']); ?></h4>
                <span style="font-size:0.75rem;letter-spacing:0.15em;text-transform:uppercase;color:var(--text-light);"><?php echo htmlspecialchars($room['room_type']); ?></span>
            </div>

            <form method="POST">
                <input type="hidden" name="room_id" value="<?php echo $room_id; ?>">
                <input type="hidden" name="confirm" value="1">
                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label">Check-In</label>
                        <input type="date" id="check_in" name="check_in" class="form-control" value="<?php echo htmlspecialchars($check_in); ?>" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Check-Out</label>
                        <input type="date" id="check_out" name="check_out" class="form-control" value="<?php echo htmlspecialchars($check_out); ?>" required>
                    </div>
                </div>
                <div class="mt-3 mb-3">
                    <label class="form-label">Special Requests (Optional)</label>
                    <textarea name="notes" class="form-control" rows="3" placeholder="Any special requirements..."></textarea>
                </div>

                <div style="background:rgba(201,168,76,0.06);border:1px solid rgba(201,168,76,0.15);border-radius:4px;padding:1.2rem;margin-bottom:1.5rem;">
                    <div class="d-flex justify-content-between mb-1">
                        <span style="color:var(--text-light);font-size:0.85rem;">Rate per night</span>
                        <span>₹<?php echo number_format($room['price_per_night']); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span style="color:var(--text-light);font-size:0.85rem;">Nights</span>
                        <span id="nights_display"><?php echo $nights; ?></span>
                    </div>
                    <hr style="border-color:rgba(201,168,76,0.2);">
                    <div class="d-flex justify-content-between">
                        <strong style="font-family:var(--font-display);font-size:1.1rem;">Total</strong>
                        <strong class="text-gold" style="font-family:var(--font-display);font-size:1.3rem;" id="total_price_display">₹<?php echo number_format($total); ?></strong>
                    </div>
                </div>
                <input type="hidden" id="price_per_night" value="<?php echo $room['price_per_night']; ?>">

                <button type="submit" class="btn-gold w-100">Confirm Reservation</button>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
