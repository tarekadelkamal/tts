<div class="panel-body">
	<p><?php echo lang('index_subheading');?></p>
	<div id="infoMessage"><?=validation_errors(); ?></div>
		<div class="dataTable_wrapper">
			<table class="table table-striped table-bordered table-hover" id="dataTables-example">
				<?php if ( ! empty($redirects)): ?>
				<thead>
					<tr>
						<th width="15"><?php echo form_checkbox(array('name' => 'action_to_all', 'class' => 'check-all'));?></th>
						<th width="25"><?php echo lang('redirects:type');?></th>
						<th width="25%"><?php echo lang('redirects:from');?></th>
						<th><?php echo lang('redirects:to');?></th>
						<th><?=lang('global:manage');?></th>
                    </tr>
                </thead>
            	<tbody>
            		<?php
            			foreach ($redirects as $redirect): ?>
            			<tr>
							<td><?php echo form_checkbox('action_to[]', $redirect->id) ?></td>
							<td><?php echo $redirect->type;?></td>
							<td><?php echo str_replace('%', '*', $redirect->from);?></td>
							<td><?php echo $redirect->to;?></td>
							<td class="align-center">
								<div class="actions">
								    <?php echo anchor('redirects/edit/' . $redirect->id, lang('redirects:edit'), 'class="button edit"');?>
									<?php echo anchor('redirects/delete/' . $redirect->id, lang('redirects:delete'), array('class'=>'confirm button delete'));?>
								</div>
							</td>
						</tr>
					<?php endforeach;
					else:
					?>
					<div class="panel-body">
						<div class="alert alert-success">
							<?=lang('redirects:no_redirects'); ?>
						</div>
					</div>
					<?php
					endif;
					?>
				 </tbody>
            </table>
        </div>
    </div>
</div>
<!-- /.panel-body -->
<p> + <?=anchor('redirects/add', lang('redirects:add_title'))?> |</p>