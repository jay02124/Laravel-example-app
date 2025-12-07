<?php

namespace App\Http\Controllers;

use App\Models\FormField;
use App\Models\Form;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FormBuilderController extends Controller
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
        $fields = json_decode($form->fields, true); // ✅ convert to array

        return view('form-show', compact('form', 'fields'));
    }
}
