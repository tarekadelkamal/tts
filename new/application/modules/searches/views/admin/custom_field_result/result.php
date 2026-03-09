<div class="col-lg-4">


<?php


    $grou = array();
    $group_name  = array();
    foreach($group_id as $groupss):
        $grou[] = $groupss->group_id ;
    endforeach;
    echo form_label('From Group');
?>
        <select name="group_security">
            <?php foreach($grou as $gr){  
                $group_name = "";
                foreach($group_names as $names){
                    if($gr == $names->group_id){
                        $group_name = $names->group_name;
                    }
                }
                ?>
             <option value="<?php echo $gr ;  ?>"><?php echo $group_name ;  ?></option>
                        <?php } ?>
        </select>
    </div>
</div>

<!---->
<!--/**-->
<!-- * Created by PhpStorm.-->
<!-- * User: Tarek.Kamaleldin-->
<!-- * Date: 5/29/2018-->
<!-- * Time: 10:09 AM-->
<!-- */-->

<table>
    <thead>
    <tr>
        <th style="width:300px;background-color: #FFF;padding:10px;">Check</th>
        <th style="width:300px;background-color: #FFF;padding:10px;">Name</th>
        <th style="width:300px;background-color: #FFF;padding:10px;">Label</th>
        <th style="width:300px;background-color: #FFF;padding:10px;">Related Table</th>
        <th style="width:300px;background-color: #FFF;padding:10px;">Sort</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach($custom_fields as  $custom_field):
            $val = "";
            $id = "";
            $lable = "";
            $related = "";
            $sort = "";
            foreach($group as $validate):
                if($validate->custom_field_id == $custom_field->id && $validate->active == 1 ){
                    $val = $custom_field->id;
                    $id = $validate->id;
                    $lable = $validate->label;
                    $related = $validate->related_table;
                    $sort = $validate->sort;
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
            <td>
               <?php   echo form_checkbox(array('name' => 'check[]' ,'value'=> $custom_field->id  , 'checked' => $tr )  ); ?>
            </td>
            <td> <?php  echo form_input(array("name"=>"name[$custom_field->id]" , 'value' => $custom_field->name,"style"=>"margin-top:30px;border:1px solid #EEE")) ; ?>  </td>
<!--            <td> <?php  echo  form_hidden(array("name"=>"field_id[]" , 'value' => $custom_field->id)) ; ?>  </td>-->
            <td> <?php  echo form_input(array("name"=>"label[$custom_field->id]" , 'value' => $custom_field->label,"style"=>"margin-top:30px;border:1px solid #EEE")) ; ?>  </td>
            <td> <?php  echo form_input(array("name"=>"related[$custom_field->id]","value"=>$related,"style"=>"margin-top:30px;border:1px solid #EEE")) ; ?>  </td>
            <td>
                <?php
                $s =  array() ;
                for($i=0;$i<=100;$i++){
                    $s[] = $i;
                }
                echo form_dropdown("sort[$custom_field->id]",$s, $sort,'style="border: 1px solid #d4d1d194;margin-top:30px;padding:5px;width:70px;"'); ?>
            </td>
        </tr>
        <?php endforeach  ?>
    <input type="submit" value="save" />
    </tbody>
</table>
