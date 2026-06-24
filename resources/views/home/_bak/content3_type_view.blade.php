 <!-- Shop by brand-->
 <section class="container text-center py-lg-4">
    <h2 class="h3  pb-4">Product Type</h2>
    <div class="row">
      
      @if (@isset($product_types) && count($product_types) > 0)
          @foreach ($product_types as $row_product_type)
                @php
                    $img_src = help_prod_type_img(base64_encode($row_product_type->img_prod_type_id));
                @endphp

                {{-- <div class="col-md-3 col-sm-4 col-6 text-center"><a class="d-block bg-white shadow-sm rounded-3 py-2 py-sm-4 mb-grid-gutter" href="{{ url('get_product_by_type').'/'.base64_encode($row_product_type->product_type_id) }}"><h3>{{ $row_product_type->name_short }}</h3></a></div> --}}
                
                <div class="col-auto col-sm-4 col-6 text-center" title="{{ $row_product_type->name_th }}"><a class="d-block bg-white shadow-sm rounded-3 py-3 py-sm-4 mb-grid-gutter" href="{{ url('get_prod_by_type').'/'.base64_encode($row_product_type->product_type_id) }}"><h3>{{ $row_product_type->name_short }}</h3><img class="d-block mx-auto" src="{{ $img_src }}" style="width: 120px;" alt="type"></a></div>
          @endforeach
      @endif

      {{-- <div class="col-md-3 col-sm-4 col-6"><a class="d-block bg-white shadow-sm rounded-3 py-3 py-sm-4 mb-grid-gutter" href="#"><img class="d-block mx-auto" src="template/img/shop/brands/ring-01.png" style="width: 150px;" alt="Brand"></a></div> --}}
    </div>
  </section>
