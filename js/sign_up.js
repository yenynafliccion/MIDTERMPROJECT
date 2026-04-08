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
    }, function(response){
        alert(response);        
    });
});

function get_patient(){
    $.get('', function(data) {
        let patient = JSON.parse(data);
        for (let   i = 0; i < patient.length; i++) {
            alert(patient[i].data);

        };
    })
}