<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function showUsers()
    {
        $users = DB::table('users')->get();
        // ->simplePaginate(3);
        // ->paginate(3);


        return view('allusers', ['data' => $users]);
    }


    public function singleUser(string $id)
    {
        $user = DB::table('users')->where('id', $id)->get();
        return view('user', ['data' => $user]);
    }


    public function addUser(Request $req)
    {
        $req->validate([
            'username' => 'required',
            'useremail' => 'required|email',
            'userage' => 'required',
            'usercity' => 'required',
        ]);
        $user = DB::table('users')->insert([
            'name' => $req->username,
            'email' => $req->useremail,
            'age' => $req->userage,
            'city' => $req->usercity
        ]);
        if ($user) {
            return redirect()->route('home');
        } else {
            echo "<h1>Record Can not added</h1>";
        }
    }

    public function updatePage(string $id)
    {
        // $user = DB::table('users')->where('id',$id)->get();
        $user = DB::table('users')->find($id);
        return view('updateuser', ['data' => $user]);
    }

    public function updateUser(Request $req, $id)
    {
        $user = DB::table('users')
            ->where('id', $id)
            ->update([
                'name' => $req->username,
                'email' => $req->useremail,
                'age' => $req->userage,
                'city' => $req->usercity
            ]);
        if ($user) {
            return redirect()->route('home');
        } else {
            echo "<h1>Record Can not Updated</h1>";
        }
    }

    public function deleteUser(string $id)
    {
        $user = DB::table('users')
            ->where('id', $id)->delete();

        if ($user) {
            return redirect()->route('home');
        } else {
            echo "<h1>Record Can not Deleted</h1>";
        }
    }
}
