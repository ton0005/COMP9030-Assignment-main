<?php

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Reset Password</title>
  <!-- Global CSS -->
  <link rel="stylesheet" href="../../shared/css/variables.css"/>
  <link rel="stylesheet" href="../../shared/css/reset.css"/>
  <link rel="stylesheet" href="../../shared/css/typography.css"/>
  <link rel="stylesheet" href="../../shared/css/utilities.css"/>
  <!-- Page CSS -->
  <link rel="stylesheet" href="./reset-password.css"/>
</head>
<body class="reset-body">
  <main class="reset-page">
    <div class="image-container">
      <img src="../../shared/assets/logo.webp" alt="Indigenous Art Atlas Logo" class="responsive-image">
    </div>
    <h1>Reset Password</h1>
    <p class="text-small">Enter your email to reset your password.</p>

    <!-- Email and button -->
    <form id="reset-form">
      <label for="reset-email">Email</label>
      <input type="email" id="reset-email" placeholder="Enter your email" required />

      <button type="submit" class="btn btn-primary reset-btn">Send Reset Link</button>
    </form>

    <div id="reset-message" class="info-msg"></div>

    <p class="text-small" style="margin-top:16px;">
      <a href="../../pages/login/login.php">Back to Login</a>
    </p>
  </main>

  <script type="module" src="./reset-password.js"></script>
</body>
</html>
