<?php

namespace App\Http\Controllers;
use App\Models\uniforms;

use Illuminate\Http\Request;

class UniformsController extends Controller
{
    public function create(){
        return view('uniform');
    }
    public function store(request $req){
        uniforms::create([
            'name'=>$req->name,
            'phno'=>$req->phno,
            'schoolname'=>$req->schoolname,
            'pt'=>$req->pt,
            'qr'=>$req->qr,
            'require'=>$req->require
        ]);
    return redirect('/show');
    }
    public function show(){
        $data=uniforms::all();
        return view('show',compact('data'));
    }
    public function edit($id){
        $data=uniforms::find($id);
        return view('edit',compact('data'));
    }
    public function update(request $request,$id){
        $data=uniforms::find($id);
        $data->name=$request->name;
        $data->phno=$request->phno;
        $data->schoolname=$request->schoolname;
        $data->pt=$request->pt;
        $data->qr=$request->qr;
        $data->require=$request->require;
        $data->save();
        return redirect('/show');
    }
    public function delete($id){
        $data=uniforms::find($id);
        $data->delete();
        return redirect('/show');
    }
}
