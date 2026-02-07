<?php
session_start();
include('../includes/db_connect.php');

// Restrict access if not logged in
if (!isset($_SESSION['patient_id'])) {
    header("Location: ../login_patient.php");
    exit();
}

$patient_id = $_SESSION['patient_id'];
$message = "";

// Fetch all doctors for the dropdown
$doctors = mysqli_query($conn, "SELECT * FROM doctors");

// Handle appointment request
if (isset($_POST['request_appointment'])) {
    $doctor_id = mysqli_real_escape_string($conn, $_POST['doctor_id']);
    $appointment_date = mysqli_real_escape_string($conn, $_POST['appointment_date']);

    // Prevent duplicate requests for same date and doctor
    $check = mysqli_query($conn, "SELECT * FROM appointments WHERE patient_id='$patient_id' AND doctor_id='$doctor_id' AND appointment_date='$appointment_date'");
    if (mysqli_num_rows($check) > 0) {
        $message = "You already requested an appointment with this doctor on this date.";
    } else {
        $insert = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, status)
                   VALUES ('$patient_id', '$doctor_id', '$appointment_date', 'Pending')";
        if (mysqli_query($conn, $insert)) {
            $message = "✅ Appointment request sent successfully!";
        } else {
            $message = "❌ Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Appointment - HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f6fa;
            display: flex;
        }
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
        .content {
            margin-left: 250px;
            padding: 30px;
            width: 100%;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
            padding: 25px;
        }
        .message {
            text-align: center;
            font-weight: 600;
            margin-bottom: 15px;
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
        <h2>🩺 Request Appointment</h2>
        <p class="text-muted">Select a doctor and choose your preferred date.</p>

        <div class="card mt-4">
            <?php if ($message != ""): ?>
                <p class="message text-<?php echo (strpos($message, '✅') !== false) ? 'success' : 'danger'; ?>">
                    <?= $message; ?>
                </p>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Select Doctor</label>
                    <select name="doctor_id" class="form-select" required>
                        <option value="">-- Choose Doctor --</option>
                        <?php while ($row = mysqli_fetch_assoc($doctors)) { ?>
                            <option value="<?= $row['doctor_id']; ?>">
                                Dr. <?= $row['name']; ?> (<?= $row['specialization']; ?>)
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Appointment Date</label>
                    <input type="date" name="appointment_date" class="form-control" required>
                </div>

                <button type="submit" name="request_appointment" class="btn btn-success w-100">Request Appointment</button>
            </form>
        </div>
    </div>

</body>
</html>
