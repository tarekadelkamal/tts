

<div class="col-lg-12">
    <div class="panel-body">
        <h1 class="page-header" style="margin:0" >My Tickets</h1>
        <div class="dataTable_wrapper">
            <table class="table table-striped table-bordered table-hover" id="datatable-report">
               <thead>
                   <tr class="tdcHeading">
                        
                            <th>ID</th>
                            <th>Ticket Title</th>
                            <th>Platform</th>
                            <th>Problem</th>
                            <th>Date Created</th>
                            <th>Status</th>
                            <th>DSL Exchange</th>
                            <th>Product Phone</th>
                            <th>Area Code</td>
                            <th>Is Platinum?</th>
                            <th>User Name</th>
                            <th>Mobile</th>
                            <th>Account Number</th>
                            <th>Manage</th>
                        
                    </tr>
                 </thead>
                <tbody>
                     <?php foreach($tickets_not_closed as $ticket){  ?>
                    <tr class="block" >
                        
                            <td><?php echo $ticket->item_id;  ?></td>
                            <td><a href="<?php  echo  $this->config->item('base_url')  ?>tickets/edit_ticket?ticket_id=<?php echo $ticket->item_id;  ?>" class="URL" dir="auto">DATA   D0WN  B.S</a></td>
                            <td><?php echo $ticket->custom_field_19;  ?></td>
                            <td><?php echo $ticket->custom_field_18;  ?></td>
                            <td><?php echo date("Y-m-d H:i:s", $ticket->create_date) ;  ?></td>
                            <td><?php echo $ticket->custom_field_3;  ?></td>
                            <td><?php echo $ticket->custom_field_31;  ?></td>
                            <td><?php echo $ticket->custom_field_25;  ?></td>
                            <td><?php echo $ticket->areacode;  ?></td>
                            <td><?php echo $ticket->custom_field_23;  ?></td>
                            <td><?php echo $ticket->custom_field_45;  ?></td>
                            <td><?php echo $ticket->custom_field_28;  ?></td>
                            <td><?php echo $ticket->custom_field_22;  ?></td>
                            <td>
                                <a href="<?php  echo  $this->config->item('tts_url')  ?>index.php?controller=search_management_main&amp;subcontroller=item_management_manage&amp;option=get_Logs&amp;id=<?php echo $ticket->item_id;  ?>" class="URL">Logs</a> -
                                <a href="<?php  echo  $this->config->item('tts_url')  ?>new/index.php/tickets/attach_file/attach?ticket_id=<?php echo $ticket->item_id;  ?>" class="URL">Attachments</a> -
<a href="<?php  echo  $this->config->item('tts_url');?>index.php?controller=search_management_main&amp;subcontroller=item_management_manage&amp;option=delete_item&amp;item_id=<?php echo $ticket->item_id;  ?>"  class="URL" onclick="javascript:return confirm('Warning: This action cannot be reversed!\nDo you wish to continue?')">Delete</a>-
<a href="<?php  echo  $this->config->item('tts_url') ; ?>index.php?controller=search_management_main&subcontroller=app_oneorzeroreportmanager_manage&option=log_Speed&type_id=&id=<?php  echo $ticket->item_id; ?>&account=<?php  echo $ticket->custom_field_22; ?>" target="myWindow" onclick="OpenPopUpWindow(<?php  echo  $this->config->item('tts_url');?>index.php?controller=search_management_main&amp;subcontroller=app_oneorzeroreportmanager_manage&amp;option=log_Speed&amp;type_id=&amp;id=58407396&amp;account=5213731&quot;);return false;">Log At. Speed</a>
                            </td>
                        
                    </tr>
                    <?php  } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>