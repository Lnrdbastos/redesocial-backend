<?php
namespace App\Controllers;
use App\Models\UserModel;

class AuthController extends BaseController {
    
    public function register() {
        return view('auth/register');
    }

    public function store() {
        $model = new UserModel();
        $senha = $this->request->getPost('senha');

        $model->save([
            'nome'  => $this->request->getPost('nome'),
            'email' => $this->request->getPost('email'),
            'senha' => password_hash($senha, PASSWORD_DEFAULT), // Salva hash seguro [cite: 47]
        ]);
        return redirect()->to('/login')->with('success', 'Cadastro realizado!');
    }

    public function login() {
        return view('auth/login');
    }

    public function authenticate() {
        $model = new UserModel();
        $email = $this->request->getPost('email');
        $senha = $this->request->getPost('senha');

        $user = $model->where('email', $email)->first();

        if ($user && password_verify($senha, $user['senha'])) { // [cite: 24]
            session()->set(['userName' => $user['nome'], 'isLoggedIn' => true]); // [cite: 28]
            return redirect()->to('/feed')->with('msg', 'Bem-vindo, ' . $user['nome']); // [cite: 59]
        }
        return redirect()->back()->with('error', 'Credenciais inválidas.'); // [cite: 49]
    }

    public function logout() {
        session()->destroy(); // [cite: 52]
        return redirect()->to('/login')->with('msg', 'Você saiu da sua conta.'); // [cite: 60]
    }
}