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
function message($msg){
    echo "<div style='padding: 40; text-align: center; background: #ccc9c97d; color: #424141ff; margin: 50px; border: 2px solid #0e0d0dff; border-radius: 20px;'>$msg</div>";
}
 function dd($var){
    echo "<pre style='padding: 12px; color: #e73ac0; z-index: 999; position: fixed; background-color: #faf9f6; width: 90%; margin: 10px; border-radius: 20px; border-left: 3px solid #b12391;'>";
        var_dump($var);
    echo "</pre>";

 }