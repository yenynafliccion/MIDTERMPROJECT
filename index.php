<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Patient Data and Health Consultation Management System</h1>
    <div class="container">
        <div id="dashboard">
            <h2>Welcome to your Patient Portal :)</h2>
            <div>
                <nav>
                    <a href="profile.php">My Profile</a>
                    <a href="medical.php">Medical Record</a>
                    <a href="followUp.php">Next Follow-up</a>
                </nav>
            </div>
        </div>
    </div>
   
<div id="myprofile">
    <form id="frm_signup">
        <input type="text" id="txt_PatientID" placeholder="Patient ID">
        <input type="text" id="txt_PatientName" placeholder="Patient Name">
        <input type="text" id="txt_PatientBday" placeholder="Patient Birthday">
        <input type="text" id="txt_PatientContact" placeholder="Patient Contact">
        <input type="text" id="txt_PatientAddress" placeholder="Patient Address">

        <input type="submit" value="SAVE">
    </form>
    <table border="1">
        <thead>
            <tr>
                <td>Patient ID</td>
                <td>Patient Name</td>
                <td>Patient Birthday</td>
                <td>Patient Contact</td>
                <td>Patient Address</td>
            </tr>
        </thead>
    <tbody id="patient_data"></tbody>
    </table>
</div>
<script src="js/jquery.js"></script>
<script src="js/get_patient.js"></script>
<script>
    
$("#frm_signup").submit(function(e) {
     e.preventDefault();
    
    let txt_PatientID = $("#txt_PatientID").val();
    let txt_PatientName = $("#txt_PatientName").val();
    let txt_PatientBday = $("#txt_PatientBday").val();
    let txt_PatientContact = $("#txt_PatientContact").val();
    let txt_PatientAddress = $("#txt_PatientAddress").val();

    $.post("php/save.php", {
        txt_PatientID: txt_PatientID,
        txt_PatientName: txt_PatientName,
        txt_PatientBday: txt_PatientBday,
        txt_PatientContact: txt_PatientContact,
        txt_PatientAddress: txt_PatientAddress
    }, function(response) {
        alert(response);
        get_patient();
    });
});
    
get_patient();
</script>
</body>
</html>