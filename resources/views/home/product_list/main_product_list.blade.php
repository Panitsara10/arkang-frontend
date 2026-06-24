
@extends('main_view')

@section('main_content')

  @php
    if($page_name=='product_type')
    {
      $url_fix = url('get_prod_by_type').'/'.$product_type_id_encode.'/'.$categorie_id_enc;
    }

    if($page_name=='product_lab_grown'){
      $url_fix = url('get_prod_lab_grown').'/'.$product_type_id_encode.'/'.$categorie_id_enc;
    }

    if($page_name=='product_content')
    {
      $url_fix = url('get_prod_content').'/'.$content_id_encode;
    }

    if($page_name=='product_outlet')
    {
      $url_fix = url('get_prod_outlet').'/'.$menu_name;
    }
    if($page_name=='product_70') $url_fix = url('get_prod_70').'/'.$menu_name;
  @endphp

  <!-- Body-->
      <main>
        <!-- Page Title-->
        <div class="pt-4  {{ ($page_name=='product_content') ?'pb-1':'pb-5' }}" style="background-color:#a97a4e;">
          <div class="container pt-2 pb-3 pt-lg-3 pb-lg-4">
            <div class="d-lg-flex justify-content-between pb-3">
              <div class="order-lg-2 mb-3 mb-lg-0 pt-lg-2">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb breadcrumb-light flex-lg-nowrap justify-content-center justify-content-lg-start">
                    <li class="breadcrumb-item"><a class="text-nowrap" href="{{ url('/') }}"><i class="ci-home"></i>Home</a></li>
                    <li class="breadcrumb-item text-nowrap"><a href="{{ $url_fix}}">{{ $title_name }}</a></li>
                    <li class="breadcrumb-item text-nowrap active" aria-current="page">List</li>
                  </ol>
                </nav>
              </div>
              <div class="order-lg-1 pe-lg-4 text-center text-lg-start">
                <h1 class="h3 text-light mb-0">{{ $title_name }} {{ count($list_products).'/'.$count_search }} </h1>
              </div>
            </div>
          </div>
        </div>
        
        <div class="container pb-5 mb-2 mb-md-4">
          @if ($page_name=='product_type' || $page_name=='product_lab_grown')
              <!-- Toolbar-->
              <div class="bg-light shadow-lg rounded-3 p-4 mt-n5 mb-4">
                <div class="row gy-3 gx-4 justify-content-between">
                  <div class="col-md col-12 order-md-2 order-sm-1 order-1">
                    <div class="input-group">
                      <input id="id_search_txt" class="form-control pe-5 rounded" type="text" value="{{ $var_search_txt }}" placeholder="Search Product Code ,Price ,Material ,Color ,Style ,Detail"><i class="ci-search position-absolute top-50 end-0 translate-middle-y zindex-5 me-3"></i>
                    </div>
                  </div>
                </div>
              </div>
          @endif

          @if ($page_name=='product_outlet' || $page_name=='product_70')
              <!-- Toolbar-->
              <div class="bg-light shadow-lg rounded-3 p-4 mt-n5 mb-4">
                <div class="row gy-3 gx-4 justify-content-between">
                  <div class="col-md col-12 order-md-2 order-sm-1 order-1">
                      <select class="form-select" id="var_product_type_id" >
                        @if (isset($product_types)&&count($product_types)>0)
                              <option value="0" >All types</option>
                              @foreach ($product_types as $row_type)
                                <option value="{{ base64_encode($row_type->product_type_id) }}" {{ ($product_type_id==$row_type->product_type_id)?'selected':'' }}>{{ $row_type->name_short }} ( {{ $row_type->name_th }} )</option>
                              @endforeach 
                        @else
                            <option>No information found</option>
                        @endif
                      </select>
                  
                  </div>
                </div>
              </div>
          @endif
          
          <!-- LIST BY TYPE-->
          @if ($page_name=='product_type')
              <div id="id_product_list"> @include('home/product_list/list') </div>
          @else
              <div id="id_product_list" class="mt-4 mb-4"> @include('home/product_list/list') </div>
          @endif
        </div>

            @if( isset($var_search_txt) && strlen($var_search_txt)>0 && isset($page) && $page==1 && isset($prod_news) && count($prod_news)>0 )
              <!-- Button trigger modal -->
                  <button id="id_show_prod_new_bests" type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#show_prod_new_bestsModal" style="display:none;">
                    Recommended products
                  </button>

                  <!-- Modal -->
                  <div class="modal fade" id="show_prod_new_bestsModal" tabindex="-1" aria-labelledby="show_prod_new_bestsModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                      <div class="modal-content">
                        <div class="modal-header" style="background-color:#a97a4e ;">
                          <h1 class="modal-title fs-5 text-white" id="show_prod_new_bestsModalLabel">แนะนำ สินค้า {{ number_format(count($prod_news)) }}</h1>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body px-1 pt-1 pb-0">
                          @include('home.content_reecommended_view')
                        </div>
                        {{-- <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                          <button type="button" class="btn btn-primary">Save changes</button> 
                        </div> --}}
                      </div>
                    </div>
                  </div>

            @endif

      </main>

      {{-- <input id="id_search_txt"> --}}
     
    
      <!-- Back To Top Button--><a class="btn-scroll-top" href="#top" data-scroll><span class="btn-scroll-top-tooltip text-muted fs-sm me-2">Top</span><i class="btn-scroll-top-icon ci-arrow-up">   </i></a>

      

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

 <script>
        
        var page = {{ isset($page)?$page:0 }};
        var count_text_search = {{ isset($var_search_txt)?strlen($var_search_txt):0 }}
        var show_new_bests = {{ isset($prod_news)?count($prod_news):0 }}

      // ------------------------------
      // SERACH 
      // // ------------------------------
          $('#id_search_txt').keypress(function (e) {

              if (e.which == 13) 
              {
                  var_search_txt = $('#id_search_txt').val();
                //alert(var_search_txt);
                  js_get_list_product(1);
                  return false;    //<---- Add this line
              }
          });

      // FUNCTION GET  LIST
          function js_get_list_product(page)
          {   
              var  var_search_txt = $('#id_search_txt').val();
              var base = '{{ $url_fix }}';

            var url = base+'?var_search_txt='+var_search_txt+'&page='+page ;
            //var url = base+result_val ;

            // alert(url);
           
            window.location.href=url;
          }

      // FUNCTION GET OUTLET  
          function js_get_list_product_outlet()
          {   
              var  var_search_txt = $('#id_search_txt').val();
              var base = '{{ $url_fix }}';

            var url = base+'?var_search_txt='+var_search_txt ;
            //var url = base+result_val ;

            // alert(url);
           
            window.location.href=url;
          }

          // Pagination Custom
            // https://www.webslesson.info/2018/09/laravel-pagination-using-ajax.html
            // Or https://websolutionstuff.com/post/how-to-create-ajax-pagination-in-laravel-9
            $(document).ready(function(){
                $(document).on('click', '.pagination a', function(event){
                    event.preventDefault(); 
                    var page = $(this).attr('href').split('page=')[1];
                    js_get_outlet(page)
                    //fetch_user_data(page);
                }); 
                // console.log(page);
                // console.log(count_text_search);
                  if(page==1 && count_text_search>0 && show_new_bests>0){
                    //alert(page);
                      $('#id_show_prod_new_bests').trigger("click");

                      if(show_new_bests>12){
                        window.onload = function()
                        {    
                            setInterval(function(){
                              $("[aria-controls='tns1'][data-controls='next']").trigger('click');
                              // console.log('click');
                            },5000);  // this will make it click again every 1000 miliseconds
                        };
                      }
                  }
                  
                  if( (localStorage.getItem("by_pass_regis")==null || localStorage.getItem("by_pass_regis")=='false') ){ // && getCookie("laravel_cookie_consent")==1
                     $('#id_show_request_member').trigger('click');
                  }

            });
        // ------------------------------
        // SELECT 
        // ------------------------------
        $('#var_product_type_id').on("change", function(e) {
          js_get_outlet(1);
        });

         // GET LIST TIME DAY
         function js_get_outlet(page)
        {
            var product_type_id = $('#var_product_type_id').val();
            var  var_search_txt = $('#id_search_txt').val();

            var base = '{{ $url_fix }}';

              var url = base+'?product_type_id='+product_type_id+'&page='+page+'&var_search_txt='+var_search_txt;    
              window.location.href=url;
        }//END FUNCTION
  </script>
  
@endsection