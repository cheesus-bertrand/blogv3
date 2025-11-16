<?php
namespace App\Controllers;

use App\Models\Post; 
use App\Models\User;
use App\Models\Category;
use App\Models\Comment;

class HomeController extends BaseController
{
	private $postModel;
	private $userModel;
	private $categoryModel;
	private $commentModel;

	public function __construct() {
		parent::__construct(); // Ensures BaseController logic (like logging) runs
		$this->postModel = new Post();
		$this->userModel = new User();
		$this->categoryModel = new Category();
		$this->commentModel = new Comment();
	}

	public function index() {
		// All models are now available via $this->modelName
		$posts = $this->postModel->read_all();
		$users = $this->userModel->read_all();
		$categories = $this->categoryModel->read_all();
		
		$userLookup = array_column($users, 'username', 'id');
		$categoryLookup = array_column($categories, 'name', 'id');

		foreach ($posts as $key => $post) {
			$posts[$key]['comments'] = $this->commentModel->read_by_post($post['id']);
		}
		
		$this->render('home/index', [ 
			'title' => "Bienvenue sur le Blog MVC",
			'posts' => $posts, 
			'userLookup' => $userLookup,
			'categoryLookup' => $categoryLookup,
			'users' => $users,
			'categories' => $categories,
		]);
	}
}