        <div class="sidebar">
            <div class="widget">
                <h6 class="upper">Search Shop</h6>
                <form>
                  <input type="text" placeholder="Search.." class="form-control">
                </form>
              </div>
              <!-- end of widget        -->
              <div class="widget">
                <h6 class="upper">Categories</h6>
                <ul class="nav">

                  @foreach ($category as $item)
                      <li><a href="{{ route('category.product', $item -> slug) }}">{{ $item -> name }}</a>
                  </li>
                  @endforeach
                  


                 
                </ul>
              </div>
              <!-- end of widget        -->
              <div class="widget">
                <h6 class="upper">Trending Products</h6>
                <ul class="nav product-list">

                  @foreach ($brands as $item)
                  <li>
                    <div class="product-thumbnail">
                      <img src="{{ URL::to('media/brands/' . $item -> logo) }}" alt="">
                    </div>
                    <div class="product-summary"><a href="{{ route('brand.product', $item -> slug) }}">{{ $item -> name }}</a><span>$199.99</span>
                    </div>
                  </li>
                  @endforeach
                  
                  
                </ul>
              </div>
              <!-- end of widget          -->
              
              <div class="widget">
                <h6 class="upper">Popular Tags</h6>
                <div class="tags clearfix">

                  @foreach ($tags as $item)
                      <a href="{{ route('tag.product', $item -> slug) }}">{{ $item -> name }}</a>
                  @endforeach
                  

                </div>
              </div>
              <!-- end of widget      -->
            </div>