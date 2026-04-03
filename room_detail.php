<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$room = getRoomById($conn, $id);
if (!$room) { header("Location: /rooms.php"); exit(); }

$pageTitle = htmlspecialchars($room['room_name']);
include 'includes/header.php';
?>

<section class="section-pad">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7">
                <img src="<?php echo htmlspecialchars($room['image'] ?: 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=900&q=80'); ?>"
                     alt="<?php echo htmlspecialchars($room['room_name']); ?>"
                     class="room-detail-img mb-4">
                <p class="section-label"><?php echo htmlspecialchars($room['room_type']); ?></p>
                <h1 style="font-family:var(--font-display);font-size:2.8rem;color:var(--white);margin-bottom:1rem;">
                    <?php echo htmlspecialchars($room['room_name']); ?>
                </h1>
                <p style="color:var(--text-light);line-height:1.8;"><?php echo nl2br(htmlspecialchars($room['description'])); ?></p>
                <div class="row mt-4">
                    <div class="col-4 text-center" style="border-right:1px solid rgba(201,168,76,0.15);">
                        <i class="bi bi-person text-gold" style="font-size:1.5rem;"></i>
                        <p style="font-size:0.75rem;color:var(--text-light);margin-top:0.3rem;">Up to <?php echo $room['capacity']; ?> Guests</p>
                    </div>
                    <div class="col-4 text-center" style="border-right:1px solid rgba(201,168,76,0.15);">
                        <i class="bi bi-arrows-fullscreen text-gold" style="font-size:1.5rem;"></i>
                        <p style="font-size:0.75rem;color:var(--text-light);margin-top:0.3rem;"><?php echo $room['size_sqft']; ?> sq.ft</p>
                    </div>
                    <div class="col-4 text-center">
                        <i class="bi bi-eye text-gold" style="font-size:1.5rem;"></i>
                        <p style="font-size:0.75rem;color:var(--text-light);margin-top:0.3rem;">City / Garden View</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="booking-wrap" style="position:sticky;top:90px;">
                    <div class="room-summary">
                        <h4><?php echo htmlspecialchars($room['room_name']); ?></h4>
                        <div class="price-big mt-2">₹<?php echo number_format($room['price_per_night']); ?> <small>/ night</small></div>
                    </div>

                    <?php if (!isLoggedIn()): ?>
                    <div class="alert-custom alert-error-custom mb-3">
                        Please <a href="/login.php" class="text-gold">login</a> to book this room.
                    </div>
                    <?php elseif ($room['available'] == 0): ?>
                    <div class="alert-custom alert-error-custom mb-3">This room is currently unavailable.</div>
                    <?php else: ?>
                    <form method="GET" action="/booking.php">
                        <input type="hidden" name="room_id" value="<?php echo $room['id']; ?>">
                        <div class="mb-3">
                            <label class="form-label">Check-In Date</label>
                            <input type="date" id="check_in" name="check_in" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Check-Out Date</label>
                            <input type="date" id="check_out" name="check_out" class="form-control" required>
                        </div>
                        <div id="nights_display" style="font-size:0.82rem;color:var(--text-light);margin-bottom:0.5rem;"></div>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span style="font-size:0.85rem;color:var(--text-light);">Estimated Total</span>
                            <span id="total_price_display" class="text-gold" style="font-family:var(--font-display);font-size:1.6rem;">—</span>
                        </div>
                        <input type="hidden" id="price_per_night" value="<?php echo $room['price_per_night']; ?>">
                        <button type="submit" class="btn-gold w-100">Reserve This Room</button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
