<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class PostController extends BaseController
{
    public function index()
    {
        $postModel = new \App\Models\PostModel();

        //Lógica do Query Builder

        $data['posts'] = $postModel->select('postagens.*', 'usuarios.nome')
        ->join('usuarios', 'usuarios.id = postagens.usuario_id')
        ->orderBy('postagens.usuario_id')
        ->orderBy('postagens.created', 'DESC')
        ->findAll();

        return view('welcome_message', $data);
    }
}