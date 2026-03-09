<?php// die('walid'); ?>
<div class="col-lg-4">
    <?php 

    $ajax_url_data = array(
        'type'  => 'hidden',
        'name'  => 'ajax_url',
        'id'    => 'ajax_url',
        'value' => $ajax_url,
);
//die($ajax_url);
echo form_input($ajax_url_data);
            ?>
                  
<?php
 // if(!$check):
echo form_open($this->config->item('base_url') ."index.php/searches/admin/Custom_field_groups/add_custom_filed_in_group");
//else:
   // echo form_open($this->config->item('base_url') ."searches/admin/Custom_field_groups/add_custom_filed_in_group1");

 // endif;
 $platform_values = array();
foreach ($platforms as $platform) {
    $platform_values[$platform['id']] = $platform['platform'];
}

    $grou = array();
    $group_name  = array();
    foreach($groupes as $groupss):
        $grou[] = $groupss->group_id ;
    endforeach;
    ?>
    <div style="float: left;width:50%;">
        
        <?php 
    echo form_label(' Groups');
?>
    <select name="group_id" class="tdformIndent formField" id="group_id">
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
   
         <div style="float: right; width:40%;">
    <?php      
    echo form_label(' platform');
    echo form_multiselect("platform_id[]", $platform_values, $default_platform_val, " class='tdformIndent formField' id = 'custom_field_19'" . $custom_field['readonly'] . " " . $custom_field['required']);
 ?>
    </div>
    </div>
</div>

 <input type="submit" value="search" class="btn btn-success col-lg-4" id="search_field" />

</div>
<div id="ajax_load"></div>

