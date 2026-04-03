<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

$rooms = mysqli_query($conn, "SELECT * FROM rooms ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rooms | LuxeStay Admin</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="admin-main">
  <div class="admin-topbar">
    <h1>Rooms</h1>
    <a href="add_room.php" class="btn-gold"><i class="bi bi-plus-lg me-1"></i> Add Room</a>
  </div>
  <div class="admin-content">

    <?php if (isset($_GET['deleted'])): ?>
    <div class="alert-success-custom">Room deleted successfully.</div>
    <?php endif; ?>
    <?php if (isset($_GET['toggled'])): ?>
    <div class="alert-success-custom">Room availability updated.</div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h2 class="section-heading">All Rooms</h2>
        <p class="section-sub">Manage your hotel room inventory</p>
      </div>
    </div>

    <div style="overflow-x:auto;">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Image</th>
            <th>Room Name</th>
            <th>Type</th>
            <th>Price / Night</th>
            <th>Capacity</th>
            <th>Size</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while($r = mysqli_fetch_assoc($rooms)): ?>
          <tr>
            <td>
              <img src="<?php echo htmlspecialchars($r['image'] ?: 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=80&q=60'); ?>"
                   style="width:65px;height:48px;object-fit:cover;border-radius:3px;">
            </td>
            <td style="font-family:var(--font-display);font-size:1rem;"><?php echo htmlspecialchars($r['room_name']); ?></td>
            <td style="color:var(--text-light);"><?php echo htmlspecialchars($r['room_type']); ?></td>
            <td class="text-gold">₹<?php echo number_format($r['price_per_night']); ?></td>
            <td><?php echo $r['capacity']; ?> guests</td>
            <td><?php echo $r['size_sqft']; ?> sqft</td>
            <td>
              <span class="badge-<?php echo $r['available'] ? 'confirmed' : 'cancelled'; ?>">
                <?php echo $r['available'] ? 'Available' : 'Unavailable'; ?>
              </span>
            </td>
            <td>
              <div style="display:flex;gap:6px;flex-wrap:wrap;">
                <a href="edit_room.php?id=<?php echo $r['id']; ?>" class="btn-outline-sm"><i class="bi bi-pencil"></i></a>
                <a href="toggle_room.php?id=<?php echo $r['id']; ?>" class="btn-outline-sm"
                   title="<?php echo $r['available'] ? 'Mark Unavailable' : 'Mark Available'; ?>">
                  <i class="bi bi-toggle-<?php echo $r['available'] ? 'on' : 'off'; ?>"></i>
                </a>
                <a href="delete_room.php?id=<?php echo $r['id']; ?>" class="btn-danger-sm"
                   onclick="return confirm('Delete this room permanently?')">
                  <i class="bi bi-trash"></i>
                </a>
              </div>
            </td>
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
