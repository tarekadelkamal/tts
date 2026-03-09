<?PHP

// Script Migration DB, From MYSQL to SQL Server 
// Tables Migrated (itemSLA)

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


		// itemSLA fields (id,itemId,groupId,status,slaTime)
		// Migrate itemSLA Table.
		// Get count rows from MYSQL and SQL Server 
		$num_records_mssql = get_count_rows_mssql('itemSLA');
		$num_records_mysql = get_count_rows_mysql('itemSLA');
		if ($num_records_mysql !== false) {
			// Check if count rows in MYSQL and SQL Server are same value Then don't migrate data Else make migration
			// And check if count rows in MYSQL equal zero then don't migrate.
			if ($num_records_mysql != 0 AND ($num_records_mssql != $num_records_mysql)) {
				$i=0;
				// Truncate table in SQL Server
				mssql_query("TRUNCATE TABLE itemSLA");
				// Select all data from MYSQL
				$get_all_mysql_data = mysql_query("SELECT * FROM itemSLA");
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
				    if( ! $result ) {
				    	$check_val = 1;
				    	echo $insert_mssql;
				    	// Insert into table name 'migrate_log_error'  ('id_error', 'table name', 'flag_run)
				    	$insert_mssql = mssql_query("INSERT INTO migrate_log_error (id_error, table_name, flag_run) VALUES ($row_all_mysql_data[id], itemSLA, '0')");
						echo "</br>itemSLA #$row_all_mysql_data[id] has not been successfully Migrated XXX ";
						//break;
				    } else {
				    	$i++;
				    }
				}
				//Enable CHECK CONSTRAINT when you're done:
				mssql_query('ALTER TABLE itemSLA CHECK CONSTRAINT ALL');
				mssql_query("SET IDENTITY_INSERT [itemSLA] OFF");
				if ($check_val !== 1) {
					echo "</br>itemSLA Migrated successfully";
				}
			} else {
				echo "</br>itemSLA already Migrated";
			}
			$num_records_mssql = get_count_rows_mssql('itemSLA');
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