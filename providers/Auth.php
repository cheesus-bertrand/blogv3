<?php
namespace App\Providers;

use App\Models\User;
use App\Providers\View;

class Auth {

	public static function session() {
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}
		
		// Check session fingerprint
		if (isset($_SESSION['fingerPrint']) && 
			$_SESSION['fingerPrint'] == md5($_SERVER['HTTP_USER_AGENT'].$_SERVER['REMOTE_ADDR'])) {
			
			// Load permissions if missing
			if (isset($_SESSION['user_id']) && !isset($_SESSION['permissions'])) {
				$userModel = new User();
				$_SESSION['permissions'] = $userModel->getUserPermissions($_SESSION['user_id']);
			}
			return true;
			
		} else {
			// Security check failed
			if (isset($_SESSION['user_id'])) {
				session_destroy(); // Destroy session
				
				// Force redirect to login
				$_SESSION['message'] = [
					'type' => 'error', 
					'text' => 'Session security check failed. Please log in again.'
				];
				View::redirect('login');
				exit();
			}
			
			// Guest visitor allowed
			return false;
		}
	}

	public static function can(string $permission) {
		self::session(); // Run session check

		// Check if authenticated
		if (!isset($_SESSION['user_id'])) {
			// Not authenticated redirect
			$_SESSION['message'] = [
				'type' => 'error', 
				'text' => 'You must be logged in to access this page.'
			];
			View::redirect('login');
			exit(); 
		}

		// Check permissions array
		if (!isset($_SESSION['permissions']) || !in_array($permission, $_SESSION['permissions'])) {
			// Permission denied redirect
			$_SESSION['message'] = [
				'type' => 'error', 
				'text' => 'You do not have the required permission (' . $permission . ') to perform this action.'
			];
			View::redirect(''); // Redirect home
			exit(); 
		}
		
		return true; // Permission granted
	}

	public static function isLoggedIn() {
		self::session();

		return isset($_SESSION['user_id']);
	}
	
	public static function getPermissions() {
		self::session();
		return $_SESSION['permissions'] ?? []; // Return permissions array
	}

	public static function getUserId() {
		self::session();
		return $_SESSION['user_id'] ?? null;
	}

	public static function getUsername() {
		self::session();
		return $_SESSION['username'] ?? null;
	}

	public static function logout() {
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}
		
		session_destroy();
		return View::redirect(''); 
	}
}