<?php
include "connect.php";

$commond = "CREATE TABLE students(id INT(11) AUTO_INCREMENT, name VARCHAR(40) NOT NULL, lastname VARCHAR(30) NOT NULL,address_province VARCHAR(30) NOT NULL, address_district VARCHAR(30) NOT NULL,address_town VARCHAR(20) NOT NULL, address_village VARCHAR(30) NOT NULL,registration_date DATETIME DEFAULT CURRENT_TIME, PRIMARY KEY (id))";

if($connect->query($commond)=== true){
    echo "Students table created successfully";
}
else{
    echo "can not create table";
}



?>