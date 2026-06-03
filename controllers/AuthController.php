<?php 

require_once dirname(__DIR__) . "/core/Controller.php";
require_once dirname(__DIR__) . "/models/User.php";

class AuthController extends Controller {
  public function showLogin(): void {
    // Redirect authenticated users to the dashboard instead of showing the login form again.
    if(isset($_SESSION["user_id"])){
      $this->redirect("/dashboard");
    }
    $this->render("auth/login");
  }

  public function login(): void {
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");

    $userModel = new User();
    $user = $userModel->findByEmail($email);

    // Compare the submitted password against the stored password hash.
    if ($user && password_verify($password, $user["password"])){

      // Regenerate the session ID after authentication to prevent session fixation attacks.
      session_regenerate_id(true);

      $_SESSION["user_id"] = $user["id"];
      $_SESSION["user_name"] = $user["name"];
      $this->redirect("/dashboard");
    }else{
      $error = "Email or password is incorrect.";
      $this->render("auth/login", ["error" => $error]);
    }
  }

  public function showRegister() : void {
    $this->render("auth/register");
  }

  public function register() : void {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $passwordConfirm = trim($_POST["confirm-password"] ?? "");

    if(strlen($password) < 6){
      $error = "Password must be at least 6 characters.";
      $this->render("auth/register", ["error" => $error]);
      return;
    }

    if($password !== $passwordConfirm){
      $error = "Passwords do not match.";
      $this->render("auth/register", ["error" => $error]);
      return;
    }

    $userModel = new User();
    if($userModel->emailExists($email)) {
      $error = "Email already exists.";
      $this->render("auth/register", ["error" => $error]);
      return;
    }

    $userModel->create($name, $email, $password);
    $success = "Registration successful. Please log in.";
    $this->render("auth/login", ["success" => $success]);
  }

  public function logout() : void {
    session_destroy();
    $this->redirect("/");
  }
}
?>