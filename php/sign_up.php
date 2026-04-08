<?php

$conn = new PDO("mysql:host=localhost; dbname=db_system", 'root', '');


$ID = $_POST['txt_PatientID'];
$Name= $_POST['txt_PatientName'];
$Bday = $_POST['txt_PatientBday'];
$Contact = $_POST['txt_PatientContact'];
$Address = $_POST['txt_PatientAddress'];
?>