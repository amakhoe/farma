<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MedStock;
use App\Models\Medicinas;
use PDF;
class MedsStockController extends Controller
{
    //
    public function index_stock(){
        $data['getRecord'] = MedStock::get();
        return view('admin.meds_stock.index',$data);
    }
    public function add_stock(){
       $data['getRecord'] = MedStock::where('isDelete', '=', 0)->get();
        return view('admin.meds_stock.add', $data);
    }
    public function pdfgen(){
        $getAll = MedStock::get();
        $data = [
            'title' => 'Sistema e farmaco',
            'date' => date('m/d/y'),
            'stock' => $getAll
        ];
        $pdf = PDF::loadview('FarmPdf', $data);
        return $pdf->download('farmaco.pdf');
    }

    public function add_stocks(Request $request){
        $save = new MedStock;
        $save->medicinas_id	 = $request->medicinas_id;
        $save->batch_id = $request->batch_id;
        $save->exp_date = $request->exp_date;
        $save->quantity = $request->quantity;
        $save->mrp = $request->mrp;
        $save->rate = $request->rate;
        $save->save();
        return redirect('admin/stock')->with('success', 'Farmaco editado com sucesso');
}
    public function delete_Stock($id){
        $deleteRecord = MedStock::find($id);
        $deleteRecord->isDelete = 1;
        $deleteRecord->save();

    return redirect('admin/stock')->with('error', 'stock eliminado com sucesso');
}

public function edit_page($id, Request $request){
    $data['oldRecord'] = MedStock::find($id);
    $data['getRecord'] = Medicinas::get();
    return view('admin.meds_stock.edit', $data);
}

    public function edit_medsto( $id,Request $request){
    $save = MedStock::find($id);
    $save->medicinas_id	 = $request->medicinas_id;
    $save->batch_id = $request->batch_id;
    $save->exp_date = $request->exp_date;
    $save->quantity = $request->quantity;
    $save->mrp = $request->mrp;
    $save->rate = $request->rate;
    $save->save();
    return redirect('admin/stock')->with('success', 'Farmaco editado com sucesso');
}
}
