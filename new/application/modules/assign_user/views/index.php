<?PHP if (validation_errors()) : ?>
<div class="panel-body">
	<div class="alert alert-warning">
	   <?php echo validation_errors(); ?>
	</div>
</div>
<?php endif;
$error_message  = $this->session->flashdata('error_message');
if(!empty($error_message)){ ?>
	 <div class="alert alert-danger" role="alert">
		<?php echo $error_message; ?>
	</div>
<?php } ?>
	<h1>  Assign Users </h1>
    <div class="container">
			<div class="quick-content">
				   
					 
				<?php   echo form_open();  ?>
					<div class="row">
						<div class='col-lg-3'>
						<?php
							echo "<h2>Platform</h2>";
							$options = array(
							'' => "Please Select....",
							'ADSL'         => 'ADSL',
							'VDSL'           => 'VDSL',
							'FTTH'         => 'FTTH',
							'Domain and Hosting'   => 'Domain and Hosting'
							);
						echo  form_dropdown('platform', $options); ?>
						</div>
						<div class='col-lg-3'>
						<?php	
						// creator group
						echo "<h2>Groups <span class='required'> * </span></h2>";
						$creator_group = array(''=>"Please Select....");
						foreach($groups as $group){
						 $creator_group[$group->group_id] = $group->group_name;
						 
						}
					   echo  form_dropdown('creator_group', $creator_group) ;?> 
						</div>
						<div class='col-lg-3'>
						<?php
					   // get All statuses
						echo "<h2>Status</h2>";
						$status = array('' => "Please Select....");
						foreach($statuses as $statuse){
							if($statuse->menu_value !="Closed" && $statuse->menu_value !="Waiting for customer" && $statuse->menu_value!= "call back")
							{
								$status[$statuse->menu_value] = $statuse->menu_value;	
							}								
							
						}
						echo form_dropdown("status",$status); ?>
						</div>
						<div class='col-lg-3'>
						<?php 
						// get problems with ADSL platform
						echo "<h2>Problems</h2>";
						$problemm = array('' => "Please Select....");
						foreach($problems as $problem){
						 $problemm[$problem] = $problem;
						}
						echo form_dropdown("problem", $problemm); ?>
						</div>
						<div class='col-lg-3'>
						<?php 
						 
						echo "<h2>Users <span class='required'> * </span></h2>";
						 
						echo form_textarea("users", $this->input->post('users')); ?>
						</div>
						<div class='col-lg-3'>
						<?php 
						 
						echo "<h2>Number of Asign Tickets <span class='required'> * </span></h2>";
						 
						echo form_input("count_of_tickets", $this->input->post('count_of_tickets')); ?>
						</div>
						<div class='col-lg-3'>
						<?php 
						 
						echo "<h2>4 Hours</h2>";
						 
						echo 
						form_checkbox('ticket_after_hours', 1, $this->input->post('ticket_after_hours'));
						?>
						</div>
						<div class='col-lg-3'>
						<?php 
						 
						echo "<h2>Visit</h2>";
						 
						echo 
						form_checkbox('visit', 1, $this->input->post('visit'));
						?>
						</div>
						<div class='col-lg-12'>
						<?php 
						$data = array(
							'name'       => 'count_of_tickets',
							'id'         => 'count_of_tickets',
							'value'      => isset($total_tickets_no) ? $total_tickets_no : '',
							'disabled'   => 'true',
						);
						echo "<h2>Count NO of Tickets</h2>";
						echo form_input($data); ?>
						</div>
					</div>	
						<div class='col-lg-3'>
						<?php
						$data = array(
								'type' => 'submit',
								'value'=> 'Assign',
								'id'=> 'add'
								);
						echo form_submit($data);  ?>
						</div>

						<div class='col-lg-3'>
							<button type="submit" name="submitForm" value="get_count" id="get_count">Count Tickets</button>
						</div>
						
					
					<?php 
				echo form_close();?>

			<?PHP if ($effected_tickets) : ?>
			<div class="dataTable_wrapper">
				<table class="table table-striped table-bordered table-hover" id="dataTables-example">
					<thead class="thead-inverse">
						<tr>
							<th class="table_header">User Name</th>
							<th class="table_header">Assigned Ticket Count</th>
							<th class="table_header">Tickets IDS</th>
							<th class="table_header">Created At</th>
							
						</tr>
						</thead>
						<tbody>
							<?php foreach($effected_tickets as $key => $datas){ ?>
								<tr class="odd gradeX">
									<td><?php  echo $datas['user_name']; ?></td>
									<td><?php  echo count($datas['item_ids']); ?></td>
									<td> <?php echo implode (" , ",$datas['item_ids'])?> </td>
									<td><?php  echo date('d-m-Y H:i:s', $datas['created_at']); ?></td>
								</tr>
							<?php  } ?>
					</tbody>
				</table>
		 	</div>
			<?php endif; ?>

			</div>
	</div>
                 
