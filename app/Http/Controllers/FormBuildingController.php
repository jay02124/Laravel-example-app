<?php

namespace App\Http\Controllers;

use App\Models\FormField;
use App\Models\Form;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;


class FormBuildingController extends Controller
{
    public function loadForm($form = 'general')
    {
        $fields = FormField::orderBy('order')->get();
        return view('form-builder', compact('fields', 'form'));
    }

    public function saveForm(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'color' => 'required|string|max:7',
                'theme' => 'required|string|max:255',
                'fields' => 'required|array',
            ]);

            $form = new Form();
            $form->name = $request->input('name');
            $form->color = $request->input('color');
            $form->theme = $request->input('theme');
            $form->fields = json_encode($request->input('fields'));
            $form->save();

            // Log::info('Form saved successfully', ['id' => $form->id, 'data' => $request->all()]);
            return response()->json(['message' => 'Form saved successfully', 'id' => $form->id]);
        } catch (\Exception $e) {
            Log::error('Error saving form', ['error' => $e->getMessage(), 'data' => $request->all()]);
            return response()->json(['message' => 'Error saving form', 'error' => $e->getMessage()], 500);
        }
    }
}
