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
            <h2>All Products</h2>
            <a class="btn btn-sm btn-primary" href="{{ route('product.create') }}">Create New Product</a>
            <hr>

            @include('layouts.components.message')
            <table class="table">
                <thead>
                    <th>#</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Logo</th>
                    <th>Created At</th>
                    <th>Action</th>
                </thead>
                <tbody>

                    @foreach ($products as $item)
                        <tr>
                        <td>{{ $loop -> iteration  }} </td>
                        <td>{{ $item -> name }}</td>
                        <td>
                          <ul>
                            @foreach ($item -> categories as $cat)
                                <li>{{ $cat -> name }}</li>
                            @endforeach
                          </ul>
                        </td>
                        <td><img style="height:50px;" src="{{ URL::to('media/product/' . $item -> gallery[0] -> file_name ) }}" alt=""></td>
                        <td>{{ \Carbon\Carbon::parse($item -> created_at) -> diffForHumans() }}</td>
                        <td>
                            <a class="" href=""><i class="ti-eye"></i></a>
                            <a class="" href=""><i class="icon-pencil"></i></a>
                            

                            <form action="{{ route('brand.destroy', $item -> id ) }}" method="POST">
                              @csrf 
                              @method('DELETE') 
                              <button type="submit"><i class="ti-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                    
                </tbody>
            </table>
          </div>
        </div>
      </div>
      <!-- end of container-->
    </section>

@endsection 