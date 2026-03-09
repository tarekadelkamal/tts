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
						  <th class="table_header">User Name</th>
						  <th class="table_header">Assigned Ticket Count</th>
						  <th class="table_header">Tickets IDS</th>
						  <th class="table_header">Created At</th>
						   
					  </tr>
					</thead>
					<tbody>
						<?php foreach($data as $key => $datas){ ?>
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
		  <div class="col-lg-8">
                <div class="control-group">
                    <div class="controls">

                    </div>
                </div>
            </div>
	 
	</div>
</div>
                 


