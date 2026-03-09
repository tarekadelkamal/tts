<?php
/**
 * Controller page for OneOrZero security management
 *
 * License Pending: All distribution and use is forbidden until the final license
 * has been applied.
 *
 * Contact info@oneorzero.com for more information
 */

class DB {
    /**
     * DB::connect()
     *
     * Open a connection to a MySQL Server
     *
     * @param mixed $dsn String containing connection information in DSN format
     * @return Returns database link resource
     */
    public static function connect($dsn)
    {
        // Remove white spaces
        // $dsn = preg_replace('@([\r\n])[\s]+@', '' , $dsn);
        // Seperate the DSN parameters as this is not an odbc based connection
        $dsnArray = explode(';', $dsn);
        // Load each parameter as a connection array key and value
        foreach($dsnArray as $a) {
            // Remove [
            $a = str_replace('[', '', $a);
            // Remove ]
            $a = str_replace(']', '', $a);
            // Remove {
            $a = str_replace('{', '', $a);
            // Remove {
            $a = str_replace('{', '', $a);
            // Create array entry
            $connInfo = explode('=', $a);
            $connArray[$connInfo[0]] = $connInfo[1];
        }
        // connect to mysql
        if ($connArray['Port'] == '') {
            $connArray['Port'] = 3306;
        }
        $link = mysql_connect($connArray['Server'] . ':' . $connArray['Port'], $connArray['UID'] , $connArray['PWD'])
        or print("Could not connect to mysql server: " . mysql_error($link)."<br>");
        // connect to the database
        mysql_select_db($connArray['Database'], $link)
        or print("Database: database not found<br>");
        // return link resource id for other public static functions
        return $link;
    }

    /**
     * DB::query()
     *
     * Send a MySQL query
     *
     * @param mixed $sql SQL statement
     * @param mixed $dsn String containing connection information in DSN format
     * @param mixed $debug Shows executed SQL in browser for debugging
     * @return Returns result set
     */
	public function saveQueries($sql)
	{
	 //echo 'QUERY='.$_SERVER['QUERY_STRING'].'<br>';
	 //echo 'IP='.$_SERVER['REMOTE_ADDR'].'<br>';
	 //echo 'time='.time().'<br>';
	 //$sqlUser = "SELECT first_name, last_name, user_name FROM " . OOZ_SET_TABLE_PREFIX . "users WHERE user_id = '" . $_SESSION['access_user_id'] . "'";
	 //$resultUser = mysql_query($sqlUser);
 	 //$rowUser = mysql_fetch_array($resultUser);
	 //echo $row['user_name'];
	 //echo $sql.'<br>';
	 //if (preg_match("/\bFROM aims_items\b/", $sql))
	 //{
	  //echo "INSERT INTO aims_saved_queries (id, user_name, query_time, `query`, page, ip) VALUES (NULL, '".$row["user_name"]."', '".time()."', '".addslashes($sql)."', '".addslashes($_SERVER['QUERY_STRING'])."','".$_SERVER['REMOTE_ADDR']."')<br><br>";
	  //mysql_query("INSERT INTO aims_saved_queries (id, user_name, query_time, `query`, page, ip) VALUES (NULL, '".$rowUser["user_name"]."', '".time()."', '".addslashes($sql)."', '".addslashes($_SERVER['QUERY_STRING'])."','".$_SERVER['REMOTE_ADDR']."')");
	  
	 //} 
	} 
	
    public static function query($sql, $dsn, $showSQL = '')
    {
        // Estabilish a link with the database
        $link = DB::connect($dsn);
        // Application sets the DEBUGGING constant
        if ($showSQL == 'Yes') {
            echo $sql . "<br>";
        }
        // Get result
        $result = mysql_query($sql, $link)
        or print("Invalid query: " . mysql_error().' <br>Error Number: '.mysql_errno()."<br>Query Syntax: ".$sql);
        // Return result
		DB::saveQueries($sql);
        return $result;
    }

    /**
     * DB::fetchArray()
     *
     * Fetch a result row as an associative array, a numeric array, or both
     *
     * @param mixed $result Result set required to return array
     * @return Returns an associative and numeric array
     */
    public static function fetchArray($result)
    {
        // create an array called $row
        $row = mysql_fetch_array($result);
        // return the array $row or false if none found
        return $row;
    }
        /**
     * DB::result()
     *
     * Return first result from result array
     *
     * @param mixed $result Result set required to return array
     * @return First Result
     */
    public static function firstResult($result)
    {
        // create an array called $row
        $result = mysql_result($result,0);
        // return the array $row or false if none found
        return $result;
    }
    /**
     * DB::numRows()
     *
     * Get number of rows in result
     *
     * @param mixed $result Result set required to return array
     * @return Returns the numbers of rows in a result set
     */
    public static function numRows($result)
    {
        // determine row count
        $numRows = mysql_num_rows($result);
        // return the row count or false if none foune
        return $numRows;
    }
    /**
     * DB::newID()
     *
     * Get a new id for a column without having to use autoincrement
     *
     * @param mixed $tableName Table name
     * @param mixed $columnName Column name to fetch highest value from
     * @param mixed $condition Additonal condition
     * @return Returns new id
     */
    public static function newID($tableName, $columnName, $condition = '')
    {
        $sql = "SELECT MAX(" . $columnName . ") FROM " . $tableName . " " . $condition;
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $row = DB::fetchArray($result);
        return $row[0] + 1;
    }
    /**
     * Creates an insert statement
     *
     * @param string $tableName Name of table to insert into
     * @param string $columnArray Array contianing column names and associated values
     * @return Returns an formatted insert statement
     */
    public static function sqlInsert($tableName, $columnArray)
    {
        // Open statement
        $sql1 = "INSERT INTO $tableName (";
        $sql2 = " VALUES (";
        $otherColumns = false;
        foreach($columnArray as $key => $value) {
            if ($otherColumns == true) {
                // Output other columns and values
                $sql1 .= ", " . $key;
                $sql2 .= ", '$value'";
            } else {
                // Output first column and value
                $sql1 .= $key;
                $sql2 .= "'$value'";
                $otherColumns = true;
            }
        }
        // Close statement and return formatted insert query
        return $sql1 . ")" . $sql2 . ")";
    }

    /**
     * Takes $column array and uses the key as the column name and the value
     * to update the column
     *
     * @param string $tableName Name of table to update
     * @param string $columnArray Associative array contianing column names and associated values
     * @param string $condition Update condition
     * @return Returns a formatted update statement
     */
    public static function sqlUpdate($tableName, $columnArray, $condition)
    {
        // Open statement
        $sql = "UPDATE $tableName ";
        $otherColumns = false;
        foreach($columnArray as $key => $value) {
        	$value = mysql_real_escape_string($value);
            if ($otherColumns == true) {
                // Output other columns and values
                $sql .= ", $key = '$value'";
            } else {
                // Output first column and value
                $sql .= "SET $key = '$value'";
                $otherColumns = true;
            }
        }
        // Close statement and return formatted update query
        return $sql .= ' ' . $condition;
    }
    /**
     * Takes a condition and deletes rows
     *
     * @param string $tableName Name of table to remove rows from
     * @param string $condition Delete condition
     * @return Returns a formatted update statement
     */
    public static function sqlDelete($tableName, $condition)
    {
        // Open statement
        $sql = "DELETE FROM $tableName ";
        // Close statement and return formatted update query
        return $sql .= ' ' . $condition;
    }
    /**
     * Takes a condition and builds a select statement
     *
     * @param string $tableName Name of table to insert into
     * @param string $columnArray Array contianing column names and associated values
     * @param string $condition Additional conditions such as WHERE, ORDER By etc
     * @return Returns an formatted update statement
     */
    public static function sqlSelect($tableName, $columnArray, $condition = '')
    {
        // Open statement
        $sql1 = "SELECT ";
        $otherColumns = false;
        foreach($columnArray as $value) {
        	$value = mysql_real_escape_string($value);
            if ($otherColumns == true) {
                // Output other columns and values
                $sql1 .= ", $value";
            } else {
                // Output first column and value
                $sql1 .= "$value";
                $otherColumns = true;
            }
        }
        // Add a space to the beginning of the condition
        $sql2 = '';
        if ($condition != '') {
            $sql2 = ' ' . $condition;
        }
        // Close statement and return formatted select query
		DB::saveQueries($sql1 . ' FROM ' . $tableName . $sql2);
        return $sql1 . ' FROM ' . $tableName . $sql2;
    }
    /**
     * Builds a single item array from SQL code
     *
     * @param string $sql SQL code
     * @param string $frameworkPath Framework path
     * @param string $dbType Database type
     * @param string $dsn SQL connection information
     * @param string $OOZ_SET_DEBUG_MODE SQL debugging
     * @return mixed Array containing item fetched from database or false if none
     */
    public static function buildArray ($sql, $dsn, $debugMode)
    {
        // Fetch required class
        $result = DB::query($sql, $dsn, $debugMode);
        while ($row = DB::fetchArray($result)) {
            $array[] = $row[0];
        }
        if (isset($array)) {
        	return $array;
        }else{
			return false;
		}
    }
    /**
     * Creates sql to build a new table
     *
     * @param string $tableName Tables name
     * @param array $tableArray Associative array containing column name as key, and column configuration as value i.e. int(15) NOT NULL
     * @param array $indexArray Associative array containing index name as key, and index type as value i.e. PRIMARY
     * @return string $sql SQL statement
     */
    public static function sqlCreateTable ($tableName, $tableArray, $indexArray)
    {
        // Return SQL to build a new table
        $sql .= "CREATE TABLE $tableName (";
        $i = 0;
        foreach ($tableArray as $key => $value) {
            if ($i == 0) {
                $sql .= "$key $value";
            } else {
                $sql .= ",$key $value";
            }
            $i++;
        }
        if (is_array($indexArray)) {
            foreach ($indexArray as $key => $value) {
                if ($value == 'PRIMARY') {
                    $sql .= ",$value KEY ($key)"; // Normal primary key
                } else {
                    $sql .= ",$value KEY $key ($key)"; //Handle unique key with name
                }
            }
        }
        $sql .= ")";

        return $sql;
    }
    /**
     * Routine looks up a table and possible records for a particular record and if found
     * returns true otherwise returns false
     *
     * @param string $tableName Tables name
     * @param string $condition Condition including WHERE statement and details as to what needs to be found
     * @return boolean true if record found and false if not found
     */
    public static function sqlLookup($tableName, $condition = '', $dsn, $showSQL = '') {
        // Open statement
        $sql = "SELECT count(*) FROM " . $tableName;
        // Add a space to the beginning of the condition
        if ($condition != '') {
            $sql .= ' ' . $condition;
        }
        // Estabilish a link with the database
        $link = DB::connect($dsn);
        // Application sets the DEBUGGING constant
        if ($showSQL == 'Yes') {
            echo $sql . "<br>";
        }
        // Get result
        
        $result = DB::fetchArray(mysql_query($sql, $link))
        or print("Invalid query: " . mysql_error().' <br>Error Number: '.mysql_errno()."<br>Query Syntax: ".$sql);
        if ($result[0] > 0) {
        	return true;
        } else {
        	return false;
        }
        
    }
}

?>
