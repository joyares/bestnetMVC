<?php

class Controller {

    protected function model($model) {
        // dirname(__DIR__) আপনাকে core ফোল্ডারের এক ধাপ উপরে নিয়ে যাবে
        $file = dirname(__DIR__) . '/app/models/' . $model . '.php';

        if (!file_exists($file)) {
            die("Model not found: $file");
        }

        require_once $file;
        return new $model();
    }

    protected function view($view, $data = []) {
    $file = dirname(__DIR__) . '/app/views/' . $view . '.php';

    if (file_exists($file)) {
        // ডাটা যদি array হয় তবেই extract করবে, অন্যথায় করবে না
        if (is_array($data)) {
            extract($data);
        }
        
        require_once $file;
    } else {
        die("View not found: $file");
    }
}

}



