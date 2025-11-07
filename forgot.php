<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Forgot Password | Solar Inventory</title>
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
            color: white;
        }
        form{
            align-items: center;
        }
    </style>
    <script src="js/jquery.js"></script>
</head>

<body class="login-page">

    <div class="form-container">
        <h2>Forgot Password</h2>
        <p class="warning">This is alert for users</p>
        <form id="forgotForm">
            <input type="email" id="email" placeholder="Email" required>

            <!-- OTP Field with Send OTP Button -->
            <div style="width: 86%;display: flex; gap: 10px; align-items: center;">
                <input type="text" id="otp" placeholder="Enter OTP" required style="flex: 1;">
                <button type="button" id="sendOtpBtn" class="btn" style="flex-shrink: 0;">Send OTP</button>
            </div>

            <input type="password" id="password" placeholder="New Password" required>
            <input type="password" id="confirm_password" placeholder="Confirm Password" required>
            <button type="submit" class="btn">Reset Password</button>
            <a href="index.html" class="btn">Back to home</a>
        </form>

        <p>Remembered? <a href="login.html">Login here</a></p>
    </div>

    <!-- Script -->

    <script>
        $('#sendOtpBtn').on('click', function() {
            const email = $('#email').val().trim();

            if (!email) {
                $('.warning').text("Please enter your email first.").css({
                    "transform": "scaleY(1)",
                    "background-color": "red"
                });
                return;
            }

            $.ajax({
                url: 'php/send-otp.php',
                method: 'POST',
                data: {
                    email: email,
                    otp: true
                },
                dataType: 'json',
                success: function(response) {
                    $('.warning').text(response.message).css({
                        "transform": "scaleY(1)",
                        "background-color": response.success ? "green" : "red"
                    });
                },
                error: function() {
                    $('.warning').text("Failed to send OTP.").css({
                        "transform": "scaleY(1)",
                        "background-color": "red"
                    });
                }
            });
        });
    </script>

    <script>
        $('#forgotForm').on('submit', function(e) {
            e.preventDefault();
            console.log("Form submitting");

            const email = $('#email').val().trim();
            const otp = $('#otp').val().trim();
            const password = $('#password').val().trim();
            const confirm_password = $('#confirm_password').val().trim();

            if (password !== confirm_password) {
                $('.warning').text("Passwords do not match.").css({
                    "transform": "scaleY(1)",
                    "background-color": "red"
                });
                return;
            }

            $.ajax({
                url: 'php/forgot-password.php',
                method: 'POST',
                data: {
                    email: email,
                    otp: otp,
                    password: password
                },
                success: function(response) {
                    console.log(response);
                    $('.warning').text(response.message).css({
                        "transform": "scaleY(1)",
                        "background-color": response.success ? "green" : "red"
                    });

                    if (response.success) {
                        setTimeout(() => {
                            window.location.href = "login.html";
                        }, 2000);
                    }
                },
                error: function() {
                    $('.warning').text("Something went wrong.").css({
                        "transform": "scaleY(1)",
                        "background-color": "red"
                    });
                }
            });
        });
    </script>

</body>

</html>