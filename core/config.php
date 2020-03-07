<?php
    session_start();
    // database config
    function get_connect(){ 
        $servername = "localhost";
        $username = "root";
        $password = "password";
        $dbname = "cms1";
        $conn = mysqli_connect($servername, $username, $password, $dbname);
        return $conn;
    }
    // ROOT directory define
    $dir = $_SERVER['HTTP_HOST']; 
    define("ROOT",'http://'.$dir);
     
    function check_auth(){
       if(isset($_SESSION['username']) and $_SESSION['userid'] and !empty($_SESSION['userid']) and !empty($_SESSION['username']) ){
           return true;
       }
       else{
           return false;
       }
    }
