<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

$error = '';
$success = '';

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
            "INSERT INTO rooms (room_name, room_type, description, price_per_night, capacity, size_sqft, image, available)
             VALUES ('$name','$type','$desc',$price,$cap,$size,'$img',$avail)"
        );
        $success = 'Room added successfully! <a href="rooms.php">View all rooms →</a>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Room | LuxeStay Admin</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="admin-main">
  <div class="admin-topbar">
    <h1>Add New Room</h1>
    <a href="rooms.php" class="btn-outline-sm"><i class="bi bi-arrow-left me-1"></i> Back</a>
  </div>
  <div class="admin-content">
    <?php if ($error): ?><div class="alert-error-custom"><?php echo $error; ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert-success-custom"><?php echo $success; ?></div><?php endif; ?>

    <div class="admin-form-card">
      <h2 class="section-heading mb-1">Room Details</h2>
      <p class="section-sub">Fill in the details to add a new room to the inventory</p>

      <form method="POST">
        <div class="row g-3">
          <div class="col-md-8">
            <label class="form-label">Room Name *</label>
            <input type="text" name="room_name" class="form-control" placeholder="e.g. Grand Deluxe Suite"
                   value="<?php echo isset($_POST['room_name']) ? htmlspecialchars($_POST['room_name']) : ''; ?>" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Room Type *</label>
            <select name="room_type" class="form-select">
              <?php foreach(['Standard','Deluxe','Suite','Presidential Suite'] as $t): ?>
              <option value="<?php echo $t; ?>" <?php echo (isset($_POST['room_type'])&&$_POST['room_type']==$t)?'selected':''; ?>>
                <?php echo $t; ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4"
                      placeholder="Describe the room's ambiance, features and unique qualities..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
          </div>
          <div class="col-md-4">
            <label class="form-label">Price per Night (₹) *</label>
            <input type="number" name="price_per_night" class="form-control" min="1" placeholder="5000"
                   value="<?php echo isset($_POST['price_per_night']) ? htmlspecialchars($_POST['price_per_night']) : ''; ?>" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Capacity (Guests)</label>
            <input type="number" name="capacity" class="form-control" min="1" max="10" value="<?php echo isset($_POST['capacity']) ? (int)$_POST['capacity'] : 2; ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label">Size (sqft)</label>
            <input type="number" name="size_sqft" class="form-control" min="50" value="<?php echo isset($_POST['size_sqft']) ? (int)$_POST['size_sqft'] : 300; ?>">
          </div>
          <div class="col-md-8">
            <label class="form-label">Image URL</label>
            <input type="text" name="image" id="imageUrl" class="form-control" placeholder="https://images.unsplash.com/..."
                   value="<?php echo isset($_POST['image']) ? htmlspecialchars($_POST['image']) : ''; ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label">Availability</label>
            <select name="available" class="form-select">
              <option value="1">Available</option>
              <option value="0">Unavailable</option>
            </select>
          </div>
          <!-- Image Preview -->
          <div class="col-12" id="previewWrap" style="display:none;">
            <label class="form-label">Image Preview</label>
            <img id="imgPreview" src="" alt="Preview" style="width:100%;max-height:220px;object-fit:cover;border-radius:4px;border:1px solid rgba(201,168,76,0.2);">
          </div>
          <div class="col-12" style="display:flex;gap:1rem;align-items:center;padding-top:0.5rem;">
            <button type="submit" class="btn-gold"><i class="bi bi-plus-circle me-1"></i> Add Room</button>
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
const wrap     = document.getElementById('previewWrap');
urlInput.addEventListener('input', () => {
  if (urlInput.value.trim()) {
    preview.src = urlInput.value.trim();
    wrap.style.display = 'block';
    preview.onerror = () => { wrap.style.display = 'none'; };
  } else { wrap.style.display = 'none'; }
});
<?php if (isset($_POST['image']) && $_POST['image']): ?>
document.getElementById('previewWrap').style.display='block';
document.getElementById('imgPreview').src='<?php echo htmlspecialchars($_POST['image']); ?>';
<?php endif; ?>
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
