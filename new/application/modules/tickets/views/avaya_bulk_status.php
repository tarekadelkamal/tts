<div class="controller">
<!--    <h2 style="color:red;margin-bottom: 20px;">Quick Search</h2>-->

    <?php 
         echo form_open('tickets/get_avaya_bulk_status',array('method'=>'Post'));
             ?>
             <select name="group_id" required>
              <option value="">Select Group</option>
            <?php  foreach($avaya_data as $group){
              if(!empty($group['group_id'])){
                            
              
             ?>

              <option value="<?php  echo $group['group_id'] ;?>"><?php echo $group['group_name']; ?></option>
            
            
            
            <?php 

              }
              else{
                break;
              }     

            } ?>
           </select>

    <select name="status" required>
    <option value="">Select Status</option>

   <?php  foreach($avaya_data as $status){ ?>

    <option value="<?php  echo $status['status']?>"><?php echo $status['status'];?></option>
 <?php } ?>

  </select>
  <select name="problem" required>
  <option value="">Select Problem</option>

   <?php  foreach($problems as $problem){ ?>

    <option value="<?php  echo $problem?>"><?php echo $problem;?></option>
 <?php }?>
 
 
  </select>
  <input type="submit"/>

<?php






         echo form_close();
     ?>
   
</div>




