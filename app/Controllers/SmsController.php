<?php

namespace App\Controllers;
use App\Models\SMS;

class SmsController extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }

    public function prueba(){
        return view('/prueba');
    }

    public function enviarSMS()
    {

        $sms = new SMS();

        $numero = $this->request->getPost('numero');
        $mensaje = $this->request->getPost('mensaje');

        $sms->sendSMS($mensaje,$numero);
        return redirect()->to('/');
    }
}
