<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Sign Up | Solar Inventory</title>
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
</head>

<body class="register-page">

  <div class="form-container">
    <h2>Sign Up</h2>
    <p class="warning">This is alert for users</p>
    <form id="registerForm">
      <input type="text" id="name" placeholder="Full Name" required>
      <input type="email" id="email" placeholder="Email" required>
      <input type="password" id="password" placeholder="Password" required>
      <button type="submit" class="btn">Register</button>
      <a href="index.html" class="btn">Back to home</a>
    </form>
    <p>Already have an account? <a href="login.html">Login here</a></p>
  </div>


  <!-- <script src="scripts/script.js"></script> -->
  <a href="dashboard.html"></a>

  <!-- script of API -->

  <script src="js/jquery.js"></script>


  <script>
    $('#registerForm').on('submit', function(e) {
      e.preventDefault(); // Prevent default form submission

      const name = $('#name').val().trim();
      const email = $('#email').val().trim();
      const password = $('#password').val().trim();

      $.ajax({
        url: 'php/register.php', // Change this to your backend URL
        method: 'POST',
        data: {
          user_name: name,
          email: email,
          password: password,
          signup: true
        },
        success: function(response) {
          // let jsonresponse = JSON.stringify(response);
          if (response.green) {
            $('.warning')
              .text(response.message)
              .css({
                "transform": "scaleY(1)",
                "background-color": "green"
              });

          } else {
            $('.warning').text(response.message).css("transform", "scaleY(1)");
          }
        },
        error: function(xhr, status, error) {
          $('.warning').text('Something went wrong. Please try again.').css("transform", "scaleY(1)");
        }
      });
    });
  </script>
</body>

</html>