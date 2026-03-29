<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index() {
        $documents = Document::latest()->get();
        return view('admin.documents.index', compact('documents'));
    }

    public function create() {
        return view('admin.documents.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|max:255',
            'category' => 'required|in:cong-bo,vat-lieu,ve-tinh,hien-truong',
            'file_path' => 'required|mimes:pdf|max:51200' // CHỈ CHO PHÉP UP PDF
        ]);

        $path = $request->file('file_path')->store('documents', 'public');
        Document::create([
            'name' => $request->name, 
            'category' => $request->category, 
            'file_path' => $path
        ]);
        return redirect()->route('admin.documents.index')->with('success', 'Thêm hồ sơ thành công!');
    }

    public function edit($id) {
        $document = Document::findOrFail($id);
        return view('admin.documents.edit', compact('document'));
    }

    public function update(Request $request, $id) {
        $document = Document::findOrFail($id);
        $request->validate([
            'name' => 'required|max:255',
            'category' => 'required|in:cong-bo,vat-lieu,ve-tinh,hien-truong',
            'file_path' => 'nullable|mimes:pdf|max:51200'
        ]);

        $document->name = $request->name;
        $document->category = $request->category;

        if ($request->hasFile('file_path')) {
            if ($document->file_path) {
                Storage::disk('public')->delete($document->file_path);
            }
            $document->file_path = $request->file('file_path')->store('documents', 'public');
        }

        $document->save();
        return redirect()->route('admin.documents.index')->with('success', 'Cập nhật thành công!');
    }

    public function destroy($id) {
        $document = Document::findOrFail($id);
        if ($document->file_path) {
            Storage::disk('public')->delete($document->file_path);
        }
        $document->delete();
        
        return redirect()->route('admin.documents.index')->with('success', 'Đã xóa hồ sơ.');
    }
}