<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

$id   = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$room = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM rooms WHERE id=$id"));
if (!$room) { header("Location: rooms.php"); exit(); }

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = mysqli_real_escape_string($conn, trim($_POST['room_name']));
    $type  = mysqli_real_escape_string($conn, $_POST['room_type']);
    $desc  = mysqli_real_escape_string($conn, trim($_POST['description']));
    $price = (float)$_POST['price_per_night'];
    $cap   = (int)$_POST['capacity'];
    $size  = (int)$_POST['size_sqft'];
    $img   = mysqli_real_escape_string($conn, trim($_POST['image']));
    $avail = (int)$_POST['available'];

    if (!$name || !$price) {
        $error = 'Room name and price are required.';
    } else {
        mysqli_query($conn,
            "UPDATE rooms SET
             room_name='$name', room_type='$type', description='$desc',
             price_per_night=$price, capacity=$cap, size_sqft=$size,
             image='$img', available=$avail
             WHERE id=$id"
        );
        $success = 'Room updated successfully!';
        $room = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM rooms WHERE id=$id"));
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Room | LuxeStay Admin</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="admin-main">
  <div class="admin-topbar">
    <h1>Edit Room</h1>
    <a href="rooms.php" class="btn-outline-sm"><i class="bi bi-arrow-left me-1"></i> Back</a>
  </div>
  <div class="admin-content">
    <?php if ($error):   ?><div class="alert-error-custom"><?php echo $error; ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert-success-custom"><?php echo $success; ?></div><?php endif; ?>

    <div class="admin-form-card">
      <h2 class="section-heading mb-1">Edit: <?php echo htmlspecialchars($room['room_name']); ?></h2>
      <p class="section-sub">Update the room information below</p>

      <form method="POST">
        <div class="row g-3">
          <div class="col-md-8">
            <label class="form-label">Room Name *</label>
            <input type="text" name="room_name" class="form-control" value="<?php echo htmlspecialchars($room['room_name']); ?>" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Room Type</label>
            <select name="room_type" class="form-select">
              <?php foreach(['Standard','Deluxe','Suite','Presidential Suite'] as $t): ?>
              <option value="<?php echo $t; ?>" <?php echo $room['room_type']==$t?'selected':''; ?>><?php echo $t; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($room['description']); ?></textarea>
          </div>
          <div class="col-md-4">
            <label class="form-label">Price per Night (₹) *</label>
            <input type="number" name="price_per_night" class="form-control" value="<?php echo $room['price_per_night']; ?>" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Capacity (Guests)</label>
            <input type="number" name="capacity" class="form-control" min="1" max="20" value="<?php echo $room['capacity']; ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label">Size (sqft)</label>
            <input type="number" name="size_sqft" class="form-control" value="<?php echo $room['size_sqft']; ?>">
          </div>
          <div class="col-md-8">
            <label class="form-label">Image URL</label>
            <input type="text" name="image" id="imageUrl" class="form-control" value="<?php echo htmlspecialchars($room['image']); ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label">Availability</label>
            <select name="available" class="form-select">
              <option value="1" <?php echo $room['available']==1?'selected':''; ?>>Available</option>
              <option value="0" <?php echo $room['available']==0?'selected':''; ?>>Unavailable</option>
            </select>
          </div>
          <?php if ($room['image']): ?>
          <div class="col-12">
            <label class="form-label">Current Image</label>
            <img id="imgPreview" src="<?php echo htmlspecialchars($room['image']); ?>"
                 style="width:100%;max-height:200px;object-fit:cover;border-radius:4px;border:1px solid rgba(201,168,76,0.2);">
          </div>
          <?php endif; ?>
          <div class="col-12" style="display:flex;gap:1rem;align-items:center;padding-top:0.5rem;">
            <button type="submit" class="btn-gold"><i class="bi bi-check-lg me-1"></i> Save Changes</button>
            <a href="rooms.php" style="color:var(--text-light);font-size:0.82rem;">Cancel</a>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
const urlInput = document.getElementById('imageUrl');
const preview  = document.getElementById('imgPreview');
if (urlInput && preview) {
  urlInput.addEventListener('input', () => {
    preview.src = urlInput.value.trim() || '';
  });
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
