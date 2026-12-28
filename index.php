<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
</head>
<body class="bg-light">
        <?php
            require_once "auth.php";
            require_once "navbar.php";
        ?>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">

                <div class="card shadow-sm">
                    <div class="card-body p-4">

                    <h1 class="h3 text-center mb-4">Student Management Record</h1>

                        <form action="add_student.php" method="post">

                            <div class="mb-3">
                                <input type="text" class="form-control" name="fullName" placeholder="Enter full name" required>
                            </div>

                            <div class="mb-3">
                                <input type="text" class="form-control" name="address" placeholder="Enter address" required>
                            </div>

                            <div class="mb-3">
                                <input type="tel" class="form-control" name="cellNo" placeholder="Enter cell no (digits only)" required>
                            </div>

                            <div class="mb-3">
                                <input type="email" class="form-control" name="email" placeholder="Enter email" required>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary" name="register">Register</button>
                                <a href="view_students.php" class="btn btn-outline-secondary">View all students</a>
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