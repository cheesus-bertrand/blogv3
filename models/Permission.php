<?php
namespace App\Models;

class Permission extends CRUD 
{
	public $id;
	public $name;
	public $description;
	
	public function read_all() {
		return $this->select('Permissions', 'name', 'ASC'); 
	}
	
	public function read_single($id) {
		return $this->selectId('Permissions', $id, 'id'); 
	}
}