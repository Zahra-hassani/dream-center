<?php
include "connect.php";

$commond = "CREATE TABLE connector(id INT(11) AUTO_INCREMENT, course_id INT(11) NOT NULL, student_id INT(11) NOT NULL, PRIMARY KEY (id),)";

if($connect->query($commond)=== true){
    echo "connetor table created successfully";
}
else{
    echo "ccan not create table";
}



?>