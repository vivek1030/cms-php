<?php
    // Get Url 
    function get_url($url , $arr){
        // Admin Dashboard 
        if($url == 'cms-admin'){
            if(check_auth()){
                require_once "admin/header.php";
                require_once "admin/content.php";
                require_once "admin/footer.php";
            }
            else{
                header("Location: ".ROOT."/login"); 
            }
        }
        // Login Page 
        elseif($url == 'login'){
            if(check_auth()){
                header("Location: ".ROOT."/cms-admin"); 
            }
            else{
                require_once "admin/header.php";
                require_once "admin/adminlogin.php";
                require_once "admin/footer.php";
            }
        
        }

        // Logout 
        elseif($url == 'logout'){
            session_destroy();
            header("Location: ".ROOT."/login"); 
        }

        // Other Pages 
        else{
           $row =  get_page_by_slug($url);
            if($row){
                require_once "view/theme1/header.php";
                require_once "view/theme1/content.php";
                require_once "view/theme1/footer.php";
            }
            else{
                echo "Page not found";
            }
    
        }

    }


    // Post Url
    function post_url($url , $arr){
       // Authentication check 
        if($url == 'auth'){
                if(isset($_POST['username']) and isset($_POST['password'])){
                    $user = $_POST['username'];
                    $pass = $_POST['password'];
                    $result = get_user($user,$pass);
                    if($result){
                        $_SESSION['username'] = $result['username'];
                        $_SESSION['userid'] = $result['id'];
                        header("Location: ".ROOT."/cms-admin"); 
                    }
                    else{
                        header("Location: ".ROOT."/login"); 
                    }
                }
        }

        //Page add
        elseif($url == 'addpage'){
            if(add_page($_POST)){
                echo "success";
            }
            else{
                echo "failed";
            }
        }
        // Delete page 
        elseif($url == 'delpage'){
            $id = $_POST['id'];
            if(del_page($id)){
                echo "success";
            }
            else{
                echo "failed";
            }
        }    
        // Edit page 
        elseif($url == 'editpage'){
            if(edit_page($_POST)){
                echo 'success';
            }
            else{
                echo "failed";
            }
        }    
        // Add Menu 
        elseif($url == 'addmenu'){
            if(add_menu($_POST)){
                echo 'success';
            }
            else{
                echo "failed";
            }
        }    
        // Delete menu 
        elseif($url == 'delmenu'){
            if(del_menu($_POST['id'])){
                echo 'success';
            }
            else{
                echo "failed";
            }
        }    
         // Add Menu 
         elseif($url == 'addfooter'){
            if(add_footer($_POST)){
                echo 'success';
            }
            else{
                echo "failed";
            }
        } 
         // Upload Image 
         elseif($url == 'imgupload'){
            if(add_image($_FILES['image'])){
                $x = ROOT."/cms-admin/image";
                header("Location: $x");
            }
            else{
                echo "error upload";
            }
        } 
        // Delete menu 
        elseif($url == 'delimage'){
            if(del_image($_POST)){
                echo 'success';
            }
            else{
                echo "failed";
            }
        } 
        // Delete menu 
        elseif($url == 'delfooter'){
            if(del_footer($_POST['id'])){
                echo 'success';
            }
            else{
                echo "failed";
            }
        } 
        // Set Homepage 
        elseif($url == 'sethomepage'){
            if(($_POST['id'])){
                $x = set_option('sethomepage',$_POST['id']);
                if($x)
                echo 'success';
                else
                echo "failed";
            }
            else{
                echo "failed";
            }
        } 
        // Set Logo 
        elseif($url == 'setlogo'){
            if(($_POST['data'])){
                $x = set_option('setlogo',$_POST['data']);
                if($x)
                echo 'success';
                else
                echo "failed";
            }
            else{
                echo "failed";
            }
        } 
        // Set Css 
        elseif($url == 'customcss'){
            if(($_POST['content'])){
                $x = set_option('customcss',$_POST['content']);
                if($x)
                echo 'success';
                else
                echo "failed";
            }
            else{
                echo "failed";
            }
        } 

    }