<?php
require_once "admin/configdb/dbconfig.php";

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if (empty($name) || empty($email) || empty($message)) {
        echo json_encode([
            "status" => "error",
            "message" => "All fields are required"
        ]);
        exit;
    }

    $stmt = mysqli_prepare($con, "INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $message);

        if (mysqli_stmt_execute($stmt)) {
            echo json_encode([
                "status" => "success",
                "message" => "Message sent successfully"
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "Database error"
            ]);
        }

        mysqli_stmt_close($stmt);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "SQL error"
        ]);
    }

    mysqli_close($con);

} else {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request"
    ]);
}
?>