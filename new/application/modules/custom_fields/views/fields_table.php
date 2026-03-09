<?php
/**
 * Created by PhpStorm.
 * User: Tarek.Kamaleldin
 * Date: 5/16/2018
 * Time: 12:46 PM
 */
echo form_submit("submit" , "Save");

?>
<table class="table">
    <thead>
    <tr>
        <th><?php echo form_checkbox(array('id'=>'check-all', 'name' => 'action_to_all', 'class' => 'check-all', 'title' => lang('permissions:checkbox_tooltip_action_to_all'))) ?></th>
        <th><?php echo form_label('Fields'); ?></th>
        <th><?php echo form_label('Validation type'); ?></th>
        <th><?php echo form_label('Sort'); ?></th>
        <th><?php echo form_label('Enabled'); ?></th>
        <th><?php echo form_label('Default Value'); ?></th>
    </tr>
    </thead>
    <tbody>
    <?php  foreach($fields as $field){
        ?>
    <tr>
            <td style="width: 20px">
                <?php
                $ar = "" ;
                foreach($checked as $check){
                    if($check->custom_field_id == $field->custom_field_id){
                        $ar =  $check->custom_field_id  ;
                    }
                }
                if($ar ==  $field->custom_field_id){
                    echo form_checkbox(array(
                        'id' => $field->custom_field_id,
                        'class' => 'select-row',
                        'value' => $field->custom_field_id,
                        'name' => "custom_field_id[]",
                        'checked' => 'checked'
                    ));
                }else{
                    echo form_checkbox(array(
                        'id' => $field->custom_field_id,
                        'class' => 'select-row',
                        'value' => $field->custom_field_id,
                        'name' => "custom_field_id[]",
                    ));
                }

                ?>
            </td>

        <td style="width: 100px">
            <label class="inline" for="<?php echo $field->custom_field_id ?>">
                <?php echo $field->custom_field_name;
                   echo form_hidden("field_name[$field->custom_field_id]" , $field->custom_field_id );
                ?>
            </label>
        </td>
        <td>
            <?php
            $v = "" ;
            foreach($checked as $check){
                if($check->custom_field_id == $field->custom_field_id){
                    $v = $check->validation_type_id;
                }
            }
            ?>
           <select name="validation[<?php  echo $field->custom_field_id; ?>]">
               <option></option>
               <?php  foreach($validate as $val) {
                    ?>
                    <option <?php if($val->id == $v){echo "selected";} ?> value="<?php echo $val->id ?>"   > <?php echo $val->name ?>  </option>
                    <?php
                     }
               ?>
           </select>
        </td>
        <td>
            <select name="sort[<?php  echo $field->custom_field_id; ?>]">
                <option></option>
            <?php
            $ar = "" ;
            foreach($checked as $check){
                if($check->custom_field_id == $field->custom_field_id){
                    $ar = $check->order;
                }
            }
            for($i = 1; $i<=500 ; $i++ ){ ?>

                <option <?php if($i == $ar){echo "selected";} ?> value="<?php  echo $i;  ?>"> <?php  echo $i;  ?> </option>

            <?php  } ?>
            </select>
        </td>
        <td>
            <?php  
            $e = "" ;
            foreach($checked as $check){
                if($check->custom_field_id == $field->custom_field_id){
                    $e = $check->enabled;
                }
            }
            ?>
            <select name="enabled[<?php  echo $field->custom_field_id; ?>]">
                <option></option>
                <option <?php  if($e == 1){echo "selected";} ?> value=1>Enable</option>
                <option <?php  if($e == 0){echo "selected";} ?> value=0>Disabled </option>
            </select>
        </td>
        <td>
           <?php
           $defualt = "" ;
           foreach($checked as $check){
               if($check->custom_field_id == $field->custom_field_id){
                   $defualt = $check->defualt_value;
               }
           }
           echo form_input("defualt_value[$field->custom_field_id]", $defualt ); ?>

        </td>
    </tr>
    <?php  } ?>
    </tbody>
</table>
<?php

echo form_submit("submit" , "Save");

?>

