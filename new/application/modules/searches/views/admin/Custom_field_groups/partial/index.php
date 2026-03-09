<?php echo form_open($this->config->item('base_url') ."searches/admin/Custom_field_groups/add_custom_filed_in_group1");
?>
<?php    $this->load->model('platforms/platforms_model'); ?>
<?=form_hidden('group_id', $group_id);?>
<?=form_hidden('platform_id', $platform_id);?>
<table class="table table-bordered table-hover">
    <thead style="background:red">
    <tr>
       
    
        <th style="width:300px;background-color: #FFF;padding:10px;">fields</th>
         <th style="width:300px;background-color: #FFF;padding:10px;">required</th>
           <th style="width:300px;background-color: #FFF;padding:10px;">read only</th>
            <th style="width:300px;background-color: #FFF;padding:10px;">active</th>
        <th style="width:300px;background-color: #FFF;padding:10px;">Sort</th>
        <th style="width:300px;background-color: #FFF;padding:10px;">paltforms</th>
       
    </tr>
    </thead>
    <tbody>
       <?php
       
               
       
       $validation_values=array();
$ig=0;
foreach ($validations as $value) {
    if($ig==0){
        $validation_values['']='NONE';
    }
    $ig++;
    $validation_values[ $value['name']]=$value['name'];
}
//        echo '<pre>';
//               print_r($fields);
//               echo '</pre>'; die;
//                foreach($fields as $validate):
//                    echo $validate['custom_field_id'].'<br>';
//                endforeach; die;
                
       ?>
    <?php foreach($custom_fields as  $key=>$custom_field):

 $val = "";
            $required = "";
            $readonly = "";
            $hidden = "";
            $active = "";
            $validation="";
            $sort="";
            $valid="";
            $plat=array();
           
            foreach($fields as $validate):
          
                if($validate['custom_field_id']== $custom_field->custom_field_id && $validate['active'] == 1 ){
                    $val = $custom_field->custom_field_id;
                    $required = $validate['required'];
                    $readonly = $validate['readonly'];
                    $hidden = $validate['display'];
                    $sort = $validate['order'];
                   
                    $valid=$validate['validation_type_id'];
                    $active=$validate['active'];
                   
                   
                       
                  
       $plat[]=$this->platforms_model->get_name_by_id( $validate['platform_id']);
                    
                }
            endforeach;
//die;
          
  ?>
        <tr>
           
            
            <td>
                <?php 
               if($val ==$custom_field->custom_field_id ){ $tr = true; }else{ $tr = false; }
               if($required=='required'){$req=true;}else {$req=false;}
                if($readonly=='readonly'){$red=true;}else {$red=false;}
                 if($hidden=='hidden'){$hid=true;}else {$hid=false;}
                  if($active==1){$ac=true;}else {$ac=false;}
                   if($required=='required'){$req=true;}else {$req=false;}
                    if($required=='required'){$req=true;}else {$req=false;}
                 ?>
               <?php   echo '<label>'.form_checkbox(array('name' => 'fields['.$key.']' ,'value'=> $custom_field->custom_field_id  , 'checked' => $tr)  ).$custom_field->custom_field_name.'</label>'; ?>
            </td>
       <td>
           <?php   echo form_checkbox(array('name' => 'required['.$key.']' ,'value'=> 'required'  , 'checked' => $req )  ); ?>
       </td>
           <td>
           <?php   echo form_checkbox(array('name' => 'read_only['.$key.']' ,'value'=> 'readonly'  , 'checked' => $red )  ); ?>
       </td>
        
       <td>
           <?php   echo form_checkbox(array('name' => 'active['.$key.']' ,'value'=> '1'  , 'checked' => $ac )  ); ?>
       </td>
       
<!--       <td>
          
 
           
           <?php //   echo form_checkbox(array('name' => 'enabled['.$key.']' ,'value'=> '1'  , 'checked' => $tr )  ); ?>
           


           
       </td>-->
      
       
       
            <td>
                <?php
                $s =  array() ;
                for($i=0;$i<=10000;$i++){
                    if($i==0){
                        $s['']='NONE';
                    }
                    $s[] = $i;
                }
                echo form_dropdown("sort[$key]",$s,$sort,'style="border: 1px solid #d4d1d194;margin-top:30px;padding:1px;width:70px;"'); ?>
            </td>
            <td><?php 
            $t="";
 foreach ($plat as $value) {
     foreach ($value[0] as $v) {
          $t .=$v."  - ".'<br>';
     }
 }
 echo $t= ltrim($t,"-");
?></td>
           
        </tr>
        <?php 
        
         
        endforeach  ?>
         <?php //endforeach  ?>
        <?php //endforeach  ?>
    <div style="padding-left:40px; width:10%;">
        <input type="submit" value="save" class="btn btn-primary btn-block"  />
    </div>
    </tbody>
</table>
<?php echo form_close();?>
<?php //endforeach;?>
