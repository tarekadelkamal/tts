<h2>Mobile report</h2></br>
<div class="container">
    <form method="post" action="log_mobile_result">

        <div style="clear:both; color:red; font-size:150px"><?php echo validation_errors(); ?></div>

        <div class="control-group row">
            <div class="controls col-md-4">
                <?php //echo form_fieldset(lang('reports:search_criteria'));
                ?>
            </div>
        </div>

        <div class="control-group row">
            <div class="controls col-md-5">
                <?php echo form_label('Start Date'); ?>
                <input type="datetime-local" name="start_date" value="" class="date form-control" required="">
            </div>
            <div class="controls col-md-5">
                <?php echo form_label('End Date'); ?>
               <input type="datetime-local" name="end_date" value="" class="date form-control" form-control="" required="">
            </div>
            <div class="controls col-md-5">
          <label>User</label>
              <input name="user_name" class="form-control" type="text">

           </div>

        </div>
        <div class="controls col-md-3">
            <input class="form-control" type="submit" value="search" />
        </div>
    </form>
</div>