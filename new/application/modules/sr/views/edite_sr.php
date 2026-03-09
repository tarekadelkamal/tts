<?PHP if (validation_errors()) : ?>
<div class="panel-body"> 
    <div class="alert alert-warning">
       <?php echo validation_errors(); ?>
    </div>
</div>
<?php endif; ?>

<div>
    <h1>  Edite SR </h1>
    <br /><br />
    
    <?php echo form_open(base_url().'index.php/sr/Sr_controller/edit_sr?platform='.$platform.'&sr_id='.$sr_id);   ?>
           
        <?php 
            $options = array(
            'ADSL'         => 'ADSL',
            'VDSL'           => 'VDSL',
            'FTTH'         => 'FTTH',
            );
        echo  form_dropdown('platform', $options, $platform)   ; 
        
        
        $sr_id = array(
            'name' => 'sr_id',
            'id' => 'sr_id',
            'value' => $sr_type,
            'readonly' => 'readonly'

            );
        echo form_input($sr_id) ; 
        
        // creator group
        echo "<h2>from group</h2>";
        $creator_group = array();
        foreach($groups as $group){
         $creator_group[$group->group_name] = $group->group_name;
        }
       echo  form_dropdown('creator_group', $creator_group, $sr_data->creator_group) ; 
        
       // supporter group
        echo "<h2>to group</h2>";
        $suporter_group = array();
        foreach($groups as $group){
         $suporter_group[$group->group_name] = $group->group_name;
        }
       echo  form_dropdown('supporter_group', $suporter_group, $sr_data->supporter_group)  . "<br />"; 
        
       // get All statuses
        echo "<h2>Status</h2>";
        $status = array( );
        foreach($statuses as $statuse){
         $status[$statuse->menu_value] = $statuse->menu_value;
        }
        echo form_dropdown("status",$status, $sr_data->status) . "<br />";
        
        // get problems with ADSL platform
        echo "<h2>Problems</h2>";
        $problemm = array();
        foreach($problems as $problem){
         $problemm[$problem] = $problem;
        }
        echo form_dropdown("problem", $problemm, $sr_data->problem) . "<br />"; 
		
		 echo "<h2>Service Type</h2>";
         $service_type = array( null => null ,'IPTV' => 'IPTV');
        echo form_dropdown("service_type", $service_type, $sr_data->service_type) . "<br />";
		
		echo "<h2>Martrix/E-matrix Support flag</h2>";
        $matrix_flag = array('1'        => 'Set Validation',
							'0'         => 'Pass Validation');
        
        echo form_dropdown("matrix_flag", $matrix_flag, $sr_data->matrix_flag) . "<br />"; 
    $data = array(
            'type' => 'submit',
            'value'=> 'Update',
            'name' => 'submit',
            );
    echo form_submit('submit',$data); ?>
       
    <?php echo form_close();?>
    
    <br />
    <br />
    <br />
    <br />
    
</div>