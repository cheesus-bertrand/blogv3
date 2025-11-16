<?php
namespace App\Controllers;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Providers\Validator;
use App\Providers\Auth;

class CommentController extends BaseController {

	private $commentModel;
	private $postModel;
	private $userModel;

	public function __construct() {
		parent::__construct();
		$this->commentModel = new Comment();
		$this->postModel = new Post();
		$this->userModel = new User();
	}

	public function create($post_id) {
		// Check create permission
		Auth::can('comment_create'); 
		
		$post_id = (int)$post_id;
		$post = $this->postModel->read_single($post_id);

		if (!$post) {
			return $this->redirectWithMessage('error', 'Cannot comment: Parent post not found.', '/');
		}

		$this->render('comment/create', [ 
			'title' => 'Add Comment to: ' . $post['title'],
			'post_id' => $post_id,
		]);
	}

	public function store($post_id) {
		// Check create permission
		Auth::can('comment_create'); 

		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			return $this->redirectWithMessage('error', 'Invalid request to create comment.', '/');
		}
		
		$post_id = (int)$post_id;
		$redirectPath = '/comment/create/' . $post_id;

		$validator = new Validator();
		
		$validator->field('comment_text', $_POST['comment_text'])
			->required()
			->min(3)
			->max(500);

		// Validation fails redirect
		if (!$validator->isSuccess()) {
			$error_message = implode(' ', $validator->getErrors());
			return $this->redirectWithMessage('error', $error_message, $redirectPath);
		}
		
		$this->commentModel->comment_text = htmlspecialchars($_POST['comment_text']);
		// Get user ID
		$this->commentModel->user_id = Auth::getUserId();
		$this->commentModel->post_id = $post_id;

		$newId = $this->commentModel->create();
		
		if ($newId) {
			return $this->redirectWithMessage('success', 'Comment created successfully.', '/');
		} else {
			return $this->redirectWithMessage('error', 'Error creating the comment.', $redirectPath);
		}
	}

	public function edit($id) {
		$commentId = (int) $id;
		$commentData = $this->commentModel->read_single($commentId);

		if (!$commentData) {
			return $this->redirectWithMessage('error', 'Comment not found for editing.', '/');
		}

		// PBAC edit check
		$isAuthor = (Auth::getUserId() === $commentData['user_id']);
		$userPermissions = Auth::getPermissions(); 

		$canEditAll = in_array('comment_edit_all', $userPermissions);
		$canEditOwn = in_array('comment_edit_own', $userPermissions);

		if (!$canEditAll && !($isAuthor && $canEditOwn)) {
			return $this->redirectWithMessage('error', 'You do not have permission to edit this comment.', '/');
		}
		
		$this->render('comment/edit', [
			'title' => 'Edit Comment',
			'commentData' => $commentData,
		]);
	}

	public function update($id) {
		$commentId = (int) $id; 
		$commentData = $this->commentModel->read_single($commentId);

		if (!$commentData) {
			return $this->redirectWithMessage('error', 'Comment not found for updating.', '/');
		}

		// PBAC update check
		$isAuthor = (Auth::getUserId() === $commentData['user_id']);
		$userPermissions = Auth::getPermissions(); 

		$canEditAll = in_array('comment_edit_all', $userPermissions);
		$canEditOwn = in_array('comment_edit_own', $userPermissions);

		if (!$canEditAll && !($isAuthor && $canEditOwn)) {
			return $this->redirectWithMessage('error', 'You do not have permission to update this comment.', '/');
		}

		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			return $this->redirectWithMessage('error', 'Invalid request to update comment.', '/');
		}
		
		$redirectPath = '/comment/edit/' . $commentId; // Failure redirect path

		$validator = new Validator();
		
		$validator->field('comment_text', $_POST['comment_text'] ?? '')
			->required()
			->min(3)
			->max(500);
		
		// Validation fails redirect
		if (!$validator->isSuccess()) {
			$error_message = implode(' ', $validator->getErrors());
			return $this->redirectWithMessage('error', $error_message, $redirectPath);
		}

		$this->commentModel->id = $commentId; 
		$this->commentModel->comment_text = htmlspecialchars($_POST['comment_text']);
		$this->commentModel->user_id = $commentData['user_id']; 
		
		if ($this->commentModel->updateComment()) { 
			return $this->redirectWithMessage('success', 'Comment updated successfully.', '/');
		} else {
			return $this->redirectWithMessage('error', 'Error updating the comment.', $redirectPath);
		}
	}

	public function destroy($id) {
		$commentId = (int) $id;
		$commentData = $this->commentModel->read_single($commentId);

		if (!$commentData) {
			return $this->redirectWithMessage('error', 'Comment not found for deletion.', '/');
		}

		// PBAC delete check
		$isAuthor = (Auth::getUserId() === $commentData['user_id']);
		$userPermissions = Auth::getPermissions(); 

		$canDeleteAll = in_array('comment_delete_all', $userPermissions);
		$canDeleteOwn = in_array('comment_delete_own', $userPermissions);

		if (!$canDeleteAll && !($isAuthor && $canDeleteOwn)) {
			return $this->redirectWithMessage('error', 'You do not have permission to delete this comment.', '/');
		}

		if ($this->commentModel->deleteComment($commentId)) {
			return $this->redirectWithMessage('success', 'Comment deleted successfully.', '/');
		} else {
			return $this->redirectWithMessage('error', 'Could not delete comment.', '/');
		}
	}
}