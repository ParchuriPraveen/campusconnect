<?php
require "db.php";
$result = $conn->query("SELECT * FROM students ORDER BY id DESC");
$message = $_GET["message"] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header><h1>Student Registration System</h1><p>Register and manage student details</p></header>
<main>
    <?php if ($message !== ""): ?>
        <p class="message"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <section class="panel">
        <h2>Register a Student</h2>
        <form action="save.php" method="POST" onsubmit="return validateForm()">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" placeholder="Enter full name" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Enter email address" required>

            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" placeholder="10-digit phone number"
                   pattern="[0-9]{10}" maxlength="10" required>

            <label for="course">Course</label>
            <select id="course" name="course" required>
                <option value="">Select course</option>
                <option value="MCA">MCA</option>
                <option value="BCA">BCA</option>
                <option value="MBA">MBA</option>
                <option value="B.Tech">B.Tech</option>
            </select>
            <button type="submit">Register Student</button>
        </form>
    </section>

    <section class="panel">
        <h2>Registered Students</h2>
        <div class="table-wrap">
        <table>
            <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Course</th><th>Action</th></tr></thead>
            <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($student = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= (int)$student["id"] ?></td>
                    <td><?= htmlspecialchars($student["name"]) ?></td>
                    <td><?= htmlspecialchars($student["email"]) ?></td>
                    <td><?= htmlspecialchars($student["phone"]) ?></td>
                    <td><?= htmlspecialchars($student["course"]) ?></td>
                    <td>
                        <a class="edit" href="edit.php?id=<?= (int)$student["id"] ?>">Edit</a>
                        <a class="delete" href="delete.php?id=<?= (int)$student["id"] ?>"
                           onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6">No students registered yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </section>
</main>
<footer>Basic PHP + MySQL Lab Project</footer>
<script src="script.js"></script>
</body>
</html>
