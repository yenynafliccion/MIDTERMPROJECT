<?php
$conn = new PDO("mysql:host=localhost;dbname=db_system", "root", "");
$stmt=$conn->prepare("SELECT *FROM tb_patient");
$stmt->execute();

$patientdata = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($patientdata);

?>