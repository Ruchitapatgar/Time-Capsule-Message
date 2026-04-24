<?php
require_once('config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Time Capsule Messenger</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      background: linear-gradient(to right, #c3e5f7, #e4f0fb);
      font-family: "Poppins", sans-serif;
      color: #333;
      text-align: center;
      padding: 40px;
    }
    h1 {
      color: #ff4081;
      font-size: 2.5em;
      margin-bottom: 10px;
    }
    p {
      color: #555;
      font-size: 1.1em;
      margin-bottom: 25px;
    }
    .feature {
      margin: 30px 0;
      padding: 15px;
    }
    h2 {
      color: #0077b6;
    }
    a {
      text-decoration: none;
      color: #1976d2;
      font-weight: bold;
    }
    a:hover {
      color: #004e92;
    }
    footer {
      margin-top: 50px;
      color: #777;
      font-size: 0.9em;
    }
  </style>
</head>
<body>
  <h1>🕰️ Time Capsule Messenger</h1>
  <p>Send messages to the future. Write to yourself or loved ones, and unlock them when the time is right.</p>

  <div class="feature">
    <h2>✉️ Write Messages</h2>
    <p>Create heartfelt messages for future moments.</p>
  </div>

  <div class="feature">
    <h2>🔒 Set Unlock Date</h2>
    <p>Choose when your message can be opened.</p>
  </div>

  <div class="feature">
    <h2>⏳ Watch Countdown</h2>
    <p>See the time ticking down to reveal your memory.</p>
  </div>

  <p><a href="register.php">Get Started</a> | <a href="login.php">Sign In</a></p>

</body>
</html>
