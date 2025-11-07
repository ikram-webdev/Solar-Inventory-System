<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login | Solar Inventory</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <style>
    .warning {
      background-color: rgb(160, 72, 72);
      width: fit-content;
      max-width: 400px;
      min-width: 250px;
      margin: 10px auto;
      padding: 10px;
      transform: scaleY(0);
      transition: transform 0.3s ease;
    }
    form{
      align-items: center;
    }
  </style>
  <script src="js/jquery.js"></script>
</head>
<body class="login-page">

<div class="form-container">
  <h2>Login</h2>
  <p class="warning">This is alert for users</p>
  <form id="loginForm">
    <input type="email" id="email" placeholder="Email" required>
    <input type="password" id="password" placeholder="Password" required>
    <button type="submit" class="btn">Login</button>
    <a href="forgot.html">Forgot Password?</a>
    <a href="index.html" class="btn">Back to home</a>
  </form>
  <p>Don't have an account? <a href="register.html">Sign up here</a></p>
</div>


<!-- Script of APi -->

<script>
  $('#loginForm').on('submit', function(e) {
    e.preventDefault();

    const email = $('#email').val().trim();
    const password = $('#password').val().trim();

    $.ajax({
      url: 'php/login.php',
      method: 'POST',
      data: {
        email: email,
        password: password,
        login : true
      },
      dataType: 'json',
      success: function(response) {
        if (response.success) {
          $('.warning').text(response.message).css({
            "transform": "scaleY(1)",
            "background-color": "green",
            "color": "white"
          });
          // Optional: redirect after success
          setTimeout(() => {
            window.location.href = "index.html";
          }, 1500);
        } else {
          $('.warning').text(response.message).css({
            "transform": "scaleY(1)",
            "background-color": "red",
            "color": "white"
          });
        }
      },
      error: function() {
        $('.warning').text("Something went wrong.").css({
          "transform": "scaleY(1)",
          "background-color": "red",
          "color": "white"
        });
      }
    });
  });
</script>


</body>
</html>