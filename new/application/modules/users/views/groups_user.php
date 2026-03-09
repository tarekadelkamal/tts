<div class="row">
    
    
<div class="row-12" id="" style="color:white;">
    <div class="col-md-5"  style="background:red;">Group Name</div>
     <div class="col-md-5" style="background:red;">Description</div>
     <div class="col-md-2" style="background:red;">Member</div>
 </div>
   
     <?=form_open('users/updateGroupMembership/'.$user_id)?>
    <?php foreach ($all_groups as $key=>$group): ?>
    <?php if($key%2==0): ?>
    <div class="trc1" id=""  style="padding:30px 0px">
        <?php else:?>
        <div  style="padding:30px 0px; background:#cccccc" >
            <?php endif?> 
            <div class="col-md-5"><?=$group->group_name  ?></div>
     <div class="col-md-5" ><?=$group->description?></div>
     <div class="col-md-2">
         
          <input name="groups[]" type="checkbox" value="<?=$group->group_id?>" class="formField">
     </div>
 </div>
    <?php endforeach; ?>
<!--    <div  style="padding:30px 0px; background:#cccccc" >
    <div class="col-md-5">MCU Call Center</div>
     <div class="col-md-5" >Standard user privilages</div>
     <div class="col-md-2">
         
          <input name="2" type="checkbox" value="2" class="formField">
     </div>
 </div>-->
 <input name="submit_button" type="submit"
                                                       class="formButton" 
        >&nbsp;<input name="reset" type="reset" value="Reset" class="formButton" ></form>
</div>
<?php 
//print_r($all_groups);

?>
    

