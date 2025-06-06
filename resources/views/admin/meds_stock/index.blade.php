@extends('admin.layouts.app')
@section('content')
<div class="pagetitle">
    <h1>Lista de Stock de Medicamanetos</h1>
  </div>
  <section class="section">
    <div class="row">
        <div class="col-lg-12">
            @include('_message')
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <a href="{{url('admin/stock/add')}}" class="btn btn-primary">
                        Adicionar Stock</a></h5>
                        <a href="{{url('admin/stock/pdfgenerator')}}" class="btn btn-primary">
                            gerar pdf</a></h5>
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th scope="col">Id</th>
                                    <th scope="col">Farmaco</th>
                                    <th scope="col">Batch</th>
                                    <th scope="col">Validade</th>
                                    <th scope="col">quantidade</th>
                                    <th scope="col">MRP</th>
                                    <th scope="col">rate</th>
                                    <th scope="col">Criado em</th>
                                    <th scope="col">Accoes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($getRecord as $value )
                                <tr>
                                    <th scope="row">{{$value->mds_id}}</th>
                                    <td>{{!empty($value->getMedicineName->name) ? $value->getMedicineName->name : ''}}</td>
                                    <td>{{$value->batch_id}}</td>
                                    <td>{{$value->exp_date}}</td>
                                    <td>{{$value->quantity}}</td>
                                    <td>{{$value->mrp}}</td>
                                    <td>{{$value->rate}}</td>
                                    <td>{{date('d-m-Y', strtotime($value->created_at))}}</td>
                                    <td><a href="{{url('admin/stock/edit/'. $value->id)}}" class="btn btn-success">
                                        <i class="bi bi-pencil-square"></i></a>
                                    <a href="{{url('admin/stock/delete/'. $value->id)}}" class="btn btn-danger">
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
