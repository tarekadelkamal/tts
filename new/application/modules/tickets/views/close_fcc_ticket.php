<?php echo form_open('tickets/close_fcc_ticket',array('id'=>'close_fcc_ticket'));?>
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
<?php echo form_submit('close_ticket',  lang('tickets:close'), " class='btn-md btn-primary'")?>
        </div>
    </div>
<?php echo form_close();?>