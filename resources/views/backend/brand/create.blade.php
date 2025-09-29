@extends('layouts.app')

@section('main')

 <section>
      <div class="container">
        <div class="row">
          <div class="col-md-3 hidden-sm hidden-xs">
            @include('backend.components.sidebar')
            <!-- end of sidebar-->
          </div>
          <div class="col-md-9">
            <h2>Create New Brand</h2>
            <a class="btn btn-sm btn-primary" href="{{ route('brand.index') }}">Back</a>
            <hr>

            @include('layouts.components.message')

            <form action="{{ route('brand.store') }}" method="POST" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:10px;">
                @csrf
                <input class="form-control" type="text" name="name" placeholder="Name">
                <input  type="file" name="logo" >
                <button class="btn btn-primary" type="submit">Create Brand</button>
            </form>
            
          </div>
        </div>
      </div>
      <!-- end of container-->
    </section>

@endsection 