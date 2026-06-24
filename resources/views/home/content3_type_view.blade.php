{{-- 
<div>
  <div class="col-xl-4 col-sm-6">
    <a href="path-to-large-image" class="gallery-item" data-sub-html='<h6 class="fs-sm text-light">Gallery image caption</h6>'>
      <img src="path-to-thumbnail-image" alt="Gallery thumbnail">
      <span class="gallery-item-caption">Gallery image caption</span>
    </a>
  </div>
</div> 
--}}

<!-- Shop by brand-->
 <section class="container text-center py-lg-4">
    <h6 class="pb-2">SHOP BY CATEGORY</h6>
    <div class="row">
      
      @if (@isset($product_types) && count($product_types) > 0)
          @foreach ($product_types as $row_product_type)
                @php
                    $img_src = help_prod_type_img(base64_encode($row_product_type->img_prod_type_id));
                @endphp

                {{-- <div class="col-md-3 col-sm-4 col-6 text-center"><a class="d-block bg-white shadow-sm rounded-3 py-2 py-sm-4 mb-grid-gutter" href="{{ url('get_product_by_type').'/'.base64_encode($row_product_type->product_type_id) }}"><h3>{{ $row_product_type->name_short }}</h3></a></div> --}}
                
                <div class="col-auto col-sm-2 col-6 text-center" title="{{ $row_product_type->name_th }}" >
                  <a class="d-block bg-white shadow-sm py-3 py-sm-4 mb-grid-gutter gallery-item" href="{{ url('get_prod_by_type').'/'.base64_encode($row_product_type->product_type_id).'/'.base64_encode(1) }}">
                    <img class="d-block mx-auto mb-3" src="{{ $img_src }}" style="width: 120px;" alt="type">
                    <h6>{{ $row_product_type->name_short }}</h6>
                    <span class="gallery-item-caption">Click to see</span>
                  </a>
                </div>
          @endforeach
          <div class="col-auto col-sm-2 col-6 text-center" title="สินค้าทั้งหมด" >
            <a class="d-block bg-white shadow-sm py-3 py-sm-4 mb-grid-gutter gallery-item" href="{{ url('get_prod_by_type').'/'.base64_encode(0).'/'.base64_encode(0) }}" data-sub-html='<h6 class="fs-sm text-light">Gallery image caption</h6>'>
              <img class="d-block mx-auto mb-3" src="{{ help_prod_type_img(base64_encode(0)) }}" style="width:67px;" alt="type">
              <h6>ALL</h6>
              <span class="gallery-item-caption">Click to see</span>
            </a>
          </div>
      @endif

      {{-- <div class="col-md-3 col-sm-4 col-6"><a class="d-block bg-white shadow-sm rounded-3 py-3 py-sm-4 mb-grid-gutter" href="#"><img class="d-block mx-auto" src="template/img/shop/brands/ring-01.png" style="width: 150px;" alt="Brand"></a></div> --}}
    </div>
  </section>
