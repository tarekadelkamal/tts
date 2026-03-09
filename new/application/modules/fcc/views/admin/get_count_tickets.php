

<div class="container" style="width:100%">
        <form action="<?php echo base_url(); ?>index.php/fcc/admin/Monitor/get_count_tickets_failure" method="post">
            <div  class="row">
                 <div class="col-lg-4 col-md-4" >
                      From Date: 
                       <input class="form-control" type="datetime-local" name="from_date" />
                 </div>
                 
                 <div class="col-lg-4 col-md-4"  >
                    To Date: 
                   <input class="form-control" type="datetime-local" name="to_date" />
                 </div>
                 
                 <div class="col-lg-4 col-md-4" >
                   function name:  
                   <select name="function_name" class="form-control">
                       <option>Please Select</option>
                        <option value="3">Create</option>
                        <option value="4">Close</option>
                        <option value="6">Reopen</option>
                        <option value="5">intterupt</option>
                    </select>
                 </div>
                <div class="col-lg-4 col-md-4" >
                   Status:  
                   <select name="status_ticket" class="form-control">
                       <option value="success">Success</option>
                        <option value="failure">Failure</option>
                        
                    </select>
                 </div>
                      
             </div>
            <input type="submit" name="submit" value="Search" />
        </form>
    
           <div class="dataTable_wrapper">
            <table class="table table-striped table-bordered table-hover" id="dataTables-example">
              <thead class="thead-inverse">
                <tr>
                    <th class="table_header">Ticket ID</th>
                    <th class="table_header">Date</th>
                    <th class="table_header">Error Code</th>
                </tr>
              </thead>
                      <tbody>
                      <?php
                     echo "Count : => ". count($tickets) . ' Tickets';
                      if(!empty($tickets)):
                         foreach($tickets as $ticket):
                         ?>
                      <tr class="odd gradeX">
                          <td><?php  echo $ticket->item_id ?></td>
                         <td><?php  echo date('Y-m-d h:i:sa',$ticket->created)  ?></td>
                         <td><?php  echo $ticket->services_status_code_id  ?></td>
                      </tr>
                   <?php
                       endforeach;
                      else:
                    ?>

                    <?php
                      endif;
                    ?>
                    </tbody>
                  </table>
            </div>
</div>