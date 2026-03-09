<div class="dataTable_wrapper">
      <table class="table table-striped table-bordered table-hover" id="dataTables-example">
  <thead class="thead-inverse">
          <tr>  
              <th class="table_header">User Name</th>
        <th class="table_header">Date</th>
        <th class="table_header">Time</th>
              <th class="table_header">Search Type</th>
              <th class="table_header">Ticket Number</th>
              <th class="table_header">Dsl Phone</th>
              <th class="table_header">Account Number</th>
              <th class="table_header">FCC ID</th>
              
          </tr>
        </thead>
              <tbody>
                <?php
                if(!empty($logs_results)):
                 foreach($logs_results->result_object as $log):
                 $date_time = explode(" ", $log->created_at);
                 $date = $date_time[0];
                 $time = $date_time[1];
                   ?>
           <tr class="odd gradeX">
                    <td><?= $log->username ?></td>
                    <td><?= $date ?></td>
                     <td><?= $time ?></td>
                    <td><?= $log->search_type ?></td>
                    <td><?= $log->ticket_number ?></td>
                    <td><?= $log->dsl_phone ?></td>
                    <td><?= $log->account_number ?></td>
                    <td><?= $log->fcc_id ?></td>
                    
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