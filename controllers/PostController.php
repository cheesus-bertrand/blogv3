<?php
namespace App\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\User;
use App\Providers\Validator;
use App\Providers\Auth;

class PostController extends BaseController {

	private $postModel;
	private $categoryModel;
	private $userModel;

	public function __construct() {
		parent::__construct();
		
		$this->postModel = new Post();
		$this->categoryModel = new Category();
		$this->userModel = new User();
	}

	public function store() {
		// PBAC create check
		Auth::can('post_create'); 

		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			return $this->redirectWithMessage('error', 'Invalid request to create post.', '/');
		}

		$validator = new Validator();
		
		// Get POST data
		$data = $_POST;
		
		$validator->field('title', $data['title'])
			->required()
			->min(5)
			->max(255);

		$validator->field('content', $data['content'])
			->required();
			
		
		$validator->field('category_id', $data['category_id'], 'Category ID')
			->required()
			->int();
		
		if (!$validator->isSuccess()) {
			return $this->redirectWithMessage(
				'error',
				implode(' ', $validator->getErrors()),
				'/' // Redirect on error
			);
		}

		// Sanitize set properties
		$this->postModel->title = htmlspecialchars($data['title']);
		$this->postModel->content = htmlspecialchars($data['content']);
		
		// Get auth user ID
		$this->postModel->user_id = Auth::getUserId();
		
		$this->postModel->category_id = (int)$data['category_id'];

		$newId = $this->postModel->create();
		
		if ($newId) {
			return $this->redirectWithMessage('success', 'Article created successfully.', '/');
		} else {
			return $this->redirectWithMessage('error', 'Error creating the article.', '/');
		}
	}

	public function edit($id) {
		$postId = (int) $id;
		$postData = $this->postModel->read_single($postId);

		if (!$postData) {
			return $this->redirectWithMessage('error', 'Article not found for editing.', '/');
		}

		// PBAC edit check
		$isAuthor = (Auth::getUserId() === $postData['user_id']);
		$userPermissions = Auth::getPermissions();
		$canEditAll = in_array('post_edit_all', $userPermissions);
		$canEditOwn = in_array('post_edit_own', $userPermissions);

		// Deny if unauthorized
		if (!$canEditAll && !($isAuthor && $canEditOwn)) {
			return $this->redirectWithMessage('error', 'You do not have permission to edit this article.', '/');
		}

		$allCategories = $this->categoryModel->read_all();
		$allUsers = $this->userModel->read_all();

		$this->render('post/edit', [
			'title' => 'Edit Post: ' . $postData['title'],
			'postData' => $postData,
			'allUsers' => $allUsers,
			'allCategories' => $allCategories,
		]);
	}

	public function update($id) {
		$postId = (int) $id;
		$postData = $this->postModel->read_single($postId);

		if (!$postData) {
			return $this->redirectWithMessage('error', 'Article not found for updating.', '/');
		}

		// PBAC update check
		$isAuthor = (Auth::getUserId() === $postData['user_id']);
		$userPermissions = Auth::getPermissions();
		$canEditAll = in_array('post_edit_all', $userPermissions);
		$canEditOwn = in_array('post_edit_own', $userPermissions);

		// Deny if unauthorized
		if (!$canEditAll && !($isAuthor && $canEditOwn)) {
			return $this->redirectWithMessage('error', 'You do not have permission to update this article.', '/');
		}
		
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			return $this->redirectWithMessage('error', 'Invalid request to update post.', '/');
		}
		
		$validator = new Validator();
		$data = $_POST;
		
		// Validation logic
		$validator->field('title', $data['title'])
			->required()
			->min(5)
			->max(255);

		$validator->field('content', $data['content'])
			->required();
			
		$validator->field('category_id', $data['category_id'], 'Category ID')
			->required()
			->int();
		
		if (!$validator->isSuccess()) {
			return $this->redirectWithMessage(
				'error',
				implode(' ', $validator->getErrors()),
				'/post/edit/' . $postId
			);
		}

		$this->postModel->id = $postId; 
		$this->postModel->title = htmlspecialchars($data['title']);
		$this->postModel->content = htmlspecialchars($data['content']);
		
		// The author ID is locked to the original author (no spoofing or admin change allowed)
		$this->postModel->user_id = $postData['user_id']; 

		$this->postModel->category_id = (int)$data['category_id'];

		if ($this->postModel->updatePost()) { 
			return $this->redirectWithMessage('success', 'Article updated successfully.', '/');
		} else {
			// Show error
			return $this->redirectWithMessage('error', 'Error updating the article.', '/post/edit/' . $postId);
		}
	}

	public function destroy($id) {
		$postId = (int) $id;
		$postData = $this->postModel->read_single($postId);

		if (!$postData) {
			return $this->redirectWithMessage('error', 'Article not found for deletion.', '/');
		}
		
		// PBAC delete check
		$isAuthor = (Auth::getUserId() === $postData['user_id']);
		$userPermissions = Auth::getPermissions(); 

		$canDeleteAll = in_array('post_delete_all', $userPermissions);
		$canDeleteOwn = in_array('post_delete_own', $userPermissions);

		// Deny if unauthorized
		if (!$canDeleteAll && !($isAuthor && $canDeleteOwn)) {
			return $this->redirectWithMessage('error', 'You do not have permission to delete this article.', '/');
		}

		if ($this->postModel->deletePost($postId)) {
			return $this->redirectWithMessage('success', 'Article deleted successfully.', '/');
		} else {
			return $this->redirectWithMessage('error', 'Could not delete post.', '/');
		}
	}
}