@extends('admin.layouts.app')
@section('content')
<div class="pagetitle">
    <h1>Fornecedores</h1>
  </div>
  <section class="section">
    <div class="row">
        <div class="col-lg-12">
            @include('_message')
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <a href="{{url('admin/supplier/add')}}" class="btn btn-primary">
                        Adicionar Stock</a></h5>
                        <a href="{{url('admin/supplier/pdfgenerator')}}" class="btn btn-primary">
                            gerar pdf</a></h5>
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th scope="col">Id</th>
                                    <th scope="col">Nome</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Endereco</th>
                                    <th scope="col">Criado em</th>
                                    <th scope="col">Accoes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($getRecord as $value )
                                <tr>
                                    <th scope="row">{{$value->id}}</th>
                                    <td>{{$value->sup_name}}</td>
                                    <td>{{$value->sup_email}}</td>
                                    <td>{{$value->address}}</td>
                                    <td>{{date('d-m-Y', strtotime($value->created_at))}}</td>
                                    <td><a href="{{url('admin/supplier/edit/'. $value->id)}}" class="btn btn-success">
                                        <i class="bi bi-pencil-square"></i></a>
                                    <a href="{{url('admin/supplier/delete/'. $value->id)}}" class="btn btn-danger">
                                            <i class="bi bi-trash"></i></a>
                                        </td>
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
