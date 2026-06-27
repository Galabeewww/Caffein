<?php

namespace App\Http\Controllers;

use App\Models\Cafe;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DeleteController extends Controller
{
    //
    public function hapuscafe(Request $request,$id) {
        $data = Cafe::find($id);
        $data->delete();
        return redirect()->route('admin')->with('success','Data berhasil dihapus');
    }
}