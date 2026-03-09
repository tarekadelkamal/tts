$(document).ready(function() {  
    var today = new Date();


    var dd = today.getDate();
    var mm = today.getMonth() + 1;
    var yyyy = today.getFullYear();
    var hour = today.getHours();
    var min = today.getMinutes();
    var second = today.getSeconds();
    report_table = $('#table_user_status').DataTable({
        responsive: true,
        paging: false,
        searching: false,
        dom: 'lBfrtip',
        buttons: [
            {
                extend: 'csv',
                text: 'Get User Status',
                title: 'UserStatus_' + dd + "_" + mm + "_" + yyyy + "_" + hour + "_" + min + "_" + second,
                exportOptions: {
                    modifier: {
                        search: 'none'
                    }
                }
            }
        ]
    });

});