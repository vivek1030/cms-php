<?php
    require_once 'core/config.php';
    require_once 'model/main.php';
    require_once 'core/route.php';

    // Route value 
    $url = $_SERVER['REQUEST_URI'];
    $sub_url = explode("/",$url);
    if($url == '/'){
        if(get_option('sethomepage')){
            $checkid = get_option('sethomepage');
            $row =  get_page_by_id($checkid['value']);
            if($row){
                require_once "view/theme1/header.php";
                require_once "view/theme1/content.php";
                require_once "view/theme1/footer.php";
            }
            else{
                echo "WELOCME TO CMS SYSTEM Set homepage from Admin Panel";
            }
        }
        else{
            echo "WELOCME TO CMS SYSTEM Set homepage from Admin Panel";
        }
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
   