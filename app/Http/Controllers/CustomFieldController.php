<?php

namespace App\Http\Controllers;

use App\Models\CustomField;

use Illuminate\Http\Request;

class CustomFieldController extends Controller
{
    public function index()
    {
        $fields = CustomField::latest()->get();
        return view('custom_fields.index', compact('fields'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required|string|max:255',
            'field_type' => 'required|in:text,number,date,email'
        ]);

        $field = CustomField::create([
            'name' => $request->name,
            'field_type' => $request->field_type
        ]);
        return redirect()->route('custom-fields.index')
            ->with('success', 'Custom field added successfully');
    }

    public function destroy($id)
    {
        CustomField::findOrFail($id)->delete();

        return redirect()->route('custom-fields.index')
            ->with('success', 'Custom field deleted successfully');
    }
}
