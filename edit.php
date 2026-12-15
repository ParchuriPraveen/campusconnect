<?php
require "db.php";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) { header("Location: index.php"); exit; }

$stmt = $conn->prepare("SELECT name, email, phone, course FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$student) { die("Student not found."); }
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Student</title><link rel="stylesheet" href="style.css"></head>
<body>
<header><h1>Edit Student Details</h1></header>
<main><section class="panel">
<form action="update.php" method="POST">
<input type="hidden" name="id" value="<?= (int)$id ?>">
<label>Full Name</label><input name="name" required value="<?= htmlspecialchars($student["name"]) ?>">
<label>Email</label><input type="email" name="email" required value="<?= htmlspecialchars($student["email"]) ?>">
<label>Phone Number</label><input name="phone" required pattern="[0-9]{10}" maxlength="10" value="<?= htmlspecialchars($student["phone"]) ?>">
<label>Course</label>
<select name="course" required>
<?php foreach (["MCA","BCA","MBA","B.Tech"] as $course): ?>
<option value="<?= $course ?>" <?= $student["course"] === $course ? "selected" : "" ?>><?= $course ?></option>
<?php endforeach; ?>
</select>
<button type="submit">Update Student</button>
<a href="index.php">Cancel</a>
</form></section></main>
</body></html>
