<?php
include "connect.php";

$commond = "CREATE TABLE courses(id INT(11) AUTO_INCREMENT, title VARCHAR(32) NOT NULL, start_at DATETIME DEFAULT CURRENT_TIME, PRIMARY KEY (id))";
if($connect->query($commond)=== true){
    echo "courses table created successfully";
}
else{
    echo "can not create table";
}

?>