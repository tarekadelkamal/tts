<?PHP if (validation_errors()) : ?>
<div class="panel-body"> 
    <div class="alert alert-warning">
       <?php echo validation_errors(); ?>
    </div>
</div>
<?php endif; ?>
    <h1>  Add New SR </h1>
    <br /><br />
    <?php echo form_open();   ?>           
        <?php 
            $options = array(
            'ADSL'         => 'ADSL',
            'VDSL'           => 'VDSL',
            'FTTH'         => 'FTTH',
            );
           
        echo  form_dropdown('platform', $options)   ; 
        
        $sr_id = array(
            'name' => 'sr_id',
            'id' => 'sr_id',
            'placeholder' => 'SR_id',
            );
        echo form_input($sr_id) ; 
        
        // creator group
        echo "<h2>from group</h2>";
        $creator_group = array();
        foreach($groups as $group){
         $creator_group[$group->group_name] = $group->group_name;
        }
       echo  form_dropdown('creator_group', $creator_group) ; 
        
       // supporter group
        echo "<h2>to group</h2>";
        $suporter_group = array();
        foreach($groups as $group){
         $suporter_group[$group->group_name] = $group->group_name;
        }
       echo  form_dropdown('supporter_group', $suporter_group)  . "<br />"; 
        
       // get All statuses
        echo "<h2>Status</h2>";
        $status = array( );
        foreach($statuses as $statuse){
         $status[$statuse->menu_value] = $statuse->menu_value;
        }
        echo form_dropdown("status",$status) . "<br />";
        
        // get problems with ADSL platform
        echo "<h2>Problems</h2>";
        $problemm = array();
        foreach($problems as $problem){
         $problemm[$problem] = $problem;
        }
        echo form_dropdown("problem", $problemm) . "<br />"; 
    
	 echo "<h2>Service Type</h2>";
       $service_type = array( null => null ,'IPTV' => 'IPTV');
        echo form_dropdown("service_type", $service_type) . "<br />";
	// 
        echo "<h2>Martrix/E-matrix Support flag</h2>";
        $matrix_flag = array('1'        => 'Set Validation',
							'0'         => 'Pass Validation');
        
        echo form_dropdown("matrix_flag", $matrix_flag) . "<br />"; 
		
    $data = array(
            'type' => 'submit',
            'value'=> 'Add New SR',
            'id'=> 'add_sr'
            );
    echo form_submit($data); ?>
       
    <?php echo form_close();?>
<br /><br /><br />
   <div class="dataTable_wrapper">
      <table class="table table-striped table-bordered table-hover" id="dataTables-example">
	<thead class="thead-inverse">
          <tr>
              <th class="table_header">SR_id</th>
              <th class="table_header">Platform</th>
              <th class="table_header">Creator Group</th>
              <th class="table_header">Supporter Group</th>
              <th class="table_header">Status</th>
              <th class="table_header">Problem</th>
              <th class="table_header">Service Type</th>
              <th class="table_header">Martrix/E-matrix Support flag </th>
              <th class="table_header">Active</th>
              <th class="table_header">Action</th>
              <th class="table_header">(valid,unvalid)</th>
          </tr>
        </thead>
            	<tbody>
              	<?php
                if(!empty($sr_types)):
            	   foreach($sr_types as $sr):
                   ?>
      		<tr class="odd gradeX">
                    <td><?= $sr['id'] ?></td>
                    <td><?= $sr['platform'] ?></td>
                    <td><?= $sr['creator_group'] ?></td>
                    <td><?= $sr['supporter_group'] ?></td>
                    <td><?= $sr['status'] ?></td>
                    <td><?= $sr['problem'] ?></td>
                    <td><?= $sr['service_type'] ?></td>
                    <td><?= $sr['matrix_flag'] ?></td>
                    <td><?= $sr['active'] ?></td>
                    <td> 
                        <a href="<?=base_url()?>index.php/sr/Sr_controller/edit_sr?edit_id=<?=$sr['id']?>&platform=<?=$sr['platform']?>">Edit</a>  |
                        <a href="<?=base_url()?>index.php/sr/Sr_controller/delete_sr?delete_id=<?=$sr['id']?>&platform=<?=$sr['platform']?>">Delete</a>
                    </td>
                    <td> <?= $sr['0'] ?> </td>
                </tr>
      	     <?php
                 endforeach;
                else:
              ?>
              
              <?php
                endif;
              ?>
              </tbody>
            </table>
 </div>
            <div class="col-lg-8">
                <div class="control-group">
                    <div class="controls">

                    </div>
                </div>
            </div>