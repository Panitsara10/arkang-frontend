

 
      <!-- Products grid-->
      @if ( isset($list_products) && count($list_products) > 0)
           <div class="row row-cols-lg-4 row-cols-md-3 row-cols-sm-2 row-cols-1 gy-sm-4 gy-3 pt-sm-3">
                @php
                    $count = 1;
                    $check_product_code_parent = '';
                @endphp
                  
                @foreach ($list_products as $row_products)

                    @php
                          $count++;

                          $path_img = help_prod_img(base64_encode($row_products->img_file_id));

                          $color_tag = help_color_discount_tag($row_products->bp_disc);

                          if($row_products->sell_outlet_price > 0)
                          {
                            $sell_price = '฿'.number_format($row_products->sell_outlet_price);
                            $member_price = '฿'.number_format($row_products->sell_price1);
                          }else{
                            $sell_price = '฿'.number_format($row_products->sell_price1);
                            if (isset($member)) {
                              $member_price = help_price_per_member_type($member,$row_products);
                            }else{
                              $member_price = !empty($row_products->sell_price4)&&($row_products->sell_price4>0) ? '฿'.number_format($row_products->sell_price4).' (Special price)' :'' ;
                            }
                          }
                    @endphp

                        {{-- @if( strlen($row_products->image) > 3 ) --}}

                          <!-- Product-->
                          <div class="col mb-2">
                            <article class="card h-100 border-0 shadow product-card">
                                <!-- Product card (Grid) -->

                                {{-- <div class="card product-card"> --}}
                                  @if ($row_products->sell_outlet_price > 0)
                                        <span class="badge bg-danger badge-shadow align-middle" style="margin-left:-5px !important;margin-top:-5px !important">One Price</span>
                                    @php
                                        $add_style_badge = 'margin-top:20px !important';
                                    @endphp
                                  @else
                                    @php
                                        $add_style_badge = 'margin-top:-5px !important';
                                    @endphp
                                  @endif
                                  
                                  @if ($row_products->qty_on_hand<3)
                                    <span class="badge bg-dark-grey" style="margin-left:-5px !important;{{ $add_style_badge }}"> Low stock</span>
                                  @endif

                                  <a class="card-img-top d-block product-meta" href="{{ url('show_prod_page').'/'.base64_encode($row_products->product_code) }}" title="Click">
                                      
                                      <div class="card-img-top position-relative overflow-hidden">
                                        <button class="btn-wishlist btn-sm position-absolute top-0 end-0" type="button" data-bs-toggle="tooltip" data-bs-placement="left" style="margin: 7px;" aria-label="Copy Link" data-bs-original-title="Copy Link" onclick="js_copy_prod_page_link('{{ url('show_prod_page').'/'.base64_encode($row_products->product_code) }}');return false;" title="Copy Link"><i class="ci-copy"></i></button>
                                        <img src="{{ $path_img }}" alt="Product">
                                      </div>
                                
                                      <div class="card-body">
                                              <div class="d-flex justify-content-between pt-1">
                                                <div class=""><h6 class="fs-sm">{{ isset($row_products->product_type_id)&&($row_products->product_type_id==11)?$row_products->product_code_parent:$row_products->product_code }}</h6></div>
                                                <div><h3 class="product-title fs-sm">{{ $row_products->type_name }}</h3></div>
                                              </div>
                                    
                                              <div class="d-flex justify-content-between pt-1">
                                                <div class="product-price f15"><span class="text-accent">{{ $sell_price }}</span> </div>
                                                <div >
                                                  @if ($row_products->sell_outlet_price <= 0)
                                                    <i class="ci-lable text-body f18 {{ $color_tag['cl_txt_color'] }}" ></i>
                                                  @endif
                                                </div>
                                              </div>

                                              <div class="d-flex justify-content-between pt-1">
                                                <div class="product-price f12" >
                                                  @if ($row_products->sell_outlet_price > 0)
                                                    <del>{{ $member_price }}</del>
                                                  @else
                                                    {{ $member_price }}
                                                  @endif
                                                </div>

                                                <div class="product-price f12">
                                                 
                                                </div>
                                                
                                              </div>  
                                      </div>
                                  </a>
    
                                  <div class="card-body card-body-hidden">
                                    {{-- SIZE RING --}}
                                    {{-- @if ($row_products->product_type_id==11)
                                      <div class="d-flex mb-2">
                                        <select class="form-select form-select-sm me-2">
                                          <option>XS</option>
                                          <option>S</option>
                                          <option>M</option>
                                          <option>L</option>
                                          <option>XL</option>
                                        </select>
                                        <button class="btn btn-primary btn-sm" type="button">
                                          <i class="ci-cart fs-sm me-1"></i>
                                          Add to Cart
                                        </button>
                                      </div>
                                    @endif --}}
                                    
                                    <div class="text-center">
                                      <a class="card-img-top d-block product-meta  text-primary" href="{{ url('show_prod_page').'/'.base64_encode($row_products->product_code) }}" title="Click">
                                        <i class="ci-eye align-middle me-1  text-primary"></i>
                                        Quick view
                                      </a>
                                    </div>

                                  </div>

                                {{-- </div> --}}
                            </article>
                        
                          </div>

                        {{-- @endif --}}

                   

                    @php
                        $check_product_code_parent=$row_products->product_code_parent;
                    @endphp

                @endforeach
              

        </div>

        @if($count_search > 20)
        <!-- Pagination-->
          <div class="d-flex justify-content-between pt-4 "> 
              <div class="mb-0">{{ $list_products->links() }}</div>
          </div>
      @endif

      @else
      <!-- Secondary alert -->
          <div class="alert alert-warning d-flex col-md col-12" role="alert">
            <div class="alert-icon">
              <i class="ci-security-announcement"></i>
            </div>
            <div>Can't find the information you are looking for?</div>
          </div>
      @endif
      
    </main>
   
  
    <!-- Back To Top Button--><a class="btn-scroll-top" href="#top" data-scroll><span class="btn-scroll-top-tooltip text-muted fs-sm me-2">Top</span><i class="btn-scroll-top-icon ci-arrow-up">   </i></a>

    <script>

      // AJAX SHOW MODAL
      function js_get_modal_product(product_code,price)
      {
        //alert(product_code);
          $.ajax({
              type:'GET',
              url:"{{ url('show_modal_info_product/') }}",
              data: {"key1": product_code,"key2": price},
              success:function(data) {
                  $('#quick-product').modal('show');
                  $('#quick-product').html(data.html1);
                  console.log(data);
              }
          });
      }
  
    </script>