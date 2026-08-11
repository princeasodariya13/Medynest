<?php
session_start();
error_reporting(0);
include("include/config.php");

$success = $error = '';

if (isset($_POST['submit'])) {
    $fullName = trim($_POST['fullName']);
    $address  = trim($_POST['address']);
    $city     = trim($_POST['city']);
    $gender   = trim($_POST['gender']);
    $email    = trim($_POST['email']);
    $password = md5($_POST['password']);

    // Check if email exists
    $check = mysqli_query($con, "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = "This email is already registered. Please login.";
    } else {
        $sql = mysqli_query($con, "INSERT INTO users(fullName,address,city,gender,email,password,profile_pic)
                                   VALUES('$fullName','$address','$city','$gender','$email','$password','')");
        if ($sql) {
            $success = "Registration successful! You can now login.";
        } else {
            $error = "Registration failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Patient Registration – MediHub</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    *{margin:0;padding:0;box-sizing:border-box;}
    body{font-family:'Inter',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);padding:30px 20px;}
    .card{background:rgba(255,255,255,0.08);backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,0.15);border-radius:24px;padding:48px 40px;width:100%;max-width:520px;color:#fff;animation:fadeIn .8s ease;}
    @keyframes fadeIn{from{opacity:0;transform:translateY(-20px)}to{opacity:1;transform:translateY(0)}}
    .logo{text-align:center;margin-bottom:6px;font-size:1.8rem;font-weight:900;background:linear-gradient(90deg,#00c6ff,#0072ff);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
    .subtitle{text-align:center;color:rgba(255,255,255,0.5);font-size:.9rem;margin-bottom:32px;}
    .alert{padding:12px 16px;border-radius:10px;margin-bottom:20px;font-size:.9rem;font-weight:500;}
    .alert-success{background:rgba(34,197,94,0.15);border:1px solid rgba(34,197,94,0.4);color:#4ade80;}
    .alert-danger{background:rgba(255,100,100,0.15);border:1px solid rgba(255,100,100,0.4);color:#ff8080;}
    label{display:block;font-size:.82rem;font-weight:600;margin-bottom:6px;color:rgba(255,255,255,0.7);}
    .row{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;}
    .form-group{margin-bottom:16px;}
    .input-wrap{position:relative;}
    .input-wrap i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:rgba(255,255,255,0.4);}
    input,select{width:100%;padding:13px 14px 13px 42px;background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.15);border-radius:12px;color:#fff;font-size:.9rem;outline:none;transition:.3s;font-family:inherit;}
    select{cursor:pointer;}
    select option{background:#1e293b;color:#fff;}
    input:focus,select:focus{border-color:#00c6ff;background:rgba(0,198,255,0.08);}
    input::placeholder{color:rgba(255,255,255,0.3);}
    .btn{width:100%;padding:14px;border-radius:12px;border:none;background:linear-gradient(90deg,#00c6ff,#0072ff);color:#fff;font-size:1rem;font-weight:700;cursor:pointer;transition:.3s;margin-top:8px;}
    .btn:hover{transform:translateY(-2px);box-shadow:0 8px 25px rgba(0,114,255,0.4);}
    .links{text-align:center;margin-top:24px;font-size:.88rem;color:rgba(255,255,255,0.5);}
    .links a{color:#00c6ff;text-decoration:none;font-weight:600;}
  </style>
</head>
<body>
<div class="card">
  <div class="logo">🏥 MediHub</div>
  <p class="subtitle">Create your Patient Account</p>

  <?php if ($success): ?>
    <div class="alert alert-success"><i class="fa fa-check-circle"></i> <?= $success ?></div>
  <?php elseif ($error): ?>
    <div class="alert alert-danger"><i class="fa fa-circle-xmark"></i> <?= $error ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="row">
      <div class="form-group">
        <label>Full Name</label>
        <div class="input-wrap">
          <i class="fa fa-user"></i>
          <input type="text" name="fullName" placeholder="Your full name" required>
        </div>
      </div>
      <div class="form-group">
        <label>Gender</label>
        <div class="input-wrap">
          <i class="fa fa-venus-mars"></i>
          <select name="gender" required>
            <option value="">Select gender</option>
            <option value="male">Male</option>
            <option value="female">Female</option>
            <option value="other">Other</option>
          </select>
        </div>
      </div>
    </div>

    <div class="form-group">
      <label>Address</label>
      <div class="input-wrap">
        <i class="fa fa-location-dot"></i>
        <input type="text" name="address" placeholder="Your address">
      </div>
    </div>

    <div class="form-group">
      <label>City</label>
      <div class="input-wrap">
        <i class="fa fa-city"></i>
        <input type="text" name="city" placeholder="Your city">
      </div>
    </div>

    <div class="form-group">
      <label>Email Address</label>
      <div class="input-wrap">
        <i class="fa fa-envelope"></i>
        <input type="email" name="email" placeholder="patient@example.com" required>
      </div>
    </div>

    <div class="form-group">
      <label>Password</label>
      <div class="input-wrap">
        <i class="fa fa-lock"></i>
        <input type="password" name="password" placeholder="Create a strong password" required minlength="6">
      </div>
    </div>

    <button type="submit" name="submit" class="btn"><i class="fa fa-user-plus"></i> Create Account</button>
  </form>

  <div class="links">
    Already have an account? <a href="../login.php">Login here</a>
  </div>
</div>
</body>
</html>
