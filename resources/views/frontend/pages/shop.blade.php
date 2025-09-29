@extends('layouts.app')

@section('main')


    <section>
      <div class="container">
        <div class="row">
          <div class="col-md-3 hidden-sm hidden-xs">
           @include('layouts.components.shop-sidebar')
            <!-- end of sidebar-->
          </div>
          <div class="col-md-9">
            <div class="shop-menu">
              <div class="row">
                <div class="col-sm-8">
                  <h6 class="upper">Displaying 6 of 18 results</h6>
                </div>
                <div class="col-sm-4">
                  <div class="form-select">
                    <select name="type" class="form-control">
                      <option selected="selected" value="">Sort By</option>
                      <option value="">What's new</option>
                      <option value="">Price high to low</option>
                      <option value="">Price low to high</option>
                    </select>
                  </div>
                </div>
              </div>
              <!-- end of row-->
            </div>
            <div class="container-fluid">
              <div class="row">

                @foreach ($products as $item)
                  <div class="col-md-4 col-sm-6">
                  <div class="shop-product">
                    <div class="product-thumb">
                      <a href="{{ url('/shop/' . $item -> slug) }}">
                        <img src="{{ URL::to('media/product/' . $item -> gallery[0] -> file_name) }}" alt="">
                      </a>
                      <div class="product-overlay"><a href="#" class="btn btn-color-out btn-sm">Add To Cart<i class="ti-bag"></i></a>
                      </div>
                    </div>
                    <div class="product-info">
                      <h4 class="upper"><a href="#">{{ $item -> name }}</a> </h4>
                        
                      @if($item -> sale_price) 
                        <span style="text-decoration: line-through;">{{ $item -> regular_price }} BDT</span> 
                        <span>{{ $item -> sale_price }} BDT</span> 
                      @else 
                        <span>{{ $item -> regular_price }} BDT</span> 
                      @endif


                      <div class="save-product"><a href="#"><i class="icon-heart"></i></a>
                      </div>
                    </div>
                  </div>
                </div>
                @endforeach
               

              </div>
              <!-- end of row-->
              <ul class="pagination">
                <li><a href="#" aria-label="Previous"><span aria-hidden="true"><i class="ti-arrow-left"></i></span></a>
                </li>
                <li class="active"><a href="#">1</a>
                </li>
                <li><a href="#">2</a>
                </li>
                <li><a href="#">3</a>
                </li>
                <li><a href="#">4</a>
                </li>
                <li><a href="#">5</a>
                </li>
                <li><a href="#" aria-label="Next"><span aria-hidden="true"><i class="ti-arrow-right"></i></span></a>
                </li>
              </ul>
              <!-- end of pagination-->
            </div>
          </div>
        </div>
      </div>
      <!-- end of container-->
    </section>

@endsection 