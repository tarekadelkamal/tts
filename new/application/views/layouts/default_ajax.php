<?php
// Check if CSS files sent from controller or not 
if ( ! empty($css))
{
	foreach ($css as $css_key => $css_value)
	{
		// CSS files from controler
		echo '<link type="text/css" href="'.base_url().'assets/'.$css[$css_key].'" rel="stylesheet" />';
	}
}
if ($this->session->flashdata('message')): ?>
<div class="panel-body">
	<div class="alert alert-success">
		<?php echo $this->session->flashdata('message'); ?>
	</div>
</div>
<?php elseif ($this->session->flashdata('info')): ?>
<div class="panel-body">
	<div class="alert alert-info">
		<?php echo $this->session->flashdata('info'); ?>
    </div>
</div>
<?php elseif ($this->session->flashdata('warning')): ?>
<div class="panel-body">
	<div class="alert alert-warning">
    	<?php echo $this->session->flashdata('warning'); ?>
    </div>
</div>
<?php elseif ($this->session->flashdata('danger')): ?>
<div class="panel-body">
	<div class="alert alert-danger">
		<?php echo $this->session->flashdata('danger'); ?>
	</div>
</div>
<?php endif;?>
<p><?php $this->load->view($main_content_ajax); ?></p>
<p class="footer">Page rendered in <strong><?=$this->benchmark->elapsed_time('code_start', 'code_end');?></strong> seconds</p>