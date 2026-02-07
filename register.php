<?php
include('includes/db_connect.php');
$message = "";

// When form is submitted
if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    // Check if email already exists
    $check_email = mysqli_query($conn, "SELECT * FROM patients WHERE email='$email'");
    if (mysqli_num_rows($check_email) > 0) {
        $message = "This email is already registered!";
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match!";
    } else {
        $password_md5 = md5($password);
        $insert = "INSERT INTO patients (name, email, phone, address, password)
                   VALUES ('$name', '$email', '$phone', '$address', '$password_md5')";
        if (mysqli_query($conn, $insert)) {
            $message = "Registration successful! You can now log in.";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Registration - HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #00c6ff, #0072ff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .register-box {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0px 4px 20px rgba(0,0,0,0.2);
            padding: 40px 30px;
            width: 90%;
            max-width: 520px;
        }
        .register-box h2 {
            text-align: center;
            color: #0072ff;
            margin-bottom: 25px;
            font-weight: 700;
        }
        .form-control {
            border-radius: 30px;
        }
        .btn-register {
            border-radius: 30px;
            width: 100%;
            padding: 10px;
            font-weight: 600;
        }
        .login-link {
            text-align: center;
            margin-top: 15px;
        }
        .login-link a {
            text-decoration: none;
            color: #0072ff;
            font-weight: 600;
        }
        .message {
            text-align: center;
            font-weight: 600;
            color: <?php echo ($message == "Registration successful! You can now log in.") ? 'green' : 'red'; ?>;
        }
    </style>
</head>
<body>
    <div class="register-box">
        <h2>Patient Registration</h2>

        <?php if ($message != ""): ?>
            <p class="message"><?= $message; ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter email" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control" placeholder="Enter phone number" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2" placeholder="Enter address" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Confirm password" required>
            </div>

            <button type="submit" name="register" class="btn btn-success btn-register">Register</button>
        </form>

        <div class="login-link">
            <p>Already registered? <a href="login_patient.php">Login Here</a></p>
            <a href="index.php">← Back to Home</a>
        </div>
    </div>
</body>
</html>
