<?php

$conn = new PDO("mysql:host=localhost; dbname=db_system", 'root', '');

$ID = $_POST['txt_PatientID'];
$Name= $_POST['txt_PatientName'];
$Bday = $_POST['txt_PatientBday'];
$Contact = $_POST['txt_PatientContact'];
$Address = $_POST['txt_PatientAddress'];

$query = $conn ->prepare("INSERT INTO tb_patient(patient_id, pname, pday, pcontact, paddress) VALUES(?,?,?,?,?)");

$query -> bindParam(1, $ID);
$query -> bindParam(2, $Name);
$query -> bindParam(3, $Bday);
$query -> bindParam(4, $Contact);
$query -> bindParam(5, $Address);

if ($query -> execute()){
    echo json_encode("Saved Successfully!");
}  else {
        echo json_encode("Failed to Save!");
}
?>