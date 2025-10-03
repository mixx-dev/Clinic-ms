<?php
session_start();
require 'db.php';

// Protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch patients and doctors
$patients = $pdo->query("SELECT patient_id, first_name, last_name FROM patients")->fetchAll();
$doctors = $pdo->query("SELECT user_id, full_name FROM users WHERE role='Doctor'")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];
    $notes = $_POST['notes'];

    $stmt = $pdo->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_date, notes) 
                           VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$patient_id, $doctor_id, $appointment_date, $notes])) {
        $message = "✅ Appointment created successfully!";
    } else {
        $message = "❌ Error creating appointment.";
    }
}
?>
<!doctype html>
<html>
<head><title>Create Appointment</title></head>
<body>
    <h2>Book Appointment</h2>
    <?php if (!empty($message)) echo "<p>$message</p>"; ?>
    <form method="post">
        <label>Patient:</label>
        <select name="patient_id" required>
            <option value="">-- Select Patient --</option>
            <?php foreach ($patients as $p): ?>
                <option value="<?= $p['patient_id'] ?>">
                    <?= htmlspecialchars($p['first_name'].' '.$p['last_name']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Doctor:</label>
        <select name="doctor_id" required>
            <option value="">-- Select Doctor --</option>
            <?php foreach ($doctors as $d): ?>
                <option value="<?= $d['user_id'] ?>"><?= htmlspecialchars($d['full_name']) ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Date & Time:</label>
        <input type="datetime-local" name="appointment_date" required><br><br>

        <label>Notes:</label><br>
        <textarea name="notes"></textarea><br><br>

        <button type="submit">Save Appointment</button>
    </form>
</body>
</html>
