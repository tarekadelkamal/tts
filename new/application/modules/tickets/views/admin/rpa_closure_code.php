<?PHP if (validation_errors()) : ?>


<div class="panel-body">
    <div class="alert alert-warning">
       <?php echo validation_errors(); ?>
    </div>
</div>

 


<?php endif; ?>
    <h1> Configure RPA Closure Code </h1>
    <br /><br />
  
	 
        <h1 class="mb-4">Select Options</h1>
        <?php echo form_open('tickets/RPA_closure_code_add'); ?>
        
        <div class="form-group">
            <label for="options">Choose Close Codes:</label>
            <select name="options[]" id="options" class="form-control" multiple>
                <?php foreach ($all_closure_code as $option): ?>
                    <option value="<?php echo $option['id']; ?>"> <?php echo $option['close_code_name']; ?> </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary">Submit</button>
        <?php echo form_close(); ?>
     
	 
<br /><br /><br />
   <div class="dataTable_wrapper">
    <table class="table table-striped table-bordered table-hover" id="dataTables-example">
	<thead class="thead-inverse">
          <tr>
              <th class="table_header">Close Code ID</th>
              <th class="table_header">Close Code Name</th>
              <th class="table_header">Action</th>
          </tr>
        </thead>
		<tbody>
		<?php
				if(!empty($list_closure_code)):
				   foreach($list_closure_code as $rpa):
				   ?>
				<tr class="odd gradeX">
					<td><?= $rpa['close_code_id'] ?></td>
					<td><?= $rpa['close_code_name'] ?></td>
					<td>
						<a href="<?php echo $this->config->item('tts_url') . 'new/index.php/tickets/unconfigure_rpa/?id='?><?= $rpa['id'] ?> ">Unconfigure</a>
					</td>
				</tr>
			 <?php
				 endforeach;
				else:?>
			  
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