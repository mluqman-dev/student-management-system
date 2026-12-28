
<?php

require_once "db.php";

// Get search value
$search = trim($_GET['q'] ?? '');

// PART 1: LIVE SEARCH (AJAX)
if (isset($_GET['ajax'])) {

    header("Content-Type: application/json");

    $students = [];

    if ($search !== "") {

        $sql = "SELECT id, fullName
                FROM students
                WHERE fullName LIKE :search
                LIMIT 10";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ':search' => "%$search%"
        ]);

        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    }

    echo json_encode($students);

    exit;
}

// PART 2: SEARCH RESULTS

$students = [];

if ($search !== "") {

    $sql = "SELECT *
            FROM students
            WHERE fullName LIKE :search
            ORDER BY id DESC";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':search' => "%$search%"
    ]);

    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

}

// Escape output
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Students</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

    <?php require_once "navbar.php"; ?>

    <div class="container mt-5">

        <h2 class="mb-4">Search Results</h2>

        <?php if ($search === ""): ?>

            <div class="alert alert-warning">
                Please enter a student name to search.
            </div>

        <?php elseif (count($students) > 0): ?>

            <div class="alert alert-success">

                <?php echo count($students); ?>
                student(s) found for:

                <strong><?php echo e($search); ?></strong>

            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-striped table-hover">

                    <thead class="table-dark">

                        <tr>

                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Address</th>
                            <th>Cell No</th>
                            <th>Email</th>
                            <th>Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($students as $student): ?>

                            <tr>

                                <td><?php echo e($student['id']); ?></td>

                                <td><?php echo e($student['fullName']); ?></td>

                                <td><?php echo e($student['address']); ?></td>

                                <td><?php echo e($student['cellNo']); ?></td>

                                <td><?php echo e($student['email']); ?></td>

                                <td>

                                    <a href="edit_student.php?id=<?php echo e($student['id']); ?>"
                                       class="btn btn-primary btn-sm">

                                        Edit

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="alert alert-danger">

                No student found with name:

                <strong><?php echo e($search); ?></strong>

            </div>

        <?php endif; ?>

        <a href="view_students.php" class="btn btn-secondary">
            Back to Students
        </a>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
