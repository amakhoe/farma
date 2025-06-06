@extends('admin.layouts.app')
@section('content')
<div class="pagetitle">
    <h1>Adicionar Fornecedores</h1>
  </div>
  <section class="section">
    <div class="row">
        <div class="col-lg-12">
            @include('_message')
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">

                            <form action="{{url('admin/supplier/add')}}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Nome<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="sup_name" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Email<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="sup_email" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">contactos<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="cont" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Endereco<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="address" class="form-control" required>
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
