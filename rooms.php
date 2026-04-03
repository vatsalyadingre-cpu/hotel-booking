<?php
$pageTitle = 'Rooms & Suites';
require_once 'includes/db.php';
require_once 'includes/functions.php';
include 'includes/header.php';

$type_filter = isset($_GET['type']) ? sanitize($conn, $_GET['type']) : '';
$where = "WHERE available = 1";
if ($type_filter) $where .= " AND room_type = '$type_filter'";

$rooms = mysqli_query($conn, "SELECT * FROM rooms $where ORDER BY price_per_night ASC");
$types = mysqli_query($conn, "SELECT DISTINCT room_type FROM rooms WHERE available = 1");
?>

<section class="page-hero">
    <div class="container">
        <p class="section-label">Accommodations</p>
        <h1>Rooms <em>&amp;</em> Suites</h1>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <!-- Filter -->
        <div class="mb-5 text-center">
            <a href="/rooms.php" class="btn-<?php echo !$type_filter ? 'gold' : 'outline-gold'; ?> me-2" style="padding:0.5rem 1.4rem;font-size:0.75rem;">All</a>
            <?php while($t = mysqli_fetch_assoc($types)): ?>
            <a href="/rooms.php?type=<?php echo urlencode($t['room_type']); ?>"
               class="btn-<?php echo $type_filter === $t['room_type'] ? 'gold' : 'outline-gold'; ?> me-2"
               style="padding:0.5rem 1.4rem;font-size:0.75rem;">
               <?php echo htmlspecialchars($t['room_type']); ?>
            </a>
            <?php endwhile; ?>
        </div>

        <div class="row g-4">
            <?php
            $count = 0;
            while($room = mysqli_fetch_assoc($rooms)):
                $count++;
            ?>
            <div class="col-md-4 col-sm-6">
                <div class="room-card">
                    <div class="room-card-img-wrap">
                        <img src="<?php echo htmlspecialchars($room['image'] ?: 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=600&q=80'); ?>"
                             alt="<?php echo htmlspecialchars($room['room_name']); ?>"
                             class="room-card-img">
                    </div>
                    <div class="room-card-body">
                        <p class="room-type-badge"><?php echo htmlspecialchars($room['room_type']); ?></p>
                        <h5><?php echo htmlspecialchars($room['room_name']); ?></h5>
                        <p style="font-size:0.82rem;color:var(--text-light);margin-bottom:1rem;">
                            <?php echo htmlspecialchars(substr($room['description'], 0, 80)); ?>...
                        </p>
                        <div class="room-amenities">
                            <span class="amenity-tag"><i class="bi bi-person"></i> <?php echo $room['capacity']; ?> Guests</span>
                            <span class="amenity-tag"><i class="bi bi-arrows-fullscreen"></i> <?php echo $room['size_sqft']; ?> sqft</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="room-price">₹<?php echo number_format($room['price_per_night']); ?> <span>/ night</span></div>
                            <a href="/room_detail.php?id=<?php echo $room['id']; ?>" class="btn-gold" style="padding:0.5rem 1.4rem;font-size:0.75rem;">Book</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
            <?php if ($count === 0): ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted-gold">No rooms available in this category.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
