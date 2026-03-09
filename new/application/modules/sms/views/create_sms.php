<!DOCTYPE html>
<html lang="en">  
    <head>
        
        <?php $this->load->view('partials/metadata'); ?>
    </head>
    <body class="internal">
        <div id="wrapper">
            
            <!-- Page Content -->
            <div id="page-wrapper" style="margin: 0 0 0 0px;">
                <div class="container-fluid">
                    <div class="row">
                        <br/>
                        <div class="col-lg-12">
                            <div class="panel panel-info">
                                <div class="panel-heading">
                                    <?php echo $title; ?>
                                </div>
                                <?php if ($this->session->flashdata('message')): ?>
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
                                <?php endif; ?>
                                <div class="panel-body">
                                    <?php
                                    if (!empty($item_id)) {
                                        echo form_open('sms/send_sms/');
                                        ?>

                                        <div class="form-group">
                                            <label for="mobileNumber">Mobile Number</label>
                                            <!--<input type="text" class="form-control" vaue="<?= set_value('mobileNumber', $mobile_num); ?>" name="mobileNumber" id="mobileNumber" onkeypress="return numbersonly(event)" onkeyup="return limitlength(this, 11)" placeholder="Mobile Number" required="">-->
                                            <?php
                                            $input_data = array(
                                                'name' => 'mobileNumber',
                                                'id' => 'mobileNumber',
                                                'value' => set_value('mobileNumber', $mobile_num),
                                                'class' => 'form-control',
                                                'onkeypress' => 'return numbersonly(event)',
                                                'placeholder' => 'Mobile Number',
                                                'required' => 'required'
                                            );

                                            echo form_input($input_data);
                                            ?>
                                            <span style="color:red">
                                                <?= form_error('mobileNumber') ?>
                                            </span>
                                        </div>
                                        <div class="form-group">
                                            <label for="sms_templet">SMS Template</label>
                                            <?php
                                            $templet_options = array(' ' => 'Select SMS Template');
                                            foreach ($all_sms_template as $template) {
                                                $templet_options[$template->templet] = $template->title;
                                            }
                                            $js = 'class="form-control" id="sms_templet" onchange="javascript:return handleOnCh(\'sms_templet\', this.value)"';
                                            echo form_dropdown("sms_templet", $templet_options, set_value('sms_templet', '0'), $js);
                                            ?>

                                        </div>
                                        <div class="form-group">
                                            <label for="message">Message Body (160 Chars)</label>
                                            <!--<textarea id="message" name="message" vaue="<?= set_value('message'); ?>" class="form-control" placeholder="Message Text" rows="5" required="" onkeyup="javascript: textCounter('message', 'counter', 160);"></textarea>-->
                                            <?php
                                            $input_data = array(
                                                'name' => 'message',
                                                'id' => 'message',
                                                'value' => set_value('message'),
                                                'class' => 'form-control',
                                                'placeholder' => 'Message Text',
                                                'rows' => '5',
                                                'onkeyup' => "javascript: textCounter('message', 'counter', 160);",
                                                'required' => 'required',
                                                'readonly' => ''
                                            );

                                            echo form_textarea($input_data);
                                            ?>
                                            <span style="color:red">
                                                <?= form_error('message') ?>
                                            </span>
                                        </div>
                                        <div class="form-group">
                                            <label for="counter">Number of characters left...</label>
                                            <?php
                                            $input_data = array(
                                                'name' => 'counter',
                                                'id' => 'counter',
                                                'value' => set_value('counter',$counter),
                                                'class' => 'form-control',
                                                'readonly' => ''
                                            );

                                            echo form_input($input_data);

                                            echo form_hidden('item_id', set_value('item_id',$item_id), 'id="'.$item_id.'"');
                                            ?>
                                            
                                        </div>
                                        <button type="submit" class="btn btn-default">Send SMS</button>
                                        <button type="reset" class="btn btn-default">Reset</button>

                                        <?php
                                        echo form_close();
                                    } else {
                                        ?>
                                        <h2>Ticket number not found !!!</h2>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->
            </div>
            <!-- /.container-fluid -->
        </div>
        <!-- /#page-wrapper -->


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
    </body>
</html>