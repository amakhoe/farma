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
                        <a href="{{url('admin/credito/add')}}" class="btn btn-primary">
                        + Adicionar Stock</a></h5>
                        <a href="{{url('admin/stock/pdfgenerator')}}" class="btn btn-primary">
                            gerar pdf</a></h5>
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th scope="col">Id</th>
                                    <th scope="col">Saldo Total</th>
                                    <th scope="col">Data de lancamento</th>
                                    <th scope="col">Nome do beneficiario</th>
                                    <th scope="col">saldo contabilistico</th>
                                    <th scope="col">desconto</th>
                                    <th scope="col">data de criacao</th>
                                    <th scope="col">Accoes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($getRecord as $value )
                                <tr>
                                    <th scope="row">{{$value->in_id}}</th>
                                    <td>{{$value->net_total}}</td>
                                    <td>{{$value->invoice_date}}</td>
                                    <td>{{$value->getCustomerName->nome}}</td>
                                    <td>{{$value->total_amount}}</td>
                                    <td>{{$value->total_discount}}</td>
                                    <td>{{date('d-m-Y', strtotime($value->created_at))}}</td>
                                    <td><a href="{{url('admin/credito/edit/'. $value->id)}}" class="btn btn-success">
                                        <i class="bi bi-pencil-square"></i></a>
                                    <a href="{{url('admin/credito/delete/'. $value->id)}}" class="btn btn-danger">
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
