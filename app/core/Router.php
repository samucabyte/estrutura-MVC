<?php
require_once('../app/controller/HomeController.php');
require_once('../app/controller/errors/HttpErrorController.php');
class Router
{
    public function dispatch($url)
    {
        $url = trim($url, '/');
        $parts = $url ? explode('/', $url) : [];
        $controllerName = $parts[0] ?? 'Home';
        $controllerName = ucfirst($controllerName) . 'Controller';

        if (!class_exists($controllerName)) {
            $controllerName = 'HttpErrorController';
        }
        $controller = new $controllerName();

        $actionName = $parts[1] ?? 'index';
        if (!method_exists($controller, $actionName)) {
            $notFound = new HttpErrorController();
            $notFound->index();
            exit();
        }
        $parans = array_slice($parts, 2);

        // $controller->$actionName();
        call_user_func_array([$controller, $actionName], $parans);
    }
}
