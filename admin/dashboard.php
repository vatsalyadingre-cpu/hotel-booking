<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

$totalRooms    = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM rooms"))[0];
$totalBookings = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM bookings"))[0];
$totalUsers    = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM users WHERE role='customer'"))[0];
$revenue       = mysqli_fetch_row(mysqli_query($conn,"SELECT COALESCE(SUM(total_price),0) FROM bookings WHERE status='confirmed'"))[0];
$pendingCount  = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM bookings WHERE status='pending'"))[0];

$recentBookings = mysqli_query($conn,
  "SELECT b.*, r.room_name, u.full_name, u.email
   FROM bookings b
   JOIN rooms r ON b.room_id = r.id
   JOIN users u ON b.user_id = u.id
   ORDER BY b.created_at DESC LIMIT 8"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard | LuxeStay Admin</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="admin-main">
  <div class="admin-topbar">
    <h1>Dashboard</h1>
    <span class="user-info"><i class="bi bi-person-circle me-1"></i> <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
  </div>
  <div class="admin-content">

    <!-- STAT CARDS -->
    <div class="row g-4 mb-5">
      <div class="col-xl-3 col-md-6">
        <div class="stat-card">
          <div class="stat-icon"><i class="bi bi-door-open"></i></div>
          <div class="stat-value"><?php echo $totalRooms; ?></div>
          <div class="stat-label">Total Rooms</div>
        </div>
      </div>
      <div class="col-xl-3 col-md-6">
        <div class="stat-card">
          <div class="stat-icon"><i class="bi bi-calendar-check"></i></div>
          <div class="stat-value"><?php echo $totalBookings; ?></div>
          <div class="stat-label">Total Bookings</div>
        </div>
      </div>
      <div class="col-xl-3 col-md-6">
        <div class="stat-card">
          <div class="stat-icon"><i class="bi bi-people"></i></div>
          <div class="stat-value"><?php echo $totalUsers; ?></div>
          <div class="stat-label">Registered Guests</div>
        </div>
      </div>
      <div class="col-xl-3 col-md-6">
        <div class="stat-card">
          <div class="stat-icon"><i class="bi bi-currency-rupee"></i></div>
          <div class="stat-value" style="font-size:1.6rem;">₹<?php echo number_format($revenue); ?></div>
          <div class="stat-label">Confirmed Revenue</div>
        </div>
      </div>
    </div>

    <?php if ($pendingCount > 0): ?>
    <div class="alert-error-custom mb-4" style="background:rgba(255,193,7,0.1);color:#ffc107;border-left-color:#ffc107;">
      <i class="bi bi-exclamation-triangle me-2"></i>
      You have <strong><?php echo $pendingCount; ?></strong> pending booking(s) awaiting review.
      <a href="bookings.php" style="color:#ffc107;text-decoration:underline;margin-left:8px;">Review now →</a>
    </div>
    <?php endif; ?>

    <!-- RECENT BOOKINGS TABLE -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h2 class="section-heading">Recent Bookings</h2>
        <p class="section-sub">Latest reservations across all rooms</p>
      </div>
      <a href="bookings.php" class="btn-outline-sm">View All</a>
    </div>

    <div style="overflow-x:auto;">
      <table class="admin-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Guest</th>
            <th>Room</th>
            <th>Check-In</th>
            <th>Check-Out</th>
            <th>Total</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php while($b = mysqli_fetch_assoc($recentBookings)): ?>
          <tr>
            <td style="color:var(--text-light);"><?php echo $b['id']; ?></td>
            <td>
              <?php echo htmlspecialchars($b['full_name']); ?>
              <br><small style="color:var(--text-light);font-size:0.75rem;"><?php echo htmlspecialchars($b['email']); ?></small>
            </td>
            <td><?php echo htmlspecialchars($b['room_name']); ?></td>
            <td><?php echo date('d M Y', strtotime($b['check_in'])); ?></td>
            <td><?php echo date('d M Y', strtotime($b['check_out'])); ?></td>
            <td class="text-gold">₹<?php echo number_format($b['total_price']); ?></td>
            <td><span class="badge-<?php echo $b['status']; ?>"><?php echo ucfirst($b['status']); ?></span></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
