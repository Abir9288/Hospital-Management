<?php
session_start();
include('../includes/db_connect.php');

// Restrict access if not logged in
if (!isset($_SESSION['assistant_id'])) {
    header("Location: ../login_assistant.php");
    exit();
}

// Handle Delete Patient
if (isset($_GET['delete'])) {
    $patient_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM patients WHERE patient_id='$patient_id'");
    header("Location: manage_patients.php");
    exit();
}

// Fetch all patients
$patients = mysqli_query($conn, "SELECT * FROM patients ORDER BY patient_id DESC");
$assistant_username = $_SESSION['assistant_username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Patients - HMS</title>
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
    <h2>Manage Patients</h2>
    <p class="text-muted">View, edit, or delete patients from the hospital system.</p>

    <div class="card p-4">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Patient Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (mysqli_num_rows($patients) > 0) {
                        $count = 1;
                        while ($row = mysqli_fetch_assoc($patients)) {
                            echo "<tr>
                                <td>{$count}</td>
                                <td>{$row['name']}</td>
                                <td>{$row['email']}</td>
                                <td>{$row['phone']}</td>
                                <td>{$row['address']}</td>
                                <td>
                                    <a href='edit_patient.php?id={$row['patient_id']}' class='btn btn-sm btn-primary'>Edit</a>
                                    <a href='manage_patients.php?delete={$row['patient_id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                </td>
                            </tr>";
                            $count++;
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center'>No patients found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
