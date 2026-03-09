	
	
	/**
	 * Get the HTML object using the givin ID
	 * 
	 * @param String ID
	 * @return HTML Object
	 */
	function $$(id) {
		return document.getElementById(id);
	}
	
	
	/**
	 * Get the customer and the product data using the AJAX request on "ajax.php"
	 *  the searchable fields is ADSL Phone No. with ADSL Area Code, ADSL user name or ADSL subscription ref 
	 * 
	 * @return boolean false
	 */
	function getCustomerData() {
		
		$("#searchButt").attr("disabled", "disabled");
		$("#searchButt").val("Searching...");
		$("#searchButt2").attr("disabled", "disabled");
		$("#searchButt2").val("Searching...");
		
		$("#searchButt").ajaxError(function(event, request, settings){
				$("#searchButt").val("Search");
				$("#searchButt").attr("disabled", "");
				$("#searchButt2").val("Search");
				$("#searchButt2").attr("disabled", "");
				alert("Error: Connection Failed.\n Kindly try again.");
			 });

		
		$.post("./ajax.php", { func: "searchForCustomer", 
							   adslPhoneNo: $("#adslPhoneNo").val(),
							   adslAreaCode: $("#adslAreaCode").val(),
							   username: $("#username").val(),
							   subscriptionRef: $("#subscriptionRef").val()
							  },
				  function(data){
					
					if(data.search(/error/i) == 0) {
						alert(data);
					} else {
						displayResults(data);
					}
					
					$("#searchButt").val("Search");
					$("#searchButt").attr("disabled", "");
					$("#searchButt2").val("Search");
					$("#searchButt2").attr("disabled", "");
					
				  });
		return false;
	}
	
	
	
	
	/**
	 * Fill the data got in there fields 
	 * data format is (fieldName:fieldValue\n)
	 * 
	 * @param data
	 * @return boolean false
	 */
	function displayResults(data) {
		var results = data.split("\n");
		for ( var i =0; i < results.length; i++) {
			var field = results[i].split(":");
			if(field[0] != "") {
				eval("var str = /"+field[0]+":/;");
				if($("#"+field[0]).attr("type") == "checkbox") {
					if(results[i].replace(str, "") == "true" || results[i].replace(str, "") == "1" || 
					   results[i].replace(str, "") == "Y" || results[i].replace(str, "") == "y") {
						$$(field[0]).checked = true;
					} else {
						$$(field[0]).checked = false;
					}
				} else {
					$("#"+field[0]).val(results[i].replace(str, ""));
				}
			}
		}
		return false;
	}