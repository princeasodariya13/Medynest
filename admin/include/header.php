<?php
// Fetch admin name
$adminId = $_SESSION['id'] ?? 0;
$adminRow = [];
if ($adminId) {
    $r = mysqli_query($con, "SELECT adminName, profile_pic FROM admin WHERE id='$adminId'");
    $adminRow = mysqli_fetch_assoc($r) ?? [];
}
$adminName = htmlspecialchars($adminRow['adminName'] ?? 'Admin');
$adminPic  = !empty($adminRow['profile_pic']) ? '../' . $adminRow['profile_pic'] : '../assets/images/default.png';
?>
<header class="app-header">
  <div style="display:flex;align-items:center;gap:14px;">
    <button id="sidebar-toggler" style="background:none;border:none;font-size:1.3rem;cursor:pointer;color:#64748b;" class="sidebar-toggle-btn">
      <i class="fa fa-bars"></i>
    </button>
    <span class="header-title">Admin Panel</span>
  </div>
  <div class="header-user">
    <div class="header-dropdown">
      <div style="display:flex;align-items:center;gap:10px;cursor:pointer;">
        <img src="<?= $adminPic ?>" alt="Admin" onerror="this.onerror=null; this.src='../assets/images/default.png'">
        <span class="header-user-name"><?= $adminName ?></span>
        <i class="fa fa-chevron-down" style="font-size:.7rem;color:#64748b;"></i>
      </div>
      <div class="header-dropdown-menu">
        <a href="edit-profile.php"><i class="fa fa-user"></i> My Profile</a>
        <a href="change-password.php"><i class="fa fa-key"></i> Change Password</a>
        <a href="logout.php" class="logout-link"><i class="fa fa-sign-out-alt"></i> Logout</a>
      </div>
    </div>
  </div>
</header>
