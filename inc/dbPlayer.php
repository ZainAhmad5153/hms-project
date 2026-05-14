<?php

namespace dbPlayer;

class dbPlayer {
    public $connection;
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "hms";
    
    public function open() {
        try {
            $this->connection = mysqli_connect($this->host, $this->username, $this->password, $this->database);
            
            if (mysqli_connect_errno()) {
                return "Can't connect to database: " . mysqli_connect_error();
            }
            
            mysqli_set_charset($this->connection, "utf8");
            return "true";
        } catch (\Exception $e) {
            return "Connection failed: " . $e->getMessage();
        }
    }
    
    public function close() {
        if ($this->connection) {
            mysqli_close($this->connection);
            $this->connection = null;
        }
    }
    
    public function getData($query) {
        if (!$this->connection) {
            return "Database connection not established";
        }
        
        try {
            $result = mysqli_query($this->connection, $query);
            
            if (!$result) {
                return "Can't execute query: " . mysqli_error($this->connection);
            }
            
            return $result;
        } catch (\Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }
    
    public function insertData($table, $data) {
        if (!$this->connection) {
            return "Database connection not established";
        }
        
        try {
            $fields = implode(", ", array_keys($data));
            $values = "'" . implode("', '", array_map(array($this, 'escape'), array_values($data))) . "'";
            
            $query = "INSERT INTO $table ($fields) VALUES ($values)";
            $result = mysqli_query($this->connection, $query);
            
            if (!$result) {
                $error = mysqli_error($this->connection);
                if (strpos($error, 'Duplicate') !== false) {
                    return "Duplicate entry error: " . $error;
                }
                return "Can't insert data: " . $error;
            }
            
            $insertId = mysqli_insert_id($this->connection);
            // For tables without AUTO_INCREMENT, mysqli_insert_id returns 0
            // even on success. Return 1 in that case so callers that check
            // ($result > 0) treat the insert as successful.
            return $insertId > 0 ? $insertId : 1;
        } catch (\Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }
    
    public function updateData($table, $keyField, $keyValue, $data) {
        if (!$this->connection) {
            return "Database connection not established";
        }
        
        try {
            $setValues = array();
            foreach ($data as $field => $value) {
                $setValues[] = "$field = '" . $this->escape($value) . "'";
            }
            $setClause = implode(", ", $setValues);
            
            $query = "UPDATE $table SET $setClause WHERE $keyField = '" . $this->escape($keyValue) . "'";
            $result = mysqli_query($this->connection, $query);
            
            if (!$result) {
                return "Can't update data: " . mysqli_error($this->connection);
            }
            
            return "true";
        } catch (\Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }
    
    public function delete($query) {
        if (!$this->connection) {
            return "Database connection not established";
        }
        
        try {
            $result = mysqli_query($this->connection, $query);
            
            if (!$result) {
                return "Can't delete data: " . mysqli_error($this->connection);
            }
            
            return "true";
        } catch (\Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }
    
    public function update($query) {
        if (!$this->connection) {
            return "Database connection not established";
        }
        
        try {
            $result = mysqli_query($this->connection, $query);
            
            if (!$result) {
                return "Can't update: " . mysqli_error($this->connection);
            }
            
            return "true";
        } catch (\Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }
    
    public function execNonQuery($query) {
        if (!$this->connection) {
            return "Database connection not established";
        }
        
        try {
            $result = mysqli_query($this->connection, $query);
            
            if (!$result) {
                return "Can't execute query: " . mysqli_error($this->connection);
            }
            
            return "true";
        } catch (\Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }
    
    public function getAutoId($prefix) {
        if (!$this->connection) {
            return "Database connection not established";
        }
        
        try {
            $checkTable = mysqli_query($this->connection, "SHOW TABLES LIKE 'auto_id'");
            if(mysqli_num_rows($checkTable) == 0) {
                $createTable = "CREATE TABLE IF NOT EXISTS auto_id (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    prefix VARCHAR(10) NOT NULL UNIQUE,
                    number INT NOT NULL DEFAULT 0,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )";
                
                if(!mysqli_query($this->connection, $createTable)) {
                    return "Error creating auto_id table: " . mysqli_error($this->connection);
                }
                
                $defaultPrefixes = ['U', 'S', 'E', 'R'];
                foreach($defaultPrefixes as $p) {
                    $insert = "INSERT IGNORE INTO auto_id (prefix, number) VALUES ('$p', 0)";
                    mysqli_query($this->connection, $insert);
                }
            }
            
            $query = "SELECT number FROM auto_id WHERE prefix = '$prefix'";
            $result = mysqli_query($this->connection, $query);
            
            if(!$result) {
                return "Error fetching auto ID: " . mysqli_error($this->connection);
            }
            
            if(mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                $currentNumber = $row['number'];
                $newNumber = $currentNumber + 1;
                
                $updateQuery = "UPDATE auto_id SET number = $newNumber WHERE prefix = '$prefix'";
                if(!mysqli_query($this->connection, $updateQuery)) {
                    return "Error updating auto ID: " . mysqli_error($this->connection);
                }
                
                $formattedId = $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
                
                return array($currentNumber, $formattedId);
            } else {
                $insertQuery = "INSERT INTO auto_id (prefix, number) VALUES ('$prefix', 1)";
                if(!mysqli_query($this->connection, $insertQuery)) {
                    return "Error inserting auto ID: " . mysqli_error($this->connection);
                }
                
                $formattedId = $prefix . "0001";
                return array(0, $formattedId);
            }
            
        } catch (\Exception $e) {
            return "Error in getAutoId: " . $e->getMessage();
        }
    }
    
    public function getAutoIdAlt($prefix) {
        if (!$this->connection) {
            return "Database connection not established";
        }
        
        try {
            $query = "SELECT userId FROM users WHERE userId LIKE '$prefix%' ORDER BY userId DESC LIMIT 1";
            $result = mysqli_query($this->connection, $query);
            
            if(!$result) {
                return "Error fetching last ID: " . mysqli_error($this->connection);
            }
            
            if(mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                $lastId = $row['userId'];
                $number = intval(substr($lastId, 1)) + 1;
                $newNumber = $number;
                $formattedId = $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
                return array($newNumber - 1, $formattedId);
            } else {
                $formattedId = $prefix . "0001";
                return array(0, $formattedId);
            }
        } catch (\Exception $e) {
            return "Error in getAutoIdAlt: " . $e->getMessage();
        }
    }
    
    public function escape($value) {
        if ($this->connection) {
            return mysqli_real_escape_string($this->connection, $value);
        }
        return addslashes($value);
    }
}
?>