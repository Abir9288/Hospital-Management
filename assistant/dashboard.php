<?php
session_start();
include('../includes/db_connect.php');

// Restrict access if not logged in
if (!isset($_SESSION['assistant_id'])) {
    header("Location: ../login_assistant.php");
    exit();
}

// Fetch summary counts
$doctor_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM doctors"))['total'];
$patient_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM patients"))['total'];
$pending_appointments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM appointments WHERE status='Pending'"))['total'];

$assistant_username = $_SESSION['assistant_username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assistant Dashboard - HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f6fa;
            display: flex;
        }
        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: #0072ff;
            color: #fff;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
        }
        .sidebar h3 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: 700;
        }
        .sidebar a {
            display: block;
            color: #fff;
            padding: 12px 20px;
            text-decoration: none;
            margin: 5px 0;
            border-radius: 5px;
            transition: 0.3s;
        }
        .sidebar a:hover {
            background-color: #0056b3;
        }
        /* Content */
        .content {
            margin-left: 250px;
            padding: 30px;
            width: 100%;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
            padding: 20px;
            text-align: center;
        }
        .card h3 {
            font-weight: 700;
        }
        .card p {
            font-weight: 500;
            color: #555;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h3>Assistant Panel</h3>
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="manage_doctors.php">🩺 Manage Doctors</a>
        <a href="manage_patients.php">🧑‍💼 Manage Patients</a>
        <a href="manage_appointments.php">📅 Manage Appointments</a>
        <!-- Correct logout link -->
        <a href="../logout.php">🚪 Logout</a>
    </div>


    <!-- Main Content -->
    <div class="content">
        <h2>Welcome, <?php echo htmlspecialchars($assistant_username); ?> 👋</h2>
        <p class="text-muted">This is your assistant dashboard. Use the menu to manage the hospital system.</p>

        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card p-4 bg-light">
                    <h3><?php echo $doctor_count; ?></h3>
                    <p>Total Doctors</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 bg-light">
                    <h3><?php echo $patient_count; ?></h3>
                    <p>Total Patients</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 bg-light">
                    <h3><?php echo $pending_appointments; ?></h3>
                    <p>Pending Appointments</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
