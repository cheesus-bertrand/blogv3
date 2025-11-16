<?php
namespace App\Models;

class ActivityLog extends CRUD 
{
	public $user_id;
	public $username;
	public $ip_address;
	public $page_visited;
	
	public function create() {
		$data = [
			'user_id' => $this->user_id, 
			'username' => $this->username,
			'ip_address' => $this->ip_address,
			'page_visited' => $this->page_visited
		];
		
		return $this->insert('Activity_Log', $data); 
	}
	
	public function read_all() {
		return $this->select('Activity_Log', 'timestamp', 'DESC'); 
	}
}