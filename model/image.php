<?php
    // Add Image
    function add_image($arr){
        $tmp_dir = $arr['tmp_name'];
        $img_name = $arr['name']; 
        $ch = explode('.',$img_name);
        $imglist = array('jpg','png','jpeg','png');
        if(!in_array($ch[1],$imglist)){
            return false;
        }
        $target_file = "upload/".$img_name;
        if (file_exists($target_file)) {
           return false;
        }
        elseif(move_uploaded_file($tmp_dir, $target_file)){
            $conn = get_connect();
            $time = time();
            $sql = "INSERT INTO `image` VALUE('','$img_name','','$time')";
            if ($conn->query($sql) === TRUE) {
                return true;
            } else {
                return false;
            }
                
        }
        

    }