<?php defined('BASE_PATH') or die ("Permision Denied!");

function getCurrentUserId(){
    //get login user id
    return 1;
}

function isLoggedIn(){
    return false;
}

function register($userData){
    global $pdo;
    $passHash = password_hash($userData['password'],PASSWORD_BCRYPT);
    $sql = "INSERT INTO users (name,email,password) VALUES (:name,:email,:pass);";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':name'=>$userData['name'],':email'=>$userData['email'], ':pass'=>$passHash]);
    return $stmt->rowCount() ? true : false;
}

function login(){
    return 1;
}