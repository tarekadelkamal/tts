<?php echo form_open('tickets/manual_fcc_retry_report', array("id" => "tickets_fcc_retry_form")); 
if($_SESSION['no_permision']){
    echo "<div class='alert alert-danger'>". $_SESSION['no_permision']  . "</div>";
    exit();
}

?>


<div class="control-group container col-md-12">
    <div class="col-md-12">
        <p>That report show all tickets which not created on FCC:</p>
        <blockquote>
            <p>- Please mark at check button then click update.</p>
            <p>- The result will show tickets you was selected with message.</p>
            <p>- The message show success (<img src='<?= base_url() ?>assets/images/emoji/done-emoji.gif' style="width: 20px;">) or fail (<img src='<?= base_url() ?>assets/images/emoji/not-done-emoji.png' style="width: 20px;">).</p>
            <!-- <footer></footer> -->
        </blockquote>
        <div class="col-md-12">


            <?php
            echo form_open('tickets/manual_fcc_retry_report'); //return_fcc_platform
            $options = array(
                'ADSL' => 'ADSL',
                'VDSL' => 'VDSL',
                'FTTH' => 'FTTH',
            );
            echo form_label(' <span style="font-size:20px"> choose  platform </span>:  ') . '<br>';

            echo form_dropdown('status', $options, $selected_platform, 'class="col-md-2"');
            ?>
            <input type="submit" value="search" style="margin-left:10px;">
            </form>
        </div>
    </div>

    <?php if (!empty($_POST)) { ?>
        <?php // if ($view_all_last_update == 1): ?>

        <div clas="col-log-12" style="text-align: right">
            <a href="#" onclick="view_all_last_update1();
                    return false;" id="view_all_last_update">View All Last Update</a>
        </div>

        <?php //endif;  ?>
        <input type="hidden" value="<?= $get_ticket_last_log_url ?>" id="ajax_get_ticket_last_log" name="ajax_get_ticket_last_log">
        <?php echo form_open('tickets/manual_fcc_retry_report', array("id" => "tickets_fcc_retry_form")); ?>

        <table class="table table-bordered " id="tickets_fcc_retry" >

            <thead class="thead-inverse">
                <tr>
                    <th class="table_header">Account Number</th>
                    <th class="table_header">Ticket Number</th>
                    <th class="table_header">Platform</th>
                    <th class="table_header">Supporter Group</th>
                    <th class="table_header">Status</th>
                    <th class="table_header">Category</th>
                    <th class="table_header">Exchange</th>
                    <th class="table_header">DSL</th>
                    <th class="table_header">Area Code</th>
                    <th class="table_header">Last Update Logs</th>
                    <th class="table_header">Result</th>
                    <th class="table_header"> <?php echo "Check All " . form_checkbox('check_all', "", FALSE, "id='check_all'"); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($tickets)):
                    foreach ($tickets as $ticket):
                        $this->load->module('groups');
                        $group_name = $this->groups->get_group_name_by_id($ticket['group_security']);
                        //specify row color class
                        $row_color = "";
                        if (isset($ticket['success']) && $ticket['success'] == '0') {
                            $row_color = "danger";
                        }
                        elseif (isset($ticket['success']) && $ticket['success'] == '1') {
                            $row_color = "success";
                        }
                        ?>
                        <tr class="odd gradeX <?= $row_color ?>">
                            <td><?= $ticket['custom_field_22'] ?></td>
                            <td><a href='<?= base_url() . "index.php/tickets/edit_ticket?ticket_id=" . $ticket['item_id'] ?>'><?= $ticket['item_id'] ?></a></td>
                            <td><?= $ticket['custom_field_19'] ?></td>
                            <td><?= $group_name ?></td>
                            <td><?= $ticket['custom_field_3'] ?></td>
                            <td><?= $ticket['custom_field_18'] ?></td>
                            <td><?= $ticket['custom_field_31'] ?></td>
                            <td><?= $ticket['custom_field_25'] ?></td>
                            <td><?= $ticket['areacode'] ?></td>
                            <td>
            <?php
            if (!empty($ticket['msg'])) {
                echo $ticket['msg'];
            }
            ?>
                            </td>
                            <td>
                                <?php
                                if (isset($ticket['success']) && $ticket['success'] == '1'):
                                    ?>
                                    <img src='<?= base_url() ?>assets/images/emoji/done-emoji.gif' style="width: 30px;">
                                    <?php
                                elseif (isset($ticket['success']) && $ticket['success'] == '0'):
                                    ?>
                                    <img src='<?= base_url() ?>assets/images/emoji/not-done-emoji.png' style="width: 30px;">
                                    <?php
                                endif;
                                ?>
                            </td>
                            <td>
                                <?php
                                if ((isset($ticket['success']) && $ticket['success'] == '0') || !isset($ticket['success'])) {
                                    echo form_checkbox('action[]', $ticket['item_id'], FALSE, " id='action[]'");
                                }
                                ?>
                            </td>
                        </tr>
                                <?php
                            endforeach;
                        else:
                            ?>
                    <tr class="odd gradeX">
                        <td style="text-align: center" colspan="12">
                            Sorry, no tickets found !!!
                            <img src='<?= base_url() ?>assets/images/emoji/donot-know-emoji.gif' style="width: 70px;">
                        </td>
                    <tr/>
    <?php
    endif;
    ?>

            </tbody>

        </table>
        <div class="col-lg-8">
            <div class="control-group">
                <div class="controls">
    <?= form_submit(array('id' => 'fcc_retry', 'name' => 'fcc_retry', 'value' => 'FCC Retry', 'class' => 'btn-primary btn-lg')) ?>
                </div>
            </div>
        </div>

<?php } ?>

<?php echo form_close(); ?>
</div>
