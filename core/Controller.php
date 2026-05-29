<?php 

abstract class Controller {
  protected function render(string $view, array $data = []): void {
    // Converts array keys into variables for use inside the view.
    extract($data);

    // Resolves the absolute path to the view file based on the project root.
    require_once dirname(__DIR__) . "/views/$view.php";
  }

  protected function redirect(string $url): void {
    header("Location: $url");
    exit;
  }

  protected function requireAuth(): void {
    // Ensures the user is authenticated before accessing protected routes.
    // If not authenticated, redirects to the login page.
    if(!isset($_SESSION["user_id"])) {
      $this->redirect("/");
    }
  }
}

?>