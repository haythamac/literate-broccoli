<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DocumentController extends Controller
{
    public function index()
    {
        $user = Auth::id();
        $documents = Document::where('uploaded_by', $user)->get();
        $users = User::whereNot('id', auth()->id())->get();
        return view('files', compact('documents', 'users'));
    }

    public function sharedFiles()
    {
        $user = Auth::id();
        $documents = DB::table('documents as doc')->join('user_document as pivot', 'doc.id', '=', 'pivot.file_id')->where('pivot.recipient_id', '=', $user)->get();
        return view('shared-files', compact('documents'));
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

    public function send(Request $request)
    {
        $currentUser = Auth::id();
        // validate the request
        try {
            $validated = $request->validate([
                'file_ids' => ['required', 'array'],
                'file_ids.*' => ['integer', 'exists:documents,id'],
                'user_ids' => ['required', 'array'],
                'user_ids.*' => ['integer', 'exists:users,id']
            ]);
        } catch (ValidationException $e) {
            dd($e->errors());
        }
        $recipients = $validated['user_ids'];
        // check if user owns these files
        $ownedDocuments = Document::whereIn('id', $validated['file_ids'])
            ->where('uploaded_by', $currentUser)
            ->get();

        if ($ownedDocuments->count() !== count($validated['file_ids'])) {
            return dd('one or more files are not owned by sender');
        }
        /* 
        * create send transaction to user_document pivot table
        * sender_id, file-id, recipient_id
        * make sure this all in a transaction so if actual files failed, it will also cancel the pivot table
        * send to DB with query
        */
        $rows = [
            // [file_id, recipient_id]
        ];

        foreach($recipients as $recipient)
        {
            foreach($ownedDocuments as $ownedDocument)
            {
                $rows[] = [
                    'recipient_id' => $recipient,
                    'file_id' => $ownedDocument->id
                ];
            }
        }
        $rows = array_map(function ($row) {
            $row['sender_id'] = Auth::id();
            return $row;
        }, $rows);

        try {
            DB::transaction(function () use ($rows){
                DB::table('user_document')->insert($rows);
            });

            return redirect()->route('files')->with('message', 'Files sent to recipients successfully');
        } catch (\Throwable $e)
        {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function download(Document $document)
    {
        return $document->download();
    }
}
