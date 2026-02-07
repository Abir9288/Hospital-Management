<?php
session_start();
include('../includes/db_connect.php');

// Restrict access if not logged in
if (!isset($_SESSION['patient_id'])) {
    header("Location: ../login_patient.php");
    exit();
}

$patient_name = $_SESSION['patient_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard - HMS</title>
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
            left: 0;
            top: 0;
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
        /* Content area */
        .content {
            margin-left: 250px;
            padding: 30px;
            width: 100%;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }
        .logout-btn {
            background-color: #dc3545;
            border: none;
            width: 100%;
            border-radius: 5px;
            padding: 10px;
            color: white;
            font-weight: 600;
            margin-top: 30px;
        }
        .logout-btn:hover {
            background-color: #b02a37;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h3>Patient Panel</h3>
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="request_appointment.php">📅 Request Appointment</a>
        <a href="../logout.php">🚪 Logout</a>
    </div>


    <!-- Main Content -->
    <div class="content">
        <h2>Welcome, <?php echo htmlspecialchars($patient_name); ?> 👋</h2>
        <p class="text-muted">This is your patient dashboard. Use the menu to navigate.</p>

        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card p-4">
                    <h5>Profile</h5>
                    <p>View and update your personal information.</p>
                    <a href="#" class="btn btn-primary btn-sm">View Profile</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4">
                    <h5>Book Appointment</h5>
                    <p>Request an appointment with a doctor.</p>
                    <a href="request_appointment.php" class="btn btn-success btn-sm">Book Now</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4">
                    <h5>My Appointments</h5>
                    <p>Check your confirmed or pending appointments.</p>
                    <a href="view_appointments.php" class="btn btn-info btn-sm">View All</a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
