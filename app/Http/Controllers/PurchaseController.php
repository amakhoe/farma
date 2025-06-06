<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchaseModel;
use App\Models\SupplierModel;
use App\Models\InvoiceModel;
class PurchaseController extends Controller
{
    public function index(Request $request){
        $data['GetRecord'] = PurchaseModel::get();
        $data['meta_title'] = 'Lista de vendas';
        return view('admin.pagamento.index', $data);
    }

    public function create(){
        $data['GetSuppliers'] = SupplierModel::get();
        $data['GetInvoice'] = InvoiceModel::get();
        $data['meta_title'] = 'Adicionar compras';
        return view('admin.pagamento.add', $data);
    }
    //adicionar compras
    public function store(Request $request){
        $save = new Purchase;
        $save->sup_id = $request->sup_id;
        $save->invoices_id = $request->invoices_id;
        $save->voucher_number = $request->voucher_number;
        $save->purchase_data = $request->purchase_data;
        $save->total_amount = $request->total_amount;
        $save->payment_status = $request->payment_status;
        $save->save();

        return redirect('admin/pagamento')->with('success', 'pagamento adicionado com sucesso');
    }
}
