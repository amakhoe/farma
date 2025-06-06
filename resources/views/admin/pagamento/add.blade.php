@extends('admin.layouts.app')
@section('content')
<div class="pagetitle">
    <h1>Adicionar stock</h1>
  </div>
  <section class="section">
    <div class="row">
        <div class="col-lg-12">
            @include('_message')
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">

                            <form action="{{url('admin/pagamento/add')}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Fornecedor<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <select type="text" name="sup_id" class="form-control">
                                            <option value="">fornecedor</option>
                                           @foreach ($GetSuppliers as $me )
                                            <option value="{{$me->id}}">{{$me->sup_name}}</option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">ID DA FATURA<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <select type="text" name="invoices_id" class="form-control">
                                            <option value="">Selecione o id</option>
                                            @foreach ($GetInvoice as $me )
                                            <option value="{{$me->id}}">{{$me->in_id}}</option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">total  a pagar<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="total_amount" class="form-control">
                                    </div>
                                </div>


                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Voucher<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="voucher_number" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Data de compra<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="date" name="purchase_data" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">estado de pagamento<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <select type="text" name="payment_status" class="form-control">
                                            <option value="">metodo de pagamento</option>
                                            <option value="0">pendente</option>
                                             <option value="2">Aceite</option>
                                              <option value="2">Cancelado</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-10">
                                    <button type="submit" class="btn btn-primary">Submeter</button>
                                    </div>
                                </div>
                            </form>
                    </div>
                </div>
            </div>
        </div>
      </section>
@endsection
