<?php

namespace App\Http\Controllers;

use App\Models\Cafe;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class EditCafeController extends Controller
{
    //
    public function tampilcafe($id) {

        $data = Cafe::find($id);
        return view('editcafe', compact('data'));

    }

    public function updatecafe(Request $request, $id){
        $data = Cafe::find($id);
        $data->update($request->all());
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
        return redirect()->route('admin')->with('success','Data berhasil diubah');
    }
}