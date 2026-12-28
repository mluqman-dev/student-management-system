<?php
session_start();
require "db.php";

// If already logged in, redirect directly to the students page. 
if (isset($_SESSION["user_id"])) {
    header("Location: view_students.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {
        $error = "Username and password are required";
    } else {
        $stmt = $conn->prepare(
            "SELECT id, username, password
             FROM users
             WHERE username = :username"
        );

        $stmt->execute([
            ":username" => $username
        ]);

        $user = $stmt->fetch();

        if ($user && password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];

            header("Location: view_students.php");
            exit;

        } else {
            $error = "Invalid username or password";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php require_once "navbar.php"; ?>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">

                        <h3 class="text-center mb-4">Login</h3>

                        <?php if (!empty($error)) { ?>
                            <div class="alert alert-danger">
                                <?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php } ?>

                        <form method="post" action="login.php">

                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input class="form-control" type="text" name="username" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input class="form-control" type="password" name="password" required>
                            </div>

                            <button class="btn btn-success w-100" type="submit">Login</button>

                        </form>

                        <p class="text-center mt-3">
                            Don't have an account? <a href="register.php">Register</a>
                        </p>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>