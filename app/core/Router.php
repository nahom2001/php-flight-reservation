<?php 
    class Router {
        public function dispatch() {
            $page = $_GET['page'] ?? 'auth';
            $action = $_GET['action'] ?? 'login';

            $controllerName = ucfirst($page) . 'Controller';
            $controllerFile = __DIR__ . '/../controllers/' . $controllerName . '.php';

            if(file_exists($controllerFile)){
                require $controllerFile;
            }
            else {
                http_response_code(404);
                die ("Controller File not found" . $controllerName);
            }
        

            $controller = new $controllerName();

            if(method_exists($controller, $action)){
                $controller->$action();
            }
            else {
                http_response_code(404);
                die("Action not found.");
            }
    }
}