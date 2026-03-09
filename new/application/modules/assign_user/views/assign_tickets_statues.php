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
	<h1>  Assign Tickets With Status </h1>
    <div class="container">
			<div class="quick-content">
				   
				<?php   echo form_open();  ?>
					<div class="row">
						<input type="hidden" value="<?= implode(',',$user_groups) ?>" id="user_groups" name="user_groups">
						<input type="hidden" value="All" id="custom_field_19" name="custom_field_19">
						<input type="hidden" value="<?= $get_group_statuses_url ?>" id="ajax_get_group_statuses" name="ajax_get_group_statuses">
						<div class='col-lg-3'>
						
						<?php	
						// creator group
						echo "<h2>Groups <span class='required'> * </span></h2>";
						$creator_group = array(''=>"Please Select....");
						foreach($groups as $group){
						 $creator_group[$group->group_id] = $group->group_name;
						 
						}
					   echo  form_dropdown('creator_group', $creator_group,null,"onchange='get_group_statues(this, 2)'") ;?> 
						</div>
						<div class='col-lg-3' style='margin-left: -90px;'>
						<?php
					   // get All statuses
						echo "<h2>From Status <span class='required'> * </span></h2>";
						$status = array('' => "Please Select....");
						
						echo form_dropdown("from_status",$status,null,"class='tdformIndent formField'"); ?>
						</div>
						<div class='col-lg-3'>
						<?php
					   // get All statuses
						echo "<h2>To Status <span class='required'> * </span></h2>";
						$status = array('' => "Please Select....");
						
						echo form_dropdown("to_status",$status,null,"class='tdformIndent formField'"); ?>
						</div>
						
						<div class='col-lg-3'>
						<?php 
						 
						echo "<h2>Number of Tickets <span class='required'> * </span></h2>";
						 
						echo form_input("count_of_tickets", $this->input->post('count_of_tickets')); ?>
						</div>
						
						<div class='col-lg-3'>
						<?php 
						 
						echo "<h2>Users</h2>";
						 
						echo form_textarea("users", $this->input->post('users')); ?>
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

						
						
					
					<?php 
				echo form_close();?>

			<?PHP if ($effected_tickets) : ?>
			<div class="dataTable_wrapper">
				<table class="table table-striped table-bordered table-hover" id="dataTables-example">
					<thead class="thead-inverse">
						<tr>
							<th class="table_header">Assigned Ticket Count</th>
							<?php if($this->input->post('users')):?>
							<th class="table_header">User Name</th>
							<? endif; ?>
							<th class="table_header">Tickets IDS</th>
							<th class="table_header">Created At</th>
							
						</tr>
						</thead>
						<tbody>
							<?php foreach($effected_tickets as $key => $datas){ ?>
								<tr class="odd gradeX">
									<td><?php  echo count($datas['item_ids']); ?></td>
									<?php if($this->input->post('users')):?>
									<td><?php  echo $datas['user_name']; ?></td>
									<? endif; ?>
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
                 
