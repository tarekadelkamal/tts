<style>
.table_header{
    font-size: 13px;
    font-weight: bold;
    text-align: center;
}
</style>

<?php 
echo form_open_multipart('searches/search_ticket_te',array('id'=>'search_ticket_te'));?>
    <div class="col-md-8">
        <div class="row">
        <br/>
        <div class="col-md-4">
        <?php
		    echo form_label('Area Code');
		    echo form_input(array('name'  => 'area_code',	'id'    => 'area_code',	'class' => 'form-control'));?>
		   </div> 
		   <div class="col-md-4"> 
		   	<?php
			echo form_label('DSL Number');
		    echo form_input(array('name'  => 'dsl_phone',	'id'    => 'dsl_phone',	'class' => 'form-control'));
		?>
		 </div>
        </div>
        <br/><br/>
        <div class="row">
        <input type="submit" class="btn-md btn-primary" name="search_button" value="search" />
        </div>
    </div>
<?php echo form_close();?>

<?php if(sizeof($serach_results) > 0 ): ?>

      <table class="table table-bordered">
				<thead class="thead-inverse">
					<tr>
                        <th class="table_header"><?="Area Code";?></th>
                    	<th class="table_header"><?="DSL Phone";?></th>
						<th class="table_header"><?='Complain No';?></th>
						<th class="table_header"><?="Creator";?></th>
						<th class="table_header"><?="Created at";?></th>
                    </tr>
                </thead>
            	<tbody>
            	<?php 
	            	  foreach($serach_results as $value): ;?>
	            	 
						    <tr class="odd gradeX">
                            <td><?=$value['area_code']?></td>
							<td><?=$value['dsl_phone']?></td>
							<td><?=$value['complain_no']?></td>
							<td><?=$value['user_name']?></td>
							<td><?=$value['date']?></td>
						</tr>
				<?php 
					endforeach;
                    ?>
                </tbody>
            </table>
<?php else:?>
	<table class="table table-bordered">
				<thead class="thead-inverse">
					<tr>
                        <th class="table_header"><?="No Tickets for this ADSL no";?></th>
                    	
                    </tr>
                </thead>
            	
            </table>

<?php endif;?>