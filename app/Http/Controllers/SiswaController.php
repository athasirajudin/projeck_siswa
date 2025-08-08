<?php

namespace App\Http\Controllers;

use App\Models\siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $data = siswa::all();
        return view('siswa.index', compact('data'));
    }
    public function create()
    {
        return view('siswa.create');
    }
    public function store(Request $request)
    {
        siswa::create($request->all());
        return redirect()->route('siswa.index')->with('success', 'Data berhasil ditambahkan!');
    }
    public function edit($id)
    {
        $siswa = siswa::find($id);
        return view('siswa.edit', compact('siswa'));
    }
    public function update(Request $request, $id)
    {
        $siswa = siswa::find($id);
        $siswa->update($request->all());
        return redirect()->route('siswa.index')->with('success', 'Data berhasil diupdate!');
    }
    public function destroy($id)
    {
        siswa::find($id)->delete();
        return redirect()->route('siswa.index')->with('success', 'Data berhasil dihapus!');
    }
}
