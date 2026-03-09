<div class="panel-body">
    <p><?php echo lang('index_subheading');?></p>
    <div id="infoMessage"><?=validation_errors(); ?></div>
    <div class="dataTable_wrapper">
        <table class="table table-striped table-bordered table-hover" id="dataTables-example">
        <?php if ( ! empty($ivr_configurations)): ?>
            <thead>
                <tr>
                    <th width="15"><?php echo form_checkbox(array('name' => 'action_to_all', 'class' => 'check-all'));?></th>
                    <th width="25"><?php echo lang('ivr:platform');?></th>
                    <th width="25%"><?php echo lang('ivr:group');?></th>
                    <th><?php echo lang('ivr:status');?></th>
                    <th><?php echo lang('ivr:problem');?></th>
                    <th><?=lang('global:manage');?></th>
                </tr>
            </thead>
            <tbody>
            <?php
            foreach ($ivr_configurations as $ivr_configuration): ?>
                <tr>
                    <td><?php echo form_checkbox('action_to[]', $ivr_configuration->id) ?></td>
                    <td><?php echo $ivr_configuration->platform;?></td>
                    <td><?php echo $ivr_configuration->group_name;?></td>
                    <td><?php echo $ivr_configuration->status;?></td>
                    <td><?php echo $ivr_configuration->problem;?></td>
                    <td class="align-center">
                        <div class="actions">
                            <?php echo anchor('ivr/admin/ivr/edit/' . $ivr_configuration->id, lang('ivr:edit'), 'class="button edit"');?>
                                <?php echo anchor('ivr/admin/ivr/delete/' . $ivr_configuration->id, lang('ivr:delete'), array('class'=>'confirm button delete'));?>
                        </div>
                    </td>
                </tr>
            <?php endforeach;
        else:
        ?>
                <div class="panel-body">
                    <div class="alert alert-success">
                            <?=lang('ivr:no_ivr_configurations'); ?>
                    </div>
                </div>
        <?php
        endif;
        ?>
            </tbody>
    </table>
    </div>
</div>
<!-- /.panel-body -->
<p> + <?=anchor('ivr/admin/ivr/add', lang('ivr:add_title'))?> |</p>