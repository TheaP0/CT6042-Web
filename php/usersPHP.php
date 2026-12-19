
<?php
    session_start();
    header('Content-Type: application/json');

    require_once 'config.php';

    // Check whether the user is logged in
    if (!isset($_SESSION["user_id"])) {
        echo json_encode([
            "success" => false,
            "message" => "Not logged in."
        ]);
        exit();
    }

    // Check administrator privileges
    if (($_SESSION["is_admin"] ?? 0) != 1) {
        echo json_encode([
            "success" => false,
            "message" => "Unauthorised access."
        ]);
        exit();
    }

    // Retrieve usernames
    $sql = "SELECT id, username FROM users";
    $result = $conn->query($sql);

    $usernames = [];

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $usernames[] = [
                "id" => $row["id"],
                "username" => $row["username"]
            ];
        }
    }

    echo json_encode([
        "success" => true,
        "users" => $usernames
    ]);

    $conn->close();
?>
