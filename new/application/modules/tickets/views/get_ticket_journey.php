<?php echo form_open('tickets/get_ticket_journey',array('id'=>'get_ticket_journey'));?>
    <div class="col-md-8">
        <div class="row"> 
<?php echo form_label(lang('tickets:ticket_number'),'item_id').": ";?>
<?php echo form_input('item_id','', "required");?>
            <?php if( ! empty($error_message)): ?>
    <p style="color:red"><?php echo $error_message;?></p>
            <?php endif;   ?>
            <?php if( ! empty($item_id)): ?>
    <a href="<?= $this->config->item('base_url') ?>index.php/tickets/edit_ticket?ticket_id=<?php echo $item_id;?>" target="_blank">
        <?php echo lang("tickets:redirect_to_ticket")." (".$item_id.")"?>
    </a>
            <?php endif;?>

        </div>
        <div class="row">
<?php echo form_submit('search',  'Search', " class='btn-md btn-primary'")?>
        </div>
    </div>
<?php echo form_close();?>

<?php if(sizeof($tickets_journey) > 0 ): ?>
      <table class="table table-bordered">
				<thead class="thead-inverse">
                
					<tr>
                        <th class="table_header"><?='ticket ID';?></th>
                        <th class="table_header"><?='From Group';?></th>
						<th class="table_header"><?='To Group';?></th>
                    	<th class="table_header"><?='Transfer Date';?></th>
                    </tr>
                </thead>
            	<tbody>
            	<?php 
	            	  foreach($tickets_journey as $key=>$ticket_journey): ?>
						<tr class="odd gradeX">
                            <td><?=$ticket_journey['item_id']?></td>
                            <td><?=$ticket_journey['From_group']?></td>
                            <td><?=$ticket_journey['TO_group']?></td>
                            <td><?=$ticket_journey['transfer_date']?></td>
                           
							
						</tr>
				<?php 
					endforeach;
                    ?>
                </tbody>
            </table>
<?php endif;?>






