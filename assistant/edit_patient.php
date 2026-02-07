<?php
session_start();
include('../includes/db_connect.php');

// Restrict access if not logged in
if (!isset($_SESSION['assistant_id'])) {
    header("Location: ../login_assistant.php");
    exit();
}

$patient_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$message = "";

// Fetch patient data
$patient_query = mysqli_query($conn, "SELECT * FROM patients WHERE patient_id='$patient_id'");
if (mysqli_num_rows($patient_query) == 0) {
    header("Location: manage_patients.php");
    exit();
}
$patient = mysqli_fetch_assoc($patient_query);

// Handle form submission
if (isset($_POST['update_patient'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $update = "UPDATE patients SET
                name='$name',
                email='$email',
                phone='$phone',
                address='$address'
               WHERE patient_id='$patient_id'";

    if (mysqli_query($conn, $update)) {
        $message = "✅ Patient details updated successfully!";
        // Refresh patient data
        $patient_query = mysqli_query($conn, "SELECT * FROM patients WHERE patient_id='$patient_id'");
        $patient = mysqli_fetch_assoc($patient_query);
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
    <title>Edit Patient - HMS</title>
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
    <h2>Edit Patient</h2>
    <p class="text-muted">Update patient details below.</p>

    <?php if ($message != ""): ?>
        <p class="message text-<?php echo (strpos($message,'✅')!==false) ? 'success':'danger'; ?>">
            <?= $message; ?>
        </p>
    <?php endif; ?>

    <div class="card p-4">
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Patient Name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($patient['name']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($patient['email']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($patient['phone']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="3" required><?= htmlspecialchars($patient['address']); ?></textarea>
            </div>

            <button type="submit" name="update_patient" class="btn btn-primary w-100">Update Patient</button>
        </form>

        <div class="mt-3 text-center">
            <a href="manage_patients.php" class="btn btn-secondary">← Back to Patients List</a>
        </div>
    </div>

</div>

</body>
</html>
