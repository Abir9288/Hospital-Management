<?php
session_start();
include('../includes/db_connect.php');

// Restrict access if not logged in
if (!isset($_SESSION['patient_id'])) {
    header("Location: ../login_patient.php");
    exit();
}

$patient_id = $_SESSION['patient_id'];

// Fetch patient appointments with doctor info
$query = "SELECT a.*, d.name AS doctor_name, d.specialization
          FROM appointments a
          JOIN doctors d ON a.doctor_id = d.doctor_id
          WHERE a.patient_id='$patient_id'
          ORDER BY a.appointment_date DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - HMS</title>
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
        /* Content */
        .content {
            margin-left: 250px;
            padding: 30px;
            width: 100%;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 12px;
            color: white;
            font-weight: 600;
        }
        .pending { background-color: #ffc107; } /* yellow */
        .confirmed { background-color: #28a745; } /* green */
        .cancelled { background-color: #dc3545; } /* red */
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
        <h2>📅 My Appointments</h2>
        <p class="text-muted">Check the status of your requested appointments.</p>

        <div class="card mt-4 p-3">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Doctor Name</th>
                            <th>Specialization</th>
                            <th>Appointment Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($result) > 0) {
                            $count = 1;
                            while ($row = mysqli_fetch_assoc($result)) {
                                $status_class = strtolower($row['status']);
                                echo "<tr>
                                    <td>{$count}</td>
                                    <td>{$row['doctor_name']}</td>
                                    <td>{$row['specialization']}</td>
                                    <td>{$row['appointment_date']}</td>
                                    <td><span class='status-badge {$status_class}'>{$row['status']}</span></td>
                                </tr>";
                                $count++;
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center'>No appointments found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>
