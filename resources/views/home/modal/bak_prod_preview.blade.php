

        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header " style="background-color:#a97a4e ;">
                    <h5 class="modal-title col-white"> {{ isset($product[0]->product_code_parent) && !empty($product[0]->product_code_parent) ? $product[0]->name_th.' ('.$product[0]->product_code_parent.')' :'' }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="card d-block mb-0">
                        <img class="card-img-top" src="{{ help_prod_img(base64_encode($product[0]->img_file_id)) }}" alt="Card image cap" >
                        <div class="card-body pt-2 pb-1">
                            <h5 class="card-title">รหัสสินค้า : {{ $product[0]->product_code_parent }}</h5>
                            <p class="card-text mb-1">ประเภท : {{ $product[0]->name_th }}</p>

                            <ul class="fs-sm ps-4 mb-1">
                                @if(strlen($product[0]->prod_style) > 0 && !empty($product[0]->prod_style))<li>อัญมณี {{ $product[0]->prod_style }}</li>@endif
                                @if(strlen($product[0]->prod_remark_th) > 0 && !empty($product[0]->prod_remark_th))<li>{{ $product[0]->prod_remark_th }}</li>@endif
                                @if(strlen($product[0]->prod_material) > 1 && ($product[0]->prod_material != null ))<li>วัสดุ {{ $product[0]->prod_material }}</li>@endif
                                @if(strlen($product[0]->prod_color) > 0 && !empty($product[0]->prod_color))<li>สีชุบ {{ $product[0]->prod_color }}</li>@endif
                                @if(strlen($product[0]->prod_size) > 0 && ($product[0]->product_type_id!=11))<li>ขนาด {{ $product[0]->prod_size }}</li>@endif
                                @if(strlen($product[0]->prod_height) > 1 && !empty($product[0]->prod_height))<li>สูง {{ $product[0]->prod_height }}</li>@endif
                                @if(strlen($product[0]->prod_width) > 1 && !empty($product[0]->prod_width))<li>กว้าง {{ $product[0]->prod_width }}</li>@endif
                                @if(strlen($product[0]->prod_length) > 1 && !empty($product[0]->prod_length))<li>ยาว {{ $product[0]->prod_length }}</li>@endif
                                @if(strlen($product[0]->prod_weight) > 1 && !empty($product[0]->prod_weight))<li>น้ำหนัก {{ $product[0]->prod_weight }}</li>@endif
                                @if(!empty($product[0]->qty_on_hand) && !isset($product_sizes))<li>จำนวน {{ $product[0]->qty_on_hand }}</li>@endif
                                
                                @if (isset($product_sizes)&&count($product_sizes)>0)
                                    @foreach ($product_sizes as $row)
                                        @if (!empty($row->prod_size))
                                            <li>Size {{ $row->prod_size }} จำนวน {{ $row->qty_on_hand }}</li>
                                        @endif
                                    @endforeach
                                @endif

                                @if ($product[0]->sell_outlet_price <= 0)
                                    <li>ราคาขาย {{ $product[0]->sell_price4 }} ฿</li>
                                @endif

                            </ul>

                        </div>
                        <ul class="list-group ">
                            @if(strlen($product[0]->product_code_jt) > 2)<li class="list-group-item">JT-CODE : {{ $product[0]->product_code_jt }}</li></li>@endif
                            @if ($product[0]->sell_outlet_price > 0)
                                <li class="list-group-item ">ราคา One Price : <span class="text-danger">{{ $product[0]->sell_outlet_price }} ฿</span></li>
                            @else
                                <li class="list-group-item">ราคาพนักงาน : <span class="text-primary">{{ $product[0]->sell_price3 }} ฿</span></li>
                                <li class="list-group-item text-center">*** รวมค่ากล่อง ไม่รวมค่าส่ง ***</span></li>    
                               
                                @if (isset($product[0]->bp_disc)&&!empty($product[0]->bp_disc))
                                    @php
                                            //   $final_discount = $product[0]->sell_price3 * (100 - $product[0]->bp_disc)/100;
                                            //   $discount = $product[0]->sell_price3 - $final_discount;
                                    @endphp
                                    
                                    {{-- <li class="list-group-item">ส่วนลด : {{ round($product[0]->bp_disc) }} % </span></li> --}}
                                    
                                    <li class="list-group-item">ราคาป้าย : {{ $product[0]->sell_price1 }} ฿ ({{ round($product[0]->bp_disc) }})</li>

                                    {{-- <li class="list-group-item">ได้รับส่วนลด : {{ $discount }} ฿ </span></li>
                                    <li class="list-group-item">ราคาสินค้าหลังหักส่วนลด : <span class="text-success">{{ $final_discount }} ฿</span> </span></li> --}}
                                @else
                                    <li class="list-group-item">ราคาป้าย : {{ $product[0]->sell_price1 }} ฿</li>
                                @endif
                            @endif
                            
      
                        </ul>
                    </div>
                </div>{{-- END modal-body --}}
        
            </div>{{-- END modal-content --}}
        
        </div>{{-- END modal-dialog --}}

<script>

</script>


