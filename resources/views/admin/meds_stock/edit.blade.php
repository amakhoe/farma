@extends('admin.layouts.app')
@section('content')
<div class="pagetitle">
    <h1>editar stock dos fornecedores</h1>
  </div>
  <section class="section">
    <div class="row">
        <div class="col-lg-12">
            @include('_message')
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">

                            <form action="{{url('admin/stock/edit/'.$oldRecord->id)}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Nome<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <select type="text" name="medicinas_id" class="form-control">
                                            <option value="">Selecione o farmaco</option>
                                            @foreach ($getRecord as $value )
                                            <option value="{{$value->id}}">
                                                {{$value->name}}
                                            </option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">pacote<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="batch_id" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Nome Generico<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="date" name="exp_date" class="form-control">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Fornecedor<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="quantity" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Fornecedor<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="mrp" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Fornecedor<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="rate" class="form-control" required>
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
