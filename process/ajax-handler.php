<?php
include_once "../bootstrap/init.php";

if(!isAjaxRequest()){
   diePage("Invalid Request");
}
if(!isset($_POST['action']) || empty($_POST['action'])){
   diePage("Invalid Action!");
}

switch($_POST['action']){
    case "addFolder" :
        $folderName = $_POST['folderName'];
        if(!isset($folderName) || strlen($folderName) < 3){
            echo "نام فولدر باید بزرگ تر از 2 حرف باشد!";
            die();
        }
        echo addFolder($folderName);
    break;
    case "addTask" :
        $folderId = $_POST['folderId'];
        $taskTitle = $_POST['taskTitle'];
        if(empty($folderId)){
            echo "فولدر را انتخاب کنید!";
            die();
        }
        if(!isset($taskTitle) || strlen($taskTitle) < 3){
            echo "عنوان تسک باید بزرگ تر از 2 حرف باشد!";
            die();
        }
        echo addTask($taskTitle,$folderId);
    break;
    case "doneSwitch" :
        $taskId = $_POST['taskId'];
        if(!isset($taskId) || !is_numeric($taskId)){
            echo "آیدی تسک معتبر نیست!";
            die();
        }
        echo doneSwitch($taskId);
    break;
    default:
        diePage("Invalid Action!");
}

