<div class="controller">
<?PHP if (validation_errors()) : ?>
<div class="panel-body"> 
    <div class="alert alert-warning">
       <?php echo validation_errors(); ?>
    </div> 
</div>
<?php endif;

if($this->session->flashdata('msg'))
{ ?>
	 <div class="alert alert-warning">
       <?php echo $this->session->flashdata('msg'); ?>
    </div>
<?php }?>

    <?php  echo form_open('static_pages/Search_tickets/Search_action_user',array('method'=>'POST'));?>
			 <lable>From Date</lable>
             <input type="datetime-local" name="from_date"  />
			
			<lable>To Date</lable>
			<input type="datetime-local" name="to_date"  />
			
			<lable>UserName</lable>
			<input type="text" name="username"  placeholder="Enter UserName" />

			<input type="submit"/>

<?php echo form_close(); ?> 
</div>




