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

                            <form action="{{url('admin/credito/edit'. $editRecord->id)}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Nome<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <select type="text" name="customers_id" class="form-control">
                                            <option value="">Cliente</option>
                                            @foreach ($getRecord as $me )
                                            <option value="{{$me->id}}">{{$me->nome}}</option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">saldo<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="net_total" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">data de levantamento<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="date" name="invoice_date" class="form-control">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Saldo total<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="total_amount" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Descontos<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="total_discount" class="form-control" required>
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
