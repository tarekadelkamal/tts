<div class="control-group container col-md-12">
      <div class="col-md-12">
        <p>That report show all tickets which not Archived on FCC:</p>
        <blockquote>
          <p>- Please mark at check button then click update.</p>
          <!-- <footer></footer> -->
        </blockquote>
        <div class="col-md-12">

            <?php
            echo form_open('tickets/manual_fcc_retry_archive'); //return_fcc_platform
            $options = array(
                'ADSL' => 'ADSL',
                'VDSL' => 'VDSL',
                'FTTH' => 'FTTH',
            );
            echo form_label(' <span style="font-size:20px"> choose  platform </span>:  ') . '<br>';

            echo form_dropdown('platform', $options, $selected_platform, 'class="col-md-2"');
            ?>
            <input type="submit" value="search" style="margin-left:10px;">
            </form>
        </div>
      </div>
      <?php if (!empty($_POST)) { ?>
	 <?php // if ($view_all_last_update == 1): ?>
<?php 

echo form_open('tickets/manual_fcc_retry_archive', array("id" => "tickets_fcc_retry_archive_form"));?>

        <div clas="col-log-12" style="text-align: right">
            <a href="#" onclick="view_all_last_update1();
                    return false;" id="view_all_last_update">View All Last Update</a>
        </div>

        <?php //endif;  ?>
        <input type="hidden" value="<?= $selected_platform ?>" id="platform" name="platform">
        <input type="hidden" value="<?= $get_ticket_last_log_url ?>" id="ajax_get_ticket_last_log" name="ajax_get_ticket_last_log">
      <table class="table table-bordered " id="tickets_fcc_retry_archive">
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
              <th class="table_header"> <?php echo "Check All ".form_checkbox('check_all',"", FALSE, "id='check_all'"); ?></th>
          </tr>
        </thead>
              <tbody>  
                <?php
                
                if(!empty($tickets)):
                 foreach($tickets as  $ticket):
                        
                    $this->load->module('groups');
                    $group_name = $this->groups->get_group_name_by_id($ticket['group_security']);
                   ?>
              <tr class="odd gradeX <?=$row_color?>">
                    <td><?= $ticket['custom_field_22'] ?></td>
                    <td><a href='<?= base_url()."index.php/tickets/edit_ticket?ticket_id=".$ticket['item_id'] ?>'><?=$ticket['item_id']?></a></td>
                    <td><?= $ticket['custom_field_19'] ?></td>
                    <td><?= $group_name ?></td>
                    <td><?= $ticket['custom_field_3'] ?></td>
                    <td><?= $ticket['custom_field_18'] ?></td>
                    <td><?= $ticket['custom_field_31'] ?></td>
                    <td><?= $ticket['custom_field_25'] ?></td>
                    <td><?= $ticket['areacode'] ?></td>
                    <td></td>
                    <td>
                      <?php
                          echo form_checkbox('action[]', $ticket['item_id'], FALSE, " id='action[]'");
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
                    <img src='<?= base_url()?>assets/images/emoji/donot-know-emoji.gif' style="width: 70px;">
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
                        <?= form_submit(array('id' => 'fcc_retry_archive', 'name' => 'fcc_retry_archive', 'value' => 'FCC Retry Archive', 'class' => 'btn-primary btn-lg')) ?>
                    </div>
                </div>
            </div>
            <?php } ?>
<?php echo form_close();?>
</div>
