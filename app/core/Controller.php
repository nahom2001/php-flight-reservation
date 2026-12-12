<?php 
    abstract class Controller {
        protected function render($view, $data = []) {
            extract($data);
            $viewFile = __DIR__. '/../views/' . $view. '.php';

            if(file_exists($viewFile)){
                require $viewFile;
            }
            else {
                die("View file not found: " . $view);
            }
        }

        protected function redirect($path) {
            header("Location: " . BASE_URL . $path);
            exit;
        }
    }