@extends('admin.layouts.app')
@section('content')
<div class="pagetitle">
    <h1>Lista dos Clientes</h1>
  </div>
  <section class="section">
    <div class="row">
        <div class="col-lg-12">
            @include('_message')
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <a href="{{url('admin/clientes/add')}}" class="btn btn-primary">
                        Adicionar Um novo cliente</a></h5>
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th scope="col">Id</th>
                                    <th scope="col">Nome</th>
                                    <th scope="col">Nr de Telefone</th>
                                    <th scope="col">Endereco</th>
                                    <th scope="col">Nome do Medico</th>
                                    <th scope="col">Hospital</th>
                                    <th>Criado em</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($getRecord as $value )
                                <tr>

                                    <th scope="row">{{$value->cl_id}}</th>
                                    <td>{{$value->nome}}</td>
                                    <td>{{$value->fnr}}</td>
                                    <td>{{$value->address}}</td>
                                    <td>{{$value->dr_nome}}</td>
                                    <td>{{$value->dr_address}}</td>
                                    <td>{{date('d-m-Y', strtotime($value->created_at))}}</td>
                                    <td><a href="{{url('admin/clientes/edit/'. $value->id)}}" class="btn btn-success">
                                        <i class="bi bi-pencil-square"></i></a></td>
                                    <td><a href="{{url('admin/clientes/delete/'. $value->id)}}" class="btn btn-danger">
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
