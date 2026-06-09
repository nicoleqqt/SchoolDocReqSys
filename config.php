<?php

$conn = mysqli_connect(
    "127.0.0.1",
    "root",
    "",
    "school_document_db",
    3309
);

if(!$conn){
    die("Database Connection Failed");
}
?>