@extends('admin.layouts.app')
@section('content')
<div class="pagetitle">
    <h1>Perfil de admin</h1>
  </div>
  <section class="section">
    <div class="row">
        <div class="col-lg-12">
            @include('_message')
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">

                            <form action="{{url('admin/web/add')}}" method="POST" enctype="multipart/form-data">
                                @csrf


                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Nome<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="web_name" class="form-control">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">foto do sistema<span style="color:red;">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="file" name="logo" class="form-control" >
                                        @if (!@empty($getRecord->logo))
                                        <img src="{{$getRecord->getLogo()}}" width="100px" height="100px">

                                        @endif
                                        <span style="color: red;">{{$errors->first('email')}}
                                    </div>
                                </div>
                                <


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
