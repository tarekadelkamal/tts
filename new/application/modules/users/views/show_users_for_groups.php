 <div class="row center-block">
            <?php
             echo form_open('users/show_users_for_groups');
                ?>
     <label>select Groups</label><br><br>
     <select name="group[]" id="from_group" size="10" multiple="yes">
         <?php foreach ($groups as $group) {?>
  <option value="<?=$group->group_id?>" <?php
  
  if(in_array($group->group_id, $grouped_selected))
  {
      echo 'selected';
  }
  
  ?>><?=$group->group_name?></option>
         <?php } ?>
</select>
     <input name="submit_button" type="submit" value="search">
     </form>
    
   

  <table class="table table-bordered" id="dataTables-example">
        <thead class="thead-inverse">
           
            <tr>
                <th class="table_header">User Name</th>
                <th class="table_header">Email</th>
                
	         <th class="table_header">Group</th>

            </tr>
        </thead>
       <tbody>
                         <?php 
      $this->load->model('groups/groups_model');
     if(isset($data)){
         
         foreach ($data as $value) {
            // print_r($value); die;
            echo '<tr class="odd gradeX">';
           // echo $value['user_id'];die;
             echo "<td><a href='edit_user/".$value['user_id']."'>". $value['user_name']."</a></td>" ;
               echo "<td>". $value['email']."</td>" ;
             $rrr=explode('}-{', $value['groups']);
               $tt="";
             for($i=0;$i<count($rrr);$i++){
              
               if($i!=0){
                   $tt.="---";
               }
                    if(!in_array($rrr[$i], $grouped_selected)){
                         continue;
                     }
               $tt.=$this->groups_model->get_group_name_by_id($rrr[$i]);
                
                 
             }
           $tt=  trim($tt,'---');
             echo "<td>".$tt."</td>" ;
              echo '</tr>';
            
            
         }
        
     }
     
     ?>
	            	
							    
	                            
								
					
	                </tbody>
    </table>
</div>
<!-- /.panel-body -->

     
        </div>
        <script>
        $(document).ready(function() {
    $('#datatable-report').DataTable();
} );
        </script>