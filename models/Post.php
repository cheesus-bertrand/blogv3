<?php
namespace App\Models;

class Post extends CRUD 
{
	public $id;
	public $user_id;
	public $category_id;
	public $title;
	public $content;
	public $created_at;
	
	public function create() {
		$data = [
			'user_id'     => $this->user_id,
			'category_id' => $this->category_id,
			'title'       => $this->title,
			'content'     => $this->content
		]; 
		return $this->insert('Posts', $data); 
	}

	public function read_all() {
		return $this->select('Posts', 'created_at', 'DESC'); 
	}
	
	public function read_single($id) {
		return $this->selectId('Posts', $id, 'id'); 
	}

	public function updatePost() {
		$data = [
			'user_id'     => $this->user_id,
			'category_id' => $this->category_id,
			'title'       => $this->title,
			'content'     => $this->content
		];
		return $this->update('Posts', $data, $this->id, 'id');
	}

	public function deletePost($id) {
		return $this->delete('Posts', $id, 'id');
	}
}