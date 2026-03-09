<?PHP

// Script Migration all data error when migrate it, From MYSQL to SQL Server 
// Tables Migrated (All Tables)

 //http://stackoverflow.com/questions/3841623/script-to-add-and-remove-auto-increment-property-from-a-column
 
 // mark the start time
 $start_time = MICROTIME(TRUE);
 
 header("Cache-Control: no-cache, must-revalidate"); 
 header("Expires: Sat, 26 Jul 1997 05:00:00 GMT"); 
 $settings = parse_ini_file('configuration/Migration_Settings.php');
 foreach($settings as $key => $value)
 {
 	define($key, $value);
 }

$advancedSettings = parse_ini_file('writeable/configuration/advanced_settings.php');
 foreach($advancedSettings as $key => $value)
 {
 	define($key, $value);
 }

 $link1 = mysql_connect(OOZ_SET_DATABASE_HOST1.':'.OOZ_SET_DATABASE_PORT1,OOZ_SET_DATABASE_USER1,OOZ_SET_DATABASE_PWD1)
        or print("Could not connect to MYSQL server: " . mysql_error()."<br>");
        // connect to the database
        mysql_select_db(OOZ_SET_DATABASE_NAME1, $link1)
        or print("Database: database not found<br>");
		
 $link2 = mssql_connect(OOZ_SET_DATABASE_HOST2.':'.OOZ_SET_DATABASE_PORT2,OOZ_SET_DATABASE_USER2,OOZ_SET_DATABASE_PWD2)
        or print("Could not connect to MSSQL server: " . mssql_get_last_message()."<br>");
        // connect to the database
        mssql_select_db(OOZ_SET_DATABASE_NAME2, $link2)
        or print("Database: database not found<br>");


		// Select all data from migrate_log_error
		$get_all_mssql_data = mssql_query("SELECT * FROM migrate_log_error WHERE flag_run = '0'");
		while ($row_all_mssql_data = mssql_fetch_array($get_all_mssql_data)) {
			switch ($row_all_mssql_data['table_name']) {
				case 'aims_core_log':
					$get_all_mysql_data = mysql_query("SELECT * FROM aims_core_log WHERE id = $row_all_mssql_data[id_error]");
					// SET IDENTITY_INSERT [Table] ON for insert values into identity column in SQL Server.
					mssql_query("SET IDENTITY_INSERT [aims_core_log] ON");
					while ($row_all_mysql_data = mysql_fetch_array($get_all_mysql_data)) {
						// Insert all data into SQL Server table
						$insert_mssql = " INSERT INTO aims_core_log (id,item_id,create_date,item_identifier,log_item_sequence,log_text,security_id,role_id,log_status_sequence,status_text,
						log_supportgroup_sequence, support_group, log_priority_sequence, priority_text, log_supporter_sequence, supporter_text, sla_sequence, sla_text
						) VALUES (
						$row_all_mysql_data[id], '$row_all_mysql_data[item_id]', '$row_all_mysql_data[create_date]', '$row_all_mysql_data[item_identifier]', '$row_all_mysql_data[log_item_sequence]'
						, '$row_all_mysql_data[log_text]', 
						'$row_all_mysql_data[security_id]', '$row_all_mysql_data[role_id]', '$row_all_mysql_data[log_status_sequence]', '$row_all_mysql_data[status_text]', 
						, '$row_all_mysql_data[log_supportgroup_sequence]',  '$row_all_mysql_data[support_group]', '$row_all_mysql_data[log_priority_sequence]', '$row_all_mysql_data[priority_text]', 
						'$row_all_mysql_data[log_supporter_sequence]', '$row_all_mysql_data[supporter_text]', 
						'$row_all_mysql_data[sla_sequence]', '$row_all_mysql_data[sla_text]'
						) ";
					    $result = mssql_query($insert_mssql);
					    if(!$result) {
					    	echo $insert_mssql;
							echo "</br>aims_core_log #$row_all_mysql_data[id] has not been successfully Migrated  XXX ";
					    } else {
					    	mssql_query("UPDATE migrate_log_error SET flag_run = '1' WHERE id= $row_all_mssql_data[id]");
					    	echo "</br>aims_core_log #$row_all_mssql_data[id_error] Migrated successfully ";
					    }
					}
					mssql_query("SET IDENTITY_INSERT [aims_core_log] OFF");
					break;

				case 'aims_items':
					// Select all data from MYSQL
					$get_all_mysql_data = mysql_query("SELECT * FROM aims_items WHERE item_id = $row_all_mssql_data[id_error]");
					// SET IDENTITY_INSERT [Table] ON for insert values into identity column in SQL Server.
					mssql_query("SET IDENTITY_INSERT [aims_items] ON");
					// You can execute that sql server query to disable CHECK CONSTRAINT to avoid any errors
					mssql_query('ALTER TABLE aims_items NOCHECK CONSTRAINT ALL');
					while ($row_all_mysql_data = mysql_fetch_array($get_all_mysql_data)) {
						$row_all_mysql_data[create_date] = date("Y-m-d H:i:s", $row_all_mysql_data[create_date]);
						$row_all_mysql_data[sla_date] = date("Y-m-d H:i:s", $row_all_mysql_data[sla_date]);
						// replace one single quote with two single quotes
						$row_all_mysql_data['custom_field_42'] = str_replace("'", "''", $row_all_mysql_data['custom_field_42']);
						// Insert all data into SQL Server table
						$insert_mssql = " INSERT INTO aims_items (item_id,create_date,core_log_updated,item_type_id,creator_security,user_security,group_security,item_title,custom_field_1,custom_field_2,custom_field_3,
						custom_field_4, custom_field_5, custom_field_6, custom_field_7, custom_field_8, custom_field_9, custom_field_10, custom_field_11, custom_field_12, custom_field_13, 
						custom_field_14, custom_field_15, custom_field_16, custom_field_17, custom_field_18, custom_field_19, custom_field_20, custom_field_21, custom_field_22, custom_field_23, 
						custom_field_24, custom_field_25, custom_field_26, custom_field_27, custom_field_28, custom_field_29, custom_field_30, custom_field_31, custom_field_32, custom_field_33, 
						custom_field_34, custom_field_35, custom_field_36, custom_field_37, custom_field_38, custom_field_39, custom_field_40, custom_field_41, custom_field_42, custom_field_43, 
						custom_field_44, custom_field_45, custom_field_46, aims_IUgroup_update_time, aims_IUgroup_update_count, custom_field_47, sla_date, custom_field_48, custom_field_49, 
						areacode, custom_field_50, aims_MVgroup_update_count, custom_field_51, lastLogId) 
						VALUES (
						'$row_all_mysql_data[item_id]', '$row_all_mysql_data[create_date]', '$row_all_mysql_data[core_log_updated]', '$row_all_mysql_data[item_type_id]', 
						'$row_all_mysql_data[creator_security]', '$row_all_mysql_data[user_security]', '$row_all_mysql_data[group_security]', '$row_all_mysql_data[item_title]', 
						'$row_all_mysql_data[custom_field_1]', '$row_all_mysql_data[custom_field_2]', '$row_all_mysql_data[custom_field_3]',
						'$row_all_mysql_data[custom_field_4]', '$row_all_mysql_data[custom_field_5]', '$row_all_mysql_data[custom_field_6]', '$row_all_mysql_data[custom_field_7]', 
						'$row_all_mysql_data[custom_field_8]', '$row_all_mysql_data[custom_field_9]', '$row_all_mysql_data[custom_field_10]', '$row_all_mysql_data[custom_field_11]', 
						'$row_all_mysql_data[custom_field_12]', '$row_all_mysql_data[custom_field_13]', '$row_all_mysql_data[custom_field_14]', '$row_all_mysql_data[custom_field_15]', 
						'$row_all_mysql_data[custom_field_16]', '$row_all_mysql_data[custom_field_17]', '$row_all_mysql_data[custom_field_18]', '$row_all_mysql_data[custom_field_19]', 
						'$row_all_mysql_data[custom_field_20]', '$row_all_mysql_data[custom_field_21]', '$row_all_mysql_data[custom_field_22]', '$row_all_mysql_data[custom_field_23]', 
						'$row_all_mysql_data[custom_field_24]', '$row_all_mysql_data[custom_field_25]', '$row_all_mysql_data[custom_field_26]', '$row_all_mysql_data[custom_field_27]', 
						'$row_all_mysql_data[custom_field_28]', '$row_all_mysql_data[custom_field_29]', '$row_all_mysql_data[custom_field_30]', '$row_all_mysql_data[custom_field_31]', 
						'$row_all_mysql_data[custom_field_32]', '$row_all_mysql_data[custom_field_33]', '$row_all_mysql_data[custom_field_34]', '$row_all_mysql_data[custom_field_35]', 
						'$row_all_mysql_data[custom_field_36]', '$row_all_mysql_data[custom_field_37]', '$row_all_mysql_data[custom_field_38]', '$row_all_mysql_data[custom_field_39]', 
						'$row_all_mysql_data[custom_field_40]', '$row_all_mysql_data[custom_field_41]', '$row_all_mysql_data[custom_field_42]', '$row_all_mysql_data[custom_field_43]', 
						'$row_all_mysql_data[custom_field_44]', '$row_all_mysql_data[custom_field_45]', '$row_all_mysql_data[custom_field_46]', 
						'$row_all_mysql_data[aims_IUgroup_update_time]', '$row_all_mysql_data[aims_IUgroup_update_count]', '$row_all_mysql_data[custom_field_47]', 
						'$row_all_mysql_data[sla_date]', '$row_all_mysql_data[custom_field_48]', '$row_all_mysql_data[custom_field_49]', '$row_all_mysql_data[areacode]', 
						'$row_all_mysql_data[custom_field_50]', '$row_all_mysql_data[aims_MVgroup_update_count]', '$row_all_mysql_data[custom_field_51]', '$row_all_mysql_data[lastLogId]'
						) ";
					    $result = mssql_query($insert_mssql);
					    if(!$result) {
					    	echo $insert_mssql;
							echo "</br>aims_items #$row_all_mysql_data[item_id] has not been successfully Migrated  XXX ";
					    } else {
					    	mssql_query("UPDATE migrate_log_error SET flag_run = '1' WHERE id= $row_all_mssql_data[id]");
					    	echo "</br>aims_items #$row_all_mssql_data[id_error] Migrated successfully ";
					    }
					}
					//Enable CHECK CONSTRAINT when you're done:
					mssql_query('ALTER TABLE aims_items CHECK CONSTRAINT ALL');
					mssql_query("SET IDENTITY_INSERT [aims_items] OFF");
					break;

				case 'aims_item_group_transfare':
					// Select all data from MYSQL
					$get_all_mysql_data = mysql_query("SELECT * FROM aims_item_group_transfare WHERE id = $row_all_mssql_data[id_error]");
					// SET IDENTITY_INSERT [Table] ON for insert values into identity column in SQL Server.
					mssql_query("SET IDENTITY_INSERT [aims_item_group_transfare] ON");
					// You can execute that sql server query to disable CHECK CONSTRAINT to avoid any errors
					mssql_query('ALTER TABLE aims_item_group_transfare NOCHECK CONSTRAINT ALL');
					while ($row_all_mysql_data = mysql_fetch_array($get_all_mysql_data)) {
						
						$row_all_mysql_data[transfareDate] = date("Y-m-d H:i:s", $row_all_mysql_data[transfareDate]);
						// Insert all data into SQL Server table
						$insert_mssql = " INSERT INTO aims_item_group_transfare (id, item_id, user_id, fromGroupId, toGroupId, transfareDate, status) VALUES (
						$row_all_mysql_data[id], '$row_all_mysql_data[item_id]', '$row_all_mysql_data[user_id]', '$row_all_mysql_data[fromGroupId]', '$row_all_mysql_data[toGroupId]'
						, '$row_all_mysql_data[transfareDate]', '$row_all_mysql_data[status]'
						) ";
					    $result = mssql_query($insert_mssql);
					    if(!$result) {
					    	echo $insert_mssql;
					    	echo "</br>aims_item_group_transfare #$row_all_mysql_data[id] has not been successfully Migrated  XXX ";
					    } else {
					    	mssql_query("UPDATE migrate_log_error SET flag_run = '1' WHERE id= $row_all_mssql_data[id]");
					    	echo "</br>aims_item_group_transfare #$row_all_mssql_data[id_error] Migrated successfully ";
					    }
					}
					//Enable CHECK CONSTRAINT when you're done:
					mssql_query('ALTER TABLE aims_item_group_transfare CHECK CONSTRAINT ALL');
					mssql_query("SET IDENTITY_INSERT [aims_item_group_transfare] OFF");
					break;

				case 'itemSLA':
					// Select all data from MYSQL
					$get_all_mysql_data = mysql_query("SELECT * FROM itemSLA WHERE id = $row_all_mssql_data[id_error]");
					// SET IDENTITY_INSERT [Table] ON for insert values into identity column in SQL Server.
					mssql_query("SET IDENTITY_INSERT [itemSLA] ON");
					// You can execute that sql server query to disable CHECK CONSTRAINT to avoid any errors
					mssql_query('ALTER TABLE itemSLA NOCHECK CONSTRAINT ALL');
					while ($row_all_mysql_data = mysql_fetch_array($get_all_mysql_data)) {
						
						$row_all_mysql_data[slaTime] = date("Y-m-d H:i:s", $row_all_mysql_data[slaTime]);
						// Insert all data into SQL Server table
						$insert_mssql = " INSERT INTO itemSLA (id, itemId, groupId, status, slaTime) VALUES (
						$row_all_mysql_data[id], '$row_all_mysql_data[itemId]', '$row_all_mysql_data[groupId]', '$row_all_mysql_data[status]', '$row_all_mysql_data[slaTime]'
						) ";
					    $result = mssql_query($insert_mssql);
					    if(!$result) {
					    	echo $insert_mssql;
					    	echo "</br>itemSLA #$row_all_mysql_data[id] has not been successfully Migrated XXX ";
							//break;
					    } else {
					    	mssql_query("UPDATE migrate_log_error SET flag_run = '1' WHERE id= $row_all_mssql_data[id]");
					    	echo "</br>itemSLA #$row_all_mssql_data[id_error] Migrated successfully ";
					    }
					}
					//Enable CHECK CONSTRAINT when you're done:
					mssql_query('ALTER TABLE itemSLA CHECK CONSTRAINT ALL');
					mssql_query("SET IDENTITY_INSERT [itemSLA] OFF");
					break;

				case 'aims_item_attachments':
					// Select all data from MYSQL
					$get_all_mysql_data = mysql_query("SELECT * FROM aims_item_attachments WHERE id = $row_all_mssql_data[id_error]");
					// SET IDENTITY_INSERT [Table] ON for insert values into identity column in SQL Server.
					mssql_query("SET IDENTITY_INSERT [aims_item_attachments] ON");
					// You can execute that sql server query to disable CHECK CONSTRAINT to avoid any errors
					mssql_query('ALTER TABLE aims_item_attachments NOCHECK CONSTRAINT ALL');
					while ($row_all_mysql_data = mysql_fetch_array($get_all_mysql_data)) {
						
						$row_all_mysql_data[create_date] = date("Y-m-d H:i:s", $row_all_mysql_data[create_date]);
						// Insert all data into SQL Server table
						$insert_mssql = " INSERT INTO aims_item_attachments (id, item_id, file_name, file_type, file_size, downloads, added_by, create_date) VALUES (
						$row_all_mysql_data[id], '$row_all_mysql_data[item_id]', '$row_all_mysql_data[file_name]', '$row_all_mysql_data[file_type]', $row_all_mysql_data[file_size]
						, $row_all_mysql_data[downloads], $row_all_mysql_data[added_by], '$row_all_mysql_data[create_date]'
						) ";
					    $result = mssql_query($insert_mssql);
					    if(!$result) {
					    	echo $insert_mssql;
					    	echo "</br>aims_item_attachments #$row_all_mysql_data[id] has not been successfully Migrated  XXX ";
					    } else {
					    	mssql_query("UPDATE migrate_log_error SET flag_run = '1' WHERE id= $row_all_mssql_data[id]");
					    	echo "</br>aims_item_attachments #$row_all_mssql_data[id_error] Migrated successfully ";
					    }
					}
					//Enable CHECK CONSTRAINT when you're done:
					mssql_query('ALTER TABLE aims_item_attachments CHECK CONSTRAINT ALL');
					mssql_query("SET IDENTITY_INSERT [aims_item_attachments] OFF");
					break;

				default:
					echo "</br>No data erorr ";
					break;
			}	
		}	

		
	// mark the stop time
	$stop_time = MICROTIME(TRUE);
	 
	// get the difference in seconds
	$time = $stop_time - $start_time;
	
	PRINT "</br>Elapsed time was $time seconds.";