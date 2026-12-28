<?php

require_once "auth.php";
require_once "db.php";
require_once "validateStudent.php";

 if (empty($errors)) {

    try {

        $sql = "INSERT INTO students
                (fullName, address, cellNo, email)
                VALUES
                (:fullName, :address, :cellNo, :email)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":fullName" => $fullName,
            ":address" => $address,
            ":cellNo" => $cellNo,
            ":email" => $email
        ]);

        $_SESSION['success'] = "Student added successfully";

        header("Location: view_students.php");
        exit;

    }
    catch (PDOException $e) {

        echo "Error: " . $e->getMessage();

    }

}
?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Validation Errors</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    </head>
    <body class="bg-light">
        <?php require_once "navbar.php"; ?>

        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body">

                            <h3>Student Management - Error</h3>

                            <div class="alert alert-danger">
                                <?php foreach ($errors as $error) { ?>
                                    <p><?php echo htmlspecialchars($error); ?></p>
                                <?php } ?>
                            </div>

                            <p>
                                <a href="index.php">Go Back</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </body>
    </html>