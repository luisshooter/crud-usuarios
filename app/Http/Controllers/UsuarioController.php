<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $usuarios = Usuario::orderBy('created_at', 'desc')->paginate(10);
        return view('usuarios.index', compact('usuarios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('usuarios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       
        $request->merge([
            'telefone' => $request->telefone ? preg_replace('/\D/', '', $request->telefone) : null
        ]);

        $validated = $request->validate([
            'nome' => 'required|string|max:100',
            'email' => 'required|email|unique:usuarios,email|max:100',
            'telefone' => [
                'nullable',
                'digits_between:10,11'
            ],
            'data_nascimento' => 'nullable|date|before:today',
            'status' => 'required|in:ativo,inativo',
        ], [
            'nome.required' => 'O campo nome é obrigatório.',
            'nome.max' => 'O nome não pode ter mais de 100 caracteres.',
            'email.required' => 'O campo email é obrigatório.',
            'email.email' => 'Digite um email válido.',
            'email.unique' => 'Este email já está cadastrado.',
            'email.max' => 'O email não pode ter mais de 100 caracteres.',
            'telefone.digits_between' => 'O telefone deve conter DDD e ter 10 ou 11 dígitos numéricos.',
            'data_nascimento.date' => 'Digite uma data válida.',
            'data_nascimento.before' => 'A data de nascimento deve ser anterior a hoje.',
            'status.required' => 'O campo status é obrigatório.',
            'status.in' => 'O status deve ser ativo ou inativo.',
        ]);

        // Cadastro segue normalmente
        $validated = $request->validate([
            'nome' => 'required|string|max:100',
            'email' => 'required|email|unique:usuarios,email|max:100',
            'telefone' => [
                'nullable',
                'regex:/^\\d{10,11}$/'
            ],
            'data_nascimento' => 'nullable|date|before:today',
            'status' => 'required|in:ativo,inativo',
        ], [
            'nome.required' => 'O campo nome é obrigatório.',
            'nome.max' => 'O nome não pode ter mais de 100 caracteres.',
            'email.required' => 'O campo email é obrigatório.',
            'email.email' => 'Digite um email válido.',
            'email.unique' => 'Este email já está cadastrado.',
            'email.max' => 'O email não pode ter mais de 100 caracteres.',
            'telefone.regex' => 'O telefone deve conter DDD e ter 10 ou 11 dígitos numéricos.',
            'data_nascimento.date' => 'Digite uma data válida.',
            'data_nascimento.before' => 'A data de nascimento deve ser anterior a hoje.',
            'status.required' => 'O campo status é obrigatório.',
            'status.in' => 'O status deve ser ativo ou inativo.',
        ]);

        Usuario::create($validated);

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuário cadastrado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $usuario = Usuario::findOrFail($id);
        return view('usuarios.show', compact('usuario'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $usuario = Usuario::findOrFail($id);
        return view('usuarios.edit', compact('usuario'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $usuario = Usuario::findOrFail($id);

        // Limpa caracteres não numéricos do telefone antes de validar
        $request->merge([
            'telefone' => $request->telefone ? preg_replace('/\D/', '', $request->telefone) : null
        ]);

        $validated = $request->validate([
            'nome' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:usuarios,email,' . $id . ',id',
            'telefone' => [
                'nullable',
                'regex:/^\d{10,11}$/'
            ],
            'data_nascimento' => 'nullable|date|before:today',
            'status' => 'required|in:ativo,inativo',
        ], [
            'nome.required' => 'O campo nome é obrigatório.',
            'nome.max' => 'O nome não pode ter mais de 100 caracteres.',
            'email.required' => 'O campo email é obrigatório.',
            'email.email' => 'Digite um email válido.',
            'email.unique' => 'Este email já está cadastrado.',
            'email.max' => 'O email não pode ter mais de 100 caracteres.',
            'telefone.regex' => 'O telefone deve conter DDD e ter 10 ou 11 dígitos numéricos.',
            'data_nascimento.date' => 'Digite uma data válida.',
            'data_nascimento.before' => 'A data de nascimento deve ser anterior a hoje.',
            'status.required' => 'O campo status é obrigatório.',
            'status.in' => 'O status deve ser ativo ou inativo.',
        ]);

        $usuario->update($validated);

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuário atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $usuario = Usuario::findOrFail($id);
        $usuario->delete();

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuário excluído com sucesso!');
    }
}
