<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Module;

class ModuleController extends Controller
{
    public function index()
    {
        $list = Module::all();
        return view('modules.index', compact('list'));
    }


    public function create()
    {
        return view('modules.create');
    }

    public function store(Request $request)
    {
        $data = $request->all();
        Module::create($data);
        return redirect()->route('modules');
    }

    public function destroy($id)
    {
        Module::destroy($id);
        return redirect()->route('modules');
    }

    public function view($id)
    {
        $item = Module::find($id);
        return view('modules.view', ['module' => $item, 'edit' => false]);
    }

    public function edit($id)
    {
        $item = Module::find($id);
        return view('modules.view', ['module' => $item, 'edit' => true]);
    }

    public function update(Request $request, $id)
    {
        $data = $request->all();
        $item = Module::find($id);
        $item->update($data);
        return redirect()->route('modules');
    }

}
