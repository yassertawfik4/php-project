<?php

// var_dump($_POST);

// store data ---> data base 
require "connection.php";


if (isset($_POST["btn-register"])) {
    $userName = $_POST['name'];
    $userEmail = $_POST['email'];
    $userPassword = $_POST['password'];
  
    $namePattern = "/^[a-zA-Z]{3,}$/";
    if (!preg_match($namePattern, $userName)) {
        header("location:register.php?message=enter vaild name must be more than 3 characters");
    }
    $passwordPattern = "/^[0-9]{6,15}$/";
    if (!preg_match($passwordPattern, $userPassword)) {
        header("location:register.php?passwordmessage=enter vaild password must be more than 6 numbers and less than 15 ");
    }    $encreptedPassword = password_hash($userPassword, PASSWORD_DEFAULT);


    if (!filter_var($userEmail, FILTER_VALIDATE_EMAIL)) {
        header("location:register.php?passwordmessage=enter vaild Email");
    }
    $query = "select email from users where email='$userEmail'";
    $data = $connection->query($query);
    $result = $data->fetchAll(PDO::FETCH_ASSOC);
    if ($result)  // []
    {

        header("location:register.php?passwordmessage=this email already exist");
        exit;
    }
    try {
        $query = "insert into users (name,email,password) values(:name,:email,:password)";

        $sqlQuery = $connection->prepare($query);
        $sqlQuery->execute(
            [
                ':name' => $userName,
                ':email' => $userEmail,
                ':password' => $encreptedPassword,
            ]
        );
    } catch (PDOException $e) {

        echo $e->getMessage();

    }
}
if (isset($_POST["btn-login"])) {

    $userEmail = $_POST['email'];
    $userPassword = $_POST['password'];
    $query = "select * from users where email=:email";
    $sqlQuery = $connection->prepare($query);
    $sqlQuery->execute([
        ':email' => $userEmail
    ]);
    $user = $sqlQuery->fetch(PDO::FETCH_ASSOC);
    if ($user &&  password_verify($userPassword, $user["password"])) {

        $_SESSION['login_ID'] = $user['id'];
        header("location:profile.php?message=login success");
        exit;
    } else {
        header("location:login.php?message=check your email or password");
        exit;
    }
}

if (isset($_GET["action"]) && $_GET["action"] == "getAll") {
    try {
        $query = "select id, name, email from users";
        $sqlQuery = $connection->prepare($query);
        $sqlQuery->execute();
        $users = $sqlQuery->fetchAll(PDO::FETCH_ASSOC);

        if ($users) {
            echo json_encode([
                'status' => 'success',
                'data' => $users
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'No users found'
            ]);
        }
    } catch (PDOException $e) {
        echo json_encode([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    }
    exit;
}

if (isset($_POST["btn-update"])) {

    $userId = $_POST['id'];
    $userName = $_POST['name'];
    $userEmail = $_POST['email'];

    if (!preg_match("/^[a-zA-Z]{3,}$/", $userName)) {
        header("location:index.php?message=Invalid Name");
        exit;
    }

    if (!filter_var($userEmail, FILTER_VALIDATE_EMAIL)) {
        header("location:index.php?message=Invalid Email");
        exit;
    }

    $query = "UPDATE users 
              SET name=:name, email=:email 
              WHERE id=:id";

    $stmt = $connection->prepare($query);
    $stmt->execute([
        ':name' => $userName,
        ':email' => $userEmail,
        ':id' => $userId
    ]);

    header("location:index.php?message=User Updated Successfully");
    exit;
}
if (isset($_GET["action"]) && $_GET["action"] == "delete" && isset($_GET["id"])) {
    $userId = $_GET['id'];

    try {
        $query = "delete from users where id=:id";
        $sqlQuery = $connection->prepare($query);
        $result = $sqlQuery->execute([
            ':id' => $userId
        ]);

        if ($result) {
            header("location:index.php?message=User deleted successfully");
            exit;
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}