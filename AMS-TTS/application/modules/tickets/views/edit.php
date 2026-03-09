<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
<!-- Trigger the modal with a button -->
<button type="button" class="btn btn-info btn-lg" data-toggle="modal" data-target="#myModal"><?php echo lang('tickets:show_log');?></button>

<!-- Modal -->
<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Ticket Logs : ID# <?php echo $ticket_id; ?></h4>
      </div>
      <div class="modal-body">
        <div class="panel-body">
        <?php 
        if ($comments_by_ticket != FALSE) :?>
	        <?php
	        foreach ($comments_by_ticket as $comment_by_ticket) :?>
				<h4>Comment by <?php echo $comment_by_ticket->user_name ?></h4>
				<blockquote>
		        	<p><?php echo $comment_by_ticket->comment ?>.</p>
		            <small>Created on : <?php echo date($this->config->item('log_date_format'), $comment_by_ticket->comment_time); ?></small>
		        </blockquote>
	        	<?php 
	        endforeach;
        else: ?>
            <h4>There are no logs</h4>
            <?php 
        endif; ?>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<?php
if (validation_errors())
{
?>
<div class="alert alert-danger">
	<?php echo validation_errors();	 ?>
</div>
<?php 
}
echo form_open();
?>
<div class="col-lg-6">
	<?php
	echo form_label('Ticket Number'); 
	echo form_input($data_ticket_number);
	echo form_label('Ticket Status'); 
	echo form_input($data_ticket_status);
	echo form_label('Customer Name'); 
	echo form_input($data_customer_name);
	echo form_label('Compound Name'); 
	echo form_input($data_compound_name);
	echo form_label('* Comment');
	echo form_textarea($data_comment);
	?>
</div>
<div class="col-lg-6">
	<?php
	echo form_label('* Supporter group'); 
	echo form_dropdown($data_supporter_group, $supporter_group);
	echo form_label('Problem Type'); 
	echo form_input($data_problem_type);
	echo form_label('Villa Number'); 
	echo form_input($data_villa_number);
	echo form_label('STB Mac Address'); 
	echo form_input($data_stb_mac_address);
	echo form_label('Creation Date'); 
	echo form_input($data_creation_date);
	?>
</div>
<div class="col-lg-12">
<br/>
<?php echo form_submit(array('id' => 'submit', 'value' => 'Update Ticket')); ?>
<?php echo form_close(); ?><br/>
</div>