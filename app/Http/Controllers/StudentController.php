<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class StudentController extends Controller
{

    public function show(){

        $users = User::all();
        return $users;
    }

    // public function show(){
    //     $user = DB::table('users')->get();
    //     return view("welcome",compact('user'));
    // }

    // public function create(Request $request){
    //     $user = DB::table('users')->insert([
    //         "name" => $request->fname,
    //         "email" => $request->email,
    //         "password" => $request->password,
    //     ]);

    // }


    // public function getSingle($id){
    //     $user = DB::table("users")->where("id",$id)->get();
    //     return view("welcome",compact('user'));
    // }


    // public function updateuser(){
    //     $user = DB::table("users")->where("id",1)->update([
    //         "name" => "harsh"
    //     ]);
    // }
}
