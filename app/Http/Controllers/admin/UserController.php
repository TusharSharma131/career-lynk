<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
      $users = User::orderBy('created_at', 'DESC')->paginate(2);

      return view('admin.users.list', [
        'users' => $users
      ]);
    }

    public function editUser($id){
      $user = User::findOrFail($id);
      return view('admin.users.edit',[
        'user' => $user
      ]);
    }

    public function updateUser(Request $request){
      $id = $request->id;
      $validator = Validator::make($request->all(),[
        'name' => 'required|min:3|max:50',
        'email' => 'required|unique:users,email,'.$id.',id',
        'mobile' => 'required|digits:10'
      ]);

      if($validator->passes()){
        $user = User::find($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->mobile = $request->mobile;
        $user->save();

        session()->flash('success', 'User information updated successfully!');
        return response()->json([
         'status' => true,
         'errors' => []
        ]);
      }else{
          return response()->json([
         'status' => false,
         'errors' => $validator->errors()
        ]);
      }
    }

    public function deleteUser(Request $request){
       $id = $request->id;
       $user = User::find($id);

       if($user == null){
        session('error', 'Either user deleted or not found');
        return response()->json([
          'status' => false
        ]);
       }

       $user->delete();
       session()->flash('success', 'User deleted successfully!');
       return response()->json([
        'status' => true
       ]);
    }
}
