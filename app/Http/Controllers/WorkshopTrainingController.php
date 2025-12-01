<?php

namespace App\Http\Controllers;

use App\Models\WorkshopTraining;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WorkshopTrainingController extends Controller
{
    public function index(){
        $listWorkshop = WorkshopTraining::all();
        return view('admin.workshoptraining.index', compact(
            'listWorkshop'
        ));
    }

    public function create(){
        return view('admin.workshoptraining.create');
    }

    public function store(Request $request){
        $request->validate([
            'judul' => 'required',
            'foto' => 'required|image|mimes:jpg,png,jpeg|max:1024',
            'deskripsi' => 'required'
        ]);

        if($request->file('foto')){
            $fotoPath = $request->file('foto')->store('workshoptraining', 'public');
        }

        $workshop = WorkshopTraining::create([
            'judul' => $request->judul,
            'foto' => $fotoPath,
            'deskripsi' => $request->deskripsi
        ]);
    }

    public function edit($id){
        $listWorkshop = WorkshopTraining::find($id);
        return view('admin.workshoptraining.edit', compact(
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
            $fotoPath = $request->file('foto')->store('workshoptraining', 'public');
        } else {
            $fotoPath = $request->old_foto;
        }

        WorkshopTraining::find($id)->update([
            'judul' => $request->judul,
            'foto' => $fotoPath,
            'deskripsi' => $request->deskripsi
        ]);
    }

    public function destroy($id){
        $workshop = WorkshopTraining::findOrFail($id);

        Storage::disk('public')->delete($workshop->foto);

        $workshop->delete();
    }
}
