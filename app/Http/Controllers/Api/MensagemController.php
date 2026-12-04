<?php

namespace App\Http\Controllers\Api;

use App\Events\Chat\EnviarMensagem;
use App\Http\Controllers\Controller;
use App\Http\Requests\EnviarMensagemRequest;
use App\Models\Mensagem;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MensagemController extends Controller
{
    public function listarMensagens(Request $request, User $usuario): JsonResponse
    {
        $mensagens = Mensagem::conversaEntre($request->user()->id, $usuario->id)
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        return response()->json(['mensagens' => $mensagens], Response::HTTP_OK);
    }

    public function store(EnviarMensagemRequest $request): JsonResponse
    {
        $mensagem = Mensagem::create([
            'de' => $request->user()->id,
            'para' => (int) $request->validated()['para'],
            'conteudo' => trim($request->validated()['conteudo']),
        ]);

        EnviarMensagem::dispatch($mensagem, $mensagem->para);

        return response()->json(['mensagem' => $mensagem], Response::HTTP_CREATED);
    }
}
