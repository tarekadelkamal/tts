  
               $(document).ready(function() {
                $("#from_group").change(function(){
                     var from_group =$(this).val();
                     var to_group =$(this).val();

                    var platform=$('#platform').val();
                    var url=$(location).attr('href')+"/get_groups";
                    $.ajax({
                        url: url,
                        type: "GET",
                        data: {from_group:from_group,to_group:to_group,platform:platform},
                        dataType: "json"
                    }).done(function (data) {
                       // alert("f");
                        if (data) {
                            var options = "";
                            for (var i = 0; i < data.length; i++) {

                                    options += "<option value='" + data[i] + "'>" + data[i] + "</option>";
                                
                            }
                            $("[name='supporter_group']").empty().append(options);
                        }
                    });
                    });
                    
                    
                    //
                    
                    
                      /*$("#sup_id").change(function(){
                          alert("e");
                     var from_group =$(this).val();
                    var platform="ADSL"
                    $.ajax({
                        url: "http://192.168.128.55/LTTS2_fayrouz/new/index.php/sr/Sr_controller/get_groups",
                        type: "GET",
                        data: {from_group:from_group,platform:"ADSL"},
                        dataType: "json"
                    }).done(function (data) {
                        alert("f");
                        if (data) {
                            var options = "";
                            for (var i = 0; i < data.length; i++) {

                                    options += "<option value='" + data[i] + "'>" + data[i] + "</option>";
                                
                            }
                            $("[name='supporter_group']").empty().append(options);
                        }
                    });
                    });*/
          });
          
    
           