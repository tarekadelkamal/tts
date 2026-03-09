<?PHP

// Script Migration DB, From MYSQL to SQL Server 
// Tables Migrated (aims_core_log)

 //http://stackoverflow.com/questions/3841623/script-to-add-and-remove-auto-increment-property-from-a-column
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

		/*
		 * aims_core_log id,title,groups,managers,platforms,problems,customerNumbers,popNames,message,messageStatus
		 * */

		// aims_core_log fields (id,title,groups,managers,platforms,problems,customerNumbers,popNames,message,messageStatus)
		// Migrate aims_core_log Table.
		// Get count rows from MYSQL and SQL Server 
		$num_records_mssql = get_count_rows_mssql('aims_core_log');
		$num_records_mysql = get_count_rows_mysql('aims_core_log');
		if ($num_records_mysql !== false) {
			// Check if count rows in MYSQL and SQL Server are same value Then don't migrate data Else make migration
			// And check if count rows in MYSQL equal zero then don't migrate.
			if ($num_records_mysql != 0 AND ($num_records_mssql != $num_records_mysql)) {
				$i=0;
				// Truncate table in SQL Server
				mssql_query("TRUNCATE TABLE aims_core_log");
				// Select all data from MYSQL
				$get_all_mysql_data = mysql_query("SELECT * FROM aims_core_log");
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
				    if( ! $result ) {
				    	$check_val = 1;
				    	echo $insert_mssql;
				    	// Insert into table name 'migrate_log_error'  ('id_error', 'table name', 'flag_run)
				    	$insert_mssql = mssql_query("INSERT INTO migrate_log_error (id_error, table_name, flag_run) VALUES ($row_all_mysql_data[id], aims_core_log, '0')");
						echo "</br>aims_core_log #$row_all_mysql_data[id] has not been successfully Migrated  XXX ";
				    } else {
				    	$i++;
				    }
				}
				mssql_query("SET IDENTITY_INSERT [aims_core_log] OFF");
				if ($check_val !== 1) {
					echo "</br>aims_core_log Migrated successfully";
				}
			} else {
				echo "</br>aims_core_log already Migrated";
			}
			$num_records_mssql = get_count_rows_mssql('aims_core_log');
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
