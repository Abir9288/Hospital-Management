<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            /* 👇 Add a medical background image */
            background: url('images/medical-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            background: rgba(255, 255, 255, 0.9);
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 0px 5px 20px rgba(0,0,0,0.2);
            text-align: center;
            width: 90%;
            max-width: 450px;
        }
        .login-container h1 {
            color: #0072ff;
            margin-bottom: 40px;
            font-weight: 700;
        }
        .btn-login {
            width: 100%;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 1rem;
        }
        .btn-patient { background-color: #28a745; color: white; }
        .btn-patient:hover { background-color: #218838; color: white; }
        .btn-assistant { background-color: #0072ff; color: white; }
        .btn-assistant:hover { background-color: #0056b3; color: white; }
    </style>
</head>
<body>

<div style="position: fixed; inset: 0; background: rgba(0,0,0,0.3); z-index: -1;"></div>

<div class="login-container">
    <h1>Hospital Management System</h1>

    <a href="login_patient.php" class="btn btn-patient btn-login">Patient Login</a>
    <a href="login_assistant.php" class="btn btn-assistant btn-login">Assistant Login</a>
</div>

</body>
</html>
