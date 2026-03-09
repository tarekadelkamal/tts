<?PHP if (validation_errors()) : ?>
<div class="panel-body">
	<div class="alert alert-warning">
	   <?php echo validation_errors(); ?>
	</div>
</div>
<?php endif; ?>
	<h1>  Export Data </h1>
    <div class="container">
			<div class="quick-content">
			
					<form method="post" action="export">
					<div class="row">
						
						<div class='col-lg-2'>
						<?php	
						// creator group
						echo "<h2>Groups <span class='required'> * </span></h2>";
						$groups_data = array(''=>"Please Select....",'required');
						
						echo'<select name="group_id" id="sls_id" required>';
						echo'<option value="">Please Select Group</option>';
							 foreach($groups as $group){

								echo'<option  value="'.$group->group_id.'" name="'.$group->group_name.'">'.$group->group_name.'</option>';
						 
						 
						}



						echo'</select>';
						?>
						</div>

						
						<input type="hidden" name="group_name" id="group_name"/> 
						
						
						<div class='col-lg-6'>
						<?php
						$data = array(
								'type' => 'submit',
								'value'=> 'Export Data',
								);
						echo form_submit($data);  ?>
						</div>


						
					
					<?php 
				echo form_close();?>
			</div>
	</div>
                 


