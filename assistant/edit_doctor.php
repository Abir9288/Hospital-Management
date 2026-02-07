<?php
session_start();
include('../includes/db_connect.php');

// Restrict access if not logged in
if (!isset($_SESSION['assistant_id'])) {
    header("Location: ../login_assistant.php");
    exit();
}

$doctor_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$message = "";

// Fetch doctor data
$doctor_query = mysqli_query($conn, "SELECT * FROM doctors WHERE doctor_id='$doctor_id'");
if (mysqli_num_rows($doctor_query) == 0) {
    header("Location: manage_doctors.php");
    exit();
}
$doctor = mysqli_fetch_assoc($doctor_query);

// Handle form submission
if (isset($_POST['update_doctor'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
    $available_days = mysqli_real_escape_string($conn, $_POST['available_days']);
    $available_time = mysqli_real_escape_string($conn, $_POST['available_time']);

    $update = "UPDATE doctors SET
                name='$name',
                specialization='$specialization',
                available_days='$available_days',
                available_time='$available_time'
               WHERE doctor_id='$doctor_id'";

    if (mysqli_query($conn, $update)) {
        $message = "✅ Doctor details updated successfully!";
        // Refresh doctor data
        $doctor_query = mysqli_query($conn, "SELECT * FROM doctors WHERE doctor_id='$doctor_id'");
        $doctor = mysqli_fetch_assoc($doctor_query);
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
    }
}

$assistant_username = $_SESSION['assistant_username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Doctor - HMS</title>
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
    <h2>Edit Doctor</h2>
    <p class="text-muted">Update doctor details below.</p>

    <?php if ($message != ""): ?>
        <p class="message text-<?php echo (strpos($message,'✅')!==false) ? 'success':'danger'; ?>">
            <?= $message; ?>
        </p>
    <?php endif; ?>

    <div class="card p-4">
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Doctor Name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($doctor['name']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Specialization</label>
                <input type="text" name="specialization" class="form-control" value="<?= htmlspecialchars($doctor['specialization']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Available Days</label>
                <input type="text" name="available_days" class="form-control" value="<?= htmlspecialchars($doctor['available_days']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Available Time</label>
                <input type="text" name="available_time" class="form-control" value="<?= htmlspecialchars($doctor['available_time']); ?>" required>
            </div>

            <button type="submit" name="update_doctor" class="btn btn-primary w-100">Update Doctor</button>
        </form>

        <div class="mt-3 text-center">
            <a href="manage_doctors.php" class="btn btn-secondary">← Back to Doctors List</a>
        </div>
    </div>

</div>

</body>
</html>
