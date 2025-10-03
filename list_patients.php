<?php
require 'db.php';
$stmt = $pdo->query("SELECT patient_id, first_name, last_name, date_of_birth, contact_number FROM patients ORDER BY created_at DESC LIMIT 200");
$patients = $stmt->fetchAll();
?>
<!doctype html>
<h2>Patients</h2>
<ul>
<?php foreach ($patients as $p): ?>
  <li>
    <?= htmlspecialchars($p['first_name'] . ' ' . $p['last_name']) ?> —
    ID <?= (int)$p['patient_id'] ?> —
    <?= htmlspecialchars($p['contact_number']) ?>
  </li>
<?php endforeach; ?>
</ul>
