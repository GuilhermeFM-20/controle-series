<?php

namespace App\Http\Controllers;

use App\Http\Requests\SeriesFormRequest;
use App\Models\Serie;
use Illuminate\Http\Request;

class SeriesController extends Controller
{
    public function index(Request $request)
    {
        $id = $request->get('id');
        $series = Serie::query()->orderBy('nome')->get();
        $message = $request->session()->get('session.message');
        return view('series.index')
            ->with('series',$series)
            ->with('message',$message);
    }

    public function create(Request $request)
    {
        return view('series.create');
    }

    public function store(SeriesFormRequest $request)
    {
        Serie::create($request->all());
        return to_route('series.index')
            ->with('session.message','Série criada com sucesso.');
    }

    public function edit(Serie $series)
    {
        return view('series.edit')->with('serie',$series);
    }

    public function update(SeriesFormRequest $series, Request $request)
    {
        $series->fill($request->all());
        $series->save();

        return to_route('series.index')
            ->with('session.message','Série atualizada com sucesso.');
    }

    public function destroy(Serie $series, Request $request)
    {
        $series->delete();
        return to_route('series.index')
            ->with('session.message',"Série '{$series->nome}' removida com sucesso.");
    }
}
