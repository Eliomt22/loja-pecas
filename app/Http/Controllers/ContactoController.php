<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactoController extends Controller
{
    public function index()
    {
        return view('contactos');
    }

    public function enviar(Request $request)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'mensagem' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'required' => 'O campo :attribute é obrigatório.',
            'email' => 'Introduza um email válido.',
            'min' => 'O campo :attribute deve ter pelo menos :min caracteres.',
            'max' => 'O campo :attribute não pode ter mais de :max caracteres.',
        ]);

        $texto = "Nome: {$dados['nome']}\nEmail: {$dados['email']}\n\n{$dados['mensagem']}";

        Mail::raw($texto, function ($mail) use ($dados) {
            $mail->to(config('mail.from.address'))
                ->replyTo($dados['email'], $dados['nome'])
                ->subject('Novo contacto - Loja de Peças');
        });

        return redirect()->route('contactos')->with('sucesso', 'Mensagem enviada com sucesso.');
    }
}
