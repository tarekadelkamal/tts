<h2>My Ticket Searches</h2></br>
   <div class="container">
   <form method="post" action="ExtractLog/ticket_searches">

   <div style="clear:both; color:red; font-size:150px"><?php echo validation_errors(); ?></div>

   <div class="control-group row">
       <div class="controls col-md-4">
           <?php //echo form_fieldset(lang('reports:search_criteria'));?>
       </div>
   </div>
   <div class="control-group row">
           <div class="controls col-md-5">
               <?php echo form_label('Start Date'); ?>
               <?php echo form_input('start_date', $start_date, " class='date form-control'  required "); ?>
           </div>
           <div class="controls col-md-5">
               <?php echo form_label('End Date'); ?>
               <?php echo form_input('end_date', $end_date, " class='date form-control'  form-control  required "); ?>
           </div>
           <div class="controls col-md-5">
          <label>User</label>
              <input name="user_name" class="form-control" type="text">

           </div>



   </div>
   <div class="controls col-md-3">
   <input  class="form-control" type="submit" value="search"/>
               </div>
               </form>
               </div>
               <hr>
               <h2>Group searches</h2></br>

<div class="container">
<form method="post" action="ExtractLog/group_searches">

<div style="clear:both; color:red; font-size:150px"><?php echo validation_errors(); ?></div>

<div class="control-group row">
    <div class="controls col-md-4">
        <?php //echo form_fieldset(lang('reports:search_criteria'));?>
    </div>
</div>

<div class="control-group row">
<div class="controls col-md-5">
         <?php echo form_label('Start Date'); ?>
               <?php echo form_input('start_date', $start_date, " class='date form-control' required "); ?>
           </div>
           <div class="controls col-md-5">
           <?php echo form_label('End Date'); ?>
               <?php echo form_input('end_date', $end_date, " class='date form-control'  required "); ?>
           </div>
        <div class="controls col-md-5">
       <label>Users</label>
              <input name="user_name" class="form-control" type="text">
        </div>

</div>

<div class="controls col-md-3">
<input  class="form-control" type="submit" value="search"/>
     </div>
</form>
    </div>
            <hr>
<h2>Quick Search</h2></br>
   <div class="container">
   <form method="post" action="ExtractLog/quick_search">

   <div style="clear:both; color:red; font-size:150px"><?php echo validation_errors(); ?></div>

   <div class="control-group row">
       <div class="controls col-md-4">
           <?php //echo form_fieldset(lang('reports:search_criteria'));?>
       </div>
   </div>

   <div class="control-group row">
           <div class="controls col-md-5">
           <?php echo form_label('Start Date'); ?>

               <?php echo form_input('start_date', $start_date, " class='date form-control' id='start_date'  required "); ?>
           </div>
           <div class="controls col-md-5">
               <?php echo form_label('End Date'); ?>
               <?php echo form_input('end_date', $end_date, " class='date form-control'  required "); ?>

           </div>
           <div class="controls col-md-5">
              <label>Reports</label>
              <select name="report_url" class="form-control" required >
               <option value="">select report</option>
               <?php foreach ($reports as $report) {?>
                   <option value="<?php echo $report->url; ?>">
                   <?php echo $report->name; ?></option>
                <?php }?>
              </select>
           </div>
           <div class="controls col-md-5">
              <label>User</label>
              <input name="user_name" class="form-control" type="text">
           </div>

   </div>
   <div class="controls col-md-3">
               <input  class="form-control" type="submit" value="search"/>
               </div>
               </form>
               </div>
               <hr>









