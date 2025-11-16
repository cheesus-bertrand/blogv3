<?php
namespace App\Controllers;

use App\Providers\View;
use App\Providers\Validator;
use App\Providers\Auth;
use App\Models\User;

class AuthController extends BaseController {

	private $userModel;

	public function __construct() {
		// Don't call parent constructor
		$this->userModel = new User();
	}

	public function index() {
		// Check if logged in
		if (Auth::isLoggedIn()) {
			return View::redirect('/');
		}

		$message = $this->checkSessionMessage(); 

		$this->render('auth/login', [
			'title' => 'Login',
			'message' => $message,
			'data' => $_SESSION['temp_data'] ?? []
		]);
		
		// Clear temp data
		unset($_SESSION['temp_data']);
	}

	public function store() {
		$data = $_POST;
		// Check if logged in
		if (Auth::isLoggedIn()) {
			return View::redirect('/');
		}
		
		$validator = new Validator;
		$validator->field('username', $data['username'], 'Username')->required()->max(50);
		$validator->field('password', $data['password'], 'Password')->required()->max(20);

		if(!$validator->isSuccess()){
			$_SESSION['temp_data'] = $data;
			return $this->redirectWithMessage('error', implode(' ', $validator->getErrors()), 'login');
		}

		// Find user by username
		$user = $this->userModel->find_by_username($data['username']);

		// Verify password
		$userArray = $user ? (array) $user : false;

		if ($userArray && $this->userModel->verifyPassword($data['password'], $userArray['password'])) {
			
			// Start session if needed
			if (session_status() === PHP_SESSION_NONE) {
				session_start();
			}
			
			$_SESSION['user_id'] = $userArray['id'];
			$_SESSION['username'] = $userArray['username'];
			
			// Fetch user permissions
			$permissions = $this->userModel->getUserPermissions($userArray['id']);
			$_SESSION['permissions'] = $permissions;
			
			// Generate session fingerprint
			$_SESSION['fingerPrint'] = md5($_SERVER['HTTP_USER_AGENT'].$_SERVER['REMOTE_ADDR']);
			
			// Login successful
			return $this->redirectWithMessage('success', 'You are logged in!', '/');
			
		} else {
			// Login failed
			$_SESSION['temp_data'] = $data;
			return $this->redirectWithMessage('error', 'Invalid username or password.', 'login');
		}
	}
	
	public function logout() {
		// Handle logout logic
		Auth::logout();
	}
}