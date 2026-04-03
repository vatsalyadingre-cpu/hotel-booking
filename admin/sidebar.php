
<div class="admin-sidebar">
  <div class="sidebar-brand">✦ LuxeStay<small>Admin Panel</small></div>
  <nav class="sidebar-nav">
    <span class="sidebar-section">Main</span>
    <a href="/hotel_booking/admin/dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':''; ?>">
      <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <span class="sidebar-section">Manage</span>
    <a href="/hotel_booking/admin/rooms.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='rooms.php'?'active':''; ?>">
      <i class="bi bi-door-open"></i> Rooms
    </a>
    <a href="/hotel_booking/admin/add_room.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='add_room.php'?'active':''; ?>">
      <i class="bi bi-plus-circle"></i> Add Room
    </a>
    <a href="/hotel_booking/admin/bookings.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='bookings.php'?'active':''; ?>">
      <i class="bi bi-calendar3"></i> Bookings
    </a>
    <span class="sidebar-section">Account</span>
    <a href="/hotel_booking/logout.php"><i class="bi bi-box-arrow-left"></i> Logout</a>
  </nav>
</div>
