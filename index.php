<?php
    require_once 'core/config.php';
    require_once 'model/main.php';
    require_once 'core/route.php';

    // Route value 
    $url = $_SERVER['REQUEST_URI'];
    $sub_url = explode("/",$url);
    if($url == '/'){
        echo "Welcome Page";
    }
    elseif(count($sub_url) > 1 ){
        // POST TYPE
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            post_url($sub_url[1],$sub_url);  
        }
        // GET TYPE
        else{
            get_url($sub_url[1],$sub_url);   
        }
 
    }
   