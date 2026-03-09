<?php
echo form_open('sms/send_bulk_sms_form/');
?>
<div class="control-group row">
	<div class="ccontrols col-md-3">
	<?php 
		echo form_label('Mobile Number');
		$mobileNumber['primary_mobile']= 'Mobile';
		$mobileNumber['secandary_mobile']= 'Secandary Mobile';
        echo form_dropdown('mobileNumber', $mobileNumber);
	?>
	</div>
	<div class="col-lg-4">
	<?php 
		$templet_options = array('0' => 'Select SMS Template');
        foreach ($sms_templet as $template) {
            $templet_options[$template->templet] = $template->title;
        }
        $js = ' id="sms_templet" onchange="javascript:return handleOnCh(\'sms_templet\', this.value)"';
        echo form_dropdown("sms_templet", $templet_options, set_value('sms_templet', '0'), $js);
	?>
	</div>
</div>
<div class="control-group row">
		
	<div class="controls col-md-3">
        <label for="message">Message Body (160 Chars)</label>
        <?php
        $input_data = array(
            'name' => 'message',
            'id' => 'message',
            'value' => set_value('message'),
            'placeholder' => 'Message Text',
            'rows' => '5',
            'onkeyup' => "javascript: textCounter('message', 'counter', 160);",
            'required' => 'required',
            'readonly' => ''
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
        echo form_input($input_data);

		foreach ($primary_mobile as $item_id => $primary_mo) {
			echo form_hidden('primary_mobile['.$item_id.']', $primary_mo);
		}
		
		foreach ($secandary_mobile as $item_id => $secandary_mo) {
			echo form_hidden('secandary_mobile['.$item_id.']', $secandary_mo);
		}		
        ?>
        
   
    </div>

</div>
    <button type="submit" class="btn btn-default">Send SMS</button>
    <button type="reset" class="btn btn-default">Reset</button>
    <?php
    echo form_close();?>
</div>


 <?php $this->load->view('partials/footer'); ?>
        <script>

            function numbersonly(e) {
                var unicode = e.charCode ? e.charCode : e.keyCode;
                if (unicode != 8) { //if the key isn't the backspace key (which we should allow)
                    if (unicode < 48 || unicode > 57) //if not a number
                        return false; //disable key press
                }
            }
            function limitlength(obj, length) {
                var maxlength = length;
                if (obj.value.length > maxlength)
                    alert("Not Valid Phone Number");
                obj.value = obj.value.substring(0, maxlength)
            }
            function handleOnCh(name, val) {

                var el = document.getElementById("sms_templet");
                var displayedVal = el[el.selectedIndex].text;
                if (document.getElementById("title") != null) {
                    document.getElementById("title").value = displayedVal;
                }
                var fieldcounter = document.getElementById('counter');
                fieldcounter.value = 160;
                document.getElementById('message').value = val;
                var templet = document.getElementById(name);
                var lenghttemplet = templet.value.length;
                var fieldcounter = document.getElementById('counter');
                fieldcounter.value = fieldcounter.value - lenghttemplet;
            }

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