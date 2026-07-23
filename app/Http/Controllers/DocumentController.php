<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DocumentController extends Controller
{
    public function index()
    {
        dd('hello');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string'],
            'file_input' => ['required', 'file', 'mimes:pdf,docx,txt,jpg,jpeg,png', 'max:5120'],
        ]);
        $validated['status'] = 'pending';

        if($request->hasFile('file_input'))
        {
            $file_input = $request->file('file_input')->store('local');
        }
        
        $document = Document::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'status' => $validated['status'],
            'attachment' => $file_input,
            'uploaded_by' => Auth::id()
        ]);
        return redirect()->route('upload')->with('message', 'Document uploaded successfully');
    }
}
