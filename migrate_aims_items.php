<?PHP

// Script Migration DB, From MYSQL to SQL Server 
// Tables Migrated (aims_items)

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


		// aims_items fields (item_id,create_date,core_log_updated,item_type_id,creator_security,user_security,group_security,item_title,custom_field_1,custom_field_2,custom_field_3,
		// custom_field_4, custom_field_5, custom_field_6, custom_field_7, custom_field_8, custom_field_9, custom_field_10, custom_field_11, custom_field_12, custom_field_13, 
		// custom_field_14, custom_field_15, custom_field_16, custom_field_17, custom_field_18, custom_field_19, custom_field_20, custom_field_21, custom_field_22, custom_field_23, 
		// custom_field_24, custom_field_25, custom_field_26, custom_field_27, custom_field_28, custom_field_29, custom_field_30, custom_field_31, custom_field_32, custom_field_33, 
		// custom_field_34, custom_field_35, custom_field_36, custom_field_37, custom_field_38, custom_field_39, custom_field_40, custom_field_41, custom_field_42, custom_field_43, 
		// custom_field_44, custom_field_45, custom_field_46, aims_IUgroup_update_time, aims_IUgroup_update_count, custom_field_47, sla_date, custom_field_48, custom_field_49, 
		// areacode, custom_field_50, aims_MVgroup_update_count, custom_field_51, lastLogId
		//)
		// Migrate aims_items Table.
		// Get count rows from MYSQL and SQL Server 
		$num_records_mssql = get_count_rows_mssql('aims_items');
		$num_records_mysql = get_count_rows_mysql('aims_items');
		if ($num_records_mysql !== false) {
			// Check if count rows in MYSQL and SQL Server are same value Then don't migrate data Else make migration
			// And check if count rows in MYSQL equal zero then don't migrate.
			if ($num_records_mysql != 0 AND ($num_records_mssql != $num_records_mysql)) {
				$i=0;
				// Truncate table in SQL Server
				mssql_query("TRUNCATE TABLE aims_items");
				// Select all data from MYSQL
				$get_all_mysql_data = mysql_query("SELECT * FROM aims_items");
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
				    if( ! $result ) {
				    	$check_val = 1;
				    	echo $insert_mssql;
				    	// Insert into table name 'migrate_log_error'  ('id_error', 'table name', 'flag_run)
				    	$insert_mssql = mssql_query("INSERT INTO migrate_log_error (id_error, table_name, flag_run) VALUES ($row_all_mysql_data[item_id], aims_items, '0')");
						echo "</br>aims_items #$row_all_mysql_data[item_id] has not been successfully Migrated  XXX ";
				    } else {
				    	$i++;
				    }
				}
				//Enable CHECK CONSTRAINT when you're done:
				mssql_query('ALTER TABLE aims_items CHECK CONSTRAINT ALL');
				mssql_query("SET IDENTITY_INSERT [aims_items] OFF");
				if ($check_val !== 1) {
					echo "</br>aims_items Migrated successfully";
				}
			} else {
				echo "</br>aims_items already Migrated";
			}
			$num_records_mssql = get_count_rows_mssql('aims_items');
			echo " / Number rows SQL Server : ".$num_records_mssql." Number rows MYSQL : ".$num_records_mysql."</br>";
		}


		function get_count_rows_mssql($table_name) {
			$get_mssql_num_records = mssql_fetch_object(mssql_query("SELECT COUNT(*) AS computed FROM $table_name"));
			$num_records_mssql     = $get_mssql_num_records->computed;
			return $num_records_mssql;
		}
		
		function get_count_rows_mysql($table_name) {
			$sql = mysql_query("SELECT COUNT(*) AS computed FROM $table_name");
			if ($sql !== false) {
				$get_mysql_num_records = mysql_fetch_object($sql);
				$num_records_mysql     = $get_mysql_num_records->computed;
				return $num_records_mysql;
			} else {
				return false;
			}
		}

		
	// mark the stop time
	$stop_time = MICROTIME(TRUE);
	 
	// get the difference in seconds
	$time = $stop_time - $start_time;
	
	PRINT "Elapsed time was $time seconds.";