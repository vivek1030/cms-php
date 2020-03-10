<?php
// Fetch user 
function get_user($user,$pass){
    $conn = get_connect();
    $sql = "SELECT * FROM `user` WHERE username='$user' and password='$pass'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
             return $row;
        }
    } else {
        return false;
    }
}
