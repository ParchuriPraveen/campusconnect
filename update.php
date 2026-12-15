<?php
require "db.php";
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$course = trim($_POST["course"] ?? "");

if (!$id || $name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match('/^[0-9]{10}$/', $phone) || $course === "") {
    die("Invalid input.");
}
$stmt = $conn->prepare("UPDATE students SET name=?, email=?, phone=?, course=? WHERE id=?");
$stmt->bind_param("ssssi", $name, $email, $phone, $course, $id);
if ($stmt->execute()) {
    header("Location: index.php?message=" . urlencode("Student details updated."));
} else {
    header("Location: index.php?message=" . urlencode("Update failed. Email may already exist."));
}
$stmt->close();
$conn->close();
exit;
?>
