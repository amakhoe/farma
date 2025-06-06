<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClientModel;
use App\Models\InvoiceModel;
class InvoiceController extends Controller
{
    //index page
    public function index(){
        $data['getRecord'] = InvoiceModel::get();
        $data['meta_title'] = 'Nota de Credito';
       // $data['getRecord'] = Medicinas::where('isDelete', '=', 0)->get();
        return view('admin.fatura.index', $data);
    }

    public function create(Request $request){
        $data['getRecord'] = ClientModel::get();
        $data['meta_title'] = 'Nota de Credito';
        return view('admin.fatura.add', $data);
    }
    public function store(Request $request) {
        $save = new InvoiceModel;
        $save->net_total = trim($request->net_total);
        $save->invoice_date = trim($request->invoice_date);
        $save->customers_id = trim($request->customers_id);
        $save->total_amount = trim($request->total_amount);
        $save->total_discount = trim($request->total_discount);
        $save->save();

        return redirect('admin/credito')->with('success', 'Cliente adicionado com sucesso');
    }

      public function edit_page($id, Request $request){
        $data['editRecord'] = InvoiceModel::find($id);
        $data['getRecord'] = ClientModel::get();
        $data['meta_title'] = 'Nota de Credito';
        return view('admin.fatura.edit', $data);
    }
      public function edit($id, Request $request) {
        $save = InvoiceModel::find($id);
        $save->net_total = trim($request->net_total);
        $save->invoice_date = trim($request->invoice_date);
        $save->customers_id = trim($request->customers_id);
        $save->total_amount = trim($request->total_amount);
        $save->total_discount = trim($request->total_discount);
        $save->save();

        return redirect('admin/credito')->with('success', 'Cliente editado com sucesso');
    }
}
