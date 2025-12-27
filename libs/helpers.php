<?php defined('BASE_PATH') or die ("Permision Denied!");


function isAjaxRequest(){
    if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        return true;
    }
    return false;
}
function site_url($url = ''){
    return BASE_URL . $url;
}
function diePage($msg){
    echo "<div style='padding: 40; text-align: center; background: #ee66a17d; color: #a41e35; margin: 50px; border: 2px solid #4f1414; border-radius: 20px;'>$msg</div>";
    die();
}
function message($msg , $cssClass = 'info'){
    echo "<div calss = '$cssClass' style='padding: 40; text-align: center; background: #a4a2a37d; color: #1b1819ff; margin: 50px; border: 2px solid #4f1414; border-radius: 20px;'>$msg</div>";
}
 function dd($var){
    echo "<pre style='padding: 12px; color: #e73ac0; z-index: 999; position: fixed; background-color: #faf9f6; width: 40%; margin: 10px; border-radius: 20px; border-left: 3px solid #b12391;'>";
        var_dump($var);
    echo "</pre>";

 }