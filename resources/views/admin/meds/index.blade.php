@extends('admin.layouts.app')
@section('content')
<div class="pagetitle">
    <h1>Lista de Medicamanetos</h1>
  </div>
  <section class="section">
    <div class="row">
        <div class="col-lg-12">
            @include('_message')
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <a href="{{url('admin/meds/add')}}" class="btn btn-primary">
                        Adicionar medicamentos</a></h5>
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th scope="col">Id</th>
                                    <th scope="col">Nome</th>
                                    <th scope="col">Tipo</th>
                                    <th scope="col">Generico</th>
                                    <th scope="col">Fornecedor</th>
                                    <th>Criado em</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($getRecord as $value )
                                <tr>

                                    <th scope="row">{{$value->id}}</th>
                                    <td>{{$value->name}}</td>
                                    <td>{{$value->pacote}}</td>
                                    <td>{{$value->generic_name}}</td>
                                    <td>{{$value->fornecedor}}</td>
                                    <td>{{date('d-m-Y', strtotime($value->created_at))}}</td>
                                    <td><a href="{{url('admin/meds/edit/'. $value->id)}}" class="btn btn-success">
                                        <i class="bi bi-pencil-square"></i></a></td>
                                    <td><a href="{{url('admin/meds/delete/'. $value->id)}}" class="btn btn-danger">
                                            <i class="bi bi-trash"></i></a></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                </div>
            </div>
        </div>
    </div>
  </section>

@endsection
