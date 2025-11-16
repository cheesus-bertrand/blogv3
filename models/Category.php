<?php
namespace App\Models;

class Category extends CRUD 
{
	public $id;
	public $name;
	
	public function create() {
		$data = ['name' => $this->name];
		return $this->insert('categories', $data); 
	}

	public function read_all() {
		return $this->select('categories', 'name', 'ASC'); 
	}
	
	public function read_single($id) {
		return $this->selectId('categories', $id, 'id'); 
	}

	public function updateCategory() {
		$data = ['name' => $this->name];
		return $this->update('categories', $data, $this->id, 'id');
	}

	public function deleteCategory($id) {
		return $this->delete('categories', $id, 'id');
	}
}