@extends('admin.layouts.app')
@section('content')
<div class="pagetitle">
    <h1>Adicionar Farmacos</h1>
  </div>
  <section class="section">
    <div class="row">
        <div class="col-lg-12">
            @include('_message')
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">

                            <form action="{{url('admin/meds/add')}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Nome<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <select type="text" name="medicinas_id" class="form-control">
                                            <option value="">Selecione o farmaco</option>
                                            @foreach ($getRecord as $me )
                                            <option value="{{$me->id}}">{{$me->name}}</option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Nome<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="name" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Lote N<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="pacote" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Licensa de Fabrico<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="generic_name" class="form-control"/>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Data de fabrico<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                       <input type="date" name="fab_date" class="form-control"/>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Data de validade<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="date" name="exp_date" class="form-control"/>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Fornecedor<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="fornecedor" class="form-control" required>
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
