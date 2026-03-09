<!---->
<!--/**-->
<!-- * Created by PhpStorm.-->
<!-- * User: Tarek.Kamaleldin-->
<!-- * Date: 5/29/2018-->
<!-- * Time: 10:09 AM-->
<!-- */-->
 <?php 




 
 $group = "";
 foreach($custom_fields as  $custom_field):
    // group id 
      foreach($custom as $grop):
     
          if($custom_field->id == $grop->custom_field_id AND $grop->report_parameter_id == $report ){
              $group = $grop->group_id;
          }
      endforeach;
 endforeach;
 
 $group_name = array();
foreach($all_groups as $groups):
    if($groups->group_id ==  $group ){
       $group_name[$groups->group_id] =   $groups->group_name;
    }
endforeach;

 ?>
  <div class="col-lg-4">
        <?php

          $name ="";
          $grop_id = '';
          foreach($all_groups as $groups ){
              if($groups->group_id ==  $reports_group->group_id ){
                  $name = $groups->group_name;
                  $grop_id = $groups->group_id;
              }
          }
        $option = array($grop_id =>$name );
            echo form_label('From Group');
            echo form_dropdown($from_group  ,$option ,  null , 'id="from_group"  name="from_group"' );
        ?>
    </div> 
</div>


<table>
    <thead>
        <tr>
            <th style="width:300px;border:1px solid #888;padding:10px;">Check</th>
            <th style="width:300px;border:1px solid #888;padding:10px;">Name</th>
            <th style="width:300px;border:1px solid #888;padding:10px;">Lable</th>
            <th style="width:300px;border:1px solid #888;padding:10px;">Validation</th>
            <th style="width:300px;border:1px solid #888;padding:10px;">Field Type</th>
            <th style="width:300px;border:1px solid #888;padding:10px;">Sort</th>
        </tr>
    </thead>
    <tbody>
    <?php 

    $validations = array(''=>'') ;
    foreach($all_validation as $validate):
        $validations[$validate->id] = $validate->name;
    endforeach;
    $field_types = array(''=>'') ;
    foreach($all_field_types as $field_type):
        $field_types[$field_type->type] = $field_type->type;
    endforeach;
    
    $sort =  array() ;
    for($i=0;$i<=100;$i++){
        $sort[] = $i;
    }
    
    foreach($custom_fields as  $custom_field):
        $val = "";
        $id = "";
        foreach($custom as $validate):
            if($validate->custom_field_id == $custom_field->id ){
                $val = $custom_field->id;
                $id = $validate->id;
            }
        endforeach;
        echo form_hidden("id[$custom_field->id]",$id);
        
    ?>
     

        <?php
        $data = array(
            'name'          => 'newsletter',
            'id'            => 'newsletter',
            'value'         => 'accept',
            'checked'       => TRUE,
            'style'         => 'margin:10px'
        );
        if($val ==$custom_field->id ){ $tr = true; }else{ $tr = false; }
        ?>
        <tr>
           <td style="border:1px solid #EEE;padding:10px;">
               <?php echo form_checkbox(array('name' => 'check[]','value'=> $custom_field->id  , 'checked' => $tr )  ); ?>
           </td>
           <td style="border:1px solid #EEE;padding:10px;"> <?php  echo $custom_field->name; ?>  </td>
           <td style="border:1px solid #EEE;padding:10px;"> <?php  echo $custom_field->label; ?>  </td>
            <td style="border:1px solid #EEE;padding:10px;">
                <?php
$validation_val = '';
$field_type_val = '';
$sort_val       = '';
$val = '';
foreach($custom as $cust):
    if($cust->custom_field_id == $custom_field->id ){
        $sort_val = $cust->sort;
        $validation_val = $cust->validation_type_id;
        $field_type_val = $cust->field_type;
    }
endforeach; 

$validations = array('null'=>'') ;
foreach($all_validation as $validate):
    $validations[$validate->id] = $validate->name;
endforeach;

            
                echo form_dropdown("validate[$custom_field->id]",$validations,$validation_val);
  ///////////////////////
        ?>
            </td>
            
                 <td style="border:1px solid #EEE;padding:10px;">
                <?php
 


                echo form_dropdown("field_type[$custom_field->id]",$field_types, $field_type_val);
 
  
        ?>
            </td>
<?php

$sort = "";
foreach($custom as $cust):
    if($cust->custom_field_id == $custom_field->id ){
        $sort = $cust->sort;
    }
endforeach
?>
            <td style="border:1px solid #EEE;padding:10px;">
                <?php
                
                $s =  array() ;
                for($i=0;$i<=100;$i++){
                    $s[] = $i;
                }
               
               echo form_dropdown("sort[$custom_field->id]",$sort, $sort_val); ?>
            </td>
        </tr>
    <?php endforeach  ?>
    <input type="submit" value="save" />
    </tbody>
</table>
