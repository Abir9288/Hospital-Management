<?php
session_start();
include('includes/db_connect.php');

$message = "";

// When login form is submitted
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Password stored as MD5 in database
    $password_md5 = md5($password);

    $query = "SELECT * FROM assistants WHERE username='$username' AND password='$password_md5'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['assistant_id'] = $row['assistant_id'];
        $_SESSION['assistant_username'] = $row['username'];

        header("Location: assistant/dashboard.php");
        exit();
    } else {
        $message = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assistant Login - HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #00c6ff, #0072ff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-box {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0px 4px 20px rgba(0,0,0,0.2);
            padding: 40px 30px;
            width: 90%;
            max-width: 420px;
            text-align: center;
        }
        .login-box h2 {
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
        .error-msg {
            color: red;
            font-weight: 500;
            margin-bottom: 15px;
        }
        .back-home {
            margin-top: 15px;
            display: block;
            color: #0072ff;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <div class="login-box">
        <h2>Assistant Login</h2>

        <?php if ($message != ""): ?>
            <p class="error-msg"><?= $message; ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <input type="text" name="username" class="form-control" placeholder="Username" required>
            </div>

            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>

            <button type="submit" name="login" class="btn btn-success btn-login">Login</button>
        </form>

        <a href="index.php" class="back-home">← Back to Home</a>
    </div>

</body>
</html>
