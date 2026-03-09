<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->


<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
        
    </head>
    <body>
        <?php if(isset($error) && !empty($error) ){ 
        foreach($error as $err){
        ?>
        <div class="alert alert-danger"> <?php echo  $err; ?></div>
        <?php }}?>
        <div class="row"> 
        <form method="post" action="<?php  echo base_url() .'/searches/custom' ?>">
            <div class="col-lg-3">
                <label>Date From</label>
                <?php 
                $date_from = date('Y/m/d g:i a',"");
                                        
              echo form_input("date_from", $date_from, " class='tdformIndent formField datetimepicker' id='from' ");         ?> 
                
            </div>
            
            <div class="col-lg-3">
                <label>Date To</label>
                <?php 
                    $date_to = date('Y/m/d g:i a',"");

                  
                      
              echo form_input("date_to", $date_to, " class='tdformIndent formField datetimepicker'  id='to' ");         ?> 
            </div>
            <div class="col-lg-12 panel">
                <input type="submit" class="btn btn-default" name="Search"  value="Search"/>  
            </div>
        </form>
        </div>
     
          <div class="panel-body" style="width: " >
            <h4>IU-Installation</h4>

            <div class="dataTable_wrapper">
                <table class="table table-striped table-bordered table-hover" id="datatable-report">
                    <thead>
                    <tr>
                        <th>Account Number </th>
                        <th>Ticket Manager </th>
                        <th>Ticket Title   </th>
                        <th>Area code      </th>
                        <th>Product Phone  </th>
                        <th>on Call        </th>
                        <th>Transfer Date  </th>
                        <th>Need follow up </th>
                        <th>DSL Exchange   </th>
                        <th>Status         </th>
                        <th>Platform       </th>
                        <th>Frame          </th>
                        <th>DSLAM          </th>
                        <th>Card           </th>
                        <th>Port           </th>
                        <th>Problem        </th>
                        <th>Ticket Number  </th>
                        <th>Priority       </th>
                        <th>Create Date    </th>
                        <th>Last Update    </th>
                        <th>Schedule date  </th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    if (!empty($data_report)):
                        foreach ($data_report as $key => $ticket):
                       
                            ?>
                            <tr class="odd gradeX">
                               <td><?= $ticket->custom_field_22 ; ?></td>
                                <td><?= $ticket->user_name ; ?></td>
                                <td><?= $ticket->item_title ; ?></td>
                                <td><?= $ticket->areacode ; ?></td>
                                <td><?= $ticket->custom_field_25 ; ?></td>
                                <td><?= $ticket->custom_field_10 ; ?></td>
                                <td><?= date('Y-m-d h:i A', $ticket->transfareDate)  ; ?></td>
                                <td><?= $ticket->custom_field_35 ; ?></td>
                                <td><?= $ticket->custom_field_31 ; ?></td>
                                <td><?= $ticket->custom_field_3 ; ?></td>
                                <td><?= $ticket->custom_field_19 ; ?></td>
                                <td><?= $ticket->custom_field_37 ; ?></td>
                                <td><?= $ticket->custom_field_38 ; ?></td>
                                <td><?= $ticket->custom_field_39 ; ?></td>
                                <td><?= $ticket->custom_field_40 ; ?></td>
                                <td><?= $ticket->custom_field_18 ; ?></td>
                                <td> <a href="<?= base_url('index.php/tickets/edit_ticket?ticket_id='.$ticket->item_id)?>"><?= $ticket->item_id; ?></a>  </td>
                                <td><?= $ticket->custom_field_2 ; ?></td>
                                <td><?= date('Y-m-d h:i A', $ticket->create_date)  ; ?></td>
                                <td><?= date('Y-m-d h:i A', $ticket->core_log_updated) ; ?></td>
                                <td><?= $ticket->custom_field_64 ; ?></td>
                            </tr>
                        <?php
                        endforeach;
                    endif;
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
     
    </body>
</html>

