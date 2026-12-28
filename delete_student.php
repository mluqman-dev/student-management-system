<?php

include "db.php";

// Deleting changes data, so only accept POST (not a plain link)
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);

    if ($id) {
        try {
            $sql = "DELETE FROM students WHERE id=:id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([":id" => $id]);
            
        } catch (PDOException $e) {
            die("Error: " . $e->getMessage());
        }
    }
}

header("Location: view_students.php");
exit;
