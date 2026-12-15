<?php
require "db.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php"); exit;
}
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$course = trim($_POST["course"] ?? "");

if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match('/^[0-9]{10}$/', $phone) || $course === "") {
    die("Invalid input. Please go back and check the form.");
}

$stmt = $conn->prepare("INSERT INTO students (name, email, phone, course) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $phone, $course);

if ($stmt->execute()) {
    header("Location: index.php?message=" . urlencode("Student registered successfully."));
} else {
    header("Location: index.php?message=" . urlencode("Could not register. Email may already exist."));
}
$stmt->close();
$conn->close();
exit;
?>
