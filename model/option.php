<?php
// Setting Option 
    function set_option($name,$value){
        $conn = get_connect();
        if(empty($name) || empty($value)){
            return false;
        }
    
        $sql = "SELECT * FROM `option` WHERE name='$name'";
        $result = $conn->query($sql);
        // Update query 
        if ($result->num_rows > 0) { 
             $sql = "UPDATE `option` SET value = '$value' WHERE name = '$name'";
             if ($conn->query($sql) === TRUE) {
                 return true;
             } else {
                 return false;
             }
        }
    
        $sql = "INSERT INTO `option` VALUE('','$name','$value','')";
        if ($conn->query($sql) === TRUE) {
            return true;
        } else {
            return false;
        }
    }

// Getting the option 
function get_option($str){
    $conn = get_connect();
    if(empty($str)){
        return false;
    }
    $sql = "SELECT * FROM `option` WHERE name='$str'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
             return $row;
        }
    } else {
        return false;
    }
}