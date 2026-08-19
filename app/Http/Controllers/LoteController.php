<?php

namespace App\Http\Controllers;

use App\Models\Lote;
use App\Http\Requests\LoteRequest;

class LoteController extends Controller
{
    // 1. Listar todos (GET /api/lotes)
    public function index()
    {
        return response()->json(Lote::all(), 200);
    }

    // 2. Criar um novo (POST /api/lotes)
    public function store(LoteRequest $request)
    {
        $lote = Lote::create($request->all());
        return response()->json($lote, 201);
    }

    // 3. Mostrar apenas UM (GET /api/lotes/{lote})
    public function show(Lote $lote)
    {
        // O Laravel já vai no banco e acha o Lote pelo ID da URL sozinho!
        return response()->json($lote, 200);
    }

    // 4. Atualizar um existente (PUT /api/lotes/{lote})
    public function update(LoteRequest $request, Lote $lote)
    {
        // O Form Request (LoteRequest) bloqueia dados errados antes de chegar aqui
        $lote->update($request->all());
        return response()->json($lote, 200);
    }

    // 5. Deletar (DELETE /api/lotes/{lote})
    public function destroy(Lote $lote)
    {
        $lote->delete();
        return response()->json(['mensagem' => 'Lote deletado com sucesso!'], 200);
    }
}