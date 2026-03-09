<?php 
$template_values[''] = 'Please Select';
foreach ($templates as $template) {
        $template_values[$template->id] = $template->name;
    }
//$platform_values['Please Select'] = 'Please Select';
foreach ($platforms as $platform) {
        $platform_values[$platform['platform']] = $platform['platform'];
    }
foreach ($from_groups as $from_group) {
        $from_group_values[$from_group->group_id] = $from_group->group_name;
    }
echo form_open('templates/add');
?>
  <div class="controls col-md-4">
    <?php echo form_label('Title:'); ?>
    <?php 
    $titleAttributes = " class='form-control' id='title' required";
	echo form_input('title', '',$titleAttributes);
	?>
</div>  
<div class="controls col-md-4">
    <?php 
    echo form_label('');
    $sms_type_DropDownAttributes = " class='form-control' id='sms_type' required";
	echo form_dropdown('sms_type', $template_values, '', $sms_type_DropDownAttributes);
	?>
</div>
<div class="controls col-md-4">
    <?php echo form_label('Platform'); ?>
    <?php 
    $platformDropDownAttributes = " class='form-control' id='platform_id' ";
	echo form_dropdown('platform_id', $platform_values, '', $platformDropDownAttributes);
	?>
</div>
<div class="controls col-md-4">
    <?php echo form_label('From Group'); ?>
    <?php 
    $from_groupDropDownAttributes = " class='form-control' id='from_group' ";
	echo form_dropdown('from_group', $from_group_values, '', $from_groupDropDownAttributes);
	?>
</div>
<div class="controls col-md-4">
    <?php echo form_label('To Group'); ?>
    <?php 
    $group_idDropDownAttributes = " class='form-control' id='group_id' required";
	echo form_dropdown('group_id', $from_group_values, '', $group_idDropDownAttributes);
	?>
</div>
<div class="form-group col-lg-4">
            <?php
            echo form_label("Status", 'status');
            $statusDropDownAttributes = " class='form-control' id='custom_field_3'  required";
            echo form_dropdown('custom_field_3', '', '', $statusDropDownAttributes);
            ?>
</div>
<div class="form-group col-lg-4">
            <?php
            echo form_label("Problem", 'problem');
            $problemDropDownAttributes = " class='form-control' id='custom_field_18'  ";
            echo form_dropdown('custom_field_18', '', '', $problemDropDownAttributes);
            ?>
</div>
<div class="form-group col-lg-12">
        <!--<textarea id="message" name="message" vaue="<?= set_value('message'); ?>" class="form-control" placeholder="Message Text" rows="5" required="" onkeyup="javascript: textCounter('message', 'counter', 160);"></textarea>-->
        <?php
        echo form_label("Message Body (160 Chars)", 'message');
        $input_data = array(
            'name' => 'message',
            'id' => 'message',
            'value' => '',
            'class' => 'form-control',
            'placeholder' => 'Message Text',
            'rows' => '5',
            'onkeyup' => "javascript: textCounter('message', 'counter', 160);",
            'required' => 'required'
        );

        echo form_textarea($input_data);
        ?>
        <label for="counter">Number of characters left...</label>
        <?php
        $input_data = array(
            'name' => 'counter',
            'id' => 'counter',
            'value' => set_value('counter',$counter),
            'readonly' => ''
        );
        echo form_input($input_data);?>
        </div>
<input type="hidden" value="<?= $get_group_statuses_url ?>" id="ajax_get_group_statuses" name="ajax_get_group_statuses">
<input type="hidden" value="<?= $get_group_problems_url ?>" id="ajax_get_group_problems" name="ajax_get_group_problems">
<div class="col-lg-12 panel">
<?php echo  form_submit(array('id' => 'submit', 'name' => 'submit', 'type'=> 'submit', 'value' => 'Submit', 'class' => 'btn btn-default'));
echo form_submit(array('id' => 'reset', 'name' => 'reset', 'type'=> 'reset', 'value' => 'reset', 'class' => 'btn btn-default'));?>
</div>
<?= form_close() ?>

        <script>
            function textCounter(fieldName, cntfieldName, maxlimit)
            {
                field = document.getElementById(fieldName);
                cntfield = document.getElementById(cntfieldName);

                if (field.value.length >= maxlimit)
                {
                    field.value = field.value.substring(0, maxlimit);
                    alert('Textarea value can only be ' + maxlimit + ' characters in length.');
                    return false;
                } else
                {
                    cntfield.value = maxlimit - field.value.length;

                }

            }

        </script>