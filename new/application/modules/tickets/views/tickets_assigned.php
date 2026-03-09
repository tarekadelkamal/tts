<div class="cssload-container">
	<div class="cssload-dot"></div>
	<div class="step" id="cssload-s1"></div>
	<div class="step" id="cssload-s2"></div>
	<div class="step" id="cssload-s3"></div>
</div>
<div id="spinningTextG">
	<div id="spinningTextG_1" class="spinningTextG">L</div>
	<div id="spinningTextG_2" class="spinningTextG">o</div>
	<div id="spinningTextG_3" class="spinningTextG">a</div>
	<div id="spinningTextG_4" class="spinningTextG">d</div>
	<div id="spinningTextG_5" class="spinningTextG">i</div>
	<div id="spinningTextG_6" class="spinningTextG">n</div>
	<div id="spinningTextG_7" class="spinningTextG">g</div>
</div>
<input type="hidden" id='csrf_input' name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>" />
<input type="hidden" id="action_name" name="action_name" value="<?=current_url();?>">
<input type="hidden" id="type" name="type" value="<?=$type;?>">
<div class="panel-body">
</div>
<!-- /.panel-body -->