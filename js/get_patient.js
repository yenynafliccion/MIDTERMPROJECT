function get_patient() {
    $.get('php/getpatient.php', function(response) {
        let patient = JSON.parse(response);

        let tableName = $("#patient_data");
        let tableData = "";

        for (let i = 0; i < patient.length; i++) {
            tableData += `<tr>
            <td>${patient[i].patient_id}</td>
            <td>${patient[i].pname}</td>
            <td>${patient[i].pday}</td>
            <td>${patient[i].pcontact}</td>
            <td>${patient[i].paddress}</td>
            </tr>`
        }
        tableName.html(tableData);
    });
}   