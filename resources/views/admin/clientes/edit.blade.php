@extends('admin.layouts.app')
@section('content')
<div class="pagetitle">
    <h1>Editar Clientes</h1>
  </div>
  <section class="section">
    <div class="row">
        <div class="col-lg-12">
            @include('_message')
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">

                            <form action="{{url('admin/clientes/edit/'.$getRecord->id)}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row md-3">
                                    <label class="col-sm-2 col-form-label">Nome<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="nome" value="{{$getRecord->nome}}" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row md-3">
                                    <label class="col-sm-2 col-form-label">Numero de Telefone<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="fnr" class="form-control"  value="{{$getRecord->fnr}}" required>
                                    </div>
                                </div>
                                <div class="row md-3">
                                    <label class="col-sm-2 col-form-label">Endereco<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <textarea type="text" name="address" class="form-control" value="{{$getRecord->address}}"></textarea>
                                    </div>
                                </div>
                                <div class="row md-3">
                                    <label class="col-sm-2 col-form-label">Nome do Medico<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="dr_nome" class="form-control" value="{{$getRecord->dr_nome}}" required>
                                    </div>
                                </div>
                                <div class="row md-3">
                                    <label class="col-sm-2 col-form-label">Hospital<span style="color:red;" >*</span></label>
                                    <div class="col-sm-10">
                                        <textarea type="text" name="dr_address" class="form-control" value="{{$getRecord->dr_address}}"></textarea>
                                    </div>
                                </div>
                                <div class="row md-3">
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
