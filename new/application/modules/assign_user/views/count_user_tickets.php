<?PHP if (validation_errors()) : ?>
<div class="panel-body">
	<div class="alert alert-warning">
	   <?php echo validation_errors(); ?>
	</div>
</div>
<?php endif; ?>
	<h1>  Count Tickets Per User </h1>

    <div class="container">
			<div class="quick-content">
				   
					 
				<?php   echo form_open();  ?>
					<div class="row">
						
						<div class='col-lg-6'>
						<?php	
						
						// creator group
						echo "<h2>Users</h2>";
						$group_users = array(''=>"select user");
						foreach($users as $user){
							$group_users[$user['user_id']] = $user['user_name'];
						}
						echo  form_dropdown('user', $group_users) ;?> 
						</div>
						
						
						
						<div class='col-lg-6'>
						<?php 
						$data = array(
							'name'       => 'count_of_tickets',
							'id'         => 'count_of_tickets',
							'value'      => isset($count_tickets_per_user) ? $count_tickets_per_user : '',
							'disabled'   => 'true',
						);
						echo "<h2>Number of Asign Tickets</h2>";
						echo form_input($data); ?>
						</div>
					</div>	
						<div class='col-lg-6'>
						<?php
						$data = array(
								'type' => 'submit',
								'value'=> 'Submit',
								'id'=> 'add'
								);
						echo form_submit($data);  ?>
						</div>
						
					
					<?php 
				echo form_close();?>
			</div>
	</div>
                 


