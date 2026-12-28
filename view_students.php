<?php

require_once "auth.php";
require_once "db.php";
$success = $_SESSION['success'] ?? "";

try {
    $sql = "SELECT * FROM students";
    $stmt = $conn->query($sql);
    $students = $stmt->fetchAll();

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Students</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php require_once "navbar.php"; ?>

    <div class="container py-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Student Records</h1>
            <a href="index.php" class="btn btn-primary">Add New Student</a>
        </div>

        <?php if ($success) { ?>
                    
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($success); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['success']); ?>
                <?php } ?>

        <?php if (empty($students)) { ?>

            <div class="alert alert-info">No students registered yet.</div>

        <?php } else { ?>

            <div class="card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Address</th>
                                <th>Cell No</th>
                                <th>Email</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student) { ?>
                                <tr>
                                    <td><?php echo (int) $student["id"]; ?></td>
                                    <td><?php echo htmlspecialchars($student["fullName"]); ?></td>
                                    <td><?php echo htmlspecialchars($student["address"]); ?></td>
                                    <td><?php echo htmlspecialchars($student["cellNo"]); ?></td>
                                    <td><?php echo htmlspecialchars($student["email"]); ?></td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="edit_student.php?id=<?php echo (int) $student["id"]; ?>"
                                               class="btn btn-sm btn-outline-primary">Edit</a>

                                            <form action="delete_student.php" method="post"
                                                  onsubmit="return confirm('Delete this student?');">
                                                <input type="hidden" name="id" value="<?php echo (int) $student["id"]; ?>">
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php } ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>