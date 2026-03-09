Permissions : <br />
<?php foreach ($data as $row):?>
 <input type="checkbox" name="permissions[]" value="<?php echo $row['id']?>" 
	<?php if($row['per_id']) {
			echo "checked";
		} 
	?>  
 > <?php echo $row['rule_name']?> &nbsp;
<?php endforeach;?>