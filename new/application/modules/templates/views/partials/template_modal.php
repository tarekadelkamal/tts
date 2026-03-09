<?php
 

$view_templates = array('' => lang('templates:please_select_template'));
$template_js = " onchange='get_template_content(this)' id='template_id' required  class ='form-control'";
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


$attributes = array("id" => "ticket_apply_template");
echo form_open('', $attributes);

?>


    <!-- Modal -->
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><strong style="font-size: 19px"><?php echo lang("templates:ticket");?>#&nbsp;<strong><a href="" target = "_blank" id='item_id_span'></a></h5>
        
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-success" id="modal_success_alert" style="display: none">
                        <strong>Success!</strong>&nbsp;<span></span>
                    </div>
                    <div class="alert alert-danger" id="modal_failed_alert" style="display: none">
                        <strong>Failed!</strong>&nbsp;<span></span>
                    </div>

                    <div class="control-group row" class="heighlight form-group">
                        <div class="controls col-md-10">
                            <?php echo form_label(lang('templates:select_template'),'class=col-form-label').":"?>
                            <?php echo form_dropdown('template', $view_templates, '', $template_js,'class=form-control');?>
                        </div>
                        <div class="controls col-md-2">
                        </div>
                    </div>
                    <?php
                    
                   
                    
                    
                    
                    
                    if(!empty($close_codes)){
                                                
                        ?>
                    <div class="control-group row" class="heighlight">
                        <div class="controls col-md-10">
                            <?php echo form_label('Select Close Code :' ,'class=col-form-label');?>
                            <?php 
                             echo"<select name='close_code_id'  class='form-control' required><option value=''>Select Close Code</option>";
                              foreach ($close_codes as $code){
                                 // var_dump($code["close_code_name"]);
                               echo"<option value=".$code['close_code_id'].">".$code['close_code_name']."</option>";
                                
                            }
                            echo"</select>";
                            ?>
                        </div>
                        <div class="controls col-md-2">
                        </div>
                    </div>
                    <?php } ?>
                    <div class="control-group row">

                        <div class="controls col-md-10">
                            <div class="alert alert-info" id="template_details_alert" style="display: none">
                                <strong>Info!</strong>&nbsp;<span></span>
                            </div>
                        </div>
                        <div class="controls col-md-2">
                        </div>
                    </div>

                    <div class="control-group row">
                        <div class="controls col-md-10">
                            <textarea name="message" rows="8" cols="50" class="formField form-control" id="message" ></textarea>
                        </div>
                        <div class="controls col-md-2">
                        </div>
                    </div>

                    <div class="control-group row">
                        <div class="controls col-md-10">
                            <?php echo form_label(lang('templates:base_viewer')).":";?>
                            <?php echo form_dropdown('role_id', $view_user_role,'5','class=form-control');?>
                            <?php echo "- ".form_label(lang('templates:user_with_greater_rights_will_also_see_the_entry'));?>

                        </div>
                        <div class="row col-md-2">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary"><?php echo lang('templates:submit');?></button>
                    <button type="reset" class="btn btn-secondary"><?php echo lang('templates:reset');?></button>
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" value="<?=$get_template_url?>" id="ajax_template_url" name="ajax_template_url">
    <input type="hidden" value="<?=$ticket_apply_template_url?>" id="ajax_ticket_apply_template_url" name="ajax_ticket_apply_template_url">
    <input type="hidden" value="<?=$this->config->item('tts_url')?>" id="base_url">
    <input type="hidden" value="" id="item_id" name="item_id">
    <input type="hidden" value="" id="report_id" name="report_id">
<?php echo form_close()?>