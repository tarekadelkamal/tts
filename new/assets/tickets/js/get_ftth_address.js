      
$(document).ready(function() {
  

  
$('#get_ftth_address').click(function(){
    var account_nu = $("#account_nu").val();
    var platform = $("#custom_field_19").val(),
    url = $("#get_ftth_address_url").val();
   
    //alert(url);
        $.ajax({
            url: url,
            type: "GET",
            data: { account_nu: account_nu},
            dataType: "json",
            success: function (data) {
               if(typeof data  ==  "object")
               //if(data['compoundName']  !== '' |  data['VillaNumber'] !== '' | data['0'] !== '0')
                {


                    var compound_name = data['compoundName'],  
                        villa_number = data['VillaNumber'],
                        onts = data['0']['ont'];
                    if( compound_name  == null || compound_name == '' ){
                       var pr = '1'
                    }else{
                         $("#custom_field_15").val(data['compoundName']);
                    }
                    if( data['VillaNumber'] == null || data['VillaNumber'] == '' ){
                      var pr =  '1';
                    }else{
                         $("#custom_field_51").val(data['VillaNumber']);
                    }
                    if( data['0']['ont']  == null  || data['0']['ont'] == '' ){
                      var pr = '1';
                    }else{
                       $("#custom_field_49").val(data['0']['ont']);
                    }
                   if (pr.length > 0 ) {
                       alert('Can\'t retrieve needed Data ');
                   }
                }else {
                    alert('Can\'t retrieve needed Data ');
                }
            },
            error: function (){
                alert('error');
            }
        });

});
});
