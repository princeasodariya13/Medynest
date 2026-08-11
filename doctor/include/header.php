<?php
$docId  = $_SESSION['id'] ?? 0;
$docRow = [];
if ($docId) {
    $r = mysqli_query($con, "SELECT doctorName, profile_pic FROM doctors WHERE id='$docId'");
    $docRow = mysqli_fetch_assoc($r) ?? [];
}
$docName = htmlspecialchars($docRow['doctorName'] ?? 'Doctor');
$docPic  = !empty($docRow['profile_pic']) ? '../' . $docRow['profile_pic'] : '../assets/images/default.png';
?>
<header class="app-header">
  <div style="display:flex;align-items:center;gap:14px;">
    <button id="sidebar-toggler" style="background:none;border:none;font-size:1.3rem;cursor:pointer;color:#64748b;" class="sidebar-toggle-btn">
      <i class="fa fa-bars"></i>
    </button>
    <span class="header-title">Doctor Panel</span>
  </div>
  <div class="header-user">
    <div class="header-dropdown">
      <div style="display:flex;align-items:center;gap:10px;cursor:pointer;">
        <img src="<?= $docPic ?>" alt="Doctor" onerror="this.onerror=null; this.src='../assets/images/default.png'">
        <span class="header-user-name"><?= $docName ?></span>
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
