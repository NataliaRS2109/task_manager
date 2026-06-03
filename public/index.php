<?php

session_start();

// Core dependencies
require_once dirname(__DIR__) . "/config/database.php";
require_once dirname(__DIR__) . '/config/assets.php';  
require_once dirname(__DIR__) . "/core/Model.php";
require_once dirname(__DIR__) . "/core/Controller.php";
require_once dirname(__DIR__) . "/core/Router.php";

$router = new Router();


/*
|-------------------------
| Auth Routes
|-------------------------
*/
$router->get("/", "AuthController", "showLogin");
$router->post("/login", "AuthController", "login");
$router->get("/register", "AuthController", "showRegister");
$router->post("/register", "AuthController", "register");
$router->get("/logout", "AuthController", "logout");


/*
|-------------------------
| Task Routes
|-------------------------
*/
$router->get("/dashboard", "TaskController", "index");
$router->get("/tasks/create", "TaskController", "showCreate");
$router->post("/tasks/create", "TaskController", "create");
$router->get("/tasks/edit", "TaskController", "showEdit");
$router->post("/tasks/edit", "TaskController", "edit");
$router->get("/tasks/delete", "TaskController", "delete");

$router->dispatch();

?>