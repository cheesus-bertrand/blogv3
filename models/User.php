<?php
namespace App\Models;

class User extends CRUD 
{
	public $id;
	public $username;
	public $email;
	public $password;
	public $created_at;
	
	public function create() {
		$data = [
			'username' => $this->username,
			'email' 	=> $this->email,
			'password' => $this->password
		];
		
		return $this->insert('Users', $data); 
	}
	
	public function read_all() {
		return $this->select('Users', 'username', 'ASC'); 
	}
	
	public function read_single($id) {
		return $this->selectId('Users', $id, 'id'); 
	}

	public function updateUser() {
		$data = [
			'username' => $this->username,
			'email' 	=> $this->email
		];
		
		return $this->update('Users', $data, $this->id, 'id');
	}

	public function deleteUser($id) {
		return $this->delete('Users', $id, 'id');
	}

	public function find_by_email($email) {
		return $this->selectId('Users', $email, 'email');
	}
	
	public function find_by_username($username) {
		return $this->selectId('Users', $username, 'username');
	}

	public function hashPassword($password) {
		return password_hash($password, PASSWORD_DEFAULT);
	}

	public function getUserPermissions($userId) {
		$sql = "
			SELECT 
				p.name 
			FROM 
				User_Permissions up
			JOIN 
				Permissions p ON up.permission_id = p.id
			WHERE 
				up.user_id = ?
		";
		$results = $this->runQuery($sql, [$userId]);
		
		$permissions = [];
		if ($results) {
			foreach ($results as $row) {
				$permissions[] = $row['name'];
			}
		}
		
		return $permissions;
	}

	public function verifyPassword($password, $hash) {
		return password_verify($password, $hash);
	}
}