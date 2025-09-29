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
            <h2>All Tags</h2>
            <a class="btn btn-sm btn-primary" href="{{ route('tag.create') }}">Create Tag</a>
            <hr>

            @include('layouts.components.message')
            <table class="table">
                <thead>
                    <th>#</th>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Created At</th>
                    <th>Action</th>
                </thead>
                <tbody>

                    @foreach ($tags as $item)
                        <tr>
                        <td>{{ $loop -> iteration  }} </td>
                        <td>{{ $item -> name }}</td>
                        <td>{{ $item -> slug }}</td>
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