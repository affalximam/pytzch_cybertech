<?php 

    session_start();

    if (!isset($_SESSION['user'])) {
        if($page = "home") {
            header("Location: ../login.php");
        } else {
            header("Location: ../login.php");
        }
    };

    $sessionUser = $_SESSION['user'];
    $sessionLayoutType = 2;

    $query = "SELECT role FROM user WHERE name = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $sessionUser);
    $stmt->execute();
    $result = $stmt->get_result();
    $userRole = "";

    if ($row = $result->fetch_assoc()) {
        $userRole = $row['role'];
    }

    if ($pageAccess == "allUser") {

        if($userRole == "Admin") {
            $sessionLayoutType = 1;
        } else if ($userRole == "Owner") {
            $sessionLayoutType = 2;
        } else if ($userRole == "Engineer") {
            $sessionLayoutType = 3;
        }

    } else if ($pageAccess == "Admin" && ($userRole == "Admin" OR $userRole == "Owner")) {

        if($userRole == "Admin") {
            $sessionLayoutType = 1;
        } else if ($userRole == "Owner") {
            $sessionLayoutType = 2;
        }
    
    } else if ($pageAccess == "Owner" && $userRole == "Owner") {

        $sessionLayoutType = 2;
    
    } else {

        header("Location: $redirect");
        exit();

    }

    