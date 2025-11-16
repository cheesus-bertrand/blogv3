<?php
namespace App\Controllers;

use App\Providers\View;
use App\Models\ActivityLog; 
use App\Providers\Auth;

class BaseController 
{
	private $activityLogModel;

	public function __construct() {
		// Run session check
		Auth::session(); 

		// Log current activity
		$this->activityLogModel = new ActivityLog();
		$this->logActivity(); 
	}

	protected function logActivity() {
		// Get user ID
		$userId = Auth::getUserId();
		// Get username
		$username = Auth::getUsername();

		$this->activityLogModel->user_id = $userId;
		
		// Set username or 'Visitor'
		$this->activityLogModel->username = $username ?? 'Visitor'; 
		
		// Get IP address
		$this->activityLogModel->ip_address = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
		
		// Log visited URI
		$this->activityLogModel->page_visited = $_SERVER['REQUEST_URI'] ?? '/';
		
		// Create log entry
		$this->activityLogModel->create();
	}

	protected function checkSessionMessage() {
		if (isset($_SESSION['message'])) {
			$message = $_SESSION['message'];
			unset($_SESSION['message']);
			return $message;
		}
		return null;
	}
	
	protected function redirectWithMessage($type, $text, $location) {
		$_SESSION['message'] = [
			'type' => $type, 
			'text' => $text
		];
		
		View::redirect(ltrim($location, '/'));
		exit();
	}

	protected function render(string $template, array $data = []) {
		// Merge flash message
		$message = $this->checkSessionMessage();
		if ($message) {
			$data['message'] = $message;
		}

		// Inject Auth data
		$data['auth'] = [
			'is_logged_in' => Auth::isLoggedIn(),
			'user_id' => Auth::getUserId(),
			'username' => Auth::getUsername(),
			'permissions' => Auth::getPermissions()
		];

		// Delegate rendering
		View::render($template, $data);
	}
}