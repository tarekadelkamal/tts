

       
      
$(document).ready(function() {
	
	
   
$('#all_schedual_info').click(function(){
	var ticket_no = $("#item_id").val(),
    url = $("#get_all_schedualing_data").val();

   $.ajax({
            url: url,
            type: "GET",
            data: { ticket_no},
            dataType: "json",
            success: function (data) {
              
                if(typeof data  ==  "object")
                { 
                    
					appendDataToTable(data);
                }
                if(data == 'error')
                {
                    alert('No Data Found');
                }
                
            },
            error: function (){
                alert("Can't retrieve needed data ");
            }
        });
});


});
  


// Function to append specific data fields to the HTML table
function appendDataToTable(data) {
    var table = document.getElementById('schedualing_info'); // Replace with your actual table ID
    var tbody = document.getElementById('schedualing_info_body'); // Replace with your actual tbody ID

    // Clear existing rows from the tbody
    while (tbody.firstChild) {
        tbody.removeChild(tbody.firstChild);
    }

    data.forEach(function(item) { 
        var row = table.insertRow();
        
        // Define the fields you want to display
        var fields = ['preferred_from', 'preferred_to', 'scheduling_from', 'scheduling_to', 'action_source', 'action_date'];

        fields.forEach(function(field) {
            var cell = row.insertCell();
            cell.textContent = item[field];
        });

        // Append the row to the tbody
        tbody.appendChild(row);
    });
}


