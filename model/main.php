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

// PAGE add 
function add_page($arr){
    $conn = get_connect();
    $name = $arr['pname'];
    $slug = $arr['slug'];
    $content = htmlentities($arr['content']);
    if(empty($name) || empty($slug) || empty($content)){
        return false;
    }

    $sql = "SELECT * FROM `page` WHERE name='$name' or slug='$slug'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) { return false; }

    $sql = "INSERT INTO `page` VALUE('','$name','$slug','publish','$content')";
    if ($conn->query($sql) === TRUE) {
        return true;
    } else {
        return false;
    }
}

// View all Page 
function all_page(){
    $conn = get_connect();
    $sql = "SELECT * FROM `page`";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        return $row = $result->fetch_all(MYSQLI_ASSOC);
    } else {
        return false;
    }
}

// Delete page 
function del_page($id){
    $conn = get_connect();
    if(empty($id)){
        return false;
    }
    $sql = "DELETE FROM `page` WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        return true;
    } else {  
        return false;
    }
}
//Edit Page
function edit_page($arr){
    $conn = get_connect();
    
    if(empty($arr['id']) || empty($arr['pname']) || empty($arr['slug']) || empty($arr['content'])){
        return false;
        
    }
    $id = $arr['id'];
    $pname = $arr['pname'];
    $slug = $arr['slug'];
    $content = htmlentities($arr['content']);
    $sql = "UPDATE `page` SET name = '$pname', slug = '$slug', content = '$content' WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        return true;
    } else {
        return false;
    }
}

// Page by slug 
function get_page_by_slug($atr){
    $conn = get_connect();
    $sql = "SELECT * FROM `page` WHERE slug='$atr'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
             return $row;
        }
    } else {
        return false;
    }
}

// Page by ID 
function get_page_by_id($atr){
    $conn = get_connect();
    $sql = "SELECT * FROM `page` WHERE id=$atr";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
             return $row;
        }
    } else {
        return false;
    }
}

// Add Menu
function add_menu($arr){
    $conn = get_connect();
    $name = $arr['name'];
    $slug = $arr['slug'];
    if(empty($name) || empty($slug)){
        return false;
    }

    $sql = "SELECT * FROM `menu` WHERE name='$name'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) { return false; }
    $sql = "INSERT INTO `menu` VALUE('','$name','$slug','','no')";
    if ($conn->query($sql) === TRUE) {
        return true;
    } else {
        return false;
    }
}
// Delete page 
function del_menu($id){
    $conn = get_connect();
    if(empty($id)){
        return false;
    }
    $sql = "DELETE FROM `menu` WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        return true;
    } else {  
        return false;
    }
}

// View all Menu 
function all_menu(){
    $conn = get_connect();
    $sql = "SELECT * FROM `menu`";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        return $row = $result->fetch_all(MYSQLI_ASSOC);
    } else {
        return false;
    }
}

// Add footer
function add_footer($arr){
    $conn = get_connect();
    $heading = $arr['heading'];
    $content = htmlentities($arr['content']);
    if(empty($content)){
        return false;
    }
    $sql = "INSERT INTO `footer` VALUE('','$heading','$content')";
    if ($conn->query($sql) === TRUE) {
        return true;
    } else {
        return false;
    }
}

// View all Footer 
function all_footer(){
    $conn = get_connect();
    $sql = "SELECT * FROM `footer`";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        return $row = $result->fetch_all(MYSQLI_ASSOC);
    } else {
        return false;
    }
}