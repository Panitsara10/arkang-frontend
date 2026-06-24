  
@extends('main_view')

@section('main_content')

<style>
  .bs-line:hover {
    background-color: #88b04b;
    box-shadow: 0 .5rem 1.125rem -.5rem rgba(#88b04b, .9);
    &.bs-light { color: #88b04b; }
  }
  .bs-link:hover {
    background-color: #FFC107;
    box-shadow: 0 .5rem 1.125rem -.5rem rgba(#FFC107, .9);
    &.bs-light { color: #FFC107; }
  }
</style>
     
<main>
     <div class="page-title-overlap pt-4" style="background-color:#765827;">
        <div class="container d-lg-flex justify-content-between py-2 py-lg-3">
          <div class="order-lg-2 mb-3 mb-lg-0 pt-lg-2">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb breadcrumb-light flex-lg-nowrap justify-content-center justify-content-lg-start">
                <li class="breadcrumb-item"><a class="text-nowrap" href="{{ url('/') }}"><i class="ci-home"></i>Home</a></li>
                <li class="breadcrumb-item text-nowrap"><a href="{{ url('/')}}">{{ $title_name }}</a>
                </li>
                <li class="breadcrumb-item text-nowrap active" aria-current="page">Product Page</li>
              </ol>
            </nav>
          </div>
          <div class="order-lg-1 pe-lg-4 text-center text-lg-start">
            <h1 class="h3 text-light mb-0">{{ $title_name }}</h1>
          </div>
        </div>
      </div>

      <!-- Gallery + details-->
      <div class="container">
              <div class="bg-light shadow-lg rounded-3 px-4 py-3 mb-5">
                <div class="px-lg-3">
                  <div class="row">
                    <!-- Product gallery-->
                    <div class="col-lg-7 pe-lg-0 pt-lg-4">
                      <div class="product-gallery">

                        <div class="product-gallery-preview order-sm-2">
                            @if (isset($img_files) && count($img_files) > 0)
                                @foreach ($img_files as $row_img_file)
                                @php
                                    $img_src = help_prod_img(base64_encode($row_img_file->img_file_id));
                                @endphp
                                    <div class="product-gallery-preview-item {{ ($row_img_file->file_main_flag==1)?'active':'' }}" id="id_{{ $row_img_file->img_file_id }}"><img class="image-zoom" src="{{ $img_src }}" data-zoom="{{ $img_src }}" alt="Product image">
                                      <div class="image-zoom-pane"></div>
                                    </div>
                                @endforeach
                            @else
                              <div class="product-gallery-preview-item active" id="id_blank"><img class="image-zoom" src="{{help_prod_img(base64_encode(0))}}" data-zoom="{{help_prod_img(base64_encode(0))}}" alt="Product image">
                                <div class="image-zoom-pane"></div>
                              </div> 
                            @endif
                        </div>

                        <div class="product-gallery-thumblist order-sm-1">
                          
                                @if (isset($img_files) && count($img_files) > 0)
                                      @foreach ($img_files as $row_img_file)
                                      @php
                                          $img_src = help_prod_img(base64_encode($row_img_file->img_file_id));
                                      @endphp
                                          <a class="product-gallery-thumblist-item {{ ($row_img_file->file_main_flag==1)?'active':'' }}" href="#id_{{ $row_img_file->img_file_id }}">
                                            <img src="{{ $img_src }}" alt="Product thumb">
                                          </a>          
                                      @endforeach
                                  @else
                                    <a class="product-gallery-thumblist-item active" href="#id_blank">
                                        <img src="{{help_prod_img(base64_encode(0))}}" alt="Product thumb">  
                                    </a>    
                                  @endif
                                

                                {{-- VEDIO LINK--}}
                                {{-- <a class="product-gallery-thumblist-item video-item" href="https://www.youtube.com/watch?v=1vrXpMLLK14">
                                  <div class="product-gallery-thumblist-item-text"><i class="ci-video"></i>Video</div></a> --}}
                        </div>
                      
                      </div>
                    </div>
                    <!-- Product details-->
                    @php
                        $color_tag = help_color_discount_tag($product->bp_disc);
                    @endphp
                    <div class="col-lg-5 pt-4 pt-lg-0">
                      <div class="product-details ms-auto pb-3">
                        
                        <div class="d-flex justify-content-between align-items-center mb-2"><a href="#reviews" data-scroll>
                            <div class="star-rating">
                              <span class="h3 fw-normal text-accent me-1">฿{{ $product->sell_price1 }} </span>
                              <span class="badge bg-danger badge-shadow align-middle mt-n2">Sale</span>
                            </div>
                            
                            <span class="d-inline-block fs-sm text-body align-middle mt-1 ms-1"></span></a>
                            <i class="ci-lable text-body f28 {{ $color_tag['cl_txt_color'] }}" title="-{{ $color_tag['percent_discount'] }}%"></i>
                        </div>

                        <div class="mb-3">
                          <span class="text-muted fs-lg me-3">{{ !empty($product->sell_price4)&&($product->sell_price4>0) ? '฿'.$product->sell_price4.' (Special price)' :'' }}</span>
                        </div>

                        <div class="fs-sm mb-4"><span class="text-heading fw-medium me-1">Color:</span><span class="text-muted" id="colorOption">{{ $product->color }}</span></div>
                        
                        <div class="position-relative me-n4 mb-5">
                          <div class="product-badge product-available mt-n1"><i class="ci-security-check"></i>Product available</div>
                        </div>

                        <form class="mb-grid-gutter" method="post">
                          <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center pb-1">
                              <label class="form-label" for="product-size">Size:</label><a class="nav-link-style fs-sm" href="#size-chart" data-bs-toggle="modal"><i class="ci-ruler lead align-middle me-1 mt-n1"></i>Size guide</a>
                            </div>
                            <select class="form-select" required id="product-size">
                              <option value="">Select size</option>
                              <option value="xs">XS</option>
                              <option value="s">S</option>
                              <option value="m">M</option>
                              <option value="l">L</option>
                              <option value="xl">XL</option>
                            </select>
                          </div>
                          <div class="mb-3 d-flex align-items-center">
                            <select class="form-select me-3" style="width: 5rem;">
                              <option value="1">1</option>
                              <option value="2">2</option>
                              <option value="3">3</option>
                              <option value="4">4</option>
                              <option value="5">5</option>
                            </select>
                            <button class="btn btn-primary btn-shadow d-block w-100" type="submit"><i class="ci-cart fs-lg me-2"></i>Add to Cart</button>
                          </div>
                        </form>
                        <!-- Product panels-->
                        <div class="accordion mb-4" id="productPanels">
                          <div class="accordion-item">
                            <h3 class="accordion-header"><a class="accordion-button" href="#productInfo" role="button" data-bs-toggle="collapse" aria-expanded="true" aria-controls="productInfo"><i class="ci-announcement text-muted fs-lg align-middle mt-n1 me-2"></i>Product info</a></h3>
                            <div class="accordion-collapse collapse show" id="productInfo" data-bs-parent="#productPanels">
                              <div class="accordion-body">
                                <h6 class="fs-sm mb-2">Composition</h6>
                                <ul class="fs-sm ps-4">
                                  <li>{{ $product->color }}</li>
                                  <li>{{ $product->description }}</li>
                                </ul>
                              </div>
                            </div>
                          </div>
                        </div>
                        <!-- Sharing-->
                        <label class="form-label d-inline-block align-middle my-2 me-3">Share:</label>
                        
                        {{-- <a class="btn-social bs-tiktok me-2 my-2" href="#" target="_blank" onclick="js_share_social_media_link('tiktok');"><i class="ci-tiktok"></i></a> --}}
                        <a class="btn-social bs-instagram me-2 my-2" href="#" target="_blank" onclick="js_share_social_media_link('ig');"><i class="ci-instagram"></i></a>
                        <a class="btn-social bs-facebook me-2 my-2" href="#" target="_blank" onclick="js_share_social_media_link('fb');"><i class="ci-facebook"></i></a>
                        <a class="btn-social bs-line me-2 my-2" href="#" target="_blank" onclick="js_share_social_media_link('line');"><i class="fa-brands fa-line"></i></a>
                        <a class="btn-social bs-link me-2 my-2" href="#" onclick="js_copy_link();return false;" ><i class="ci-link"></i></a>
                        
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      </div>

       <!-- Back To Top Button--><a class="btn-scroll-top" href="#top" data-scroll><span class="btn-scroll-top-tooltip text-muted fs-sm me-2">Top</span><i class="btn-scroll-top-icon ci-arrow-up">   </i></a>
</main>
       <script>
          function js_copy_link() 
          {
          // document.getElementById("id_input_url_current").innerHTML = window.location.href;
            var url_current = window.location.href;

                  // // Select the text field
                  // url_current.select();
                  // url_current.setSelectionRange(0, 99999); // For mobile devices

                  // Copy the text inside the text field
                  navigator.clipboard.writeText(url_current);

                  // Alert the copied text
                  alert("Copied the text: " + url_current);
          } 

          function js_share_social_media_link(social)
          {
            var url_current_share = window.location.href; // link current page
            
            switch (social) {
              case 'fb':
                  window.location.href = 'https://www.facebook.com/sharer/sharer.php?u='+url_current_share;
                break;

              case 'ig':
                  window.location.href = 'https://www.instagram.com/?url='+url_current_share;
                break;

              case 'tiktok':
                  window.location.href = 'https://www.facebook.com/sharer/sharer.php?u='+url_current_share;
                break;

              case 'line':
                  window.location.href = 'https://social-plugins.line.me/lineit/share?url='+url_current_share;
                break;

              case 'twitter':
                  window.location.href = 'https://twitter.com/intent/tweet?text='+url_current_share;
                break;
            
              // default:
              //   break;
            }
            return false ;
          }

        
       </script>
@endsection

{{-- https://www.facebook.com/sharer/sharer.php?u=http://127.0.0.1:8000/show_prod_page/QUtSMzYxUkctNg== --}}