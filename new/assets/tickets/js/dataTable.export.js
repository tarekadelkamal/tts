$(document).ready(function() {
	
	$('#dataTables-example').DataTable({
		dom: 'lBfrtip',
        buttons: [{
            extend: 'csv',
            text: 'Export all data',
        }],
        "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]]
    });
});