<?php 

class Router {
  private array $routes = [];

  public function get(string $path, string $controller, string $method): void {
    // Registers a route for HTTP GET requests
    // Maps URL path to a controller class and method
    $this->routes["GET"][$path] = [$controller, $method];
  }

  public function post(string $path, string $controller, string $method): void {
    // Registers a route for HTTP POST requests
    // Maps URL path to a controller class and method
    $this->routes["POST"][$path] = [$controller, $method];
  }

  public function dispatch(): void {
    $method = $_SERVER["REQUEST_METHOD"];

    // Extracts the path without query parameters (?id=1, etc.)
    $path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

    if (isset($this->routes[$method][$path])){
      [$controllerName, $action] = $this->routes[$method][$path];

      // Manually loads the controller file (no autoloader used in this project)
      require_once dirname(__DIR__) . "/controllers/$controllerName.php";
      $ctrl = new $controllerName();
      $ctrl->$action();
    } else {
      http_response_code(404);
      echo "404 Not Found";
    }
  }
}

?>