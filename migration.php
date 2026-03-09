<?PHP

// Script Migration DB, From MYSQL to SQL Server 
// Tables Migrated (aims_agent_messages, aims_closing_reason, aims_custom_field_menu_values, aims_custom_fields, aims_fieldsmapping, aims_group_members, aims_groups, aims_item_type_custom_fields, aims_item_types, aims_saved_searches, aims_sla_rules, aims_sms_templet, aims_users, aims_Zones, mailtemplates, users_online_intervals, aims_tickets_count)

 // mark the start time
$start_time = MICROTIME(TRUE);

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
		$i =1;

		/*
		 * aims_agent_messages id,title,groups,managers,platforms,problems,customerNumbers,popNames,message,messageStatus
		aims_closing_reason id,platform,problem,closingReason
		aims_custom_field_menu_values menu_value_id,custom_field_id,menu_value,sub_menu_values,custom_field_areacode,pop_id
		aims_custom_fields custom_field_id,custom_field_name,field_type,default_value,sub_menu,enabled,field_reference,data,validation_type,required
		aims_fieldsmapping fieldName,key,value
		aims_group_members id,user_id,groups
		aims_groups group_id,group_name,description,role,sendSMS,automaticAssign,maxTickets
		aims_item_type_custom_fields id,item_type_id,custom_field_id,custom_field_order,custom_field_areacode
		aims_item_types item_type_id,item_type_name,user_security,group_security,enabled
		aims_saved_searches search_id,user,search_name,search_description,saved_search_sql,application
		aims_sla_rules id,platform_id,group_id,Status_id,first_sla,sla
		aims_sms_templet sms_id,type,templet,title,groupTO,statusTO
		aims_users user_id,first_name,last_name,user_name,email,pager_email,password,office,phone,theme,secret_question,secret_answer,lastactive,language,time_offset,title,address,city,state_province,zip_postal,country,website,other,show_header,show_graphics,home_controller,home_controller_name,role,settings,online,assignCounter,TeamLeader,assignedStatuses,assignedGroup
		aims_Zones Id,zone
		mailtemplates id,phone,popName,mailTo,template
		users_online_intervals userID,online,offline,groupID
		 * */

		// aims_agent_messages fields (id,title,groups,managers,platforms,problems,customerNumbers,popNames,message,messageStatus)
		// Migrate aims_agent_messages Table.
		// Get count rows from MYSQL and SQL Server 
		$num_records_mssql = get_count_rows_mssql('aims_agent_messages');
		$num_records_mysql = get_count_rows_mysql('aims_agent_messages');
		if ($num_records_mysql !== false) {
			// Check if count rows in MYSQL and SQL Server are same value Then don't migrate data Else make migration
			// And check if count rows in MYSQL equal zero then don't migrate.
			if ($num_records_mysql != 0 AND ($num_records_mssql != $num_records_mysql)) {
				$i=0;
				// Truncate table in SQL Server
				mssql_query("TRUNCATE TABLE aims_agent_messages");
				// Select all data from MYSQL
				$get_all_mysql_data = mysql_query("SELECT * FROM aims_agent_messages");
				// SET IDENTITY_INSERT [Table] ON for insert values into identity column in SQL Server.
				mssql_query("SET IDENTITY_INSERT [aims_agent_messages] ON");
				while ($row_all_mysql_data = mysql_fetch_array($get_all_mysql_data)) {
					// Insert all data into SQL Server table
					$insert_mssql = " INSERT INTO aims_agent_messages (id,title,groups,managers,platforms,problems,customerNumbers,popNames,message,messageStatus) VALUES (
					$row_all_mysql_data[id], '$row_all_mysql_data[title]', '$row_all_mysql_data[groups]', '$row_all_mysql_data[managers]', '$row_all_mysql_data[platforms]'
					, '$row_all_mysql_data[problems]', 
					'$row_all_mysql_data[customerNumbers]', '$row_all_mysql_data[popNames]', '$row_all_mysql_data[message]', '$row_all_mysql_data[messageStatus]') ";
				    $result = mssql_query($insert_mssql);
				    if( ! $result ) {
				    	$check_val = 1;
				    	echo $insert_mssql;
				    	// Insert into table name 'migrate_log_error'  ('id', 'table name')
				    	//$insert_mssql = mssql_query("INSERT INTO migrate_log_error (id_error, table_name) VALUES ($row_all_mysql_data[id], aims_agent_messages)");
						echo "</br>aims_agent_messages #$row_all_mysql_data[id] has not been successfully Migrated XXX ";
						break;
				    } else {
				    	$i++;
				    }
				}
				mssql_query("SET IDENTITY_INSERT [aims_agent_messages] OFF");
				if ($check_val !== 1) {
					echo "</br>aims_agent_messages successfully migrated";
				}
			} else {
				echo "</br>aims_agent_messages already Migrated";
			}
			$num_records_mssql = get_count_rows_mssql('aims_agent_messages');
			echo " / Number rows SQL Server : ".$num_records_mssql." Number rows MYSQL : ".$num_records_mysql."</br>";
		}
		
		
		// Migrate aims_closing_reason Table.
		// aims_closing_reason Field (id,platform,problem,closingReason)
		// Get count rows from MYSQL and SQL Server 
		$num_records_mssql = get_count_rows_mssql('aims_closing_reason');
		$num_records_mysql = get_count_rows_mysql('aims_closing_reason');
		if ($num_records_mysql !== false) {
			// Check if count rows in MYSQL and SQL Server are same value Then don't migrate data Else make migration
			// And check if count rows in MYSQL equal zero then don't migrate.
			if ($num_records_mysql != 0 AND ($num_records_mssql != $num_records_mysql)) {
				$i=0;
				// Truncate table in SQL Server
				mssql_query("TRUNCATE TABLE aims_closing_reason");
				// Select all data from MYSQL
				$get_all_mysql_data = mysql_query("SELECT * FROM aims_closing_reason");
				// SET IDENTITY_INSERT [Table] ON for insert values into identity column in SQL Server.
				mssql_query("SET IDENTITY_INSERT [aims_closing_reason] ON");
				while ($row_all_mysql_data = mysql_fetch_array($get_all_mysql_data)) { 
					// Insert all data into SQL Server table
					$insert_mssql = " INSERT INTO aims_closing_reason (id,platform,problem,closingReason) VALUES (
					$row_all_mysql_data[id], '$row_all_mysql_data[platform]', '$row_all_mysql_data[problem]', '$row_all_mysql_data[closingReason]') ";
				    $result = mssql_query($insert_mssql);
				    if(!$result) {
				    	$check_val = 1;
				    	echo $insert_mssql;
				    	// Insert into table name 'migrate_log_error'  ('id_error', 'table name', 'flag_run)
				    	//$insert_mssql = mssql_query("INSERT INTO migrate_log_error (id_error, table_name, flag_run) VALUES ($row_all_mysql_data[id], 'aims_closing_reason', '0')");
						echo "</br>XXX aims_closing_reason has not been successfully Migrated XXX ";
						break;
				    } else {
				    	$i++;
				    }
				}
				mssql_query("SET IDENTITY_INSERT [aims_closing_reason] OFF");
				if ($check_val !== 1) {
					echo "</br>aims_closing_reason successfully migrated";
				}
			} else {
				echo "</br>aims_closing_reason already Migrated ";
			}
			$num_records_mssql = get_count_rows_mssql('aims_closing_reason');
			echo " / Number rows SQL Server : ".$num_records_mssql." Number rows MYSQL : ".$num_records_mysql."</br>"; 
		}


		//aims_custom_field_menu_values menu_value_id,custom_field_id,menu_value,sub_menu_values,custom_field_areacode,pop_id
		// Migrate aims_custom_field_menu_values Table.
		// Get count rows from MYSQL and SQL Server 
		$num_records_mssql = get_count_rows_mssql('aims_custom_field_menu_values');
		$num_records_mysql = get_count_rows_mysql('aims_custom_field_menu_values');
		if ($num_records_mysql !== false) {
			// Check if count rows in MYSQL and SQL Server are same value Then don't migrate data Else make migration
			// And check if count rows in MYSQL equal zero then don't migrate.
			if ($num_records_mysql != 0 AND ($num_records_mssql != $num_records_mysql)) {
				$i=0;
				// Truncate table in SQL Server
				mssql_query("TRUNCATE TABLE aims_custom_field_menu_values");
				// Select all data from MYSQL
				$get_all_mysql_data = mysql_query("SELECT * FROM aims_custom_field_menu_values");
				// SET IDENTITY_INSERT [Table] ON for insert values into identity column in SQL Server.
				//mssql_query("SET IDENTITY_INSERT [aims_custom_field_menu_values] ON");
				while ($row_all_mysql_data = mysql_fetch_array($get_all_mysql_data)) {
					// Insert all data into SQL Server table
					$insert_mssql = " INSERT INTO aims_custom_field_menu_values (menu_value_id,custom_field_id,menu_value,sub_menu_values,custom_field_areacode,pop_id) VALUES (
					$row_all_mysql_data[menu_value_id], '$row_all_mysql_data[custom_field_id]', '$row_all_mysql_data[menu_value]', '$row_all_mysql_data[sub_menu_values]', 
					'$row_all_mysql_data[custom_field_areacode]', '$row_all_mysql_data[pop_id]')";
				    $result = mssql_query($insert_mssql);
				    if(!$result) {
				    	$check_val = 1;
				    	echo $insert_mssql;
				    	// Insert into table name 'migrate_log_error'  ('id_error', 'table name', 'flag_run)
				    	//$insert_mssql = mssql_query("INSERT INTO migrate_log_error (id_error, table_name, flag_run) VALUES ($row_all_mysql_data[menu_value_id], 'aims_custom_field_menu_values', '0')");
				    	echo "</br>XXX aims_custom_field_menu_values has not been successfully Migrated XXX ";
						break;
				    } else {
				    	$i++;
				    }
				}
				//mssql_query("SET IDENTITY_INSERT [aims_custom_field_menu_values] OFF");
				if ($check_val !== 1) {
					echo "</br>aims_custom_field_menu_values successfully migrated";
				}
			} else {
				echo "</br>aims_custom_field_menu_values already Migrated";
			}
			$num_records_mssql = get_count_rows_mssql('aims_custom_field_menu_values');
			echo " / Number rows SQL Server : ".$num_records_mssql." Number rows MYSQL : ".$num_records_mysql."</br>";
		}


		// aims_custom_fields custom_field_id,custom_field_name,field_type,default_value,sub_menu,enabled,field_reference,data,validation_type,required
		// Migrate aims_custom_fields Table.
		// Get count rows from MYSQL and SQL Server
		$num_records_mssql = get_count_rows_mssql('aims_custom_fields');
		$num_records_mysql = get_count_rows_mysql('aims_custom_fields');
		if ($num_records_mysql !== false) {
			// Check if count rows in MYSQL and SQL Server are same value Then don't migrate data Else make migration
			// And check if count rows in MYSQL equal zero then don't migrate.
			if ($num_records_mysql != 0 AND ($num_records_mssql != $num_records_mysql)) {
				$i=0;
				// Truncate table in SQL Server
				mssql_query("TRUNCATE TABLE aims_custom_fields");
				// Select all data from MYSQL
				$get_all_mysql_data = mysql_query("SELECT * FROM aims_custom_fields");
				// SET IDENTITY_INSERT [Table] ON for insert values into identity column in SQL Server.
				//mssql_query("SET IDENTITY_INSERT [aims_custom_fields] ON");
				while ($row_all_mysql_data = mysql_fetch_array($get_all_mysql_data)) {
					// Insert all data into SQL Server table
					$insert_mssql = " INSERT INTO aims_custom_fields (custom_field_id,custom_field_name,field_type,default_value,sub_menu,enabled,field_reference,data,validation_type,required) VALUES (
					$row_all_mysql_data[custom_field_id], '$row_all_mysql_data[custom_field_name]', '$row_all_mysql_data[field_type]', '$row_all_mysql_data[default_value]', '$row_all_mysql_data[sub_menu]'
					, '$row_all_mysql_data[enabled]', 
					'$row_all_mysql_data[field_reference]', '$row_all_mysql_data[data]', '$row_all_mysql_data[validation_type]', '$row_all_mysql_data[required]') ";
				    $result = mssql_query($insert_mssql);
				    if(!$result) {
				    	$check_val = 1;
				    	echo $insert_mssql;
				    	// Insert into table name 'migrate_log_error'  ('id_error', 'table name', 'flag_run)
				    	//$insert_mssql = mssql_query("INSERT INTO migrate_log_error (id_error, table_name, flag_run) VALUES ($row_all_mysql_data[custom_field_id], 'aims_custom_fields', '0')");
				    	echo "</br>XXX aims_custom_fields has not been successfully Migrated XXX ";
						break;
				    } else {
				    	$i++;
				    }
				}
				//mssql_query("SET IDENTITY_INSERT [aims_custom_fields] OFF");
				if ($check_val !== 1) {
					echo "</br>aims_custom_fields successfully migrated";
				}
			} else {
				echo "</br>aims_custom_fields already Migrated";
			}
			$num_records_mssql = get_count_rows_mssql('aims_custom_fields');
			echo " / Number rows SQL Server : ".$num_records_mssql." Number rows MYSQL : ".$num_records_mysql."</br>";
		}
		

		// aims_fieldsmapping fieldName,key,value
		// Migrate aims_fieldsmapping Table.
		// Get count rows from MYSQL and SQL Server
		$num_records_mssql = get_count_rows_mssql('aims_fieldsmapping');
		$num_records_mysql = get_count_rows_mysql('aims_fieldsmapping');
		if ($num_records_mysql !== false) {
			// Check if count rows in MYSQL and SQL Server are same value Then don't migrate data Else make migration
			// And check if count rows in MYSQL equal zero then don't migrate.
			if ($num_records_mysql != 0 AND ($num_records_mssql != $num_records_mysql)) {
				$i=0;
				// Truncate table in SQL Server
				mssql_query("TRUNCATE TABLE aims_fieldsmapping");
				// Select all data from MYSQL
				$get_all_mysql_data = mysql_query("SELECT * FROM aims_fieldsmapping");
				// SET IDENTITY_INSERT [Table] ON for insert values into identity column in SQL Server.
				//mssql_query("SET IDENTITY_INSERT [aims_fieldsmapping] ON");
				while ($row_all_mysql_data = mysql_fetch_array($get_all_mysql_data)) {
					// Insert all data into SQL Server table
					$insert_mssql = " INSERT INTO aims_fieldsmapping (fieldName,[key],[value]) VALUES (
					'$row_all_mysql_data[fieldName]', '$row_all_mysql_data[key]', '$row_all_mysql_data[value]') ";
				    $result = mssql_query($insert_mssql);
				    if(!$result) {
				    	$check_val = 1;
				    	echo $insert_mssql;
				    	// Insert into table name 'migrate_log_error'  ('id_error', 'table name', 'flag_run)
				    	//$insert_mssql = mssql_query("INSERT INTO migrate_log_error (id_error, table_name, flag_run) VALUES ($row_all_mysql_data[fieldName], 'aims_fieldsmapping', '0')");
				    	echo "</br>XXX aims_fieldsmapping has not been successfully Migrated XXX ";
						break;
				    } else {
				    	$i++;
				    }
				}
				//mssql_query("SET IDENTITY_INSERT [aims_fieldsmapping] OFF");
				if ($check_val !== 1) {
					echo "</br>aims_fieldsmapping successfully migrated";
				}
			} else {
				echo "</br>aims_fieldsmapping already Migrated";
			}
			$num_records_mssql = get_count_rows_mssql('aims_fieldsmapping');
			echo " / Number rows SQL Server : ".$num_records_mssql." Number rows MYSQL : ".$num_records_mysql."</br>";
		}


		// aims_group_members id,user_id,groups
		// Migrate aims_group_members Table.
		// Get count rows from MYSQL and SQL Server
		$num_records_mssql = get_count_rows_mssql('aims_group_members');
		$num_records_mysql = get_count_rows_mysql('aims_group_members');
		if ($num_records_mysql !== false) {
			// Check if count rows in MYSQL and SQL Server are same value Then don't migrate data Else make migration
			// And check if count rows in MYSQL equal zero then don't migrate.
			if ($num_records_mysql != 0 AND ($num_records_mssql != $num_records_mysql)) {
				$i=0;
				// Truncate table in SQL Server
				mssql_query("TRUNCATE TABLE aims_group_members");
				// Select all data from MYSQL
				$get_all_mysql_data = mysql_query("SELECT * FROM aims_group_members");
				// SET IDENTITY_INSERT [Table] ON for insert values into identity column in SQL Server.
				mssql_query("SET IDENTITY_INSERT [aims_group_members] ON");
				while ($row_all_mysql_data = mysql_fetch_array($get_all_mysql_data)) {
					// Insert all data into SQL Server table
					$insert_mssql = " INSERT INTO aims_group_members (id,user_id,groups) VALUES (
					$row_all_mysql_data[id], '$row_all_mysql_data[user_id]', '$row_all_mysql_data[groups]') ";
				    $result = mssql_query($insert_mssql);
				    if(!$result) {
				    	$check_val = 1;
				    	echo $insert_mssql;
				    	// Insert into table name 'migrate_log_error'  ('id_error', 'table name', 'flag_run)
				    	//$insert_mssql = mssql_query("INSERT INTO migrate_log_error (id_error, table_name, flag_run) VALUES ($row_all_mysql_data[id], 'aims_group_members', '0')");
				    	echo "</br>XXX aims_group_members has not been successfully Migrated XXX ";
						break;
				    } else {
				    	$i++;
				    }
				}
				mssql_query("SET IDENTITY_INSERT [aims_group_members] OFF");
				if ($check_val !== 1) {
					echo "</br>aims_group_members successfully migrated";
				}
			} else {
				echo "</br>aims_group_members already Migrated";
			}
			$num_records_mssql = get_count_rows_mssql('aims_group_members');
			echo " / Number rows SQL Server : ".$num_records_mssql." Number rows MYSQL : ".$num_records_mysql."</br>";
		}


		// aims_groups group_id,group_name,description,role,sendSMS,automaticAssign,maxTickets
		// Migrate aims_groups Table.
		// Get count rows from MYSQL and SQL Server
		$num_records_mssql = get_count_rows_mssql('aims_groups');
		$num_records_mysql = get_count_rows_mysql('aims_groups');
		if ($num_records_mysql !== false) {
			// Check if count rows in MYSQL and SQL Server are same value Then don't migrate data Else make migration
			// And check if count rows in MYSQL equal zero then don't migrate.
			if ($num_records_mysql != 0 AND ($num_records_mssql != $num_records_mysql)) {
				$i=0;
				// Truncate table in SQL Server
				mssql_query("TRUNCATE TABLE aims_groups");
				// Select all data from MYSQL
				$get_all_mysql_data = mysql_query("SELECT * FROM aims_groups");
				// SET IDENTITY_INSERT [Table] ON for insert values into identity column in SQL Server.
				//mssql_query("SET IDENTITY_INSERT [aims_groups] ON");
				while ($row_all_mysql_data = mysql_fetch_array($get_all_mysql_data)) {
					// Insert all data into SQL Server table
					$insert_mssql = " INSERT INTO aims_groups (group_id,group_name,description,role,sendSMS,automaticAssign,maxTickets) VALUES (
					$row_all_mysql_data[group_id], '$row_all_mysql_data[group_name]', '$row_all_mysql_data[description]', '$row_all_mysql_data[role]', '$row_all_mysql_data[sendSMS]'
					, '$row_all_mysql_data[automaticAssign]', '$row_all_mysql_data[maxTickets]') ";
				    $result = mssql_query($insert_mssql);
				    if(!$result) {
				    	$check_val = 1;
				    	echo $insert_mssql;
				    	// Insert into table name 'migrate_log_error'  ('id_error', 'table name', 'flag_run)
				    	//$insert_mssql = mssql_query("INSERT INTO migrate_log_error (id_error, table_name, flag_run) VALUES ($row_all_mysql_data[group_id], 'aims_groups', '0')");
				    	echo "</br>XXX aims_groups has not been successfully Migrated XXX ";
						break;
				    } else {
				    	$i++;
				    }
				}
				//mssql_query("SET IDENTITY_INSERT [aims_groups] OFF");
				if ($check_val !== 1) {
					echo "</br>aims_groups successfully migrated";
				}
			} else {
				echo "</br>aims_groups already Migrated";
			}
			$num_records_mssql = get_count_rows_mssql('aims_groups');
			echo " / Number rows SQL Server : ".$num_records_mssql." Number rows MYSQL : ".$num_records_mysql."</br>";
		}

	
		// aims_item_type_custom_fields id,item_type_id,custom_field_id,custom_field_order,custom_field_areacode
		// Migrate aims_item_type_custom_fields Table.
		// Get count rows from MYSQL and SQL Server
		$num_records_mssql = get_count_rows_mssql('aims_item_type_custom_fields');
		$num_records_mysql = get_count_rows_mysql('aims_item_type_custom_fields');
		if ($num_records_mysql !== false) {
			// Check if count rows in MYSQL and SQL Server are same value Then don't migrate data Else make migration
			// And check if count rows in MYSQL equal zero then don't migrate.
			if ($num_records_mysql != 0 AND ($num_records_mssql != $num_records_mysql)) {
				$i=0;
				// Truncate table in SQL Server
				mssql_query("TRUNCATE TABLE aims_item_type_custom_fields");
				// Select all data from MYSQL
				$get_all_mysql_data = mysql_query("SELECT * FROM aims_item_type_custom_fields");
				// SET IDENTITY_INSERT [Table] ON for insert values into identity column in SQL Server.
				mssql_query("SET IDENTITY_INSERT [aims_item_type_custom_fields] ON");
				while ($row_all_mysql_data = mysql_fetch_array($get_all_mysql_data)) {
					// Insert all data into SQL Server table
					$insert_mssql = " INSERT INTO aims_item_type_custom_fields (id,item_type_id,custom_field_id,custom_field_order,custom_field_areacode) VALUES (
					$row_all_mysql_data[id], '$row_all_mysql_data[item_type_id]', '$row_all_mysql_data[custom_field_id]', '$row_all_mysql_data[custom_field_order]', '$row_all_mysql_data[custom_field_areacode]') ";
				    $result = mssql_query($insert_mssql);
				    if(!$result) {
				    	$check_val = 1;
				    	echo $insert_mssql;
				    	// Insert into table name 'migrate_log_error'  ('id_error', 'table name', 'flag_run)
				    	//$insert_mssql = mssql_query("INSERT INTO migrate_log_error (id_error, table_name, flag_run) VALUES ($row_all_mysql_data[id], 'aims_item_type_custom_fields', '0')");
				    	echo "</br>XXX aims_groups has not been successfully Migrated XXX ";
						break;
				    } else {
				    	$i++;
				    }
				}
				mssql_query("SET IDENTITY_INSERT [aims_item_type_custom_fields] OFF");
				if ($check_val !== 1) {
					echo "</br>aims_item_type_custom_fields successfully migrated";
				}
			} else {
				echo "</br>aims_item_type_custom_fields already Migrated";
			}
			$num_records_mssql = get_count_rows_mssql('aims_item_type_custom_fields');
			echo " / Number rows SQL Server : ".$num_records_mssql." Number rows MYSQL : ".$num_records_mysql."</br>";
		}


		// aims_item_types item_type_id,item_type_name,user_security,group_security,enabled
		// Migrate aims_item_types Table.
		// Get count rows from MYSQL and SQL Server
		$num_records_mssql = get_count_rows_mssql('aims_item_types');
		$num_records_mysql = get_count_rows_mysql('aims_item_types');
		if ($num_records_mysql !== false) {
			// Check if count rows in MYSQL and SQL Server are same value Then don't migrate data Else make migration
			// And check if count rows in MYSQL equal zero then don't migrate.
			if ($num_records_mysql != 0 AND ($num_records_mssql != $num_records_mysql)) {
				$i=0;
				// Truncate table in SQL Server
				mssql_query("TRUNCATE TABLE aims_item_types");
				// Select all data from MYSQL
				$get_all_mysql_data = mysql_query("SELECT * FROM aims_item_types");
				// SET IDENTITY_INSERT [Table] ON for insert values into identity column in SQL Server.
				//mssql_query("SET IDENTITY_INSERT [aims_item_types] ON");
				while ($row_all_mysql_data = mysql_fetch_array($get_all_mysql_data)) {
					// Insert all data into SQL Server table
					$insert_mssql = " INSERT INTO aims_item_types (item_type_id,item_type_name,user_security,group_security,enabled) VALUES (
					$row_all_mysql_data[item_type_id], '$row_all_mysql_data[item_type_name]', '$row_all_mysql_data[user_security]', '$row_all_mysql_data[group_security]', '$row_all_mysql_data[enabled]') ";
				    $result = mssql_query($insert_mssql);
				    if(!$result) {
				    	$check_val = 1;
				    	echo $insert_mssql;
				    	// Insert into table name 'migrate_log_error'  ('id_error', 'table name', 'flag_run)
				    	//$insert_mssql = mssql_query("INSERT INTO migrate_log_error (id_error, table_name, flag_run) VALUES ($row_all_mysql_data[item_type_id], 'aims_item_types', '0')");
				    	echo "</br>XXX aims_item_types has not been successfully Migrated XXX ";
						break;
				    } else {
				    	$i++;
				    }
				}
				//mssql_query("SET IDENTITY_INSERT [aims_item_types] OFF");
				if ($check_val !== 1) {
					echo "</br>aims_item_types successfully Migrated";
				}
			} else {
				echo "</br>aims_item_types already Migrated";
			}
			$num_records_mssql = get_count_rows_mssql('aims_item_types');
			echo " / Number rows SQL Server : ".$num_records_mssql." Number rows MYSQL : ".$num_records_mysql."</br>";
		}


		// aims_saved_searches search_id,user,search_name,search_description,saved_search_sql,application
		// Migrate aims_saved_searches Table.
		// Get count rows from MYSQL and SQL Server
		$num_records_mssql = get_count_rows_mssql('aims_saved_searches');
		$num_records_mysql = get_count_rows_mysql('aims_saved_searches');
		if ($num_records_mysql !== false) {
			// Check if count rows in MYSQL and SQL Server are same value Then don't migrate data Else make migration
			// And check if count rows in MYSQL equal zero then don't migrate.
			if ($num_records_mysql != 0 AND ($num_records_mssql != $num_records_mysql)) {
				$i=0;
				// Truncate table in SQL Server
				mssql_query("TRUNCATE TABLE aims_saved_searches");
				// Select all data from MYSQL
				$get_all_mysql_data = mysql_query("SELECT * FROM aims_saved_searches");
				// SET IDENTITY_INSERT [Table] ON for insert values into identity column in SQL Server.
				mssql_query("SET IDENTITY_INSERT [aims_saved_searches] ON");
				while ($row_all_mysql_data = mysql_fetch_array($get_all_mysql_data)) {
					// replace one single quote with two single quotes
					$row_all_mysql_data['saved_search_sql'] = str_replace("'", "''", $row_all_mysql_data['saved_search_sql']);
					// Insert all data into SQL Server table
					$insert_mssql = " INSERT INTO aims_saved_searches (search_id,[user],search_name,search_description,saved_search_sql,application) VALUES (
					$row_all_mysql_data[search_id], '$row_all_mysql_data[user]', '$row_all_mysql_data[search_name]', '$row_all_mysql_data[search_description]', '$row_all_mysql_data[saved_search_sql]'
					, '$row_all_mysql_data[application]') ";
					
				    $result = mssql_query($insert_mssql);
				    if( ! $result ) {
				    	$check_val = 1;
				    	echo $insert_mssql;
				    	// Insert into table name 'migrate_log_error'  ('id_error', 'table name', 'flag_run)
				    	//$insert_mssql = mssql_query("INSERT INTO migrate_log_error (id_error, table_name, flag_run) VALUES ($row_all_mysql_data[search_id], 'aims_saved_searches', '0')");
				    	echo "</br>XXX aims_item_types #$row_all_mysql_data[search_id] has not been successfully Migrated XXX ";
						break;
				    } else {
				    	$i++;
				    }
				}
				mssql_query("SET IDENTITY_INSERT [aims_saved_searches] OFF");
				if ($check_val !== 1) {
					echo "</br>aims_saved_searches successfully migrated";
				}
			} else {
				echo "</br>aims_saved_searches already Migrated";
			}
			$num_records_mssql = get_count_rows_mssql('aims_saved_searches');
			echo " / Number rows SQL Server : ".$num_records_mssql." Number rows MYSQL : ".$num_records_mysql."</br>";
		}


		// aims_sla_rules id,platform_id,group_id,Status_id,first_sla,sla
		// Migrate aims_sla_rules Table.
		// Get count rows from MYSQL and SQL Server
		$num_records_mssql = get_count_rows_mssql('aims_sla_rules');
		$num_records_mysql = get_count_rows_mysql('aims_sla_rules');
		if ($num_records_mysql !== false) {
			// Check if count rows in MYSQL and SQL Server are same value Then don't migrate data Else make migration
			// And check if count rows in MYSQL equal zero then don't migrate.
			if ($num_records_mysql != 0 AND ($num_records_mssql != $num_records_mysql)) {
				$i=0;
				// Truncate table in SQL Server
				mssql_query("TRUNCATE TABLE aims_sla_rules");
				// Select all data from MYSQL
				$get_all_mysql_data = mysql_query("SELECT * FROM aims_sla_rules");
				// SET IDENTITY_INSERT [Table] ON for insert values into identity column in SQL Server.
				mssql_query("SET IDENTITY_INSERT [aims_sla_rules] ON");
				while ($row_all_mysql_data = mysql_fetch_array($get_all_mysql_data)) {
					// Insert all data into SQL Server table
					$insert_mssql = " INSERT INTO aims_sla_rules (id,platform_id,group_id,Status_id,first_sla,sla) VALUES (
					$row_all_mysql_data[id], '$row_all_mysql_data[platform_id]', '$row_all_mysql_data[group_id]', '$row_all_mysql_data[Status_id]', '$row_all_mysql_data[first_sla]'
					, '$row_all_mysql_data[sla]') ";
				    $result = mssql_query($insert_mssql);
				    if(!$result) {
				    	$check_val = 1;
				    	echo $insert_mssql;
				    	// Insert into table name 'migrate_log_error'  ('id_error', 'table name', 'flag_run)
				    	//$insert_mssql = mssql_query("INSERT INTO migrate_log_error (id_error, table_name, flag_run) VALUES ($row_all_mysql_data[id], 'aims_sla_rules', '0')");
				    	echo "</br>XXX aims_sla_rules has not been successfully Migrated XXX ";
						break;
				    } else {
				    	$i++;
				    }
				}
				mssql_query("SET IDENTITY_INSERT [aims_sla_rules] OFF");
				if ($check_val !== 1) {
					echo "</br>aims_sla_rules successfully migrated";
				}
			} else {
				echo "</br>aims_sla_rules already Migrated";
			}
			$num_records_mssql = get_count_rows_mssql('aims_sla_rules');
			echo " / Number rows SQL Server : ".$num_records_mssql." Number rows MYSQL : ".$num_records_mysql."</br>";
		}
		

		//aims_sms_templet sms_id,type,templet,title,groupTO,statusTO
		// Migrate aims_sms_templet Table.
		// Get count rows from MYSQL and SQL Server
		$num_records_mssql = get_count_rows_mssql('aims_sms_templet');
		$num_records_mysql = get_count_rows_mysql('aims_sms_templet');
		if ($num_records_mysql !== false) {
			// Check if count rows in MYSQL and SQL Server are same value Then don't migrate data Else make migration
			// And check if count rows in MYSQL equal zero then don't migrate.
			if ($num_records_mysql != 0 AND ($num_records_mssql != $num_records_mysql)) {
				$i=0;
				// Truncate table in SQL Server
				mssql_query("TRUNCATE TABLE aims_sms_templet");
				// Select all data from MYSQL
				$get_all_mysql_data = mysql_query("SELECT * FROM aims_sms_templet");
				// SET IDENTITY_INSERT [Table] ON for insert values into identity column in SQL Server.
				//mssql_query("SET IDENTITY_INSERT [aims_sms_templet] ON");
				while ($row_all_mysql_data = mysql_fetch_array($get_all_mysql_data)) {
					// replace one single quote with two single quotes
					$row_all_mysql_data['title'] = str_replace("'", "''", $row_all_mysql_data['title']);
					$row_all_mysql_data['templet'] = str_replace("'", "''", $row_all_mysql_data['templet']);
					// Insert all data into SQL Server table
					$insert_mssql = " INSERT INTO aims_sms_templet (sms_id,type,templet,title,groupTO,statusTO) VALUES (
					$row_all_mysql_data[sms_id], '$row_all_mysql_data[type]', '$row_all_mysql_data[templet]', '$row_all_mysql_data[title]', '$row_all_mysql_data[groupTO]'
					, '$row_all_mysql_data[statusTO]') ";
				    $result = mssql_query($insert_mssql);
				    if(!$result) {
				    	$check_val = 1;
				    	echo $insert_mssql;
				    	// Insert into table name 'migrate_log_error'  ('id_error', 'table name', 'flag_run)
				    	//$insert_mssql = mssql_query("INSERT INTO migrate_log_error (id_error, table_name, flag_run) VALUES ($row_all_mysql_data[sms_id], 'aims_sms_templet', '0')");
				    	echo "</br>XXX aims_sms_templet has not been successfully Migrated XXX ";
						break;
				    } else {
				    	$i++;
				    }
				}
				//mssql_query("SET IDENTITY_INSERT [aims_sms_templet] OFF");
				if ($check_val !== 1) {
					echo "</br>aims_sms_templet successfully migrated";
				}
			} else {
				echo "</br>aims_sms_templet already Migrated";
			}
			$num_records_mssql = get_count_rows_mssql('aims_sms_templet');
			echo " / Number rows SQL Server : ".$num_records_mssql." Number rows MYSQL : ".$num_records_mysql."</br>";
		}
		

		// aims_users user_id,first_name,last_name,user_name,email,pager_email,password,office,phone,theme,secret_question,secret_answer,lastactive,language,time_offset,title,address,city,state_province,zip_postal,country,website,other,show_header,show_graphics,home_controller,home_controller_name,role,settings,online,assignCounter,TeamLeader,assignedStatuses,assignedGroup
		// Migrate aims_users Table.
		// Get count rows from MYSQL and SQL Server
		$num_records_mssql = get_count_rows_mssql('aims_users');
		$num_records_mysql = get_count_rows_mysql('aims_users');
		if ($num_records_mysql !== false) {
			// Check if count rows in MYSQL and SQL Server are same value Then don't migrate data Else make migration
			// And check if count rows in MYSQL equal zero then don't migrate.
			if ($num_records_mysql != 0 AND ($num_records_mssql != $num_records_mysql)) {
				$i=0;
				// Truncate table in SQL Server
				mssql_query("TRUNCATE TABLE aims_users");
				// Select all data from MYSQL
				$get_all_mysql_data = mysql_query("SELECT * FROM aims_users");
				// SET IDENTITY_INSERT [Table] ON for insert values into identity column in SQL Server.
				//mssql_query("SET IDENTITY_INSERT [aims_users] ON");
				while ($row_all_mysql_data = mysql_fetch_array($get_all_mysql_data)) {
					// replace one single quote with two single quotes
					$row_all_mysql_data['address'] = str_replace("'", "''", $row_all_mysql_data['address']);
					//$row_all_mysql_data['secret_question'] = str_replace("'", "''", $row_all_mysql_data['secret_question']);
					// Insert all data into SQL Server table
					$insert_mssql = " INSERT INTO aims_users (user_id,first_name,last_name,user_name,email,pager_email,password,office,phone,theme,
					secret_question,secret_answer,lastactive,[language],time_offset,title,address,city,state_province,zip_postal,
					country,website,other,show_header,show_graphics,home_controller,home_controller_name,role,settings,online,assignCounter,TeamLeader,assignedStatuses) VALUES (
					$row_all_mysql_data[user_id], '$row_all_mysql_data[first_name]', '$row_all_mysql_data[last_name]', '$row_all_mysql_data[user_name]', '$row_all_mysql_data[email]'
					, '$row_all_mysql_data[pager_email]', '$row_all_mysql_data[password]', '$row_all_mysql_data[office]', '$row_all_mysql_data[phone]', '$row_all_mysql_data[theme]',
					'$row_all_mysql_data[secret_question]', '$row_all_mysql_data[secret_answer]', '$row_all_mysql_data[lastactive]', '$row_all_mysql_data[language]', '$row_all_mysql_data[time_offset]', 
					'$row_all_mysql_data[title]', '$row_all_mysql_data[address]', '$row_all_mysql_data[city]', '$row_all_mysql_data[state_province]', '$row_all_mysql_data[zip_postal]',
					'$row_all_mysql_data[country]', '$row_all_mysql_data[website]', '$row_all_mysql_data[other]', '$row_all_mysql_data[show_header]', '$row_all_mysql_data[show_graphics]', 
					'$row_all_mysql_data[home_controller]', '$row_all_mysql_data[home_controller_name]', '$row_all_mysql_data[role]', '$row_all_mysql_data[settings]', '$row_all_mysql_data[online]', 
					'$row_all_mysql_data[assignCounter]','$row_all_mysql_data[TeamLeader]', '$row_all_mysql_data[assignedStatuses]') ";

				    $result = mssql_query($insert_mssql);
				    if( ! $result ) {
				    	$check_val = 1;
				    	echo $insert_mssql;
				    	// Insert into table name 'migrate_log_error'  ('id_error', 'table name', 'flag_run)
				    	//$insert_mssql = mssql_query("INSERT INTO migrate_log_error (id_error, table_name, flag_run) VALUES ($row_all_mysql_data[user_id], 'aims_users', '0')");
				    	echo "</br>XXX aims_users has not been successfully Migrated XXX ";
						break;
				    } else {
				    	$i++;
				    }
				}
				//mssql_query("SET IDENTITY_INSERT [aims_users] OFF");
				if ($check_val !== 1) {
					echo "</br>aims_users successfully migrated";
				}
			} else {
				echo "</br>aims_users already Migrated";
			}
			$num_records_mssql = get_count_rows_mssql('aims_users');
			echo " / Number rows SQL Server : ".$num_records_mssql." Number rows MYSQL : ".$num_records_mysql."</br>";
		}


		// mailtemplates id,phone,popName,mailTo,template
		// Migrate mailtemplates Table.
		// Get count rows from MYSQL and SQL Server
		$num_records_mssql = get_count_rows_mssql('mailtemplates');
		$num_records_mysql = get_count_rows_mysql('mailtemplates');
		if ($num_records_mysql !== false) {
			// Check if count rows in MYSQL and SQL Server are same value Then don't migrate data Else make migration
			// And check if count rows in MYSQL equal zero then don't migrate.
			if ($num_records_mysql != 0 AND ($num_records_mssql != $num_records_mysql)) {
				$i=0;
				// Truncate table in SQL Server
				mssql_query("TRUNCATE TABLE mailtemplates");
				// Select all data from MYSQL				
				$get_all_mysql_data = mysql_query("SELECT * FROM mailtemplates");
				// SET IDENTITY_INSERT [Table] ON for insert values into identity column in SQL Server.
				mssql_query("SET IDENTITY_INSERT [mailtemplates] ON");
				while ($row_all_mysql_data = mysql_fetch_array($get_all_mysql_data)) {
					// Insert all data into SQL Server table
					$insert_mssql = " INSERT INTO mailtemplates (id,phone,popName,mailTo,template) VALUES (
					$row_all_mysql_data[id], '$row_all_mysql_data[phone]', '$row_all_mysql_data[popName]', '$row_all_mysql_data[mailTo]', '$row_all_mysql_data[template]') ";
				    $result = mssql_query($insert_mssql);
				    if( ! $result ) {
				    	$check_val = 1;
				    	echo $insert_mssql;
				    	// Insert into table name 'migrate_log_error'  ('id_error', 'table name', 'flag_run)
				    	//$insert_mssql = mssql_query("INSERT INTO migrate_log_error (id_error, table_name, flag_run) VALUES ($row_all_mysql_data[id], 'mailtemplates', '0')");
				    	echo "</br>XXX mailtemplates has not been successfully Migrated XXX ";
						break;
				    } else {
				    	$i++;
				    }
				}
				mssql_query("SET IDENTITY_INSERT [mailtemplates] OFF");
				if ($check_val !== 1) {
					echo "</br>mailtemplates successfully migrated";
				}
			} else {
				echo "</br>mailtemplates already Migrated";
			}
			$num_records_mssql = get_count_rows_mssql('mailtemplates');
			echo " / Number rows SQL Server : ".$num_records_mssql." Number rows MYSQL : ".$num_records_mysql."</br>";
		}


		// users_online_intervals userID,online,offline,groupID
		// Migrate users_online_intervals Table.
		// Get count rows from MYSQL and SQL Server
		$num_records_mssql = get_count_rows_mssql('users_online_intervals');
		$num_records_mysql = get_count_rows_mysql('users_online_intervals');
		if ($num_records_mysql !== false) {
			// Check if count rows in MYSQL and SQL Server are same value Then don't migrate data Else make migration
			// And check if count rows in MYSQL equal zero then don't migrate.
			if ($num_records_mysql != 0 AND ($num_records_mssql != $num_records_mysql)) {
				$i=0;
				// Truncate table in SQL Server
				mssql_query("TRUNCATE TABLE users_online_intervals");
				// Select all data from MYSQL
				$get_all_mysql_data = mysql_query("SELECT * FROM users_online_intervals");
				// SET IDENTITY_INSERT [Table] ON for insert values into identity column in SQL Server.
				//mssql_query("SET IDENTITY_INSERT [users_online_intervals] ON");
				while ($row_all_mysql_data = mysql_fetch_array($get_all_mysql_data)) {
					// Insert all data into SQL Server table
					$insert_mssql = " INSERT INTO users_online_intervals (userID,online,offline,groupID) VALUES (
					$row_all_mysql_data[userID], '$row_all_mysql_data[online]', '$row_all_mysql_data[offline]', '$row_all_mysql_data[groupID]') ";
				    $result = mssql_query($insert_mssql);
				    if( ! $result ) {
				    	$check_val = 1;
				    	echo $insert_mssql;
				    	// Insert into table name 'migrate_log_error'  ('id_error', 'table name', 'flag_run)
				    	//$insert_mssql = mssql_query("INSERT INTO migrate_log_error (id_error, table_name, flag_run) VALUES ($row_all_mysql_data[userID], 'users_online_intervals', '0')");
				    	echo "</br>XXX users_online_intervals has not been successfully Migrated XXX ";
						break;
				    } else {
				    	$i++;
				    }
				}
				//mssql_query("SET IDENTITY_INSERT [users_online_intervals] OFF");
				if ($check_val !== 1) {
					echo "</br>users_online_intervals successfully migrated";
				}
			} else {
				echo "</br>users_online_intervals already Migrated";
			}
			$num_records_mssql = get_count_rows_mssql('users_online_intervals');
			echo " / Number rows SQL Server : ".$num_records_mssql." Number rows MYSQL : ".$num_records_mysql."</br>";
		}
	

		// aims_tickets_count (id,ticket_count,creation_date)
		// Migrate aims_tickets_count Table.
		// Get count rows from MYSQL and SQL Server
		$num_records_mssql = get_count_rows_mssql('aims_tickets_count');
		$num_records_mysql = get_count_rows_mysql('aims_tickets_count');
		if ($num_records_mysql !== false) {
			// Check if count rows in MYSQL and SQL Server are same value Then don't migrate data Else make migration
			// And check if count rows in MYSQL equal zero then don't migrate.
			if ($num_records_mysql != 0 AND ($num_records_mssql != $num_records_mysql)) {
				$i=0;
				// Truncate table in SQL Server
				mssql_query("TRUNCATE TABLE aims_tickets_count");
				// Select all data from MYSQL
				$get_all_mysql_data = mysql_query("SELECT * FROM aims_tickets_count");
				// SET IDENTITY_INSERT [Table] ON for insert values into identity column in SQL Server.
				//mssql_query("SET IDENTITY_INSERT [aims_tickets_count] ON");
				while ($row_all_mysql_data = mysql_fetch_array($get_all_mysql_data)) {
					// Insert all data into SQL Server table
					$insert_mssql = " INSERT INTO aims_tickets_count (id,ticket_count,creation_date) VALUES (
					$row_all_mysql_data[id], '$row_all_mysql_data[ticket_count]', '$row_all_mysql_data[creation_date]') ";
				    $result = mssql_query($insert_mssql);
				    if( ! $result ) {
				    	$check_val = 1;
				    	echo $insert_mssql;
				    	// Insert into table name 'migrate_log_error'  ('id_error', 'table name', 'flag_run)
				    	//$insert_mssql = mssql_query("INSERT INTO migrate_log_error (id_error, table_name, flag_run) VALUES ($row_all_mysql_data[id], 'aims_tickets_count', '0')");
				    	echo "</br>XXX aims_tickets_count has not been successfully Migrated XXX ";
						break;
				    } else {
				    	$i++;
				    }
				}
				//mssql_query("SET IDENTITY_INSERT [aims_tickets_count] OFF");
				if ($check_val !== 1) {
					echo "</br>aims_tickets_count successfully migrated";
				}
			} else {
				echo "</br>aims_tickets_count already Migrated";
			}
			$num_records_mssql = get_count_rows_mssql('aims_tickets_count');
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
