<?php
$pageTitle = 'My Bookings';
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

requireLogin();

$bookings = getBookingsByUser($conn, $_SESSION['user_id']);
include 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <p class="section-label">Your Account</p>
        <h1>My <em>Bookings</em></h1>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <?php if (isset($_GET['cancelled'])): ?>
        <div class="alert-custom alert-success-custom mb-4">Booking cancelled successfully.</div>
        <?php endif; ?>

        <?php $count = 0; while($b = mysqli_fetch_assoc($bookings)): $count++; ?>
        <div class="booking-wrap mb-4" style="display:flex;gap:1.5rem;align-items:start;flex-wrap:wrap;">
            <img src="<?php echo htmlspecialchars($b['image'] ?: 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=300&q=80'); ?>"
                 alt="" style="width:160px;height:120px;object-fit:cover;border-radius:4px;flex-shrink:0;">
            <div style="flex:1;min-width:200px;">
                <div style="font-size:0.7rem;letter-spacing:0.2em;text-transform:uppercase;color:var(--gold);"><?php echo htmlspecialchars($b['room_type']); ?></div>
                <h4 style="font-family:var(--font-display);color:var(--white);margin-bottom:0.5rem;"><?php echo htmlspecialchars($b['room_name']); ?></h4>
                <div style="display:flex;gap:2rem;flex-wrap:wrap;font-size:0.82rem;color:var(--text-light);margin-bottom:0.8rem;">
                    <span><i class="bi bi-calendar3 text-gold"></i> <?php echo date('d M Y', strtotime($b['check_in'])); ?></span>
                    <span><i class="bi bi-arrow-right text-gold"></i> <?php echo date('d M Y', strtotime($b['check_out'])); ?></span>
                    <span><i class="bi bi-currency-rupee text-gold"></i> <?php echo number_format($b['total_price']); ?></span>
                </div>
                <span class="badge-<?php echo $b['status']; ?>"><?php echo ucfirst($b['status']); ?></span>
            </div>
            <?php if ($b['status'] !== 'cancelled'): ?>
            <div>
                <a href="/cancel_booking.php?id=<?php echo $b['id']; ?>" class="btn-outline-gold"
                   style="padding:0.4rem 1rem;font-size:0.75rem;"
                   onclick="return confirm('Cancel this booking?')">Cancel</a>
            </div>
            <?php endif; ?>
        </div>
        <?php endwhile; ?>

        <?php if ($count === 0): ?>
        <div class="text-center py-5">
            <i class="bi bi-calendar-x" style="font-size:3rem;color:var(--text-light);"></i>
            <p style="color:var(--text-light);margin-top:1rem;">No bookings yet.</p>
            <a href="/rooms.php" class="btn-gold mt-3">Browse Rooms</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
