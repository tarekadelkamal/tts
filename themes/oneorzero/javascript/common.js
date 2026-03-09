//set defualt selected group and defualt all status CR# 21421
var $defualtAllStatus = "";
var $defualtAllProblem = "";
var $defualtGroup = "";
var platform_name = "";
$(document).ready(function(){
 
document.onkeydown = function(e) {
  if(event.keyCode == 123) {
     return false;
  }
  if(e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) {
     return false;
  }
  if(e.ctrlKey && e.shiftKey && e.keyCode == 'C'.charCodeAt(0)) {
     return false;
  }
  if(e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)) {
     return false;
  }
  if(e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)) {
     return false;
  }
}
	// $(document).ready(function () {
	document.addEventListener('contextmenu', function(e) {
	  e.preventDefault();
	});
	 
    if(document.getElementById('status'))
    {
        //get all defualt status
        $defualtAllStatus = $("#status").html();
    }else{
        $defualtAllStatus = $("#custom_field_3").html();
    }
    if(document.getElementById('drpGroup'))
    {
        //get defualt group
        $defualtGroup = $("#drpGroup").val();
    }
	$("#updateR #drpGroup").change(function(){

    if($(this).val() == '20' || $(this).val() == '40'){
        $("#updateR #status").empty();
        var optn = document.createElement("OPTION");
        optn.text = "Open";
        optn.value = "Open";
        $("#updateR #status").append(optn);
    }else{
        $("#updateR #status").html($defualtAllStatus);
    }
});
 //get current platform name
    platform_name = $("[name='custom_field_19']").val();

    if($("[name='custom_field_18']") && (platform_name == 'ADSL' || platform_name == 'VDSL'))
    {
        //get defualt problem
        $defualtAllProblem = $("[name='custom_field_18']").html();
    }
    
    //CR#25543
    //set date time picker for fields with class(datetimepicker)
    $321(".datetimepicker").datetimepicker({
        value:"",
        format: 'Y/m/d H:i',
        formatTime: 'H:i',
        formatDate: 'Y/m/d',
		step: 15
    });

});
/*
 *Displays row with default style of display:none
 */
function showRow(rowID)
{
    obj = document.getElementsByTagName('tr');
    for (var i=0; i<obj.length; i++)
    {
        if (obj[i].id == rowID)
            obj[i].style.display = '';
    }
}
function hideRow(rowID)
{
    obj = document.getElementsByTagName('tr');
    for (var i=0; i<obj.length; i++)
    {
        if (obj[i].id == rowID)
            obj[i].style.display = 'none';
    }
}
function StripSpaces(sdata) {

    // Takes spaces from front of string (Could do with replace?)
    sdata = sdata.replace(/^\s+/,"");
    sdata = sdata.replace(/\s+$/,"");

    sdata = ((sdata.indexOf(' ',0) == 0) && (sdata.length == 1)) ? '' : sdata;

    return sdata;
}

function fieldRequired(fieldNameArray) {

    // Set field array
    var fieldArray = document.getElementsByName(fieldNameArray);
    // Strip spaces from the end
    var fieldValue = StripSpaces(fieldArray[0].value);
    // Check for empty
    return (fieldValue.length < 1);
}

function fieldString(fieldNameArray) {
    // Set the check variable to false to return if passes test
    var check = false;
    // Set field array
    var fieldArray = document.getElementsByName(fieldNameArray);
    // Strip spaces from the end
    var fieldValue = StripSpaces(fieldArray[0].value);

    return ((/[^a-z\s'-\.]/gi.test(fieldValue)) || fieldValue.length == 0);
}

function fieldAlphanumeric(fieldNameArray) {
    // Set the check variable to false to return if passes test
    var check = false;
    // Set field array
    var fieldArray = document.getElementsByName(fieldNameArray);

    return (/[\W]/gi.test(fieldArray[0].value));
}

function fieldDate(testType,fieldNameArray,dateFormat) {

    var fieldArray = document.getElementsByName(fieldNameArray);
    var fieldValue = (testType != "dt") ? fieldArray[0].value : fieldArray[0].value.split(" ")[0];
    var y;
    var m;
    var d;

    switch(dateFormat)
    {
        // Check field conforms to DMY format
        case "DMY":
            y = (fieldValue.split("/")[2]) ? fieldValue.split("/")[2] : fieldValue.split("-")[2];
            m = (fieldValue.split("/")[1]) - 1;
            m = (m || m == 0) ? m : (fieldValue.split("-")[1]) - 1;
            d = fieldValue.split("/")[0];
            d = (d != fieldValue) ? d : fieldValue.split("-")[0];
            break;
        case "MDY":
            y = fieldValue.split("/")[2];
            y = (y) ? y : fieldValue.split("-")[2];
            m = (fieldValue.split("/")[0]) - 1;
            m = (m || m == 0) ? m : (fieldValue.split("-")[0]) - 1;
            d = fieldValue.split("/")[1];
            d = (d) ? d : fieldValue.split("-")[0];
            break;
    }

    if (dateFormat == "DMY" || dateFormat == "MDY") {
        // Following determines the century
        var today = new Date();
        var yy = new String();
        yy = today.getFullYear() + '';
        y = (y > 50) ? (yy.substr(0,2) - 1) + y : yy.substr(0,2) + y;
        // Perform valid date test
        with (new Date(y, m, d)) {
            return !( getMonth() == m && getDate() == d && getFullYear() == y);
        }
    }

    return false;
}

function fieldTime(testType,fieldNameArray,timeFormat) {

    var fieldArray = document.getElementsByName(fieldNameArray);
    var fieldValue = (testType != "dt") ? fieldArray[0].value : fieldArray[0].value.split(" ")[1];

    if (timeFormat == "HHMM") {
        return (fieldValue.split(":")[0] > 23 || fieldValue.split(":")[1] > 59);
    } else {
        return (fieldValue.split(":")[0] > 23 || fieldValue.split(":")[1] > 59 || fieldValue.split(":")[2] > 59);
    }
}

function fieldIP(fieldNameArray) {

    // create reqular expression to validate that the
    // format of the string is at least correct
    var reg = /^\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3}$/;
    var fieldArray = document.getElementsByName(fieldNameArray);

    // test the input string against the regular expression
    if (reg.test(fieldArray[0].value)) {

        // now, validate the separate parts
        var parts = fieldArray[0].value.split(".");

        return (parseInt(parseFloat(parts[0])) == 0);

        for (var i=0; i<parts.length; i++) {
            return (parseInt(parseFloat(parts[i])) > 255);
        }
        return false;
    } else {
        return true;
    }
}

function fieldEmail(fieldNameArray) {

    // Set field array
    var fieldArray = document.getElementsByName(fieldNameArray);

    var fieldDataArray = fieldArray[0].value.split(",");

    // Standard Email reg exp check
    var reg = /^([-!#$%&\'*+\\./0-9=?A-Z^_`a-z{|}~])+\@([-!#$%&\'*+\\/0-9=?A-Z^_`a-z{|}~])+\.([A-Za-z0-9\.-]{1,}?)$/;

    var checkError = false;
    for (var i = 0; i < fieldDataArray.length; i++) {
        checkError = !(reg.test(fieldDataArray[i]));
    }
    return checkError;
}

function fieldRegexp(fieldNameArray,regTest) {

    // Set field array
    var fieldArray = document.getElementsByName(fieldNameArray);

    var reg = new RegExp(regTest);

    // Standard Email reg exp check
    return !(reg.test(fieldArray[0].value));
}
function fieldCheck(errorHeader,testTypeArray,fieldNameArray,errorMsgArray,requiredMsgArray,requiredArray) {

    // errorHeader = Starting message on the error line
    // testTypeArray = Test to perform (Numeric, String....)
    // fieldNameArray = Name of field
    // errorMsgArray = Message to be displayed if field does not work
    // requiredMsgArray = Message array for required fields if set
    // requiredArray = boolean operator to determine if field is required
    var outError = new String();

    // Loop through the fields passed and then perform tests
    for (var i = 0; i < fieldNameArray.length; i++)
    {
        // Check to see if field is required and if it is empty report the error
        if(requiredArray[i] && fieldRequired(fieldNameArray[i])){
            outError += '- ' + requiredMsgArray[i] + '\n';
        }else{

            if (document.getElementsByName(fieldNameArray[i])[0].value != '')
            {
                switch(testTypeArray[i].split(",")[0])
                {
                    // Checks field has numerics only
                    case "numeric":
                        var tempArray = document.getElementsByName(fieldNameArray[i]);
                        if (isNaN(tempArray[0].value)) {
                            outError += '- ' + errorMsgArray[i] + '\n';
                        }
                        break;
                    // Checks field has Alphabetic, apostrophes, hyphens and full-stops
                    case "string":
                        if (fieldString(fieldNameArray[i])) {
                            outError += '- ' + errorMsgArray[i] + '\n';
                        }
                        break;
                    // Checks field contains Alphanumerics only (Space, Alphabetics and1
                    // Numbers Only)
                    case "alphanumeric":
                        if (fieldAlphanumeric(fieldNameArray[i])) {
                            outError += '- ' + errorMsgArray[i] + '\n';
                        }
                        break;
                    case "date":
                        if (fieldDate("",fieldNameArray[i],testTypeArray[i].split(",")[1])) {
                            outError += '- ' + errorMsgArray[i] + '\n';
                        }
                        break;
                    case "time":
                        if (fieldTime("",fieldNameArray[i],testTypeArray[i].split(",")[1])) {
                            outError += '- ' + errorMsgArray[i] + '\n';
                        }
                        break;
                    case "datetime":
                        if (fieldDate("dt",fieldNameArray[i],testTypeArray[i].split(",")[1])  || fieldTime("dt",fieldNameArray[i],testTypeArray[i].split(",")[2])) {
                            outError += '- ' + errorMsgArray[i] + '\n';
                        }
                        break;
                    case "ip":
                        if (fieldIP(fieldNameArray[i])) {
                            outError += '- ' + errorMsgArray[i] + '\n';
                        }
                        break;
                    case "email":
                        if (fieldEmail(fieldNameArray[i])) {
                            outError += '- ' + errorMsgArray[i] + '\n';
                        }
                        break;
                    case "regexp":
                        if (fieldRegexp(fieldNameArray[i],testTypeArray[i].split(",")[1])) {
                            outError += '- ' + errorMsgArray[i] + '\n';
                        }
                        break;
                }
            }
        }
    }
    if (text_sanitizer() == false)
    {
        if ($("#add_item_but").val() == 'Add')
        {
            alert("Any special character repetition will not be allowed");
            return false;
        }
    }
    var CPEResults=validateCPE();  // CR# 13126
    if (outError.length > 0) {
        errorMsgArray = errorHeader + '\n\n' + outError+ ' ' +CPEResults;
        alert(errorMsgArray);
        return false;
    } else {
        if(CPEResults!='')  // CR# 13126
        {
            alert(CPEResults);  // CR# 13126
            return false;
        }
        else
        {
            $("#custom_field_52").removeAttr( "disabled" );
            $("#custom_field_55").removeAttr( "disabled" );
            $("#custom_field_62").removeAttr( "disabled" );
            return true;
        }
    }
}
function checkNumber(mobileNumber){
    alert("jj");
    var fieldId = document.getElementById("mobileNumber").value;
    alert(fieldId);
    if(fieldId.value != ''){
        if (isNaN(fieldId.value)) {
            alert( '- ' + "Numeric data must be entered in field" + '\n');
        }
    }else {
        alert( "Value must be entered");
    }
}

function subMenuCheck(subMenuError,errorHeader,testTypeArray,fieldNameArray,errorMsgArray,requiredMsgArray,requiredArray){

    var fieldsOK = fieldCheck(errorHeader,testTypeArray,fieldNameArray,errorMsgArray,requiredMsgArray,requiredArray)
    if (!fieldsOK) {
        return false;
    }
    var fieldType = document.getElementsByName("field_type");
    var subMenuName = document.getElementsByName("sub_menu");
    if (fieldType[0].value == "subMenu" && subMenuName[0].value == "0") {
        alert(subMenuError);
        return false;
    }
    return true;
}

function urlParser(name){
    name = name.replace(/[\[]/,"\\\[").replace(/[\]]/,"\\\]");
    var regexString = "[\\?&]"+name+"=([^&#]*)";
    var regex = new RegExp(regexString);
    var regexAnswer = regex.exec(window.location.href);
    if (regexAnswer == null) {
        return "";
    } else {
        return regexAnswer[1];
    }
}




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
var ajaxErrorSetted = false;
function getCustomerData() {
    $("[name='search_button']").attr("disabled", "disabled");
    $("[name='search_button_offline']").attr("disabled", "disabled");
    $("[name='search_button']").val("Searching...");

    if(ajaxErrorSetted == false) {
        $("[name='search_button']").ajaxError(function(event, request, settings){
            $("[name='search_button']").val("Search");
            $("[name='search_button']").attr("disabled", "");
            $("[name='search_button_offline']").attr("disabled", "");
            alert("Error: Connection Failed.\n Kindly try again.");
        });
        ajaxErrorSetted = true;
    }

    //searchForEVDOCustomer
    var functionName='';
    if($("[name='custom_field_19']").val()=='ADSL' || $("[name='custom_field_19']").val()=='VDSL')
        functionName="searchForCustomer";
    else
        functionName="searchForEVDOCustomer";

    $.post("./ajax.php", { func: functionName,
            ADSLAreaCode: $('[name=areacode]').val(),
            ADSLPhoneNumber: $('[name=custom_field_25]').val(),
            username: $('[name=custom_field_45]').val(),
            AccountNumber: $('[name=custom_field_22]').val()
        },
        function(data){
            if(data == '') {
                alert("No Customer Found");
            } else {
                displayResults(data);
            }

            $('#custom_field_62').val('');
            if ($('#drpGroup').val() == '20')
            {

                $('#custom_field_62').val($('#pop_sla').val());
            }


            $("[name='search_button']").val("Search");
            $("[name='search_button']").attr("disabled", "");
            $("[name='search_button_offline']").attr("disabled", "");

        });
    return false;
}

function getFTTHCustomerData() {

    $("[name='search_button']").attr("disabled", "disabled");
    $("[name='search_button_offline']").attr("disabled", "disabled");
    $("[name='search_button']").val("Searching...");

    if(ajaxErrorSetted == false) {
        $("[name='search_button']").ajaxError(function(event, request, settings){
            $("[name='search_button']").val("Search");
            $("[name='search_button']").attr("disabled", "");
            $("[name='search_button_offline']").attr("disabled", "");
            alert("Error: Connection Failed.\n Kindly try again.");
        });
        ajaxErrorSetted = true;
    }

    $.post("./ajax.php", { func: "searchForFTTHCustomer",
            ADSLAreaCode: $('[name=areacode]').val(),
            ADSLPhoneNumber: $('[name=custom_field_25]').val(),
            username: $('[name=custom_field_45]').val(),
            AccountNumber: $('[name=custom_field_22]').val()
        },
        function(data){
            if(data == '') {
                alert("No Customer Found");
            } else {
                displayResults(data);
            }

            $("[name='search_button']").val("Search");
            $("[name='search_button']").attr("disabled", "");
            $("[name='search_button_offline']").attr("disabled", "");

        });
    return false;
}

function searchForDomainCustomer() {

    $("[name='search_button']").attr("disabled", "disabled");
    $("[name='search_button']").val("Searching...");
    $("[name='search_button_offline']").attr("disabled", "disabled");

    if(ajaxErrorSetted == false) {
        $("[name='search_button']").ajaxError(function(event, request, settings){
            $("[name='search_button']").val("Search");
            $("[name='search_button']").attr("disabled", "");
            $("[name='search_button_offline']").attr("disabled", "");
            alert("Error: Connection Failed.\n Kindly try again.");
        });
        ajaxErrorSetted = true;
    }

    $.post("./ajax.php", { func: "searchForDomainCustomer",
            DomainName: $('[name=custom_field_9]').val(),
            username: $('[name=custom_field_45]').val(),
            AccountNumber: $('[name=custom_field_22]').val()
        },
        function(data){
            if(data == '') {
                alert("No Customer Found");
            } else {
                displayResults(data);
            }

            $("[name='search_button']").val("Search");
            $("[name='search_button']").attr("disabled","");
            $("[name='search_button_offline']").attr("disabled","");


        });
    return false;
}


function getofflineCustomerData() {

    $("[name='search_button']").attr("disabled", "disabled");
    $("[name='search_button_offline']").attr("disabled", "disabled");
    $("[name='search_button_offline']").val("Searching...");

    if(ajaxErrorSetted == false) {
        $("[name='search_button_offline']").ajaxError(function(event, request, settings){
            $("[name='search_button_offline']").val("Search offline");
            $("[name='search_button_offline']").attr("disabled", "");
            $("[name='search_button']").attr("disabled", "");

            alert("Error: Connection Failed.\n Kindly try again.");
        });
        ajaxErrorSetted = true;
    }

    $.post("./ajax.php", { func: "searchForofflineCustomer",
            ADSLAreaCode: $('[name=areacode]').val(),
            ADSLPhoneNumber: $('[name=custom_field_25]').val(),
            username: $('[name=custom_field_45]').val(),
            AccountNumber: $('[name=custom_field_22]').val()
        },
        function(data){
            if(data == '') {
                alert("No Customer Found");
            } else {
                displayResults(data);
            }

            $("[name='search_button']").attr("disabled","");
            $("[name='search_button_offline']").val("Search Offline");
            $("[name='search_button_offline']").attr("disabled","");

        });
    return false;
}

function getofflineFTTHCustomerData() {
    $("[name='search_button']").attr("disabled", "disabled");
    $("[name='search_button_offline']").attr("disabled", "disabled");
    $("[name='search_button_offline']").val("Searching...");

    if(ajaxErrorSetted == false) {
        $("[name='search_button_offline']").ajaxError(function(event, request, settings){
            $("[name='search_button_offline']").val("Search offline");
            $("[name='search_button_offline']").attr("disabled", "");
            $("[name='search_button']").attr("disabled", "");

            alert("Error: Connection Failed.\n Kindly try again.");
        });
        ajaxErrorSetted = true;
    }

    $.post("./ajax.php", { func: "searchForofflineFTTHCustomer",
            ADSLAreaCode: $('[name=areacode]').val(),
            ADSLPhoneNumber: $('[name=custom_field_25]').val(),
            username: $('[name=custom_field_45]').val(),
            AccountNumber: $('[name=custom_field_22]').val()
        },
        function(data){
            if(data == '') {
                alert("No Customer Found");
            } else {
                displayResults(data);
            }

            $("[name='search_button']").attr("disabled","");
            $("[name='search_button_offline']").val("Search Offline");
            $("[name='search_button_offline']").attr("disabled","");


        });
    return false;
}

function searchForofflineDomainCustomer() {

    $("[name='search_button']").attr("disabled", "disabled");
    $("[name='search_button_offline']").attr("disabled", "disabled");
    $("[name='search_button_offline']").val("Searching...");

    if(ajaxErrorSetted == false) {
        $("[name='search_button_offline']").ajaxError(function(event, request, settings){
            $("[name='search_button_offline']").val("Search offline");
            $("[name='search_button_offline']").attr("disabled", "");
            $("[name='search_button']").attr("disabled", "");

            alert("Error: Connection Failed.\n Kindly try again.");
        });
        ajaxErrorSetted = true;
    }

    $.post("./ajax.php", { func: "searchForofflineDomainCustomer",
            DomainName: $('[name=custom_field_9]').val(),
            username: $('[name=custom_field_45]').val(),
            AccountNumber: $('[name=custom_field_22]').val()
        },
        function(data){
            if(data == '') {
                alert("No Customer Found");
            } else {
                displayResults(data);
            }

            $("[name='search_button']").attr("disabled","");
            $("[name='search_button_offline']").val("Search Offline");
            $("[name='search_button_offline']").attr("disabled","");


        });
    return false;
}


function getWIFICustomerData() {

    $("[name='search_button']").attr("disabled", "disabled");
    $("[name='search_button']").val("Searching...");
    $("[name='custom_field_22']").attr("readonly", "readonly");
    $("[name='custom_field_26']").attr("readonly", "readonly");
    $("[name='custom_field_27']").attr("readonly", "readonly");
    if(ajaxErrorSetted == false) {
        $("[name='search_button']").ajaxError(function(event, request, settings){
            $("[name='search_button']").val("Search");
            $("[name='search_button']").attr("disabled", "");
            alert("Error: Connection Failed.\n Kindly try again.");
        });
        ajaxErrorSetted = true;
    }

    $.post("./ajax.php", { func: "searchForWIFICustomer",
            username: $('[name=custom_field_45]').val(),
            mobile: $('[name=custom_field_28]').val()
        },
        function(data){
            if(data == '') {
                alert("No Customer Found");
            } else {
                displayResults(data);
            }

            $("[name='search_button']").val("Search");
            $("[name='search_button']").attr("disabled", "");

        });
    return false;
}

function ClosingReasonsByProblem() {
    if($("#custom_field_3").val()=='Closed' || $("#custom_field_3").val()=='Waiting for customer')
    //if($("#custom_field_3").val()=='Closed')
    {
        var problem=$("[name='custom_field_18']").val();
        var platform=$("[name='custom_field_19']").val();
        var status=$("[name='custom_field_3']").val();
        document.getElementById('closedReason').style.display='block';
        document.getElementById('closingText').style.display='block';
        document.getElementById('sub_closing_reason').style.display='block';
        document.getElementById('sub_closing_reason_text').style.display='block';
        if($("#custom_field_3").val()=='Waiting for customer')
        {
            $("#closingText").html("Sub reason");
        }
        else
        {
            $("#closingText").html("Closing reason");
        }
    }
    else
    {
        document.getElementById('closedReason').style.display='none';
        document.getElementById('closingText').style.display='none';
        document.getElementById('sub_closing_reason').style.display='none';
        document.getElementById('sub_closing_reason_text').style.display='none';
    }

    $.ajax({
        type: "POST",
        url: "./ajax.php",
        data: "problem="+problem+"&platform="+platform+"&status="+status+"&func=ClosingReasonsByProblem",
        success: function(returnedData) {
            //var array = returnedData.split(',');
            var array = JSON.parse(returnedData);
            if(array.length>0) // remove the old options
            {
                for(j=document.getElementById('closedR').options.length-1;j>=0;j--)
                {
                    document.getElementById('closedR').remove(j);
                }
            }
            for(i=0; i<array.length; i++)
            {
                var op = new Option(array[i].closingReason,array[i].closingReason);
                if(array[i].sub_closing_reason == null)
                    array[i].sub_closing_reason = "";
                op.setAttribute("sub_closing_reason",array[i].sub_closing_reason);
                $('#closedR').append(op);
            }
            $("#custom_field_63").val(array[0].sub_closing_reason);

            /*get sub closing reason from closing reason list*/
            $("#closedR").change(function(){
                var sub_closing_reason_value = $("option:selected", this).attr("sub_closing_reason");
                $("#custom_field_63").val(sub_closing_reason_value);
            });
        }
    });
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
    var flag = 0;
    for ( var i =0; i < results.length; i++) {
        var field = results[i].split(":");
        if(field[0] != "") {
            if(field[0] == 'custom_field_55')
            {
                $("#custom_field_55").attr('checked','checked');
                flag = 1;
            }
            eval("var str = /"+field[0]+":/;");
            $("[name='"+field[0]+"']").val(results[i].replace(str, ""));
        }
    }
    if(flag == 0)
    {
        $("#custom_field_55").removeAttr( "checked");
    }
    return false;
}
function Inint_AJAX() {
    try { return new ActiveXObject("Msxml2.XMLHTTP");  } catch(e) {} //IE
    try { return new ActiveXObject("Microsoft.XMLHTTP"); } catch(e) {} //IE
    try { return new XMLHttpRequest();          } catch(e) {} //Native Javascript
    alert("XMLHttpRequest not supported");
    return null;
};

function popUpWindow(){
    mobileNumber = document.updateItem.custom_field_28.value;
    window.open ("index.php?controller=item_management_main&subcontroller=item_management_manage&option=sms_Form&mobileNumber="+mobileNumber,"smswindow","location=1,status=1,scrollbars=1,width=900,height=900");
}
function getUrl(){
    var el = document.getElementById("sms_templet");
    var displayedVal= el[el.selectedIndex].text;
    var title = document.getElementById("title").value ;
    window.location = "index.php?controller=administration_main&subcontroller=administration_item_settings&option=delete_templet&title="+title;

}
function handleOnChange(name,val){
    var httpxml = null;
    httpxml = Inint_AJAX();
    function stateck()
    {
        if(httpxml.readyState==4)
        {
            var dataIn    = httpxml.responseText;
            var myarray   = dataIn.split('llllll');


            var arrayname = myarray[0].split(',');
            var arrayId   = myarray[1].split(',');


            // Before adding new we must remove previously loaded elements
            for(j=document.getElementById('supporter').options.length-1;j>=0;j--)
            {
                document.getElementById('supporter').remove(j);
            }

            for ( var i in arrayname )
            {
                var optn = document.createElement("OPTION");
                optn.text = arrayname[i];
                optn.value = arrayId[i];
                if(arrayId[i]==3)
                {
                    optn.selected='selected';
                }
                document.getElementById('supporter').options.add(optn);
            }


        }
    }

    httpxml.onreadystatechange=stateck;
    httpxml.open("GET","ajax.php?func=supporter_list&val="+val,true);

    httpxml.send(null); //send value

    if($('#drpGroup').val()  == $defualtGroup){

        if ($('#drpGroup').val() == '20')
        {
            var sla = $('#pop_sla').val();
            $('#custom_field_62').val(sla);
        }
        if(document.getElementById('status'))
        {
            $("#status").empty().append($defualtAllStatus);
        }else{
            $("#custom_field_3").empty().append($defualtAllStatus);
        }

        if(platform_name == 'ADSL' || platform_name == 'VDSL')
        {
            $("[name='custom_field_18']").html($defualtAllProblem);
        }
    }
    else if(document.getElementById('drpGroup').options[document.getElementById('drpGroup').selectedIndex].text=='Business Technical Support')
    {
        var optn = document.createElement("OPTION");
        optn.text = "waiting for reseller response";
        optn.value = "waiting for reseller response";
        if(document.getElementById('status'))
        {
            $("#status").empty().append($defualtAllStatus);
            document.getElementById('status').options.add(optn);
            $('#status').find('option[value=Dual Visit]').remove();
            $('#status').find('option[value=Pending FCC Not Created]').remove();
            $('#status').find('option[value=Pending FCC Created]').remove();
            $('#status').find('option[value=Global Problem]').remove();
            $('#status').find('option[value=Pause]').remove();
            $('#status').find('option[value=Pending FCC Duplicated]').remove();
            $('#status').find('option[value=Waiting For customer confirmation]').remove();
            $('#status').find('option[value=unsuccessful visit]').remove();
            $('#status').find('option[value=Not connected]').remove();
            $('#status').find('option[value=Major fault]').remove();
            $('#status').find('option[value=waiting TE replayed on mails]').remove();
            $('#status').find('option[value=Check Frame]').remove();
            $('#status').find('option[value=Particle cable - El 7ala 20]').remove();
        }
        else
        {
            $("#custom_field_3").empty().append($defualtAllStatus);
            document.getElementById('custom_field_3').options.add(optn);
            $('#custom_field_3').find('option[value=Dual Visit]').remove();
            $('#custom_field_3').find('option[value=Pending FCC Not Created]').remove();
            $('#custom_field_3').find('option[value=Pending FCC Created]').remove();
            $('#custom_field_3').find('option[value=Global Problem]').remove();
            $('#custom_field_3').find('option[value=Pause]').remove();
            $('#custom_field_3').find('option[value=Pending FCC Duplicated]').remove();
            $('#custom_field_3').find('option[value=Waiting For customer confirmation]').remove();
            $('#custom_field_3').find('option[value=unsuccessful visit]').remove();
            $('#custom_field_3').find('option[value=Not connected]').remove();
            $('#custom_field_3').find('option[value=Major fault]').remove();
            $('#custom_field_3').find('option[value=waiting TE replayed on mails]').remove();
            $('#custom_field_3').find('option[value=Check Frame]').remove();
            $('#custom_field_3').find('option[value=Particle cable - El 7ala 20]').remove();
        }
    }
    else if(document.getElementById('drpGroup').options[document.getElementById('drpGroup').selectedIndex].text=='Pending Fixing TE - IU')
    {
        var optn = document.createElement("OPTION");
        var optn1 = document.createElement("OPTION");
        var optn2 = document.createElement("OPTION");
        optn.text = "Dual Visit";
        optn.value = "Dual Visit";
        optn1.text = "Pending FCC Not Created";
        optn1.value = "Pending FCC Not Created";
        optn2.text = "Pending FCC Created";
        optn2.value = "Pending FCC Created";
        if(document.getElementById('status'))
        {
            $("#status").empty().append($defualtAllStatus);
            $('#status').find('option[value=waiting for reseller response]').remove();
            $('#status').find('option[value=Global Problem]').remove();
            $('#status').find('option[value=Pause]').remove();
            $('#status').find('option[value=Pending FCC Duplicated]').remove();
            $('#status').find('option[value=Waiting For customer confirmation]').remove();
            $('#status').find('option[value=unsuccessful visit]').remove();
            $('#status').find('option[value=Not connected]').remove();
            $('#status').find('option[value=Major fault]').remove();
            $('#status').find('option[value=waiting TE replayed on mails]').remove();
            $('#status').find('option[value=Check Frame]').remove();
            $('#status').find('option[value=Particle cable - El 7ala 20]').remove();
            document.getElementById('status').options.add(optn);
            document.getElementById('status').options.add(optn1);
            document.getElementById('status').options.add(optn2);
        }
        else
        {
            $("#custom_field_3").empty().append($defualtAllStatus);
            $('#custom_field_3').find('option[value=waiting for reseller response]').remove();
            $('#custom_field_3').find('option[value=Global Problem]').remove();
            $('#custom_field_3').find('option[value=Pause]').remove();
            $('#custom_field_3').find('option[value=Pending FCC Duplicated]').remove();
            $('#custom_field_3').find('option[value=Waiting For customer confirmation]').remove();
            $('#custom_field_3').find('option[value=unsuccessful visit]').remove();
            $('#custom_field_3').find('option[value=Not connected]').remove();
            $('#custom_field_3').find('option[value=Major fault]').remove();
            $('#custom_field_3').find('option[value=waiting TE replayed on mails]').remove();
            $('#custom_field_3').find('option[value=Check Frame]').remove();
            $('#custom_field_3').find('option[value=Particle cable - El 7ala 20]').remove();
            document.getElementById('custom_field_3').options.add(optn);
            document.getElementById('custom_field_3').options.add(optn1);
            document.getElementById('custom_field_3').options.add(optn2);
        }
    }

    else
    {
        if(document.getElementById('status'))
        {
        	$("#status").empty().append($defualtAllStatus);
            $('#status').find('option[value=waiting for reseller response]').remove();
            $('#status').find('option[value=Dual Visit]').remove();
            $('#status').find('option[value=Pending FCC Not Created]').remove();
            $('#status').find('option[value=Pending FCC Created]').remove();
            $('#status').find('option[value=Pending Schedule]').remove();
            $('#status').find('option[value=Pending Maintenance Visit]').remove();
            $('#status').find('option[value=Pause]').remove();
            $('#status').find('option[value=Pending FCC Duplicated]').remove();
            $('#status').find('option[value=Waiting For customer confirmation]').remove();
            $('#status').find('option[value=unsuccessful visit]').remove();
            $('#status').find('option[value=Not connected]').remove();
            $('#status').find('option[value=Major fault]').remove();
            $('#status').find('option[value=waiting TE replayed on mails]').remove();
            $('#status').find('option[value=Check Frame]').remove();
            $('#status').find('option[value=Particle cable - El 7ala 20]').remove();

            $('#custom_field_62').val('');
            if ($('#drpGroup').val() == '20')
            {
                var drpGroup_option = $('<option></option>').attr("value", "Open").text("Open");
                $("#status").empty().append(drpGroup_option);
                var sla = $('#pop_sla').val();
                $('#custom_field_62').val(sla);

                //restrict problem type to ticket transfer to IU
                if ($('#drpGroup').val() == '20' && (platform_name == 'ADSL' || platform_name == 'VDSL')) {

                    var new_problem_options =  "<option value='Data Down'>Data Down</option>" +
                                    "<option value='Voice Down'>Voice Down</option>" +
                                    "<option value='Data and Voice Down'>Data and Voice Down</option>" +
                                    "<option value='Wrong Card and Port'>Wrong Card and Port</option>" +
                                    "<option value='BLQ'>BLQ</option>" +
                                    "<option value='Physical Instability'>Physical Instability</option>" +
                                    "<option value='Voice Overlapping'>Voice Overlapping</option>";

                    if($('#oldGroup').val() == '40')
                    {
                        new_problem_options += "<option value='Change Frame'>Change Frame</option>";
                    }
                    
                    var problem_old_value = $("[name='custom_field_18']").val();
                    $("[name='custom_field_18']").html(new_problem_options);
                    $("[name='custom_field_18']").val(problem_old_value);
                }
            }
            else if ($('#drpGroup').val() == '49')
            {
                var drpGroup_option = $('<option></option>').attr("value", "In Progress").text("In Progress");
                $("#status").empty().append(drpGroup_option);
            }
            else if ($('#drpGroup').val() == '40')
            {
                var drpGroup_option = $('<option></option>').attr("value", "Open").text("Open");
                $("#status").empty().append(drpGroup_option);
            }
        }
        else
        {
        	$("#custom_field_3").empty().append($defualtAllStatus);
            $('#custom_field_3').find('option[value=waiting for reseller response]').remove();
            $('#custom_field_3').find('option[value=Dual Visit]').remove();
            $('#custom_field_3').find('option[value=Pending FCC Not Created]').remove();
            $('#custom_field_3').find('option[value=Pending FCC Created]').remove();
            $('#custom_field_3').find('option[value=Pending Schedule]').remove();
            $('#custom_field_3').find('option[value=Pending Maintenance Visit]').remove();
            $('#custom_field_3').find('option[value=Pause]').remove();
            $('#custom_field_3').find('option[value=Pending FCC Duplicated]').remove();
            $('#custom_field_3').find('option[value=Waiting For customer confirmation]').remove();
            $('#custom_field_3').find('option[value=unsuccessful visit]').remove();
            $('#custom_field_3').find('option[value=Not connected]').remove();
            $('#custom_field_3').find('option[value=Major fault]').remove();
            $('#custom_field_3').find('option[value=waiting TE replayed on mails]').remove();
            $('#custom_field_3').find('option[value=Check Frame]').remove();
            $('#custom_field_3').find('option[value=Particle cable - El 7ala 20]').remove();

            $('#custom_field_62').val('');
            if ($('#drpGroup').val() == '20')
            {
                var drpGroup_option = $('<option></option>').attr("value", "Open").text("Open");
                $("#custom_field_3").empty().append(drpGroup_option);
                var sla = $('#pop_sla').val();
                $('#custom_field_62').val(sla);
                //restrict problem type to ticket transfer to IU
                if ($('#drpGroup').val() == '20' && (platform_name == 'ADSL' || platform_name == 'VDSL')) {

                    var new_problem_options =  "<option value='Data Down'>Data Down</option>" +
                        "<option value='Voice Down'>Voice Down</option>" +
                        "<option value='Data and Voice Down'>Data and Voice Down</option>" +
                        "<option value='Wrong Card and Port'>Wrong Card and Port</option>" +
                        "<option value='BLQ'>BLQ</option>" +
                        "<option value='Physical Instability'>Physical Instability</option>" +
                        "<option value='Voice Overlapping'>Voice Overlapping</option>";

                    if($('#oldGroup').val() == '40')
                    {
                        new_problem_options += "<option value='Change Frame'>Change Frame</option>";
                    }
                    var  problem_old_value = $("[name='custom_field_18']").val();
                    $("[name='custom_field_18']").html(new_problem_options);
                    $("[name='custom_field_18']").val(problem_old_value);
                }
            }
            else if ($('#drpGroup').val() == '49')
            {
                var drpGroup_option = $('<option></option>').attr("value", "In Progress").text("In Progress");
                $("#custom_field_3").empty().append(drpGroup_option);
            }
            else if ($('#drpGroup').val() == '40')
            {
               var drpGroup_option = $('<option></option>').attr("value", "Open").text("Open");
                $("#custom_field_3").empty().append(drpGroup_option);
            }
        }
    }
}
function handleOnCh(name,val){

    var el = document.getElementById("sms_templet");
    var displayedVal= el[el.selectedIndex].text;
    if(document.getElementById("title") != null){
        document.getElementById("title").value = displayedVal;
    }
    var fieldcounter=document.getElementById('counter');
    fieldcounter.value=160;
    document.getElementById('message').value = val;
    var templet =document.getElementById(name);
    var lenghttemplet = templet.value.length ;
    var fieldcounter=document.getElementById('counter');
    fieldcounter.value=fieldcounter.value-lenghttemplet;
    //var fieldtitle=document.getElementById('title');
    //fieldtitle.value=displayedVal;


}
function handleOnChAlert(name,val){
    var eL = document.getElementById("sms_templet");
    var displayedVal= eL[eL.selectedIndex].text;
    if(document.getElementById("title") != null){
        document.getElementById("title").value = displayedVal;
    }
    if(val!="")
    {
        var valarray=val.split(",,");
        alert('According to this Template, this ticket will transfer to '+ valarray[3]+' with Status '+valarray[1]+ ' After Adding Comment ' );
        var fieldcounter=document.getElementById('counter');
        fieldcounter.value=160;
        document.getElementById('message').value = valarray[0];
        document.getElementById('group').value = valarray[2];
        document.getElementById('status').value = valarray[1];
        if (valarray[4]) { document.getElementById('problemType').value = valarray[4] };
        var templet =document.getElementById(name);
        var lenghttemplet = templet.value.length ;
        var fieldcounter=document.getElementById('counter');
        fieldcounter.value=fieldcounter.value-lenghttemplet;
        //var fieldtitle=document.getElementById('title');
        //fieldtitle.value=displayedVal;
    }
    else
    {
        var fieldcounter=document.getElementById('counter');
        fieldcounter.value=160;
        document.getElementById('message').value = val;

        var templet =document.getElementById(name);
        var lenghttemplet = templet.value.length ;
        var fieldcounter=document.getElementById('counter');
        fieldcounter.value=fieldcounter.value-lenghttemplet;

    }


}

function textCounter(fieldName ,cntfieldName, maxlimit )
{
    field=document.getElementById(fieldName)
    cntfield=document.getElementById(cntfieldName)

    if ( field.value.length >= maxlimit )
    {
        field.value = field.value.substring(0, maxlimit);
        alert( 'Textarea value can only be ' + maxlimit + ' characters in length.' );
        return false;
    }
    else
    {
        cntfield.value = maxlimit - field.value.length;

    }

}


// this part is dedicated to TE web Service
//Get the value of the field with the id.
function $v(id) {
    return document.getElementById(id).value;
}

// Set the value of the field with the id.
function $$v(id,value) {
    try {
        if(document.getElementById(id).tagName == "INPUT" || document.getElementById(id).tagName == "TEXTAREA") {
            document.getElementById(id).value = value;
        } else {
            document.getElementById(id).innerHTML = value;
        }
        return true;
    } catch(e) {
        return false;
    }
}


// Make the Ajax request and proccess
var ajaxResponse = "";
var requesting = 0;
function ajaxRequest(page,func)
{
    var httpRequest;
    if(requesting == 0) {
        requesting = 1;

        if (window.XMLHttpRequest) { // Mozilla, Safari, ...
            httpRequest = new XMLHttpRequest();
            if (httpRequest.overrideMimeType) {
                httpRequest.overrideMimeType('text/xml');
                // See note below about this line
            }
        } else if (window.ActiveXObject) { // IE
            try {
                httpRequest = new ActiveXObject("Msxml2.XMLHTTP");
            } catch (e) {
                try {
                    httpRequest = new ActiveXObject("Microsoft.XMLHTTP");
                } catch (e) {}
            }
        }

        if (!httpRequest) {
            alert('Connection To Server Failed');
            requesting = 0;
            return false;
        }

        httpRequest.onreadystatechange = function() {
            if (httpRequest.readyState == 4) {
                if (httpRequest.status == 200) {
                    //eval(fun+"httpRequest.responseText);");
                    //res =  func(ajaxResponse);
                    requesting = 0;
                    ajaxResponse = httpRequest.responseText;
                    eval(func);
                } else {
                    alert('Connection To Server Failed.');
                    requesting = 0;
                }
            }
        };

        httpRequest.open('GET', page, true);
        httpRequest.send('');
    } else {
        alert('Sorry, Another request already running.');
        return false;
    }
}


function getLineInformationTE() {

    if($v('sCityCode') == "" || $v('sPhoneNumber') == "") {
        makeErrorTE('Error : City Code & Phone Number must be a valied numbers');
        $$('sCityCode').focus();
        return false;
    }else if(isNaN($v('sCityCode') || $v('sPhoneNumber') )) {
        makeErrorTE( '- ' + "Numeric data must be entered in field" + '\n');
        return false;
    }
    makeLoadingTE();
    var page = "./teWSClient.php?act=getLineInfo&cityCode="+$v('sCityCode')+"&phoneNumber="+$v('sPhoneNumber');
    ajaxRequest(page,"displayResultsTE();");
    return false;
}

function createTicketTE() {
    if($v('sCityCode') == "" || $v('sPhoneNumber') == "" || $v('sFaultCode') == "" ||$v('sComment') == "") {
        makeErrorTE('Subscriber Info , Fault Code & Comment is required.');
        $$('sCityCode').focus();
        return false;
    }
    makeLoadingTE();
    var page = "./teWSClient.php?act=createTicket&cityCode="+$v('sCityCode')+
        "&phoneNumber="+$v('sPhoneNumber')+
        "&faultCode="+$v('sFaultCode')+
        "&Comment="+$v('sComment');
    ajaxRequest(page,"displayResultsTE();");
    return false;
}

function getComplainStageTE() {
    if($v('sComplainno') == "") {
        makeErrorTE('Complainno is required.');
        $$('sComplainno').focus();
        return false;
    }
    makeLoadingTE();
    var page = "./teWSClient.php?act=getComplainStage&complainno="+$v('sComplainno');
    ajaxRequest(page,"displayResultsTE();");
    return false;
}

function displayResultsTE() {
    var results = ajaxResponse.split('-//-');

    // Check if error happened alert
    if(results[0] == "0" || results[0] == "false" || results[0] == "error") {
        makeErrorTE(results[1]);
        return false;
    }

    $$('loadingHolder').style.display = "none";
    for(i=1; i < results.length; i++) {
        $$v(results[i],results[(i+1)]);
        i++;
    }

    $$('resultDataHolder').style.display = "";

    return false;
}

function makeErrorTE(msg) {
    //$$v('errorMsg',msg);
    alert(msg);
    $$('loadingHolder').style.display = "none";
    $$('resultDataHolder').style.display = "none";
    //$$('errorHolder').style.display = "";
}

function makeLoadingTE() {
    $$('resultDataHolder').style.display = "none";
    $$('errorHolder').style.display = "none";
    $$('loadingHolder').style.display = "";
}
function OpenPopUpWindow(url){
    window.open (url,"mywindow","location=1,status=1,scrollbars=1,width=1000,height=900");
}
/*function redirect(f){

 var group = document.getElementById("drpGroup");
 var selGroup= group[group.selectedIndex].text;
 alert(selGroup);
 var status = document.getElementById("status");
 var custom_field_3= status[status.selectedIndex].text;
 alert(custom_field_3);
 var supporter = document.getElementById("supporter");
 var selSupporter= supporter[supporter.selectedIndex].text;
 alert(selSupporter);
 var comment = document.getElementById("log_entry");
 var selComment= comment.value;
 alert(selComment);
 var tech = document.getElementById("tech");
 var selTech = tech[tech.selectedIndex].text;
 alert(selTech);

 var list = "";
 for (var i=0; i<action.length;i++){
 if (f.action.Options[i].selected = true){
 list += f.action.Options[i].value+ '~';
 }
 }


 var c_value = "";
 for (var i=0; i < document.updateR.action.length; i++)
 {
 if (document.updateR.action[i].checked)
 {
 c_value = c_value + document.updateR.action[i].Options + "\n";
 alert(c_value);
 }
 }
 alert(c_value);

 }*/



function ShowhideRow()
{
    ourtype =document.getElementById('sms_type').options[document.getElementById('sms_type').selectedIndex].value;
    if(ourtype=='SMS' || ourtype=='' )
    {
        document.getElementById('rowGroup').style.display='none';
        document.getElementById('rowStatus').style.display='none';
    }
    else
    {
        document.getElementById('rowGroup').style.display='block';
        document.getElementById('rowStatus').style.display='block';
        document.getElementById('rowProblemType').style.display='block';
    }

}
function logcheck(oldval){

    var log = document.getElementById("log_entry").value;
    var group = document.getElementById("drpGroup").options[document.getElementById("drpGroup").selectedIndex].value;
    var platform = $("[name='custom_field_19']").val();

    var scoundaryMobile = validateScondaryMobile();
    if(scoundaryMobile!="")
    {
        alert(scoundaryMobile);
        return false;
    }

    if(oldval==group){

        //for status
        var status = document.getElementById("custom_field_3").options[document.getElementById("custom_field_3").selectedIndex].value;
        if(status=="Closed" && platform != 'Domain and Hosting'){
            var closedReason = document.getElementById("closedR").options[document.getElementById("closedR").selectedIndex].value;
            if(closedReason=="" ||(closedReason.replace(/\s/g,"") == "")){
                alert("Warning : You Must Select the Closed Reason ");
                return false;
            }
        }
        return true;
    }else {
        /*if(log.length==0)
         {
         alert("Warning : You Must Enter Log entry");
         return false;
         }*/
        if(status=="Closed" && platform != 'Domain and Hosting'){
            if(closedReason=="" ||(closedReason.replace(/\s/g,"") == "")){
                alert("Warning : You Must Select the Closed Reason ");
                return false;
            }
        }
    }

}
function numbersonly(e){
    var unicode=e.charCode? e.charCode : e.keyCode
    if (unicode!=8){ //if the key isn't the backspace key (which we should allow)
        if (unicode<48||unicode>57) //if not a number
            return false //disable key press
    }
}
function limitlength(obj, length){
    var maxlength=length
    if (obj.value.length>maxlength)
        alert("Not Valid Phone Number");
    obj.value=obj.value.substring(0, maxlength)
}
function checkuser(itemID){
    var Account = window.alert("Please Enter Your LDAP Account");
    mobileNumber = document.updateItem.custom_field_28.value;
    window.open ("index.php?controller=item_management_main&subcontroller=item_management_manage&option=ldap_Form&mobileNumber="+mobileNumber+"&itemID="+itemID,"ldapwindow","location=1,status=1,scrollbars=1,width=900,height=900");

}

function smsForm(mobileNumber,itemID){
    //var Account = window.alert("Please Enter Your LDAP Account");
    mobileNumber = document.updateItem.custom_field_28.value;
    window.open ("index.php?controller=item_management_main&subcontroller=item_management_manage&option=sms_Form&mobileNumber="+mobileNumber+"&itemID="+itemID,"ldapwindow","location=1,status=1,scrollbars=1,width=900,height=900");

}

function fccForm(itemID){
    window.open ("index.php?controller=item_management_main&subcontroller=item_management_manage&option=fcc_form&itemID="+itemID,"ldapwindow","location=1,status=1,scrollbars=1,width=900,height=900");
}

function showClosing()
{
    // CR# 4398, change variable status to ticketStatus
    ticketStatus = document.getElementById("custom_field_3").options[document.getElementById("custom_field_3").selectedIndex].value;
    if(ticketStatus=='Closed') //SSP changes
    {
        document.getElementById('closedReason').style.display='block';
        document.getElementById('closingText').style.display='block';
        document.getElementById('sub_closing_reason').style.display='block';
        document.getElementById('sub_closing_reason_text').style.display='block';
    }
    else
    {
        document.getElementById('closedReason').style.display='none';
        document.getElementById('closingText').style.display='none';
        document.getElementById('sub_closing_reason').style.display='none';
        document.getElementById('sub_closing_reason_text').style.display='none';

    }

}
function shortDcheck()
{
    var shortdesc = document.getElementById("custom_field_42").value;

    if(shortdesc.length==0)
    {
        alert("Warning : You Must Enter Short Description");
        return false;
    }else{
        return true;
    }
}


function listClosingReason(){
    var httpxml = null;
    httpxml = Inint_AJAX();
    platform = document.getElementById("platform").options[document.getElementById("platform").selectedIndex].value;
    problem = document.getElementById("problem").options[document.getElementById("problem").selectedIndex].value;


    function stateck()
    {
        if(httpxml.readyState==4)
        {
            var dataIn    = httpxml.responseText;


            // Before adding new we must remove previously loaded elements
            for(j=document.getElementById('closingReason').options.length-1;j>=0;j--)
            {
                document.getElementById('closingReason').remove(j);
            }

            var optn = document.createElement("OPTION");
            optn.text = 'ALL';
            optn.value ='ALL' ;
            document.getElementById('closingReason').options.add(optn);
            if(dataIn!='')
            {
                var closingReasons = dataIn.split(',');
                for ( var i in closingReasons )
                {
                    var optn = document.createElement("OPTION");
                    optn.text = closingReasons[i];
                    optn.value = closingReasons[i];
                    document.getElementById('closingReason').options.add(optn);
                }
            }
        }
    }

    httpxml.onreadystatechange=stateck;
    httpxml.open("GET","ajax.php?func=closingReasonByPlatformAndProblem&val="+platform+','+problem,true);

    httpxml.send(null); //send value
}


function showhidesearch()
{
    ourtype =document.getElementById('userType').options[document.getElementById('userType').selectedIndex].value;
    if(ourtype=='Registered' )
    {
        $("[name='search_button']").attr("disabled", "");
        document.getElementById('custom_field_22').value="";
        document.getElementById('custom_field_45').value="";
        document.getElementById('custom_field_38').value="";
        document.getElementById('custom_field_37').value="";
        document.getElementById('custom_field_39').value="";
        document.getElementById('custom_field_40').value="";
        document.getElementById('custom_field_50').value="";
        document.getElementById('custom_field_8').value="";
        document.getElementById('custom_field_25').value="";


    }
    else
    {
        $("[name='search_button']").attr("disabled", "disabled");
        document.getElementById('custom_field_22').value="Un-Registered";
        document.getElementById('custom_field_45').value="Un-Registered";
        document.getElementById('custom_field_38').value="0";
        document.getElementById('custom_field_37').value="0";
        document.getElementById('custom_field_39').value="0";
        document.getElementById('custom_field_40').value="0";
        document.getElementById('custom_field_50').value="0";
        document.getElementById('custom_field_8').value="0";
        document.getElementById('custom_field_25').value="0";

    }

}

function showHideStatus()
{
    alert(document.getElementById('drpGroup').val);
}


function validateDate()
{
    var firstDate=document.itemSearch.date_1.value;
    var secondDate=document.itemSearch.date_2.value;

    //Total time for one day
    var one_day=1000*60*60*24;
    //Here we need to split the inputed dates to convert them into standard format for furter execution
    var x=firstDate.split("-");
    var xYear=x[2].substring(0,4);
    var y=secondDate.split("-");
    var yYear=y[2].substring(0,4);

    //date format(Fullyear,month,date)
    var date1=new Date(xYear,(x[1]-1),x[0]);
    var date2=new Date(yYear,(y[1]-1),y[0])
    var month1=x[1]-1; // month in js 0 to 11
    var month2=y[1]-1;

    //Calculate difference between the two dates, and convert to days
    _Diff1=Math.ceil((date2.getTime()-date1.getTime())/(one_day));
    _Diff2=Math.ceil((date1.getTime()-date2.getTime())/(one_day));

    //alert(_Diff1);
    //alert(_Diff2);
    if((_Diff1>60 && _Diff2<-60) || (_Diff1<60 && _Diff2>-60))
    {
        alert("You must search in range of two months");
        return false;
    }
}

function validateIU()
{
    if(document.getElementById("oldGroup").value==31 || document.getElementById("oldGroup").value==49)
    {
        if(document.getElementById("custom_field_3").value!='Open' && document.getElementById("custom_field_3").value!='Pending Fixing TE problem' &&  document.getElementById("drpGroup").value==20)
        {
            alert('Ticket Status Should be Open or Pending Fixing TE');
            return false;
        }
    }
}

$(document).ready(function()
{
    function serealizeSelects (select)
    {
        var array = [];
        select.each(function(){ array.push($(this).val()) });
        return array;
    }

    $("#groups").live("change", function(){
        //var groupData=$("#groups").val();
        var groupData = serealizeSelects($("#groups"));
        //alert(groupData);
        $.post('ajax.php', { func: "loadManagers", ID: groupData}
            , function(data) {
                //alert(data);
                //return false;
                $('#managersDiv').html(data);
            });
    });

    //$("#platforms").click(function() {
    $("#platforms").live("change", function(){
        //var platformData=$("#platforms").val();
        var platformData = serealizeSelects($("#platforms"));
        //alert(platformData);
        $.post('ajax.php', { func: "loadplatforms", ID: platformData}
            , function(data) {
                //alert(data);
                //return false;
                var values='<select id="problems" name="problems[]" class="formField" multiple><option value="">All</option>'+data+'</select>';
                $('#problemsDiv').html(values);
            });
    });

    $('#NewAgentMessages').submit(function() {
        //alert('fff');
        if($('#messageTitle').val()=='')
        {
            $('#messageTitle').css("border-color","red");
            $('#nameErorr').empty();
            $('#messageTitle').focus();
            $('#nameErorr').append("* Message title is required");
            $('#nameErorr').show("slow");
            return false;
        }
        else
        {
            $('#messageTitle').css("border-color","green");
            $('#nameErorr').empty();
        }

        var cust=$('#custNumbers').val();
        if(cust!='')
        {
            var arr=cust.split(',');
            var valid=true;
            for (var i = 0; i < arr.length; i++)
            {
                if(isNaN(arr[i]))
                {
                    valid=false;
                    //alert(valid);
                    break;
                }
            }
        }
        if(valid==false && cust!='')
        {
            $('#custNumbers').focus();
            $('#custNumbers').css("border-color","red");
            $('#accountErorr').css("color","red");
            return false;
        }
        else
        {
            $('#custNumbers').css("border-color","green");
            $('#accountErorr').css("color","green");
        }

        if($('#agentMessage').val()=='')
        {
            $('#agentMessage').focus();
            $('#agentMessage').css("border-color","red");
            $('#messageErorr').empty();
            $('#messageErorr').append("* Agent message is required");
            $('#messageErorr').show("slow");
            return false;
        }
        else
        {
            $('#agentMessage').css("border-color","green");
            $('#messageErorr').empty();
        }
    });

    //=;
    if($("select[name='custom_field_19']").val()=='FTTH')
    {
        if($("[name='custom_field_40']").val()==0) $("[name='custom_field_40']").attr("readonly", false);
        if($("[name='custom_field_38']").val()==0) $("[name='custom_field_38']").attr("readonly", false);
        if($("[name='custom_field_39']").val()==0) $("[name='custom_field_39']").attr("readonly", false);
        if($("[name='custom_field_37']").val()==0) $("[name='custom_field_37']").attr("readonly", false);
    }

    /*$(".messageDelete").click(function() {
     ConfirmDialog('Are you sure');
     });


     function ConfirmDialog(message){
     $('<div></div>').appendTo('body')
     .html('<div><h6>Are you sure?</h6></div>')
     .dialog({
     modal: true, title: 'Delete message', zIndex: 10000, autoOpen: true,
     width: 'auto', resizable: false,
     buttons: {
     Yes: function () {
     // $(obj).removeAttr('onclick');
     // $(obj).parents('.Parent').remove();

     $(this).dialog("close");
     },
     No: function () {
     $(this).dialog("close");
     }
     },
     close: function (event, ui) {
     $(this).remove();
     }
     });
     }*/

    $(".searchRadio").click(function() {
        transferReport();
    });

    $(".reportRadio").click(function() {
        AgentReport();
    });

    $("#maxTrigger").click(function() {
        $("#maxRow").show();
    });


    $("#need_follow_up").click(function() {
        if($(this).is(':checked')) {
            $("#custom_field_35").show("slow");
        } else {
            $("#custom_field_35").hide("slow");
        }
    });

});

function transferReport()
{
    var searchType=$('input:radio[name=searchType]:checked').val();
    if(searchType=='typeA')
    {
        $("#GroupsRow").show();
    }
    else
    {
        $("#GroupsRow").hide();
    }
}

function AgentReport()
{
    var searchType=$('input:radio[name=searchType]:checked').val();
    if(searchType=='typeA' || searchType=='typeC' || searchType=='typeD')
    {
        $("#StatusesRow").hide();
    }
    else
    {
        $("#StatusesRow").show();
    }
}

function validateCPE()
{
    var message='';
    if($("[name='custom_field_19']").val()=='ADSL' || $("[name='custom_field_19']").val()=='VDSL')
    {
        if($("[name='custom_field_13']").val()=='Please Select')
        {
            message='- You should select CPE';
        }
        /*else // edit
         {
         alert($("[name='oldCPE']").val());
         alert($("[name='custom_field_13']").val());
         if($("[name='custom_field_13']").val()!=$("[name='oldCPE']").val())
         {
         $("[name='custom_field_30']").attr("readonly", false);
         $("[name='custom_field_30']").val('');
         message='CPE Change';
         alert("T");
         }
         }*/
    }
    return message;
}

/*validate secondary mobile CR# 23109*/
function validateScondaryMobile()
{
    message = "";
    var oldGroup = document.getElementById("oldGroup").value;
    var newGroup = document.getElementById("drpGroup").value;
    if((oldGroup != newGroup) && newGroup == 20)
    {
        var secondary_mobile = $("[name='custom_field_54']").val();
        var res = secondary_mobile.match(/^\d{11}$/g);

        if(!res)
        {
            message = "Secondary Mobile Number Is Required With (11) digits length";
        }
    }
    return message;
}

function text_sanitizer()
{


    var myStr = $("[name='custom_field_42']").val(); // ! " # $ % & ' ( ) * + , - . / : ; < = > ? @ [ \ ] ^ _ ` { | }
    var regEx=/\!{2}|\"{2}|\#{2}|\${2}|\%{2}|\&{2}|\'{2}|\({2}|\){2}|\*{2}|\+{2}|\,{2}|\-{2}|\.{2}|\/{2}|\:{2}|\;{2}|\<{2}|\={2}|\>{2}|\?{2}|\@{2}|\[{2}|\\{2}|\]{2}|\^{2}|\_{2}|\`{2}|\{{2}|\|{2}\}{2}/;
    var exc=regEx.test(myStr);
//alert(exc); return false;
    if (exc ==true)
    {
        //var message="Any special character repetition will not be allowed";
        return false;

    }
}


function clearCPEVersion()
{
    $("[name='custom_field_30']").attr("readonly", false);
    $("[name='custom_field_30']").val('');
}

/*
 * show the EMS order ID for ticket if problem type is "Surveillance ADSL Bundle"
 * CR #21330
 * Date 13-7-2016 --Ali Farag
 */
$(document).ready(function(){
    if($("[name='custom_field_18']").val() != "Surveillance ADSL Bundle")
    {
        $("#custom_field_56").hide();
    }
    $("[name='custom_field_18']").live("change",function(){
        var selectedValue = $("[name='custom_field_18']").val();
        if(selectedValue == "Surveillance ADSL Bundle"){
            $("#custom_field_56").show();
        }else{
            $("#custom_field_56").hide();
        }
    });
});