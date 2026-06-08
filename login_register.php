<?php

session_start();
require_once 'config.php';

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $checkEmail = $conn->query("SELECT email FROM user WHERE email = '$email'");
    if($checkEmail->num_rows > 0){
        $_SESSION['register_error'] = 'Email is already registered';
        $_SESSION['active_form'] = 'register';
    } else{
        $conn->query("INSERT INTO user (name, email, password, role) VALUE ('$name', '$email', '$password', '$role')");
    }
     header("Location: index.php");
     exit();
}

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = ($_POST['password']);
    
    $result = $conn->query("SELECT * FROM user where email = '$email'");
    if($result->num_rows > 0){
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['name'] = $user['name'];
            $_SESSION['password'] = $user['password'];

            if($user['role'] === 'subject_master'){
                header("Location: subject_master_page.php");
            }elseif ($user['role'] === 'class_master') {
                header("Location: class_master_page.php");
            } else {
                header("Location: academic_master_page.php");
            }
            exit();
        }
    }

    $_SESSION['login_error'] = 'Icorrect email or password';
    $_SESSION['active_form'] = 'login';
    header("Location: index.php");
    exit();
}
?>