<?php

class ContactController extends Controller
{
    public function index()
    {
        $this->view('contact/index');
    }

    public function sendMessage()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            $this->model('Contact')->saveMessage($data);
            $this->view('contact/success');
        }
    }
}