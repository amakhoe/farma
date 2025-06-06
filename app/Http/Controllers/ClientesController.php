<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClientModel;

class ClientesController extends Controller
{
    public function index_custumer(){
        #$data['getRecord'] = ClientModel::get();
        $data['getRecord'] = ClientModel::where('isDelete', '=', 0)->get();
        return view('admin.clientes.index', $data);
    }

    public function add_index(){
        return view('admin.clientes.add');
    }
    public function add_customers(Request $request){
            $save = new ClientModel;
            $save->nome = trim($request->nome);
            $save->fnr = trim($request->fnr);
            $save->address = trim($request->address);
            $save->dr_nome = trim($request->dr_nome);
            $save->dr_address = trim($request->dr_address);
            $save->save();

            return redirect('admin/clientes')->with('success', 'Cliente adicionado com sucesso');
    }

    public function edit_custumer($id, Request $request){
        $data['getRecord'] = ClientModel::getSingleRecord($id);
        return view('admin.clientes.edit', $data);
    }

    public function edit_cliente( $id,Request $request){
        $save = ClientModel::find($id);
        $save->nome = trim($request->nome);
        $save->fnr = trim($request->fnr);
        $save->address = trim($request->address);
        $save->dr_nome = trim($request->dr_nome);
        $save->dr_address = trim($request->dr_address);
        $save->save();

        return redirect('admin/clientes')->with('success', 'Cliente editado com sucesso');
}
    public function client_Delete($id){
        $deleteRecord = ClientModel::find($id);
        $deleteRecord->isDelete = 1;
        $deleteRecord->save();

        return redirect('admin/clientes')->with('error', 'Cliente eliminado com sucesso');
    }
}
