  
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
     <div class="page-title-overlap " style="background-color:#a97a4e; padding-bottom: 5rem !important;">
        <div class="container d-lg-flex justify-content-between py-2 py-lg-3">
          <div class="order-lg-2 mb-3 mb-lg-0 pt-lg-2">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb breadcrumb-light flex-lg-nowrap justify-content-center justify-content-lg-start">
                <li class="breadcrumb-item"><a class="text-nowrap" href="{{ url('/') }}"><i class="ci-home"></i>Home</a></li>
                </li>
                <li class="breadcrumb-item text-nowrap active" aria-current="page">Product Page</li>
              </ol>
            </nav>
          </div>
          <div class="order-lg-1 pe-lg-4 text-center text-lg-start">
            <h1 class="h3 text-light mb-0">{{ $product->type_name }} ( {{ $title_name }} )</h1>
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
                                          $img_src = help_img_profile(base64_encode($row_img_file->img_file_id));
                                      @endphp
                                          <a class="product-gallery-thumblist-item {{ ($row_img_file->file_main_flag==1)?'active':'' }}" href="#id_{{ $row_img_file->img_file_id }}">
                                            <img src="{{ $img_src }}" alt="Product thumb">
                                          </a>          
                                      @endforeach
                                  @else
                                    <a class="product-gallery-thumblist-item active" href="#id_blank">
                                        <img src="{{help_img_profile(base64_encode(0))}}" alt="Product thumb">  
                                    </a>    
                                  @endif
                                
                                {{-- VEDIO LINK--}}
                                @if (strlen($product->vdo_link)>10)
                                    <a class="product-gallery-thumblist-item video-item" href="{{ $product->vdo_link }}">
                                    <div class="product-gallery-thumblist-item-text"><i class="ci-video"></i>Video</div></a>
                                @endif

                        </div>
                      
                      </div>
                    </div>
                    <!-- Product details-->
                    @php
                        $color_tag = help_color_discount_tag($product->bp_disc);

                        if($product->sell_outlet_price > 0)
                        {
                          $sell_price = '฿'.number_format($product->sell_outlet_price);
                          $member_price = '฿'.number_format($product->sell_price1);
                        }else{
                          $sell_price = '฿'.number_format($product->sell_price1);
                          if (isset($member)) {
                            $member_price = help_price_per_member_type($member,$product);
                          }else{
                            $member_price = !empty($product->sell_price4)&&($product->sell_price4>0) ? '฿'.number_format($product->sell_price4).' (Special price)' :'' ;
                          }
                        }

                    @endphp
                    <div class="col-lg-5 pt-4 pt-lg-0">
                      <div class="product-details ms-auto pb-3">
                        
                        <div class="d-flex justify-content-between align-items-center mb-2"><a href="#reviews" data-scroll>
                            <div class="star-rating">
                              <span class="h3 fw-normal text-accent me-1">
                                {{ $sell_price }} 
                              </span>
                            </div>
                            
                            <span class="d-inline-block fs-sm text-body align-middle mt-1 ms-1"></span></a>
                            @if ($product->sell_outlet_price > 0)
                              <span class="badge bg-danger badge-shadow align-middle mt-n2">One Price</span>
                            @else
                              <i class="ci-lable text-body f28 {{ $color_tag['cl_txt_color'] }}" ></i>
                            @endif
                            
                        </div>

                        <div class="mb-4">
                          <span class="text-muted fs-lg me-2">
                            @if ($product->sell_outlet_price > 0)
                              <del>{{ $member_price }}</del>
                            @else
                              {{ $member_price }}
                            @endif
                          </span>
                        </div>

                        <div class="position-relative me-n4 mb-4 mt-4">
                         
                          <div class="">
                            @if (isset($member->member_type_id)&&$member->member_type_id==2)
                            <i class="ci-arrow-right-circle fs-xs align-middle ms-1 text-primary"></i> <a href="javascript: void(0);" class="fs-md" onclick="js_get_modal_prod_preview('{{ base64_encode($product->product_id) }}');" title="Modal Preview">ข้อมูลสำหรับการขาย</a> 
                            @else
                              &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            @endif
                          </div>

                          @if ($product->qty_on_hand>2)
                                <div class="product-badge product-available mt-n1"><i class="ci-security-check"></i>Product available</div>
                          @else
                                <div class="product-badge product-not-available mt-n1 "><a href=""><i class="ci-security-check"></i> Product low stock</a></div>
                                {{-- <div class="product-badge"><span class="badge bg-warning pt-2 pb-2 f15 mt-n1"><i class="ci-security-check"></i> Product low stock</span></div> --}}
                          @endif

                        </div>

                        <!-- Ring Size -->
                        @if ($product->product_type_id==11)
                          <form class="mb-grid-gutter" method="post" style="margin-bottom: 1.2rem !important;">
                            <div class="mb-2">
                              <div class="d-flex justify-content-between align-items-center pb-1">
                                <label class="form-label" for="product-size">Size:</label><a class="nav-link-style fs-sm" href="#size-chart" data-bs-toggle="modal"><i class="ci-ruler lead align-middle me-1 mt-n1"></i>Size guide</a>
                              </div>
                              <select class="form-select" required id="product-size">
                                <option value="">Select size</option>
                                @if (isset($product_sizes)&&count($product_sizes)>0)
                                    @foreach ($product_sizes as $row_size)
                                      <option value="{{ $row_size->product_code }}">{{ $row_size->prod_size }}</option>
                                    @endforeach
                                @endif
                                
                              </select>
                            </div>
                            {{-- <div class="mb-3 d-flex align-items-center">
                              <select class="form-select me-3" style="width: 5rem;">
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                              </select>
                              <button class="btn btn-primary btn-shadow d-block w-100" type="submit"><i class="ci-cart fs-lg me-2"></i>Add to Cart</button>
                            </div> --}}
                          </form>
                        @endif

                        <p class="mb-2"><i class="h6 text-body ci-telegram"></i>  <strong>ฟรีค่าจัดส่ง EMS ที่มียอดสูงกว่า 1,000 ฿</strong> </p>
                        

                        <!-- Product panels-->
                        <div class="accordion mb-4" id="productPanels">
                          
                          <div class="accordion-item">
                            <h3 class="accordion-header">
                              <a class="accordion-button" href="#productInfo" role="button" data-bs-toggle="collapse" aria-expanded="true" aria-controls="productInfo"><i class="ci-announcement text-muted fs-lg align-middle mt-n1 me-2"></i>Product info</a> 
                            </h3>
                            <div class="accordion-collapse collapse show" id="productInfo" data-bs-parent="#productPanels">
                              <div class="accordion-body">
                                <h6 class="fs-sm mb-2">Composition <small>{{ date('d M Y',$product->update_time) }}</small></h6>
                                
                                <ul class="fs-sm ps-4">
                                  @if(strlen($product->prod_material) > 1)<li>วัสดุ {{ $product->prod_material }}</li>@endif
                                  @if(strlen($product->prod_color) > 0)<li>สีชุบ {{ $product->prod_color }}</li>@endif
                                  @if(strlen($product->prod_style) > 0)<li>อัญมณี {{ $product->prod_style }}</li>@endif
                                  @if(strlen($product->prod_remark_th) > 0)<li>{{ $product->prod_remark_th }}</li>@endif
                                  {{-- @if(strlen($product->description) > 2)<li>รายละเอียด {{ $product->description }}</li>@endif --}}
                                  @if(strlen($product->prod_size) > 0 && ($product->product_type_id!=11))<li>ขนาด {{ $product->prod_size }}</li>@endif
                                  @if(strlen($product->prod_height) > 1)<li>สูง {{ $product->prod_height }}</li>@endif
                                  @if(strlen($product->prod_width) > 1)<li>กว้าง {{ $product->prod_width }}</li>@endif
                                  @if(strlen($product->prod_length) > 1)<li>ยาว {{ $product->prod_length }}</li>@endif
                                  @if(strlen($product->prod_weight) > 1)<li>น้ำหนัก {{ $product->prod_weight }}</li>@endif
                                </ul>
                              </div>
                            </div>
                          </div>

                          {{-- <div class="accordion-item">
                            <h3 class="accordion-header"><a class="accordion-button collapsed" href="#shippingOptions" role="button" data-bs-toggle="collapse" aria-expanded="true" aria-controls="shippingOptions"><i class="ci-delivery text-muted lead align-middle mt-n1 me-2"></i>Shipping options</a></h3>
                            <div class="accordion-collapse collapse" id="shippingOptions" data-bs-parent="#productPanels">
                              <div class="accordion-body fs-sm">
                                <div class="d-flex justify-content-between border-bottom pb-2">
                                  <div>
                                    <div class="fw-semibold text-dark">Courier</div>
                                    <div class="fs-sm text-muted">2 - 4 days</div>
                                  </div>
                                  <div>$26.50</div>
                                </div>
                                <div class="d-flex justify-content-between border-bottom py-2">
                                  <div>
                                    <div class="fw-semibold text-dark">Local shipping</div>
                                    <div class="fs-sm text-muted">up to one week</div>
                                  </div>
                                  <div>$10.00</div>
                                </div>
                                <div class="d-flex justify-content-between pt-2">
                                  <div>
                                    <div class="fw-semibold text-dark">Local pickup from store</div>
                                    <div class="fs-sm text-muted">&mdash;</div>
                                  </div>
                                  <div>$0.00</div>
                                </div>
                              </div>
                            </div>
                          </div> --}}

                        </div>
                        <!-- Sharing-->
                        <label class="form-label d-inline-block align-middle my-2 me-3">Share:</label>
                        
                        {{-- <a class="btn-social bs-tiktok me-2 my-2" href="#" target="_blank" onclick="js_share_social_media_link('tiktok');"><i class="ci-tiktok"></i></a> --}}
                        {{-- <a class="btn-social bs-instagram me-2 my-2" href="#" target="_blank" onclick="js_share_social_media_link('ig');" title="instagram share"><i class="ci-instagram"></i></a> --}}
                        <a class="btn-social bs-facebook me-2 my-2" href="#" target="_blank" onclick="js_share_social_media_link('fb');" title="facebook share"><i class="ci-facebook"></i></a>
                        <a class="btn-social bs-line me-2 my-2" href="#" target="_blank" onclick="js_share_social_media_link('line');" title="line share"><i class="fa-brands fa-line"></i></a>
                        <a class="btn-social bs-link me-2 my-2" href="#" onclick="js_copy_prod_page_link('{{ url('show_prod_page').'/'.base64_encode($product->product_code) }}');return false;" title="copy link"><i class="ci-copy"></i></a>
                        
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      </div>

      <!-- Size chart modal-->
      <div class="modal fade" id="size-chart">
        <div class="modal-dialog modal-dialog-scrollable">
          <div class="modal-content">
            <div class="modal-header " style="background-color:#a97a4e ;">
              <h4 class="mb-0 col-white">Ring size guide</h4>
              <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
              <div class="tab-content">
                <div class="tab-pane fade show active" id="ringsize" role="tabpanel">
                  <div class="table-responsive">
                    <table class="table fs-sm text-center mb-0">
                      <thead>
                        <tr>
                          
                          <th class="align-middle bg-secondary">Arkang<br>Sizes</th>
                          <th class="align-middle">Daimeter <div>(mm.)</div> </th>
                          <th class="align-middle">Circumference <div>(mm.)</div></th>
                          <th class="align-middle">EU<br>Sizes</th>
                          <th class="align-middle">UK<br>Sizes</th>
                          <th class="align-middle">JP<br>Sizes</th>
             
                        </tr>
                      </thead>
                      <tbody>
                        @if (isset($ring_sizes) && count($ring_sizes) > 0)
                            @foreach ($ring_sizes as $row_size)
                              <tr>
                                <td class="bg-secondary fw-medium">{{ $row_size->size_no_ak}}</td>
                                <td>{{ $row_size->daimeter_mm}}</td>
                                <td>{{ $row_size->circumference_mm}}</td>
                                <td>{{ $row_size->size_no_eu_ru}}</td>
                                <td>{{ $row_size->size_no_au_nz_uk}}</td>
                                <td>{{ $row_size->size_no_jp_cn_in_kr}}</td>
                              </tr>
                            @endforeach
                        @else
                            <tr>
                              <td rowspan="6">ไม่พบข้อมูล</td>
                            </tr>
                        @endif
             
                      </tbody>
                    </table>
                  </div>
                </div>
                
              </div>
            </div>
          </div>
        </div>
      </div>

       <!-- Back To Top Button--><a class="btn-scroll-top" href="#top" data-scroll><span class="btn-scroll-top-tooltip text-muted fs-sm me-2">Top</span><i class="btn-scroll-top-icon ci-arrow-up">   </i></a>
</main>

<div id="id_msg_prod_page"></div>

<!-- Modal Form -->
<div id="modal_prod_preview" class="modal fade" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="staticBackdropLabel" aria-hidden="true" ></div>

       <script>
          // function js_copy_link() 
          // {
          // // document.getElementById("id_input_url_current").innerHTML = window.location.href;
          //   var url_current = window.location.href;

          //         // // Select the text field
          //         // url_current.select();
          //         // url_current.setSelectionRange(0, 99999); // For mobile devices

          //         // Copy the text inside the text field
          //         navigator.clipboard.writeText(url_current);

          //         // Alert the copied text
          //         alert("Copied link: " + url_current);
          // } 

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

            // AJAX SHOW MODAL
          function js_get_modal_prod_preview(product_id_enc)
          {
            event.preventDefault(); // avoid to execute the actual submit of the form.

            var actionUrl3 = '{{ url('get_modal_prod_preview') }}'+'/'+product_id_enc;

            $.ajax({
                title: "GET",
                url: actionUrl3,
                dataType: "JSON",
                success:function(data) {
                    console.log(data);
                    if(data.status == 'successfully')
                    {
                        $("#id_msg_prod_page").html('');
                        $('#modal_prod_preview').html(data.html1);
                        $('#modal_prod_preview').modal('show');
                    }else{
                        $("#id_msg_prod_page").html('');
                        $("#id_msg_prod_page").html(data.error_msg);
                    }
                },
                error: function (data) {
                    console.log('An error occurred.');
                    console.log(data);
                }
            });
          }// END

        
          $(document).ready(function(){                  
                  if( localStorage.getItem("by_pass_regis")==null || localStorage.getItem("by_pass_regis")=='false'){
                     $('#id_show_request_member').trigger('click');
                  }
          });

       </script>
@endsection


{{-- https://www.facebook.com/sharer/sharer.php?u=http://127.0.0.1:8000/show_prod_page/QUtSMzYxUkctNg== --}}