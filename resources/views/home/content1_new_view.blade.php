 <!-- Category (new)-->
 <style>
    .tiktok-embed{
        margin:0;
    }
 </style>
 <section id="id_new_content" class="container pt-lg-3 mb-4 mb-sm-5">
     <div class="row">
         <!-- Banner with controls-->
         <div class="col-md-5">
             <div class="row g-4 align-items-start rounded-3" style="background-color: #f8f9fb;">
                 {{-- <div class="tns-carousel-controls m-auto mt-3" id="for-new">
                     <button type="button"><i class="ci-arrow-left"></i></button>
                     <button type="button"><i class="ci-arrow-right"></i></button>
                 </div> --}}
                 <div class="d-flex justify-content-center px-grid-gutter py-grid-gutter m-auto pt-3">
                     <div>
                         {{-- <h3 class="mb-1">New arrivals</h3><a class="fs-md"
                   href="{{ url('get_prod_content') . '/' . base64_encode(1) }}" title="Click">EXPLORE MORE<i
                       class="ci-arrow-right fs-xs align-middle ms-1"></i></a> --}}
                       <h3 class="mb-2">New arrivals</h3><a class="fs-md"
                       href="{{ url('get_prod_content') . '/' . base64_encode(1) }}" title="Click">EXPLORE MORE<i
                           class="ci-arrow-right fs-xs align-middle ms-1"></i></a>
                         @if (!empty($prod_video[0]->embed_code))
                             @if (preg_match('/<iframe|<blockquote|<embed|<video|<object|<script/i', $prod_video[0]->embed_code))
                                 <div class="card shadow-sm border-0 w-100 mt-2">
                                     <div class="card-body p-0">
                                         {!! $prod_video[0]->embed_code !!}
                                     </div>
                                 </div>
                             @endif
                         @endif
                     </div>
                 </div>
                 @if (empty($prod_video[0]->embed_code))
                     <a class="d-none d-md-block mt-auto" href="{{ url('get_prod_content') . '/' . base64_encode(1) }}"
                         title="Click"><img class="d-block w-100"
                             src="{{ url('template/img/home/banners/new-products.jpg') }}" alt="For new"></a>
                 @endif
             </div>
         </div>

         <!-- Product grid (carousel)-->
         <div class="col-md-7 pt-4 pt-md-0">
             <div class="tns-carousel">
                <div class="tns-carousel-controls m-auto mt-3" id="for-new">
                    <button type="button"><i class="ci-arrow-left"></i></button>
                    <button type="button"><i class="ci-arrow-right"></i></button>
                </div>
                 <div class="tns-carousel-inner"
                     data-carousel-options="{&quot;nav&quot;: false, &quot;controlsContainer&quot;: &quot;#for-new&quot;}">

                     @if (isset($prod_news) && count($prod_news) > 0)
                         @php
                             $count = 0;
                         @endphp
                         @foreach ($prod_news as $row_prod_new)
                             @php
                                 $count += 1;
                                 $img_src = help_prod_img(base64_encode($row_prod_new->img_file_id));
                                 $color_tag = help_color_discount_tag($row_prod_new->bp_disc);

                                 if (isset($member)) {
                                     $member_price = help_price_per_member_type($member, $row_prod_new);
                                 } else {
                                     $member_price =
                                         !empty($row_prod_new->sell_price4) && $row_prod_new->sell_price4 > 0
                                             ? '฿' . number_format($row_prod_new->sell_price4) . ' (Special price)'
                                             : '';
                                 }

                             @endphp

                             @if ($count == 1 || $count == 7 || $count == 13 || $count == 19)
                                 <!-- Carousel item-->
                                 <div>
                                     <div class="row mx-n2">
                             @endif

                             <div class="col-lg-4 col-6 px-0 px-sm-2 mb-sm-4">
                                 <div class="card product-card"><!-- card-static เพื่อไม่แสดง BOX shadow -->

                                     <span
                                         class="badge-shadow badge bg-secondary m-1 fs-sm position-absolute top-0 start-0 zindex-5 ps-1 pe-1 f9">{{ date('d M Y', $row_prod_new->update_time) }}</span>
                                     @if ($row_prod_new->qty_on_hand < 3)
                                         <span
                                             class="badge bg-dark-grey badge-shadow badge m-1 fs-sm position-absolute top-1 start-0 zindex-5 ps-1 pe-1 f9"
                                             style="margin-top:15px !important"> Low stock</span>
                                     @endif

                                     <button class="btn-wishlist btn-sm position-absolute top-0 end-0" type="button"
                                         data-bs-toggle="tooltip" data-bs-placement="left" style="margin: 7px;"
                                         aria-label="Copy Link" data-bs-original-title="Copy Link"
                                         onclick="js_copy_prod_page_link('{{ url('show_prod_page') . '/' . base64_encode($row_prod_new->product_code) }}');return false;"
                                         title="Copy Link"><i class="ci-copy"></i></button>

                                     {{-- <span class="badge bg-danger badge-shadow fs-sm position-absolute top-0 start-0 zindex-5" >Sale</span> --}}
                                     <a class="card-img-top d-block product-meta"
                                         href="{{ url('show_prod_page') . '/' . base64_encode($row_prod_new->product_code) }}"
                                         title="Click"><img src="{{ $img_src }}" alt="Product">

                                         <div class="card-body py-2">

                                             <div class="d-flex justify-content-between pt-1">
                                                 <div class="">
                                                     <h6 class="fs-sm">{{ $row_prod_new->product_code }}</h6>
                                                 </div>
                                                 <div>
                                                     <h3 class="product-title fs-sm">{{ $row_prod_new->type_name }}</h3>
                                                 </div>
                                             </div>

                                             <div class="d-flex justify-content-between pt-1">
                                                 <div class="product-price f15"><span
                                                         class="text-accent">฿{{ number_format($row_prod_new->sell_price1) }}</span>
                                                 </div>
                                                 <div><i
                                                         class="ci-lable text-body f18 {{ $color_tag['cl_txt_color'] }}"></i>
                                                 </div>
                                             </div>

                                             <div class="d-flex justify-content-between pt-1">
                                                 <div class="product-price f12">{{ $member_price }}</div>
                                                 <div>
                                                 </div>
                                             </div>



                                         </div>

                                         <div class="card-body card-body-hidden">
                                             <div class="text-center">
                                                 <a class="card-img-top d-block product-meta  text-primary"
                                                     href="{{ url('show_prod_page') . '/' . base64_encode($row_prod_new->product_code) }}"
                                                     title="Click">
                                                     <i class="ci-eye align-middle me-1  text-primary"></i>
                                                     Quick view
                                                 </a>
                                             </div>
                                         </div>

                                     </a>

                                 </div>

                             </div>

                             @if ($count == 6 || $count == 12 || $count == 18)
                 </div>
             </div>
             @endif
             @endforeach

             @endif

         </div>
     </div>
     </div>
     </div>
     </div>

 </section>
