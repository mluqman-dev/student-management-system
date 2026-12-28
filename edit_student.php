<?php
require_once "auth.php";
require_once "db.php";

// The id comes from the link (GET) or from the hidden field (POST)
$id = filter_var($_GET["id"] ?? $_POST["id"] ?? null, FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: view_students.php");
    exit;
}

// Load the existing student
$stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
$stmt->execute([":id" => $id]);
$student = $stmt->fetch();

if (!$student) {
    die("Student not found. <a href='view_students.php'>Back View Student</a>");
}

$fullname = $student["fullName"];
$address  = $student["address"];
$cellNo   = $student["cellNo"];
$email    = $student["email"];
$errors   = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    include "validateStudent.php";

    $fullname = trim($_POST["fullName"] ?? "");
    $address  = trim($_POST["address"] ?? "");
    $cellNo   = trim($_POST["cellNo"] ?? "");
    $email    = trim($_POST["email"] ?? "");

    if (empty($errors)) {
        try {
            $sql = "UPDATE students
                    SET fullName = :fullname, address = :address, cellNo = :cellNo, email = :email
                    WHERE id = :id";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ":fullname" => $fullname,
                ":address"  => $address,
                ":cellNo"   => $cellNo,
                ":email"    => $email,
                ":id"       => $id
            ]);

            $_SESSION['success'] = "student successfully updated";

            header("Location: view_students.php");
            exit;

        } catch (PDOException $e) {
            if ($e->getCode() === "23000") {
                $errors[] = "This email is already registered";
            } else {
                $errors[] = "Database error: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

    <?php require_once "navbar.php"; ?>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">

                <h1 class="h3 text-center mb-4">Edit Student</h1>

                <div class="card shadow-sm">
                    <div class="card-body p-4">

                        <form method="post">

                            <?php if (!empty($errors)) { ?>
                                <div class="alert alert-danger errors">
                                    <?php foreach ($errors as $error) { ?>
                                        <p class="mb-0"><?php echo htmlspecialchars($error); ?></p>
                                    <?php } ?>
                                </div>
                            <?php } ?>

                            <input type="hidden" name="id" value="<?php echo (int) $id; ?>">

                            <div class="mb-3">
                                <input type="text" class="form-control" name="fullName" placeholder="Enter full name"
                                       value="<?php echo htmlspecialchars($fullname); ?>" required>
                            </div>

                            <div class="mb-3">
                                <input type="text" class="form-control" name="address" placeholder="Enter address"
                                       value="<?php echo htmlspecialchars($address); ?>" required>
                            </div>

                            <div class="mb-3">
                                <input type="tel" class="form-control" name="cellNo" placeholder="Enter cell no"
                                       value="<?php echo htmlspecialchars($cellNo); ?>" required>
                            </div>

                            <div class="mb-3">
                                <input type="email" class="form-control" name="email" placeholder="Enter email"
                                       value="<?php echo htmlspecialchars($email); ?>" required>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success">Update</button>
                                <a href="view_students.php" class="btn btn-outline-secondary">Cancel</a>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>