
      
$(document).ready(function() {
  
$('#get_iptv_data').click(function(){
   // var account_nu = $("#account_nu").val();
    var platform = $("#custom_field_19").val(),
    account = $("#account_nu").val(),
    url = $("#get_iptv_url").val();

   $.ajax({
            url: url,
            type: "GET",
            data: { account: account},
            dataType: "json",
            success: function (data) {
              
                if(typeof data  ==  "object")
                { 
                    
                        
                       if("0" in data){
                           $("#custom_field_69").val(data[0]['serial']);
                       }else{
                           $("#custom_field_69").val(' ');
                       }
                       if("0" in data){
                           $("#custom_field_70").val(data[0]['mac']);
                       }else{
                           $("#custom_field_70").val(' ');
                       }
                        ////////////////////////////////////
                        if("1" in data){
                           $("#custom_field_71").val(data[1]['serial']);
                       }else{
                           $("#custom_field_71").val(' ');
                       }
                       if("1" in data){
                           $("#custom_field_72").val(data[1]['mac']);
                       }else{
                           $("#custom_field_72").val(' ');
                       }
                       ///////////////////////////////////////
                       if("2" in data){
                           $("#custom_field_73").val(data[2]['serial']);
                       }else{
                           $("#custom_field_73").val(' ');
                       }
                       if("2" in data){
                           $("#custom_field_74").val(data[2]['mac']);
                       }else{
                           $("#custom_field_74").val(' ');
                       } 
                        /////////////////////////////////// 
                        if("3" in data){
                           $("#custom_field_75").val(data[3]['serial']);
                       }else{
                           $("#custom_field_75").val(' ');
                       }
                       if("3" in data){
                           $("#custom_field_76").val(data[3]['mac']);
                       }else{
                           $("#custom_field_76").val(' ');
                       } 
                         //////////////////////////////////////////
                         if("4" in data){
                            $("#custom_field_78").val(data[4]['serial']);
                       }else{
                           $("#custom_field_78").val('');
                       }
                       if("4" in data){
                           $("#custom_field_79").val(data[4]['mac']);
                       }else{
                           $("#custom_field_79").val('');
                       } 
                       
                       if(data['serial'].length > 0){
                            $("#custom_field_69").val(data['serial']);
                           $("#custom_field_70").val(data['mac']);
                        }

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
 /*****check*clicked** iptv *get data*button*****/
     $("#get_iptv_data").click(function(){
    $("#iptv_check_data").val('1');
    
    
});

});
