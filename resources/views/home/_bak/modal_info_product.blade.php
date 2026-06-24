<div class="modal-dialog modal-dialog-centered modal-lg">
    
            <div class="modal-content">
                @if (isset($item_code))
                    @php
                        if ($product_details_obj->status == 'in_stock') 
                        {
                            $status_name = 'IN STOCK';
                            $td_color = '';
                        } else {
                            $status_name = 'OUT OF STOCK';
                            $td_color = 'text-danger';
                        }


                        if(empty($ig_price) )
                        {
                            $cl_color = 'col-dark-grey';
                        }else{
                            $cl_color = 'text-accent';
                        }


                      $path_img = url('template/img/products').'/'.$products_obj->image;
                      if(file_exists($path_img))
                      {
                        $path_img = url('template/img/products').'/blank-product.jpg';
                      }

                    @endphp
                    <div class="modal-header">
                    <h4 class="modal-title">{{ isset($item_code) ? $item_code : 'Test' ; }}</h4>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <!-- Product gallery-->
                            <div class="col-lg-7 col-md-6 pe-lg-0"><img src="{{  $path_img }}" alt="Product" width="640"></div>
                            <!-- Product details-->
                            <div class="col-lg-5 col-md-6 pt-4 pt-lg-0">


                                <div class="mb-3"><span class="h3 fw-normal text-accent me-1 {{ $cl_color }}">฿{{ $ig_price }}<small>.00</small></span></div>
                            
                                <h5 class="h6 mb-3 pb-3 border-bottom"><i class="ci-announcement text-muted fs-lg align-middle mt-n1 me-2"></i>Product info</h5>
                                
                                <h6 class="fs-sm mb-2">Category:</h6>
                                <p class="fs-sm">{{ $categories_obj->name }}</p>
                                
                                <h6 class="fs-sm mb-2">Name:</h6>
                                <p class="fs-sm">{{ $products_obj->name }}</p>

                                <h6 class="fs-sm mb-2">Current Stock:</h6>
                                <p class="fs-sm">{{ $product_details_obj->current_stock }}</p>

                                <h6 class="fs-sm mb-2">Status:</h6>
                                <p class="fs-sm {{ $td_color }}">{{ $status_name }}</p>

                                <h6 class="fs-sm mb-2">Description:</h6>
                                <p class="fs-sm">{{ $products_obj->description }}</p>
                            </div>
                            </div>
                        </div>
                    </div>
                @else
        
                @endif
            </div>
  </div>