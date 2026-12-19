<?php
    
    header("Content-Type: application/json");
    require_once "config.php";
    
    //Tells code where to go whether the user is logging in or signing up
	if ($_SERVER["REQUEST_METHOD"] === "POST") {
		$action = $_POST["action"] ?? "";
		if ($action === "signup") {
            signup($conn);
        } elseif ($action === "login") {
            login($conn);
        } else {
            echo "Invalid action.";
        }
    }

    function signup($conn) {
        $firstName = $_POST["firstName"];
        $lastName = $_POST["lastName"];
        $username = $_POST["username"];
        $password = $_POST["password"];
        //Extra security: Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        //Input validation: Checking first and last name for letters only, and username & password for letters and numbers only
        if (!ctype_alpha($firstName) || !ctype_alpha($lastName)) {
            echo json_encode([
                "success" => false,
                "message" => "First and last name must contain letters only."
            ]);
            return;
        }

        if (!ctype_alnum($username) || !ctype_alnum($password)) {
            echo json_encode([
                "success" => false,
                "message" => "Username and password must contain letters and numbers only."
            ]);
            return;
        }

        //Safe SQL - Uses prepared statements to prevent SQL injection
        $sql = "INSERT INTO users (firstName, lastName, username, password) VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $firstName, $lastName, $username, $hashedPassword);

        //Tries to execute statement signup, output result which can be seen in browser terminal debug tab
        if ($stmt->execute()) {
            echo json_encode([
                "success" => true
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "Error registering user."
            ]);
        }

        $stmt->close();

    }

    function login($conn) {

		session_start();

        $username = $_POST["username"];
        $password = $_POST["password"];
        
        $sql = "SELECT id, username, password, is_admin FROM users WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        //Checks to see if there are credentials that match. 
        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user["password"])) {
                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["id"];
                $_SESSION["username"] = $user["username"];
                $_SESSION["is_admin"] = $user["is_admin"];

                echo json_encode([
                    "success" => true,
                    "message" => "Login Successful",
                    "username" => $user["username"],
                    "is_admin" => $user["is_admin"]
                ]);
                
            } else {
                echo json_encode([
                    "success" => false,
                    "message" => "Invalid username or password."
                ]);
            }
        } else {
            echo json_encode([
                "success" => false,
                "message" => "Invalid username or password."
            ]);
        }
    }
    
    $conn->close();

?>    