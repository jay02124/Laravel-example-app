<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormController extends Controller
{
   public function create()
    {
        return view('form-builder');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'fields' => 'required|string', // JSON string
        ]);

        $slug = Str::slug($request->name);

        Form::create([
            'name' => $request->name,
            'slug' => $slug,
            'fields' => $request->fields,
        ]);

        return redirect()->to('/form/' . $slug);
    }

    public function show($slug)
    {
        $form = Form::where('slug', $slug)->firstOrFail();
        return view('form-show', compact('form'));
    }
}
