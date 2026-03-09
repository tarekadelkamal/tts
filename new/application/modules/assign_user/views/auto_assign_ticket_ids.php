<?PHP if ($this->session->flashdata('error_message')) : ?> 
<div class="panel-body">
	<div class="alert alert-danger">
	   <?php echo $this->session->flashdata('error_message'); ?>
	</div>
</div>
<?php endif; ?>
<?PHP if (validation_errors()) : ?> 
<div class="panel-body">
	<div class="alert alert-warning">
	   <?php echo validation_errors(); ?>
	</div>
</div>
<?php endif; ?>

	<h1>  Auto Assign Tickets By IDS to Users </h1>
    <div class="container">
			<div class="quick-content">
								 
				<?php   echo form_open();  ?>
					<div class="row">
						
						<div class='col-lg-3'>
						<?php	
						
						// creator group
						echo "<h2>Ticket IDS</h2>";
						echo form_textarea("ticket_ids", $this->input->post('ticket_ids')); ?>
						</div>
						
						<div class='col-lg-3'>
						<?php	
						
						// creator group
						echo "<h2>To Users</h2>";
						echo form_textarea("to_users", $this->input->post('to_users')); ?>
						</div>
						<div class='col-lg-12 panel' >
						<?php
                            echo form_submit(array('id' => 'assign', 'name' => 'assign', 'value' => 'Assign'));
                            ?>
						</div>
						
					</div>	
						
						
					
					<?php 
				echo form_close();?>
			</div>
	</div>
	

<?PHP if ($count_tickets_per_users) : ?>
<h1>  Count Tickets per user </h1>
<div class="container">
	<div class="quick-content">
	 
		  <div class="dataTable_wrapper">
			<table class="table table-striped table-bordered table-hover" id="dataTables-example">
				<thead class="thead-inverse">
					  <tr>
						  <th class="table_header">User Name</th>
						  <th class="table_header">Assigned Ticket Count</th>
						  <th class="table_header">Tickets IDS</th>
						  
						   
					  </tr>
					</thead>
					<tbody>
						<?php 
						//print_r($users);
						foreach($count_tickets_per_users as $key => $count_tickets_per_user){ 
							?>
							<tr class="odd gradeX">
								<td><?php  echo $count_tickets_per_user['user_name']; ?></td>
								<td><?php  echo $count_tickets_per_user['no_tickets']; ?></td>
								<td><?php  echo implode(" , ",$count_tickets_per_user['item_id']); ?></td>
							</tr>
						<?php  } ?>
				  </tbody>
			</table>
		 </div>
		  <div class="col-lg-8">
                <div class="control-group">
                    <div class="controls">

                    </div>
                </div>
            </div>
	 
	</div>
</div>
<?php endif; ?>    
     


