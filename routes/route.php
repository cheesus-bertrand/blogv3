<?php
namespace App\Routes;

class Route {
	private static $routes = [];

	public static function get($url, $controller){
		self::$routes[] = ['url' => $url, 'controller' => $controller, 'method' => 'GET'];
	}

	public static function post($url, $controller){
		self::$routes[] = ['url' => $url, 'controller' => $controller, 'method' => 'POST'];
	}

	public static function dispatch(){

		$urlPath = $_SERVER['REQUEST_URI'];
		$method = $_SERVER['REQUEST_METHOD'];

		$urlPath = strtok($urlPath, '?'); // remove query
		$basePath = trim(defined('BASE') ? BASE : '', '/');
		$cleanUrl = '/' . trim(str_replace($basePath, '', trim($urlPath, '/')), '/'); // remove base

		if (empty(trim($cleanUrl, '/')) && ($urlPath === '/' || $urlPath === $basePath . '/')) {
			$cleanUrl = '/'; // root URL
		}

		$cleanUrlSegments = array_filter(explode('/', trim($cleanUrl, '/'))); // URL parts

		foreach (self::$routes as $route) {

			$routeUrl = $route['url'];
			$routeUrlSegments = array_filter(explode('/', trim($routeUrl, '/'))); // route parts

			if (count($cleanUrlSegments) !== count($routeUrlSegments) && !str_contains($routeUrl, '{')) {
				continue; // length mismatch
			}

			$params = [];
			$match = true;

			foreach ($routeUrlSegments as $key => $routeSegment) {

				if (str_starts_with($routeSegment, '{') && str_ends_with($routeSegment, '}')) { // Parameter segment

					if (isset($cleanUrlSegments[$key])) {

						$params[] = $cleanUrlSegments[$key]; // capture parameter
					} else {
						$match = false; // segment missing
						break;
					}
				}
				else { // static segment
					if (!isset($cleanUrlSegments[$key]) || $cleanUrlSegments[$key] !== $routeSegment) {
						$match = false;
						break;
					}
				}
			}

			// match check
			if ($match && $route['method'] === $method) {

				// route matched
				$controllerSegments = explode('@', $route['controller']);
				$controllerName = 'App\\Controllers\\' . $controllerSegments[0];
				$methodName = $controllerSegments[1];

				if (class_exists($controllerName) && method_exists($controllerName, $methodName)) {
					$controllerInstance = new $controllerName();

					// call Controller
					call_user_func_array([$controllerInstance, $methodName], $params); // Invoke controller
				} else {
					http_response_code(500);
					echo "Error 500: Controller '{$controllerName}' or method '{$methodName}' not found.";
				}

				return; // Done
			}
		}

		// No route
		http_response_code(404);
		echo "404 Not Found";
	}
}