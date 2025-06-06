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
                        <a href="{{url('admin/pagamento/add')}}" class="btn btn-primary">
                        Fazer pagamentos</a></h5>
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
                                @foreach ($GetRecord as $value )
                                <tr>
                                    <th scope="row">{{$value->id}}</th>

                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td><a href="" class="btn btn-success">
                                        <i class="bi bi-pencil-square"></i></a>
                                    <a href="" class="btn btn-danger">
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
