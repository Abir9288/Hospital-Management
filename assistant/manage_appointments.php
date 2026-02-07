<?php
session_start();
include('../includes/db_connect.php');

// Restrict access if not logged in
if (!isset($_SESSION['assistant_id'])) {
    header("Location: ../login_assistant.php");
    exit();
}

// Handle status update
if (isset($_GET['update']) && isset($_GET['status'])) {
    $appointment_id = intval($_GET['update']);
    $status = mysqli_real_escape_string($conn, $_GET['status']);

    if (in_array($status, ['Pending','Confirmed','Cancelled'])) {
        mysqli_query($conn, "UPDATE appointments SET status='$status' WHERE appointment_id='$appointment_id'");
        header("Location: manage_appointments.php");
        exit();
    }
}

// Fetch all appointments with patient and doctor info
$query = "SELECT a.*, p.name AS patient_name, d.name AS doctor_name, d.specialization
          FROM appointments a
          JOIN patients p ON a.patient_id = p.patient_id
          JOIN doctors d ON a.doctor_id = d.doctor_id
          ORDER BY a.appointment_date DESC";

$appointments = mysqli_query($conn, $query);
$assistant_username = $_SESSION['assistant_username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Appointments - HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; display: flex; background-color: #f5f6fa; }
        .sidebar {
            width: 250px;
            background-color: #0072ff;
            color: #fff;
            height: 100vh;
            position: fixed;
            padding-top: 20px;
        }
        .sidebar h3 { text-align: center; margin-bottom: 30px; font-weight: 700; }
        .sidebar a { display: block; color: #fff; padding: 12px 20px; text-decoration: none; margin: 5px 0; border-radius: 5px; }
        .sidebar a:hover { background-color: #0056b3; }
        .content { margin-left: 250px; padding: 30px; width: 100%; }
        .status-badge { padding: 5px 10px; border-radius: 12px; color: white; font-weight: 600; }
        .pending { background-color: #ffc107; }  /* yellow */
        .confirmed { background-color: #28a745; } /* green */
        .cancelled { background-color: #dc3545; } /* red */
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
    <h2>Manage Appointments</h2>
    <p class="text-muted">Approve or cancel patient appointments.</p>

    <div class="card p-4">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Patient Name</th>
                        <th>Doctor Name</th>
                        <th>Specialization</th>
                        <th>Appointment Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (mysqli_num_rows($appointments) > 0) {
                        $count = 1;
                        while ($row = mysqli_fetch_assoc($appointments)) {
                            $status_class = strtolower($row['status']);
                            echo "<tr>
                                <td>{$count}</td>
                                <td>{$row['patient_name']}</td>
                                <td>{$row['doctor_name']}</td>
                                <td>{$row['specialization']}</td>
                                <td>{$row['appointment_date']}</td>
                                <td><span class='status-badge {$status_class}'>{$row['status']}</span></td>
                                <td>
                                    <a href='manage_appointments.php?update={$row['appointment_id']}&status=Confirmed' class='btn btn-sm btn-success'>Confirm</a>
                                    <a href='manage_appointments.php?update={$row['appointment_id']}&status=Cancelled' class='btn btn-sm btn-danger'>Cancel</a>
                                </td>
                            </tr>";
                            $count++;
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center'>No appointments found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
