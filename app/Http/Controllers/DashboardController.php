<?php

namespace App\Http\Controllers;
use App\Models\ClientModel;
use App\Models\User;
use Auth;
use Hash;
use file;
use Str;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function Dashboard(){
        $data['TotalClientes'] = ClientModel::count();
        return view('admin.dashboard.index', $data);
    }

    public function my_account(){
        $data['getRecord'] = User::find(Auth::user()->id);
        return view('admin.my_account.index', $data);
    }


    public function perfil(Request $request){
        $save = request()->validate([
            'email' => 'required|unique:users,email,' .Auth::user()->id
        ]);

        $save = User::find(Auth::user()->id);
        $save->name = trim($request->name);
        $save->email = trim($request->email);
        if (!empty($request->password)) {
            $save->password = Hash::make($request->password);
        }

        if(!empty($request->file('profile_image'))){

            if(!empty($save->profile_image) && file_exists(
                'upload/profile'.$save->profile_image)){
                unlink('upload/profile/'.$save->profile_image);
            }
        $file = $request->file('profile_image');
        $randomStr = Str::random(30);
        $filename = $randomStr. '.'.$file->getClientOriginalExtension();
        $file->move('upload/profile/', $filename);
        $save->profile_image = $filename;
        }

        $save->save();
        return redirect('admin/perfil')->with('success', 'Perfil actualizado com sucesso');
    }
}
