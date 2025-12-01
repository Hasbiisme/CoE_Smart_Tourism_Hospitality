<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Certification;
use Illuminate\Support\Facades\Storage;

class CertificationController extends Controller
{
    public function index(){
        $listWorkshop = Certification::all();
        return view('admin.certification.index', compact(
            'listWorkshop'
        ));
    }

    public function create(){
        return view('admin.certification.create');
    }

    public function store(Request $request){
        $request->validate([
            'judul' => 'required',
            'foto' => 'required|image|mimes:jpg,png,jpeg|max:1024',
            'deskripsi' => 'required'
        ]);

        if($request->file('foto')){
            $fotoPath = $request->file('foto')->store('certification', 'public');
        }

        $workshop = Certification::create([
            'judul' => $request->judul,
            'foto' => $fotoPath,
            'deskripsi' => $request->deskripsi
        ]);
    }

    public function edit($id){
        $listWorkshop = Certification::find($id);
        return view('admin.certification.edit', compact(
            'listWorkshop'
        ));
    }

    public function update(Request $request, $id){
        $request->validate([
            'judul' => 'required',
            'foto' => 'nullable|image|mimes:jpg,png,jpeg|max:1024',
            'deskripsi' => 'required'
        ]);

        if ($request->file('foto')) {
            if ($request->old_foto) {
                Storage::disk('public')->delete($request->old_foto);
            }
            $fotoPath = $request->file('foto')->store('certification', 'public');
        } else {
            $fotoPath = $request->old_foto;
        }

        Certification::find($id)->update([
            'judul' => $request->judul,
            'foto' => $fotoPath,
            'deskripsi' => $request->deskripsi
        ]);
    }

    public function destroy($id){
        $workshop = Certification::findOrFail($id);

        Storage::disk('public')->delete($workshop->foto);

        $workshop->delete();
    }
}
