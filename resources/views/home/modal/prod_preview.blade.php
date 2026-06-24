<style>
   
    .col-jt-prod { width:750px !important; 
		    padding-right: 3rem !important;
                    padding-left: 3rem !important;}
    .img_area { padding-right: 7rem !important; 
                padding-left: 7rem !important; }
    .product-card-body {   
                         font-size: 1.25rem !important; 
                         padding-right: 3rem !important; 
                         padding-left: 3rem !important; }
    .product-card-foot {
                        font-size: 1.5rem !important;
                        padding-right: 1.5rem !important;
                        padding-left: 1.5rem !important; }    


    @media only screen and (max-width: 1000px) {
    /* For desktop: */
        .col-jt-prod { width:auto !important; 
			padding-right: 1.5rem !important;
                    	padding-left: 1.5rem !important;}
	.img_area { padding-right: 1rem !important; padding-left: 1rem !important; }
        .product-card-body {   
                         font-size: 1rem !important; 
                         padding-right: 1rem !important; 
                         padding-left: 1rem !important; }
        .product-card-foot {
                        font-size: 1.25rem !important;
                        padding-right: 1rem !important;
                        padding-left: 1rem !important; }     
    }

</style>

<div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header " style="background-color:#a97a4e ;" >
                    <h5 class="modal-title col-white"> {{ isset($product[0]->product_code_parent) && !empty($product[0]->product_code_parent) ? $product[0]->name_th.' ('.$product[0]->product_code_parent.')' :'' }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-5 pt-0 mx-auto col-jt-prod " style="">
                    <div class="card d-block mb-0">
                        <div class="mx-auto  pt-4 pb-2 img_area " >
                            <img class="card-img-top" src="{{ help_prod_img(base64_encode($product[0]->img_file_id)) }}" alt="Card image cap" >
                        </div>
                        <div class="card-body  pt-2 pb-1 text-black  mb-2 product-card-body ">
                            <h3 class="card-title fw-bold mb-1">รหัสสินค้า : {{ $product[0]->product_code_parent }}</h3>
                            <!-- <p class="card-text mb-1">ประเภท : {{ $product[0]->name_th }}</p> -->

                            <div class="  mb-1">
                                @if(strlen($product[0]->prod_style) > 0 && !empty($product[0]->prod_style))<div>อัญมณี:{{ $product[0]->prod_style }}</div>@endif
                                @if(strlen($product[0]->prod_remark_th) > 0 && !empty($product[0]->prod_remark_th))<div>{{ $product[0]->prod_remark_th }}</div>@endif
                                @if(strlen($product[0]->prod_material) > 1 && ($product[0]->prod_material != null ))<div>วัสดุ:{{ $product[0]->prod_material }}</div>@endif
                                @if(strlen($product[0]->prod_color) > 0 && !empty($product[0]->prod_color))<div>สีชุบ:{{ $product[0]->prod_color }}</div>@endif
                                @if(strlen($product[0]->prod_size) > 0 && ($product[0]->product_type_id!=11))<div>ขนาด:{{ $product[0]->prod_size }}</div>@endif
                                @if(strlen($product[0]->prod_height) > 1 && !empty($product[0]->prod_height))<div>สูง:{{ $product[0]->prod_height }}</div>@endif
                                @if(strlen($product[0]->prod_width) > 1 && !empty($product[0]->prod_width))<div>กว้าง:{{ $product[0]->prod_width }}</div>@endif
                                @if(strlen($product[0]->prod_length) > 1 && !empty($product[0]->prod_length))<div>ยาว:{{ $product[0]->prod_length }}</div>@endif
                                @if(strlen($product[0]->prod_weight) > 1 && !empty($product[0]->prod_weight))<div>น้ำหนัก:{{ $product[0]->prod_weight }}</div>@endif
                                @if(!empty($product[0]->qty_on_hand) && !isset($product_sizes))<div>จำนวน:&nbsp;&nbsp;{{ $product[0]->qty_on_hand }} {{ $product[0]->qty_on_hand<=0 ? '<span class="text-danger">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;สินค้าหมด</span>' : '' }}</div>@endif
                                
                                @if (isset($product_sizes)&&count($product_sizes)>0)
                                    @foreach ($product_sizes as $row)
                                        @if (!empty($row->prod_size))
                                            <div>Size {{ $row->prod_size }} จำนวน {{ $row->qty_on_hand }}</div>
                                        @endif
                                    @endforeach
                                @endif

                                @if ($product[0]->sell_outlet_price <= 0)
                                    <div>ราคาขาย:{{ number_format($product[0]->sell_price4) }} ฿</div>
                                @endif

                            </div>

                        </div>

                        <div class="product-card-foot text-black">
                            <div>ราคา พนง.<span class="text-black">{{ number_format($product[0]->sell_price3) }} ฿ </span>(รวมค่ากล่อง ไม่รวมค่าส่ง)***</div>
                            <div ><div class="text-start">T-{{ number_format($product[0]->sell_price1) }} ฿ (
                                @if ($product[0]->sell_outlet_price > 0)
                                    <span class="text-danger">One Price {{ number_format(round($product[0]->sell_outlet_price)) }} ฿</span>
                                @else
                                    {{ number_format(round($product[0]->bp_disc)) }}
                                @endif
                                )</div><div  class="text-end">{{ $product[0]->product_code_jt }}</div></div>
                        </div>

                        <!-- <ul class="list-group ">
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
                                    <li class="list-group-item">ราคาป้าย : {{ $product[0]->sell_price1 }} ฿ ({{ round($product[0]->bp_disc) }})</li>
                                    {{-- <li class="list-group-item">ได้รับส่วนลด : {{ $discount }} ฿ </span></li>
                                    <li class="list-group-item">ราคาสินค้าหลังหักส่วนลด : <span class="text-success">{{ $final_discount }} ฿</span> </span></li> --}}
                                @else
                                    <li class="list-group-item">ราคาป้าย : {{ $product[0]->sell_price1 }} ฿</li>
                                @endif
                            @endif
                            
      
                        </ul> -->
                    </div>
                </div>{{-- END modal-body --}}
        
            </div>{{-- END modal-content --}}
        
        </div>{{-- END modal-dialog --}}

<script>

</script>


