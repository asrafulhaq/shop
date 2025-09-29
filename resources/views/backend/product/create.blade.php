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
            <h2>Create New Product</h2>
            <a class="btn btn-sm btn-primary" href="{{ route('product.index') }}">Back</a>
            <hr>

            @include('layouts.components.message')

            <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:10px;">
                @csrf
                <input class="form-control" type="text" name="name" placeholder="Name">
                <input class="form-control" type="text" name="subtitle" placeholder="Subtitle">
                <input class="form-control" type="text" name="regular_price" placeholder="regular_price">
                <input class="form-control" type="text" name="sale_price" placeholder="sale_price">
                <input class="form-control" type="text" name="stock" placeholder="Stock">
                <input class="form-control" type="text" name="short_desc" placeholder="Short Description">
                <input class="form-control" type="text" name="long_desc" placeholder="Long Description">

                <select name="brand" id="" class="form-control">
                  @foreach ($brands as $item)
                    <option value="{{ $item -> id }}">{{ $item -> name }}</option>  
                  @endforeach
                </select>

                  <div class="row">
                    <div class="col-md-6">
                      <p>Select Categories</p>
                          @foreach ($categories as $item)
                              <label>
                                <input type="checkbox" name="category[]" value="{{ $item -> id }}" />
                                {{ $item -> name }}
                              </label> <br>
                          @endforeach
                    </div>

                    <div class="col-md-6">
                      <p>Select Tags</p>
                          @foreach ($tags as $item)
                              <label>
                                <input type="checkbox" name="tags[]" value="{{ $item -> id }}" />
                                {{ $item -> name }}
                              </label> <br>
                          @endforeach
                    </div>
                  </div>
                


                <input  type="file" name="gallery[]" multiple >
                <button class="btn btn-primary" type="submit">Create Product</button>
            </form>
            
          </div>
        </div>
      </div>
      <!-- end of container-->
    </section>

@endsection 