<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

// Handle approve / cancel actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $bid    = (int)$_GET['id'];
    $action = $_GET['action'];
    if ($action === 'confirm') {
        mysqli_query($conn, "UPDATE bookings SET status='confirmed' WHERE id=$bid");
    } elseif ($action === 'cancel') {
        mysqli_query($conn, "UPDATE bookings SET status='cancelled' WHERE id=$bid");
    }
    header("Location: bookings.php?updated=1");
    exit();
}

// Optional filter
$filter = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$where  = $filter ? "WHERE b.status='$filter'" : '';

$bookings = mysqli_query($conn,
    "SELECT b.*, r.room_name, r.room_type, u.full_name, u.email, u.phone
     FROM bookings b
     JOIN rooms r ON b.room_id = r.id
     JOIN users u ON b.user_id = u.id
     $where
     ORDER BY b.created_at DESC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bookings | LuxeStay Admin</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="admin-main">
  <div class="admin-topbar">
    <h1>Bookings</h1>
  </div>
  <div class="admin-content">

    <?php if (isset($_GET['updated'])): ?>
    <div class="alert-success-custom mb-3">Booking status updated.</div>
    <?php endif; ?>

    <!-- Filter tabs -->
    <div style="display:flex;gap:8px;margin-bottom:1.5rem;flex-wrap:wrap;">
      <?php foreach([''=>'All','pending'=>'Pending','confirmed'=>'Confirmed','cancelled'=>'Cancelled'] as $val=>$label): ?>
      <a href="bookings.php<?php echo $val?"?status=$val":''; ?>"
         style="padding:0.4rem 1rem;font-size:0.75rem;letter-spacing:0.1em;text-transform:uppercase;border-radius:4px;text-decoration:none;
                <?php echo $filter===$val ? 'background:var(--gold);color:var(--dark);' : 'border:1px solid rgba(201,168,76,0.3);color:var(--text-light);'; ?>">
        <?php echo $label; ?>
      </a>
      <?php endforeach; ?>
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
            <th>Nights</th>
            <th>Total</th>
            <th>Notes</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $count = 0;
          while($b = mysqli_fetch_assoc($bookings)):
            $count++;
            $nights = (new DateTime($b['check_in']))->diff(new DateTime($b['check_out']))->days;
          ?>
          <tr>
            <td style="color:var(--text-light);"><?php echo $b['id']; ?></td>
            <td>
              <strong><?php echo htmlspecialchars($b['full_name']); ?></strong>
              <br><small style="color:var(--text-light);font-size:0.72rem;"><?php echo htmlspecialchars($b['email']); ?></small>
              <?php if ($b['phone']): ?>
              <br><small style="color:var(--text-light);font-size:0.72rem;"><?php echo htmlspecialchars($b['phone']); ?></small>
              <?php endif; ?>
            </td>
            <td>
              <?php echo htmlspecialchars($b['room_name']); ?>
              <br><small style="color:var(--text-light);font-size:0.72rem;"><?php echo htmlspecialchars($b['room_type']); ?></small>
            </td>
            <td><?php echo date('d M Y', strtotime($b['check_in'])); ?></td>
            <td><?php echo date('d M Y', strtotime($b['check_out'])); ?></td>
            <td style="text-align:center;"><?php echo $nights; ?></td>
            <td class="text-gold">₹<?php echo number_format($b['total_price']); ?></td>
            <td style="max-width:140px;font-size:0.78rem;color:var(--text-light);">
              <?php echo $b['notes'] ? htmlspecialchars(substr($b['notes'],0,60)) . (strlen($b['notes'])>60?'...':'') : '—'; ?>
            </td>
            <td><span class="badge-<?php echo $b['status']; ?>"><?php echo ucfirst($b['status']); ?></span></td>
            <td>
              <?php if ($b['status'] === 'pending'): ?>
              <div style="display:flex;gap:5px;">
                <a href="bookings.php?action=confirm&id=<?php echo $b['id']; ?>" class="btn-success-sm" title="Confirm">
                  <i class="bi bi-check-lg"></i>
                </a>
                <a href="bookings.php?action=cancel&id=<?php echo $b['id']; ?>" class="btn-danger-sm"
                   onclick="return confirm('Cancel this booking?')" title="Cancel">
                  <i class="bi bi-x-lg"></i>
                </a>
              </div>
              <?php elseif ($b['status'] === 'confirmed'): ?>
              <a href="bookings.php?action=cancel&id=<?php echo $b['id']; ?>" class="btn-danger-sm"
                 onclick="return confirm('Cancel this confirmed booking?')">Cancel</a>
              <?php else: ?>
              <span style="color:var(--text-light);font-size:0.75rem;">—</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endwhile; ?>
          <?php if ($count === 0): ?>
          <tr><td colspan="10" style="text-align:center;padding:3rem;color:var(--text-light);">No bookings found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
