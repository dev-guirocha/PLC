<?php

namespace App\Http\Controllers\Layouts;

use App\Http\Controllers\Controller;
use App\Http\Controllers\BichoResultadoController;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{

    public function __invoke(Request $request, $view = null)
    {
        // Verifica se é a rota do jogo do bicho
        $path = $request->path();
        
        if ($path === 'games/jogo-do-bicho' || $path === 'casino/provider/all/category/jogo-do-bicho') {
            $bichoController = new BichoResultadoController();
            return $bichoController->index($request);
        }
        
        return view('layouts.app');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
