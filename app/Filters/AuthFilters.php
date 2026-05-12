<?php
namespace App\Filters;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface {
    public function before(RequestInterface $request, $arguments = null) {
        // Se a session 'isLoggedIn' não existir, barra o acesso [cite: 88]
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Faça login primeiro.');
        }
    }
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}