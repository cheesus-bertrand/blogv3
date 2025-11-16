<?php
namespace App\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use App\Providers\Auth;

class ActivityLogController extends BaseController {

	private $activityLogModel;
	private $userModel;

	public function __construct() {
		parent::__construct();

		// PBAC check
		Auth::can('activity_log_view'); 

		$this->activityLogModel = new ActivityLog();
		$this->userModel = new User();
	}

	public function index() {
		// Get activity logs
		$logs = $this->activityLogModel->read_all();
		
		// Get all users
		$users = $this->userModel->read_all();

		$this->render('activitylog/index', [ // Show log view
			'title' => "System Activity Log",
			'logs' => $logs,
			'users' => $users
		]);
	}
}