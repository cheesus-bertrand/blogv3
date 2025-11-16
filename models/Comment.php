<?php
namespace App\Models;

class Comment extends CRUD 
{
	public $id;
	public $post_id;
	public $user_id;
	public $comment_text;
	public $created_at;
	
	public function create() {
		$data = [
			'post_id' => $this->post_id,
			'user_id' => $this->user_id,
			'comment_text' => $this->comment_text
		];
		
		return $this->insert('Comments', $data); 
	}

	public function read_by_post($post_id) {
		return $this->selectAllWhere('Comments', $post_id, 'post_id');
	}
	
	public function read_single($id) {
		return $this->selectId('Comments', $id, 'id'); 
	}

	public function updateComment() {
		$data = ['comment_text' => $this->comment_text];
		return $this->update('Comments', $data, $this->id, 'id');
	}

	public function deleteComment($id) {
		return $this->delete('Comments', $id, 'id');
	}
}