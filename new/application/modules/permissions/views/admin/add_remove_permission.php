<style>
.table_header{
    font-size: 13px;
    font-weight: bold;
    text-align: center;
}
</style>
<?php echo form_open_multipart('permissions/admin/add/add_remove_permission_post',array('id'=>'add_remove_permission'));?>



<div class="col-md-8">
		<span style="color:red">
		<?php
		if($this->session->flashdata('error'))
		{
				echo "you should select group or enter username";
		}
		if($this->session->flashdata('user_name_error'))
		{
				echo "UserName is not exists";
		}
		
		?>
		</span>
		<span style="color:green;font-size:16px">
		<?php
		if($this->session->flashdata('success'))
		{
				echo "Permissions Updated Successfully";
		}
		?>
		</span>
        <div class="row">
		<div><?php echo lang('permissions:add_remove_permissions')?></div>
        <br/>
        <div>
		Group  : &nbsp;<select name="group_id" id="group_id" class="formField">
			<option value=""> Select Group </option>
			<?php foreach ($groups as $group):?>
			<option value="<?php echo $group->group_id ?>"><?php echo $group->group_name ?></option>
			<?php endforeach;?>
		</select>
		&nbsp;&nbsp;
		
		<span style="font-size:20px;color:blue"> OR </span>
		
		&nbsp;&nbsp;
		User Name : &nbsp; <input  class="formField" id="user_name" type="text" name="user_name" value="" placeholder="user name search" />
		&nbsp;&nbsp;
		<input type="button" class="btn-md btn-primary" name="search_btn" id="search_btn" value="Search" />
		<input type="hidden" name="get_group_users_permissions" id="get_group_users_permissions" value="<?php echo $get_group_users_permissions ?>"/>
		</div>
		
		<div id="load_permissions">
		
		</div>
		
        <br/>
       
        </div>
        <br/><br/>
        <div class="row" >
        <input type="submit" class="btn-md btn-primary" name="submit_button" value="Submit" id="submit_button" disabled="disabled" />
        </div>
    </div>
	
<?php echo form_close();?>
	
	