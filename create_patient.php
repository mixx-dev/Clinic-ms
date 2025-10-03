<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = $_POST['first_name'] ?? '';
    $last  = $_POST['last_name'] ?? '';
    $dob   = $_POST['date_of_birth'] ?: null;
    $gender = $_POST['gender'] ?? 'Other';
    $contact = $_POST['contact_number'] ?: null;
    $address = $_POST['address'] ?: null;

    $sql = "INSERT INTO patients (first_name, last_name, date_of_birth, gender, contact_number, address)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$first, $last, $dob, $gender, $contact, $address]);

    echo "Patient created. ID: " . $pdo->lastInsertId();
    exit;
}
?>
<!doctype html>
<form method="post">
  First name: <input name="first_name" required><br>
  Last name: <input name="last_name" required><br>
  DOB: <input name="date_of_birth" type="date"><br>
  Gender:
    <select name="gender">
      <option>Male</option>
      <option>Female</option>
      <option selected>Other</option>
    </select><br>
  Contact: <input name="contact_number"><br>
  Address: <input name="address"><br>
  <button type="submit">Create patient</button>
</form>
