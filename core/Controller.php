<?php

class Controller
{
    /**
     * Load một model.
     *
     * @param string $model Tên model cần load.
     * @return object Trả về một instance của model.
     */
    public function model($model)
    {
        $modelPath = "../app/models/$model.php";
        if (file_exists($modelPath)) {
            require_once $modelPath;
            return new $model();
        } else {
            die("Model $model không tồn tại.");
        }
    }

    /**
     * Load một view.
     *
     * @param string $view Tên view cần load.
     * @param array $data Dữ liệu truyền vào view.
     */
    public function view($view, $data = [])
    {
        $viewPath = "../app/views/$view.php";
        if (file_exists($viewPath)) {
            extract($data); // Giải nén mảng $data thành các biến
            require_once $viewPath;
        } else {
            die("View $view không tồn tại.");
        }
    }
}