<?php
namespace App\Controllers;

use App\Providers\View;
use App\Models\User;
use App\Models\Permission;
use App\Providers\Validator;
use App\Providers\Auth;

class UserController extends BaseController {

	private $userModel;
	private $permissionModel;

	public function __construct(){
		parent::__construct();
		
		// Require user view
		Auth::can('user_view');
		
		$this->userModel = new User();
		$this->permissionModel = new Permission();
	}

	/*
	public function index(){
        // user manager

		// Fetch all users
		$users = $this->userModel->read_all();
		
		// Pass users to view
		return $this->render('user/index', [
			'users' => $users,
			'current_user_id' => Auth::getUserId()
		]);
	}
*/
	/** Display creation form. */
	public function create(){
		// Require user create
		Auth::can('user_create'); 

		// Fetch all permissions
		$permissions = $this->permissionModel->read_all();
		
		return $this->render('user/create', ['permissions' => $permissions]); // Render form
	}

	/** Handle creation submission. */
	public function store($data){
		// Require user create
		Auth::can('user_create');
		
		$validator = new Validator;
		$validator->field('name', $data['name'])->min(2)->max(50);
		$validator->field('username', $data['username'])->required()->max(50)->unique('User', ['username']); 
		$validator->field('password', $data['password'])->min(6)->max(20);
		$validator->field('email', $data['email'])->required()->max(50)->email()->unique('User', ['email']);
		$validator->field('privilege_id', $data['privilege_id'], 'privilege')->required()->int();

		if($validator->isSuccess()){
			$this->userModel->username = $data['username'];
			$this->userModel->email = $data['email'];
			$this->userModel->privilege_id = $data['privilege_id'];
			
			$this->userModel->password = $this->userModel->hashPassword($data['password']);
			
			$insert = $this->userModel->create();
			
			if($insert){
				return $this->redirectWithMessage('success', 'User created successfully.', 'user');
			}else{
				return $this->render('error', ['message' => 'Database insertion failed.']); // Show error
			}

		}else{
			$errors = $validator->getErrors();
			// Re-fetch permissions
			$permissions = $this->permissionModel->read_all();
			
			return $this->render('user/create', [
				'errors' => $errors, 
				'permissions' => $permissions, // Pass permissions
				'user' => $data
			]);
		}
	}

	public function edit($id){
		$target_user_id = (int) $id;

		$user = $this->userModel->read_single($target_user_id);
		if (!$user) {
			return $this->redirectWithMessage('error', 'User not found.', 'user'); // User not found
		}

		// Security: check ownership
		$current_user_id = Auth::getUserId();
		$is_editing_self = ($target_user_id === $current_user_id);

		if (!Auth::can('user_edit_all') && !($is_editing_self && Auth::can('user_edit_own'))) {
			return $this->redirectWithMessage('error', 'Permission denied.', 'user'); // Permission denied
		}

		// Fetch all permissions
		$permissions = $this->permissionModel->read_all();
		
		return $this->render('user/edit', ['user' => $user, 'permissions' => $permissions]); // Render edit form
	}

	public function update($data){
		$target_user_id = (int) ($data['id'] ?? 0);
		
		// Load existing user
		$user = $this->userModel->read_single($target_user_id);
		if (!$user) {
			return $this->redirectWithMessage('error', 'User not found.', 'user'); // User not found
		}

		// Security: check ownership
		$current_user_id = Auth::getUserId();
		$is_editing_self = ($target_user_id === $current_user_id);

		if (!Auth::can('user_edit_all') && !($is_editing_self && Auth::can('user_edit_own'))) {
			return $this->redirectWithMessage('error', 'Permission denied.', 'user'); // Permission denied
		}
		
		$validator = new Validator;
		$validator->field('id', $target_user_id)->required()->int(); 
		$validator->field('username', $data['username'])->required()->max(50); 
		$validator->field('email', $data['email'])->required()->max(50)->email();
		
		// Validate privilege ID
		if (Auth::can('user_edit_all')) {
			$validator->field('privilege_id', $data['privilege_id'], 'privilege')->required()->int();
		}

		if($validator->isSuccess()){
			$this->userModel->id = $target_user_id;
			$dataUpdate = [
				'username' => $data['username'],
				'email' => $data['email'],
			];
			
			// Only update privilege
			if (Auth::can('user_edit_all')) {
				$dataUpdate['privilege_id'] = $data['privilege_id'];
			}
			
			// Handle password change
			if (!empty($data['password'])) {
				$dataUpdate['password'] = $this->userModel->hashPassword($data['password']); // Hash new password
			}
			
			$update = $this->userModel->updateUser($dataUpdate);
			
			if($update){
				return $this->redirectWithMessage('success', 'User updated successfully.', 'user');
			}else{
				return $this->redirectWithMessage('error', 'Update failed.', 'user'); // Update failed
			}
		}else{
			$errors = $validator->getErrors();
			// Re-fetch permissions
			$permissions = $this->permissionModel->read_all();
			
			return $this->render('user/edit', [
				'errors' => $errors, 
				'permissions' => $permissions, // Pass permissions
				'user' => array_merge($user, $data)
			]);
		}
	}

	public function delete($id){
		$target_user_id = (int) $id;

		// Enforce delete permission
		Auth::can('user_delete');

		// Check user exists
		$user = $this->userModel->read_single($target_user_id);
		if (!$user) {
			return $this->redirectWithMessage('error', 'User not found.', 'user'); // User not found
		}
		
		$delete = $this->userModel->deleteUser($target_user_id);
		
		if($delete){
			return $this->redirectWithMessage('success', 'User deleted successfully.', 'user');
		}else{
			return $this->redirectWithMessage('error', 'User deletion failed.', 'user'); // Deletion failed
		}
	}
}