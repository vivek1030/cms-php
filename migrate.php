<?php
$servername = "localhost";
$username = "root";
$password = "password";
$dbname = "cms1";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// sql to create table
$sql = "CREATE TABLE IF NOT EXISTS `user` ( `id` INT(20) NOT NULL AUTO_INCREMENT , `username` VARCHAR(50) NOT NULL , `password` VARCHAR(50) NOT NULL , `status` VARCHAR(20) NOT NULL , PRIMARY KEY (`id`))";

if (mysqli_query($conn, $sql)) {
    echo "Table MyGuests created successfully";
} else {
    echo "Error creating table: " . mysqli_error($conn);
}

$sql = "CREATE TABLE IF NOT EXISTS `page` ( `id` INT(20) NOT NULL AUTO_INCREMENT , `name` VARCHAR(255) NOT NULL , `slug` VARCHAR(255) NOT NULL , `status` VARCHAR(20) NOT NULL , `content` TEXT NOT NULL , PRIMARY KEY (`id`))";

if (mysqli_query($conn, $sql)) {
    echo "Table MyGuests created successfully";
} else {
    echo "Error creating table: " . mysqli_error($conn);
}

$sql = "CREATE TABLE IF NOT EXISTS `menu` ( `id` INT(20) NOT NULL AUTO_INCREMENT , `name` VARCHAR(50) NOT NULL , `slug` VARCHAR(255) NOT NULL , `parent` VARCHAR(255) NOT NULL , `haschild` VARCHAR(20) NOT NULL , PRIMARY KEY (`id`))";

if (mysqli_query($conn, $sql)) {
    echo "Table MyGuests created successfully";
} else {
    echo "Error creating table: " . mysqli_error($conn);
}
$sql = "CREATE TABLE IF NOT EXISTS `footer` ( `id` INT(20) NOT NULL AUTO_INCREMENT , `heading` VARCHAR(255) NOT NULL , `content` TEXT NOT NULL , PRIMARY KEY (`id`))";

if (mysqli_query($conn, $sql)) {
    echo "Table MyGuests created successfully";
} else {
    echo "Error creating table: " . mysqli_error($conn);
}
$sql = "CREATE TABLE IF NOT EXISTS `image` ( `id` INT(20) NOT NULL AUTO_INCREMENT , `name` VARCHAR(255) NOT NULL , `alt` VARCHAR(255) NOT NULL , `date` VARCHAR(50) NOT NULL , PRIMARY KEY (`id`))";

if (mysqli_query($conn, $sql)) {
    echo "Table MyGuests created successfully";
} else {
    echo "Error creating table: " . mysqli_error($conn);
}
$sql = "CREATE TABLE IF NOT EXISTS `option` ( `id` INT(20) NOT NULL AUTO_INCREMENT , `name` VARCHAR(255) NOT NULL , `value` TEXT NOT NULL , `meta` VARCHAR(255) NOT NULL , PRIMARY KEY (`id`))";

if (mysqli_query($conn, $sql)) {
    echo "Table MyGuests created successfully";
} else {
    echo "Error creating table: " . mysqli_error($conn);
}


mysqli_close($conn);



