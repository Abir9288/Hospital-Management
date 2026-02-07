<?php
session_start();
include('../includes/db_connect.php');

// Restrict access if not logged in
if (!isset($_SESSION['assistant_id'])) {
    header("Location: ../login_assistant.php");
    exit();
}

$message = "";

// Handle Add Doctor
if (isset($_POST['add_doctor'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
    $available_days = mysqli_real_escape_string($conn, $_POST['available_days']);
    $available_time = mysqli_real_escape_string($conn, $_POST['available_time']);

    $insert = "INSERT INTO doctors (name, specialization, available_days, available_time)
               VALUES ('$name', '$specialization', '$available_days', '$available_time')";
    if (mysqli_query($conn, $insert)) {
        $message = "✅ Doctor added successfully!";
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
    }
}

// Handle Delete Doctor
if (isset($_GET['delete'])) {
    $doctor_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM doctors WHERE doctor_id='$doctor_id'");
    header("Location: manage_doctors.php");
    exit();
}

// Fetch all doctors
$doctors = mysqli_query($conn, "SELECT * FROM doctors ORDER BY doctor_id DESC");
$assistant_username = $_SESSION['assistant_username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Doctors - HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            background-color: #f5f6fa;
        }
        .sidebar {
            width: 250px;
            background-color: #0072ff;
            color: #fff;
            height: 100vh;
            position: fixed;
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
        }
        .sidebar a:hover { background-color: #0056b3; }
        .content { margin-left: 250px; padding: 30px; width: 100%; }
        .message { text-align: center; font-weight: 600; margin-bottom: 15px; }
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
    <h2>Manage Doctors</h2>
    <p class="text-muted">Add, edit, or delete doctors in the hospital system.</p>

    <?php if ($message != ""): ?>
        <p class="message text-<?php echo (strpos($message, '✅') !== false) ? 'success' : 'danger'; ?>">
            <?= $message; ?>
        </p>
    <?php endif; ?>

    <!-- Add Doctor Form -->
    <div class="card p-4 mb-4">
        <h5>Add New Doctor</h5>
        <form method="POST" action="">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <input type="text" name="name" class="form-control" placeholder="Doctor Name" required>
                </div>
                <div class="col-md-3 mb-3">
                    <input type="text" name="specialization" class="form-control" placeholder="Specialization" required>
                </div>
                <div class="col-md-3 mb-3">
                    <input type="text" name="available_days" class="form-control" placeholder="Available Days" required>
                </div>
                <div class="col-md-3 mb-3">
                    <input type="text" name="available_time" class="form-control" placeholder="Available Time" required>
                </div>
            </div>
            <button type="submit" name="add_doctor" class="btn btn-success w-100">Add Doctor</button>
        </form>
    </div>

    <!-- Doctor List Table -->
    <div class="card p-4">
        <h5>Doctors List</h5>
        <div class="table-responsive mt-3">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Specialization</th>
                        <th>Available Days</th>
                        <th>Available Time</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (mysqli_num_rows($doctors) > 0) {
                        $count = 1;
                        while ($row = mysqli_fetch_assoc($doctors)) {
                            echo "<tr>
                                <td>{$count}</td>
                                <td>{$row['name']}</td>
                                <td>{$row['specialization']}</td>
                                <td>{$row['available_days']}</td>
                                <td>{$row['available_time']}</td>
                                <td>
                                    <a href='edit_doctor.php?id={$row['doctor_id']}' class='btn btn-sm btn-primary'>Edit</a>
                                    <a href='manage_doctors.php?delete={$row['doctor_id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                </td>
                            </tr>";
                            $count++;
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center'>No doctors found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
