<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;

class UploadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:jpeg,jpg,png,doc,docx|max:2048',
        ]);

        $path = 'uploads/' . $request->file('file')->getClientOriginalName();

        Upload::create([
            'filename' => $path,
            'user_id' => auth()->id(),
        ]);

        $request->file('file')->storeAs('uploads', $request->file('file')->getClientOriginalName());

        return back()->with('success', 'File berhasil diupload!');
    }

    public function destroy($id)
    {
        if (auth()->user()->id === auth()->id() || auth()->user()->isAdmin()) {
            $upload = Upload::find($id);
            if ($upload) {
                $upload->delete();
                return back()->with('success', 'File berhasil dihapus!');
            }
        }

        abort(403, 'Unauthorized action.');
    }
}