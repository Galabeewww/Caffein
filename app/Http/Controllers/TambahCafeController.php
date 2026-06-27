<?php

namespace App\Http\Controllers;

use App\Models\Cafe;
use Illuminate\Http\Request;

class TambahCafeController extends Controller
{
    //
    public function tambahcafe() {
        return view('tambahcafe');
    }

    public function insertcafe(Request $request ) {
        $data = Cafe::create($request->all());
        if($request->hasFile('foto_cafe')) {
            $request->file('foto_cafe')->move('foto_cafe/', $request->file('foto_cafe')->getClientOriginalName());
            $data->foto_cafe = $request->file('foto_cafe')->getClientOriginalName();
            $data->save();
        }
        if($request->hasFile('foto_menu')) {
            $request->file('foto_menu')->move('foto_menu/', $request->file('foto_menu')->getClientOriginalName());
            $data->foto_menu = $request->file('foto_menu')->getClientOriginalName();
            $data->save();
        }
        return redirect()->route('admin')->with('success','Data berhasil ditambahkan');
    }
}
