<?php
$pageTitle = 'Welcome';
require_once 'includes/db.php';
require_once 'includes/functions.php';
include 'includes/header.php';

$featuredRooms = mysqli_query($conn, "SELECT * FROM rooms WHERE available = 1 ORDER BY price_per_night DESC LIMIT 3");
?>

<!-- HERO -->
<section class="hero">
    <div class="container position-relative" style="z-index:2">
        <p class="hero-eyebrow">Chennai's Most Exclusive Address</p>
        <h1>Discover <em>Refined</em><br>Luxury Living</h1>
        <p>Where timeless elegance meets contemporary comfort — crafted for the discerning traveller.</p>
        <a href="/hotel_booking/rooms.php" class="btn-gold me-3">Explore Rooms</a>
        <a href="/hotel_booking/register.php" class="btn-outline-gold">Book Now</a>
    </div>
</section>

<!-- FEATURES -->
<section class="features-strip">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="feature-item">
                    <div class="feature-icon"><i class="bi bi-shield-check"></i></div>
                    <h6>Best Rate Guarantee</h6>
                    <p>Always the best price, always direct.</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="feature-item">
                    <div class="feature-icon"><i class="bi bi-wifi"></i></div>
                    <h6>Free High-Speed Wi-Fi</h6>
                    <p>Blazing fast in every corner.</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="feature-item">
                    <div class="feature-icon"><i class="bi bi-cup-hot"></i></div>
                    <h6>Gourmet Breakfast</h6>
                    <p>Start every morning in style.</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="feature-item">
                    <div class="feature-icon"><i class="bi bi-headset"></i></div>
                    <h6>24/7 Concierge</h6>
                    <p>Your needs, our priority, always.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FEATURED ROOMS -->
<section class="section-pad">
    <div class="container">
        <div class="text-center mb-5">
            <p class="section-label">Accommodations</p>
            <h2 class="section-title">Our <em>Finest</em> Rooms</h2>
            <div class="divider-gold"></div>
        </div>
        <div class="row g-4">
            <?php while($room = mysqli_fetch_assoc($featuredRooms)): ?>
            <div class="col-md-4">
                <div class="room-card">
                    <div class="room-card-img-wrap">
                        <img src="<?php echo htmlspecialchars($room['image'] ?: 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=600&q=80'); ?>"
                             alt="<?php echo htmlspecialchars($room['room_name']); ?>"
                             class="room-card-img">
                    </div>
                    <div class="room-card-body">
                        <p class="room-type-badge"><?php echo htmlspecialchars($room['room_type']); ?></p>
                        <h5><?php echo htmlspecialchars($room['room_name']); ?></h5>
                        <div class="room-amenities">
                            <span class="amenity-tag"><i class="bi bi-person"></i> <?php echo $room['capacity']; ?> Guests</span>
                            <span class="amenity-tag"><i class="bi bi-arrows-fullscreen"></i> <?php echo $room['size_sqft']; ?> sqft</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="room-price">₹<?php echo number_format($room['price_per_night']); ?> <span>/ night</span></div>
                            <a href="/room_detail.php?id=<?php echo $room['id']; ?>" class="btn-outline-gold" style="padding:0.5rem 1.2rem;font-size:0.75rem;">View</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <div class="text-center mt-5">
            <a href="/hotel_booking/rooms.php" class="btn-gold">View All Rooms</a>
        </div>
    </div>
</section>

<!-- QUOTE STRIP -->
<section style="background:rgba(201,168,76,0.06);border-top:1px solid rgba(201,168,76,0.1);border-bottom:1px solid rgba(201,168,76,0.1);padding:70px 0;text-align:center;">
    <div class="container">
        <p style="font-family:var(--font-display);font-size:clamp(1.4rem,3vw,2.2rem);color:var(--cream);font-style:italic;max-width:700px;margin:auto;line-height:1.5;">
            "Luxury is not about the price — it's about the experience of being truly cared for."
        </p>
        <p style="color:var(--gold);font-size:0.75rem;letter-spacing:0.2em;text-transform:uppercase;margin-top:1.5rem;">LuxeStay Philosophy</p>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
