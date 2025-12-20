<?php defined('BASE_PATH') or die ("Permision Denied!");


function isAjaxRequest(){
    if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        return true;
    }
    return false;
}

function diePage($msg){
    echo "<div style='padding: 40; text-align: center; background: #ee66a17d; color: #a41e35; margin: 50px; border: 2px solid #4f1414; border-radius: 20px;'>$msg</div>";
    die();
}
