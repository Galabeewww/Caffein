<?php

namespace App\Http\Controllers;

use App\Models\Cafe;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Pagination\Paginator;

class AdminController extends Controller
{
    //
    public function index() {
       $data = Cafe::paginate(3);
       Paginator::useBootstrap();
        return view('datacafe' , compact('data'));
    }

    public function indexuser() {
        $data = Cafe::all();
         return view('landing' , compact('data'));
     }

     public function explore() {
        $data = Cafe::all();
         return view('explore' , compact('data'));
     }

     public function about() {
        $data = Cafe::all();
         return view('about' , compact('data'));
     }

     public function journeycafe(Request $request, $id) {
        $data = Cafe::find($id);
         return view('journeycafe' , compact('data'));
     }
}