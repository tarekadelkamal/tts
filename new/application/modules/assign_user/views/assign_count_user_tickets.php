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
						
						<div class='col-lg-3'>
						<?php	
						
						// creator group
						echo "<h2>From Users</h2>";
						echo form_textarea("from_user", $this->input->post('from_user')); ?>
						</div>
						
						<div class='col-lg-3'>
						<?php	
						
						// creator group
						echo "<h2>To Users</h2>";
						echo form_textarea("to_user", $this->input->post('to_user')); ?>
						</div>
						<div class='col-lg-12 panel' >
						<?php
                            echo form_submit(array('id' => 'get', 'name' => 'get', 'value' => 'Get Count'));
                            echo form_submit(array('id' => 'assign', 'name' => 'assign', 'value' => 'Assign'));
                            ?>
						</div>
						
					</div>	
						
						
					
					<?php 
				echo form_close();?>
			</div>
	</div>
	
		<?PHP if ($sum_of_all_tickets) : ?>
<div class='col-lg-12'>
						<?php 
						$data = array(
							'name'       => 'count_of_tickets',
							'id'         => 'count_of_tickets',
							'value'      => isset($sum_of_all_tickets) ? $sum_of_all_tickets : '',
							'disabled'   => 'true',
						);
						echo "<h2>Count of All Tickets</h2>";
						echo form_input($data); ?>
						</div>
<?php endif; ?>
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
						  
						   
					  </tr>
					</thead>
					<tbody>
						<?php 
						//print_r($users);
						foreach($count_tickets_per_users as $key => $count_tickets_per_user){ 
							?>
							<tr class="odd gradeX">
								<td><?php  echo $users[$count_tickets_per_user['user_security']]; ?></td>
								<td><?php  echo $count_tickets_per_user['numrows']; ?></td>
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
<?PHP if ($assigned_data_all) : ?>
<h1>  Assigned Tickets users </h1>
<div class="container">
	<div class="quick-content">
	 
		  <div class="dataTable_wrapper">
			<table class="table table-striped table-bordered table-hover" id="dataTables-example">
				<thead class="thead-inverse">
					  <tr>
						  <th class="table_header">User Name</th>
						  <th class="table_header">Assigned Ticket Count</th>
						  <th class="table_header">Tickets Numbers</th>
						  
						   
					  </tr>
					</thead>
					<tbody>
						<?php 
						foreach($assigned_data_all as $assigned_data){ 
							?>
							<tr class="odd gradeX">
								<td><?php  echo $assigned_data['user_name']; ?></td>
								<td><?php  echo $assigned_data['no_tickets']; ?></td>
								<td><?php  echo implode("-", $assigned_data['item_id']); ?></td>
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


