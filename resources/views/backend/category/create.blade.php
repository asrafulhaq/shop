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
            <h2>Create New Category</h2>
            <a class="btn btn-sm btn-primary" href="{{ route('category.index') }}">Back</a>
            <hr>

            @include('layouts.components.message')

            <form action="{{ route('category.store') }}" method="POST" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:10px;">
                @csrf
                <input class="form-control" type="text" name="name" placeholder="Name">
                <input  type="file" name="photo" >
                <button class="btn btn-primary" type="submit">Create Category</button>
            </form>
            
          </div>
        </div>
      </div>
      <!-- end of container-->
    </section>

@endsection 