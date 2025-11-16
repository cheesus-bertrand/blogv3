<?php
namespace App\Models;

use PDO;
use PDOException;

class CRUD extends PDO {

	private const DB_HOST = 'localhost';
	private const DB_NAME = 'blog_db';
	private const DB_USER = 'root'; 
	private const DB_PASS = 'root'; 
	private const DB_PORT = 3306;
	private const SQL_SCRIPT_FILE = __DIR__ . '/../database/db.sql';
	
	// Constructor
	public function __construct(){
		$con = 'mysql:host=' . self::DB_HOST . ';dbname=' . self::DB_NAME . ';port=' . self::DB_PORT . ';charset=utf8';
	
		try {
			// connect
			parent::__construct($con, self::DB_USER, self::DB_PASS);
			$this->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			
		} catch (PDOException $error) {
			$errorMessage = $error->getMessage();
			$errorCode = $error->getCode();
			
			// username/password error
			if (strpos($errorMessage, 'Access denied for user') !== false) {
				die("Please update constants **DB_USER** and **DB_PASS** in models/CRUD.php");
			} 
			
			// unknown database
			else if (strpos($errorMessage, 'Unknown database') !== false) {
				
				// connect to the server
				$servercon = 'mysql:host=' . self::DB_HOST . ';port=' . self::DB_PORT . ';charset=utf8';

				try {
					$serverPDO = new PDO($servercon, self::DB_USER, self::DB_PASS);
					$serverPDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
					
					// run sql script
					$sqlScript = file_get_contents(self::SQL_SCRIPT_FILE);
					if ($sqlScript === false) {
						die("Cannot read SQL file");
					}
					$serverPDO->exec($sqlScript);
					
					// success
					die(self::DB_NAME . " created succesfully.");
					
				} catch (PDOException $serverError) {
					// failed init
					die("Server found but init failed.");
				}
			} 
			
			// other errors
			else {
				die("Cannot connect to SQL server. Please check constants **DB_HOST** et **DB_PORT** in Classe/CRUD.php");
			}
		}
	}

    public function runQuery(string $sql, array $params = []) {
        try {
            $stmt = $this->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return false;
        }
    }

	// Select all
	public function select($table, $field = 'id', $order = 'ASC') {
		$sql = "SELECT * FROM $table ORDER BY $field $order";
		$stmt = $this->query($sql);
		return $stmt->fetchAll();
	}

	// Select single row by ID
	public function selectId($table, $value, $field = 'id') {
		$sql = "SELECT * FROM $table WHERE $field = :$field";
		$stmt = $this->prepare($sql);
		$stmt->bindValue(":$field", $value);
		$stmt->execute();
		$count = $stmt->rowCount();

		if($count == 1){
			return $stmt->fetch();
		}else{
			return false;
		}
	}

	// Select multiple rows by WHERE clause
	public function selectAllWhere($table, $value, $field = 'id') {
		$sql = "SELECT * FROM $table WHERE $field = :$field";
		$stmt = $this->prepare($sql);
		$stmt->bindValue(":$field", $value);
		$stmt->execute();
		return $stmt->fetchAll(); 
	}
	
	// Insert data
	public function insert($table, $data) {
		$fieldName = implode(', ', array_keys($data));
		$fieldValue = ":".implode(', :', array_keys($data));
		$sql = "INSERT INTO $table ($fieldName) VALUES ($fieldValue)";
		$stmt = $this->prepare($sql);

		foreach($data as $key=>$value){
			$stmt->bindValue(":$key", $value);
		}
		$stmt->execute();

		return $this->lastInsertId();
	}

	public function update($table, $data, $idValue, $idColumnName) {
		$setClause = '';
		foreach($data as $key=>$value){
			$setClause .= "$key = :$key, ";
		} 
		
		$setClause = rtrim($setClause, ', ');

		$sql = "UPDATE $table SET $setClause WHERE $idColumnName = :id_value_placeholder";
		$stmt = $this->prepare($sql);
		
		foreach($data as $key=>$value){
			$stmt->bindValue(":$key", $value);
		}
		$stmt->bindValue(":id_value_placeholder", $idValue);
		$success = $stmt->execute();

		if($success){
			return true;
		}else{
			return false;
		}
	}

	// Delete data
	public function delete($table, $value, $field = 'id') {
		$sql = "DELETE FROM $table WHERE $field = :$field";
		$stmt = $this->prepare($sql);
		$stmt->bindValue(":$field", $value);

		try {
			$stmt->execute();
			return true;
		} catch (PDOException $serverError) {
			// echo $serverError;
			return false;
		}
	}
}