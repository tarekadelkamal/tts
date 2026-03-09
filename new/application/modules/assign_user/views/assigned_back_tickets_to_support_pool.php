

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
	<h1> Assign users tickets to support pool </h1>
    <div class="container">
			<div class="quick-content">
				   
					 
				<?php   echo form_open("/assign_user/assigned_back_tickets_to_support_pool/assign_to_support_pool");  ?>
					<div class="row">
						
						<div class='col-lg-3'>
						<?php 
						 
						echo "<h2>Users <span class='required'> * </span></h2>";
						 
						echo form_textarea("users"); ?>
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
			</div>
	</div>
                 

