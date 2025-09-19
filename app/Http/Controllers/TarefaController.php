<?php

namespace App\Http\Controllers;

use App\Models\Tarefa;
use Illuminate\Http\Request;

class TarefaController extends Controller
{
    public function index()
    {
        $tarefas = Tarefa::all();

        return response()->json($tarefas);
    }

    public function store(Request $request)
    {
        $tarefa = Tarefa::create([
            'nome' => $request->nome,
            'data_hora' => $request->data_hora,
            'descricao' => $request->descricao
        ]);

        return response()->json($tarefa);
    }

    public function update(Request $request)
    {
        //buscar a tarefa que sera atualizada
        $tarefa = Tarefa::find($request->id);

        //verificar se a tarefa existe
        if ($tarefa == null) {
            return response()->json([
                'erro' => 'tarefa não encontarda'
            ]);
        }
        //verificar se o campo nome existe na request
        if (isset($request->nome)) {
            $tarefa->nome = $request->nome;
        }

        //verificar se o campo data_hora existe na request
        if (isset($request->data_hora)) {
            $tarefa->data_hora = $request->data_hora;
        }

        //verificar se o campo descricao existe na request
        if (isset($request->descricao)) {
            $tarefa->descricao = $request->descricao;
        }

        $tarefa->update();

        return response()->json([
            'mensagem' => 'atualizada'
        ]);
    }

    public function show($id)
    {
        //select * from tarefas where id = 1
        $tarefa = Tarefa::find($id);

        //verifica se a tarefa existe ou se a variavel tarefa é nula
        if ($tarefa == null) {
            return response()->json([
                'erro' => 'Tarefa não encontrada'
            ]);
        }

        return response()->json($tarefa);
    }

    public function delete($id) {
        $tarefa = Tarefa::find($id);
        
        if ($tarefa == null) {
            return response()->json([
                'erro' => 'tarefa não encontrada'
            ]);
       }

       $tarefa->delete();

       return response()->json([
        'mensagem' => 'excluido'
       ]);
    }
}
