<div class="container"> 

    <div class="control-group row">
        <div class="col-md-5" style="clear:both; color:red; font-size:20px">
            <?php if(! empty($error_messages))
            {
                foreach($error_messages as $error_message)
                {
                    echo "- ".$error_message."<br/>";
                }
            }?>
        </div>
        <div class="col-md-7">
        </div>
    </div>

<?php

$view_templates = array('' => lang('templates:please_select_template'));
$template_js = " onchange='get_template_content(this)' required";
// Fetch all templates
if (isset($templates)) {
    foreach ($templates as $template) {
        $view_templates[$template->sms_id] = $template->title;
    }
}

$view_user_role = array();
// Fetch all user roles
if (isset($user_roles)) {
    foreach ($user_roles as $key => $user_role) {
        $view_user_role[$key] = $user_role;
    }
}

$attributes = array('class' => '', 'id' => 'ticket_apply_template');
echo form_open('templates/ticket_apply_template', $attributes);
?>


    <div class="control-group row">
        <div class="controls col-md-4">
            <?php echo form_fieldset(lang('templates:add_template_to_ticket')." #".$item_id);?>
        </div>
        <div class="controls col-md-8">
        </div>
    </div>

    <div class="control-group row">
        <div class="controls col-md-3">
            <?php echo form_label(lang('templates:template')).":"?>
            <?php echo form_dropdown('template', $view_templates, '', $template_js);?>
        </div>
        <div class="controls col-md-9">
        </div>
    </div>

    <div class="control-group row">
        <div class="controls col-md-6">
            <textarea name="message" rows="8" cols="50" class="formField" id="message" ></textarea>
        </div>
        <div class="controls col-md-6">
        </div>
    </div>

    <div class="control-group row">
        <div class="controls col-md-6">
            <?php echo form_label(lang('templates:base_viewer')).":";?>
            <?php echo form_dropdown('role_id', $view_user_role, '5');?>
            <?php echo "- ".form_label(lang('templates:user_with_greater_rights_will_also_see_the_entry'));?>

        </div>
        <div class="row col-md-6">
        </div>
    </div>

    <?php echo form_fieldset_close()?>

    <div class="control-group row" >
        <?php echo form_submit('search', lang('templates:add'), "class='btn-lg'")?>
        <?php echo form_reset('reset', lang('templates:reset'), "class='btn-lg'")?>
    </div>
    <input type="hidden" value="<?=$get_template_url?>" id="ajax_template_url" name="ajax_template_url">
    <input type="hidden" value="<?=$item_id?>"  name="item_id">
    <input type="hidden" value="<?=$report_id?>"  name="report_id">
</div>
