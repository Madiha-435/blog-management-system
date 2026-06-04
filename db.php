<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "blog_system"
);

if(!$conn){
    die("Database Connection Failed");
}

?>