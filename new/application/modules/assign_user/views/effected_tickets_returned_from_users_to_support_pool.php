	<?PHP if (validation_errors()) : ?>
<div class="panel-body">
	<div class="alert alert-warning">
	   <?php echo validation_errors(); ?>
	</div>
</div>
<?php endif; ?>
<h1>  Effected Tickets </h1>




<div class="container">
	<div class="quick-content">
	 
		  <div class="dataTable_wrapper">
			<table class="table table-striped table-bordered table-hover" id="dataTables-example">
				<thead class="thead-inverse">
					  <tr>
						  <th class="table_header">User Name </th>
						  <th class="table_header">Assigned Ticket Count</th>
						  <th class="table_header">Tickets IDS</th>
						  
						   
					  </tr>
					</thead>
					<tbody>
						<?php 
				 
						foreach($data as   $datas){ ?>
							<tr class="odd gradeX">
								<td><?php
								foreach($user_data as $key => $user_name){
									 
									 if($datas['user_security'] ==  $user_name['user_id']){echo  $user_name['user_name'];}
								}
								 
								
								?></td>
								<td><?php  echo $datas['count']; ?></td>
								<td> <?php echo $datas['tickets'];?> </td>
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
                 


