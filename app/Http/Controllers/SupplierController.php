<?php

namespace App\Http\Controllers;
use PDF;
use Illuminate\Http\Request;
use App\Models\SupplierModel;

class SupplierController extends Controller
{
    public function index(){
        $data['getRecord'] = SupplierModel::where('isDelete', '=', 0)->get();
        return view('admin.supplier.index', $data);
    }

    public function pdfgen(){
        $getAll = SupplierModel::get();
        $data = [
            'title' => 'Sistema e farmaco',
            'date' => date('m/d/y'),
            'supplier' => $getAll
        ];
        $pdf = PDF::loadview('FarmPdf', $data);
        return $pdf->download('farmaco.pdf');
    }

    public function a_supplier(){
        return view('admin.supplier.add');
    }
    public function add_supplier(Request $request){
        $save = new SupplierModel;
        $save->sup_name	 = $request->sup_name;
        $save->sup_email = $request->sup_email;
        $save->cont = $request->cont;
        $save->address = $request->address;
        $save->save();
        return redirect('admin/supplier')->with('success', 'Fornecedor adicionado com sucesso');
}

    public function delete_for($id){
        $deleteRecord = SupplierModel::find($id);
        $deleteRecord->isDelete = 1;
        $deleteRecord->save();

        return redirect('admin/supplier')->with('error', 'fornecedor eliminado com sucesso');
}
    public function edit_sup($id,Request $request){
        $save = SupplierModel::find($id);
        $save->sup_name	 = $request->sup_name;
        $save->sup_email = $request->sup_email;
        $save->address = $request->address;
        $save->save();
        return redirect('admin/supplier')->with('success', 'Farmaco editado com sucesso');
}
}
