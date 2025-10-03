<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT a.appointment_id, a.appointment_date, a.status, a.notes,
               p.first_name, p.last_name,
               u.full_name AS doctor_name
        FROM appointments a
        JOIN patients p ON a.patient_id = p.patient_id
        JOIN users u ON a.doctor_id = u.user_id
        ORDER BY a.appointment_date DESC";
$appointments = $pdo->query($sql)->fetchAll();
?>
<!doctype html>
<html>
<head>
    <title>Appointments</title>
    <style>
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Appointments</h2>
    <a href="create_appointment.php">➕ New Appointment</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Patient</th>
            <th>Doctor</th>
            <th>Date & Time</th>
            <th>Status</th>
            <th>Notes</th>
        </tr>
        <?php foreach ($appointments as $a): ?>
        <tr>
            <td><?= $a['appointment_id'] ?></td>
            <td><?= htmlspecialchars($a['first_name'].' '.$a['last_name']) ?></td>
            <td><?= htmlspecialchars($a['doctor_name']) ?></td>
            <td><?= htmlspecialchars($a['appointment_date']) ?></td>
            <td><?= htmlspecialchars($a['status']) ?></td>
            <td><?= htmlspecialchars($a['notes']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
