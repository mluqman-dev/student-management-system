<?php
require "db.php";

$username = "";
$email = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    // Username validation
    if ($username === "") {
        $errors[] = "Username is required";
        
    } elseif (!preg_match("/^[a-zA-Z0-9_]{3,50}$/", $username)) {
        $errors[] = "Username must be 3-50 characters (letters, numbers, underscore)";
    }

    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email";
    }

    // Password validation
    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters";
    }
    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/', $password)) {
        $errors[] = "Password must contain a lowercase letter, an uppercase letter, and a number";
    }

    // Confirm password
    if ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match";
    }

    if (empty($errors)) {
        try {
            // Check whether username or email already exists
            $stmt = $conn->prepare(
                "SELECT id FROM users
                 WHERE username = :username OR email = :email"
            );

            $stmt->execute([
                ":username" => $username,
                ":email" => $email
            ]);

            if ($stmt->fetch()) {
                $errors[] = "Username or email already exists";
            } else {
                // Never store a plain-text password
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $stmt = $conn->prepare(
                    "INSERT INTO users (username, email, password)
                     VALUES (:username, :email, :password)"
                );

                $stmt->execute([
                    ":username" => $username,
                    ":email" => $email,
                    ":password" => $hashedPassword
                ]);

                header("Location: login.php");
                exit;
            }
        } catch (PDOException $e) {
            $errors[] = "Registration failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register Account</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    
        <?php require_once "navbar.php"; ?>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">

                        <h3 class="text-center mb-4">Create Account</h3>

                        <?php if (!empty($errors)) { ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error) { ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php } ?>
                                </ul>
                            </div>
                        <?php } ?>

                        <form method="post" action="register.php">

                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" id="username" name="username"
                                    value="<?php echo htmlspecialchars($username); ?>"
                                    required class="form-control">
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email"
                                    value="<?php echo htmlspecialchars($email); ?>"
                                    required class="form-control">
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" id="password" name="password"
                                    required class="form-control">
                            </div>

                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                <input type="password" id="confirm_password" name="confirm_password"
                                    required class="form-control">
                            </div>

                            <button class="btn btn-success w-100" type="submit">Register</button>

                        </form>

                        <p class="text-center mt-3 mb-0">
                        Already have an account? Log in  <a href="login.php">Login</a>
                        </p>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>