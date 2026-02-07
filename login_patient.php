<?php
session_start();
include('includes/db_connect.php');

$message = "";

// When login form is submitted
if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Encrypt password using MD5 (for simplicity)
    $password_md5 = md5($password);

    $query = "SELECT * FROM patients WHERE email='$email' AND password='$password_md5'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['patient_id'] = $row['patient_id'];
        $_SESSION['patient_name'] = $row['name'];

        header("Location: patient/dashboard.php");
        exit();
    } else {
        $message = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Login - HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* 🔹 Background Image */
        body {
            background: url('images/medical-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
        }

        /* 🔹 Glassmorphic Login Box */
        .login-box {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0px 4px 20px rgba(0,0,0,0.2);
            padding: 40px 30px;
            width: 90%;
            max-width: 420px;
        }

        .login-box h2 {
            text-align: center;
            color: #0072ff;
            margin-bottom: 25px;
            font-weight: 700;
        }

        .form-control {
            border-radius: 30px;
        }

        .btn-login {
            border-radius: 30px;
            width: 100%;
            padding: 10px;
            font-weight: 600;
        }

        .register-link {
            text-align: center;
            margin-top: 15px;
        }

        .register-link a {
            text-decoration: none;
            color: #0072ff;
            font-weight: 600;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .error-msg {
            text-align: center;
            color: red;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Patient Login</h2>

        <?php if ($message != ""): ?>
            <p class="error-msg"><?= $message; ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>

            <button type="submit" name="login" class="btn btn-primary btn-login">Login</button>
        </form>

        <div class="register-link">
            <p>New patient? <a href="register.php">Register Now</a></p>
        </div>

        <div class="register-link">
            <a href="index.php">← Back to Home</a>
        </div>
    </div>
</body>
</html>
