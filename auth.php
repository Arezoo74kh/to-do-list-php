<?php
include "./bootstrap/init.php";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $action = $_GET['action'];
    $params = $_POST;
    $home_url = site_url();
    if($action == 'register'){
        $result = register($params);
        if(!$result){
            message("Error: An error in Registration!");
        }else{
           header("Location:" . site_url());
        }
    }elseif($action == 'login'){
        $result = login($params['email'],$params['password']);
        if(!$result){
            message("Error: Email or password is incorrect!");
        }else{
            header("Location:" . site_url());
        }
    }
}

include "tpl/tpl-auth.php";
