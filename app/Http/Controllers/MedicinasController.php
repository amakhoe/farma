<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicinas;
class MedicinasController extends Controller
{
    public function index_meds(){
        $data['getRecord'] = Medicinas::get();
        $data['meta_title'] = 'Farmacos';
        $data['getRecord'] = Medicinas::where('isDelete', '=', 0)->get();
        return view('admin.meds.index', $data);
    }

    public function add_index(){
        return view('admin.meds.add');
    }
    public function add_meds(Request $request){
            $save = new Medicinas;
            $save->name = trim($request->name);
            $save->pacote = trim($request->pacote);
            $save->generic_name = trim($request->generic_name);
            $save->fab_date = trim($request->fab_date);
            $save->exp_date = trim($request->exp_date);
            $save->fornecedor = trim($request->fornecedor);
            $save->save();

            return redirect('admin/meds')->with('success', 'Farmaco adicionado com sucesso');
    }

    public function delete_Meds($id){
        $deleteRecord = Medicinas::find($id);
        $deleteRecord->delete();


        return redirect('admin/meds')->with('error', 'Farmaco eliminado com sucesso');
    }

    public function edit_page($id, Request $request){

         $data['getRecord'] = Medicinas::find($id);
        return view('admin.meds.edit', $data);
    }

        public function edit_meds( $id,Request $request){
        $save = Medicinas::find($id);
        $save->name = trim($request->name);
        $save->pacote = trim($request->pacote);
        $save->generic_name = trim($request->generic_name);
        $save->fornecedor = trim($request->fornecedor);
        $save->save();
        return redirect('admin/meds')->with('success', 'Farmaco editado com sucesso');
}
}
