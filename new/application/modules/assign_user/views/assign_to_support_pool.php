<?PHP if (validation_errors()) : ?>
<div class="panel-body">
	<div class="alert alert-warning">
	   <?php echo validation_errors(); ?>
	</div>
</div>
<?php endif;
$error_message  = $this->session->flashdata('error_message');
$success_message  = $this->session->flashdata('success_message');
if(!empty($error_message)){ ?>
	 <div class="alert alert-danger" role="alert">
		<?php echo $error_message; ?>
	</div>
<?php }elseif(!empty($success_message)) { ?>
	 <div class="alert alert-success" role="alert">
		<?php echo $success_message; ?>
	</div>
<?php } ?>
	<h1>  Assign Tickets To Support Pool </h1>
    <div class="container">
			<div class="quick-content">
				   
					 
				<?php   echo form_open("/assign_user/assign_to_support_pool/assign");  ?>
					<div class="row">
						 
						<div class='col-lg-3'>
						<?php	
						// creator group
						echo "<h2>Groups</h2>";
						$creator_group = array();
						foreach($groups as $group){
						 $creator_group[$group->group_id] = $group->group_name;
						 
						}
					   echo  form_multiselect('creator_group[]', $creator_group) ;?> 
						</div>
						<div class='col-lg-3'>
						<?php
					   // get All statuses
						echo "<h2>Status</h2>";
						$status = array('' => "Please Select....");
						foreach($statuses as $statuse){
						 $status[$statuse->menu_value] = $statuse->menu_value;
						}
						echo form_multiselect("status[]",$status); ?>
						</div>
						 
					</div>	
						<div class='col-lg-3'>
						<?php
						$data = array(
								'type' => 'submit',
								'value'=> 'Assign To Support Pool',
								'id'=> 'add'
								);
						echo form_submit($data);  ?>
						</div>
						
					
					<?php 
				echo form_close();?>
			</div>
	</div>
                 


