<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="author" content="Yutthapong Sricha">
    <title>Ar-Kang Collection</title>

    <!-- SEO Meta Tags-->
    {{-- <meta name="description" content="Cartzilla - Bootstrap E-commerce Template">
    <meta name="keywords" content="bootstrap, shop, e-commerce, market, modern, responsive,  business, mobile, bootstrap, html5, css3, js, gallery, slider, touch, creative, earrings">
    <meta name="author" content="Createx Studio"> --}}

    <meta name="description"
        content="AR-KANG Collection arkangcollection is a place of wide selection tens of thousands jewelry pieces, where customers can choose from vast selections of necklaces, pendants, bracelets, earrings, and rings">
    <meta name="keywords"
        content="AR-KANG Collection,เครื่องประดับ เงินแท้ 925,arkangcollection,jewellery, jewellery shops,jewellery stores,jewellers near me,jewellery stores near me,แหวน,สร้อย,ต่างหู,ตุ่มหู,กำไลข้อมือ, ring, earring, necklace, bracelet, ear-cuff, mpc, sync, hair-clip, box, velvet-bag, brooch, anklace, earrings ,pendants,silver,silver rings,silver necklace,silver bracelet,rings for women,rings for men,necklaces for women,crystal necklace,necklace and earring set,evil eye necklace,mens wedding bands,ring shop, earring shop, necklace shop, bracelet shop, ear-cuff shop, mpc shop, sync shop, hair-clip shop, box shop, velvet-bag shop, brooch shop, anklace shop, earrings shop ,pendants shop">
    <meta name="author" content="Arkang Collection arkangcollection">

    <!-- Viewport-->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Favicon and Touch Icons-->
    <link href="{{ url('template/img/footer-logo-dark.png') }}" rel="icon" type="image/x-icon" sizes="16x16">
    {{-- <link rel="manifest" href="{{ url('template/site.webmanifest') }}"> --}}
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="theme-color" content="#ffffff">

    <!-- Vendor Styles including: Font Icons, Plugins, etc.-->
    <link rel="stylesheet" media="screen" href="{{ url('template/vendor/simplebar/dist/simplebar.min.css') }}" />
    <link rel="stylesheet" media="screen" href="{{ url('template/vendor/tiny-slider/dist/tiny-slider.css') }}" />
    <link rel="stylesheet" media="screen" href="{{ url('template/vendor/nouislider/dist/nouislider.min.css') }}" />

    <!-- Main Theme Styles + Bootstrap-->
    <link rel="stylesheet" media="screen" href="{{ url('template/css/theme.min.css') }}">

    <!-- App css -->
    <link rel="stylesheet" href="{{ url('app_file/css/app.css') }}">

    <!-- our project just needs Font Awesome Solid + Brands -->
    <link href="{{ url('app_file/fontawesome6-4-2/css/fontawesome.css') }}" rel="stylesheet">
    <link href="{{ url('app_file/fontawesome6-4-2/css/brands.css') }}" rel="stylesheet">
    <link href="{{ url('app_file/fontawesome6-4-2/css/solid.css') }}" rel="styleshee">

    <!-- PRODUCT PAGE -->
    <link rel="stylesheet" media="screen" href="{{ url('template/vendor/drift-zoom/dist/drift-basic.min.css') }}" />
    <link rel="stylesheet" media="screen"
        href="{{ url('template/vendor/lightgallery/css/lightgallery-bundle.min.css') }}" />
    {{-- <script src="http://code.jquery.com/jquery-1.11.0.min.js"></script> --}}

    {{-- <script src="http://code.jquery.com/jquery-1.11.3.min.js"></script> --}}

    {{-- JQUERY --}}
    <script src="{{ url('app_file/jquery/js/jquery-3.7.0.js') }}"></script>
    <script src="{{ url('app_file/jquery/js/jquery-3.7.0.min.js') }}"></script>
    <script src="{{ url('app_file/jquery/js/jquery-migrate-git.js') }}"></script>

    <link rel="stylesheet" media="screen" href="{{ url('template/vendor/flatpickr/dist/flatpickr.min.css') }}" />
    <script src="{{ url('template/vendor/flatpickr/dist/flatpickr.min.js') }}"></script>

    {{-- <link rel="stylesheet" href="{{ url('cookie/cookieconsent.css') }}"> --}}

</head>

<script type="text/javascript">
    // var_auth_url 		= "<? //=APP_HTTP.APP_HOST?>";
    // var_serverurl 	= "<? //=APP_HTTP.APP_HOST?>";
    var_baseurl = '{{ url('/') }}';

    $(document).ready(function() {
        var $ = jQuery; //ประกาศค่า ให้รู้จัก  
    });
</script>


<!-- Body-->

<body class="handheld-toolbar-enabled">

    @if (!isset($member))
        <div class="sticky fw-bold" onclick="$('#id_a div').trigger('click'); $('#id_reg i').trigger('click');"
            style="display:none;">ลงทะเบียน เพื่อรับ Special price</div>
    @endif

    @include('cookie-consent::index')

    <main class="page-wrapper">

        {{-- นี่คือแถบด้านข้างหลัก เมนูบนสุด --}}
        @section('nav_menu_top')
            <!-- ========== Topbar Start ========== -->
            @include('top_view')
        @show

        <div id="id_content_of_tab">

            {{--  @yield ใช้เพื่อแสดงเนื้อหาของส่วนที่กำหนด --}}
            @yield('main_content')

            {{-- @include('home/tab_home_main_view') --}}
            {{-- @include('home/product_list/main_product_list') --}}

        </div>

        {{-- นี่คือแถบด้านข้างหลัก เมนูบนสุด --}}
        @section('footer_view')
            <!-- ========== Topbar Start ========== -->
            @include('footer_view')
        @show



    </main>

    <div id="id_div_request_member">
        <!-- Button trigger modal -->
        <button id="id_show_request_member" type="button" class="btn btn-primary" data-bs-toggle="modal"
            data-bs-target="#exampleModal" style="display:none;">
            Request Register
        </button>

        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" style="">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">พิเศษสำหรับลูกค้า</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <h5 class="text-primary fw-bold">สมัคร Member ฟรี เพื่อรับราคา Special Price</h5>
                        <h6 class="text-info">ถ้าสมัครแล้ว กรุณา Login เพื่อรับ สิทธิ์</h6>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                            onclick="localStorage.setItem('by_pass_regis', true); localStorage.setItem('expire_by_pass_regis', {{ time() + 86400 }});">ยังไม่สนใจตอนนี้</button>
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal"
                            onclick="$('#id_a div').trigger('click'); $('#id_reg i').trigger('click');">สมัคร
                            Member</button>
                        <button type="button" class="btn btn-info" data-bs-dismiss="modal"
                            onclick="$('#id_a div').trigger('click'); $('#id_login i').trigger('click');">Login</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="id_div_privacy_policy">
        <!-- Button trigger modal -->
        <button id="id_btn_privacy_policy" type="button" class="btn btn-primary" data-bs-toggle="modal"
            data-bs-target="#staticBackdropPrivacy" style="display:none;">
            Privacy Policy
        </button>

        <!-- Modal -->
        <div class="modal fade " id="staticBackdropPrivacy" data-bs-backdrop="static" data-bs-keyboard="false"
            tabindex="-1" aria-labelledby="staticBackdropPrivacyLabel" aria-hidden="true"
            style=" z-index:2147483646;">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header text-center">
                        <h1 class="modal-title fs-5 mx-auto" id="staticBackdropPrivacyLabel">
                            ประกาศเกี่ยวกับการปกป้องข้อมูลส่วนบุคคล
                            <br />
                            <span class="f16">ตามกฎหมาย PDPA (Personal Data Protection Act)</span>
                        </h1>

                        {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
                    </div>
                    <div class="modal-body">
                        @include('pdpa.privacy_policy')
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="id_div_cookiepolicy">
        <!-- Button trigger modal -->
        <button id="id_btn_cookiepolicy" type="button" class="btn btn-primary" data-bs-toggle="modal"
            data-bs-target="#staticBackdropCookie" style="display:none;;">
            CookiePolicy
        </button>

        <!-- Modal -->
        <div class="modal fade " id="staticBackdropCookie" data-bs-backdrop="static" data-bs-keyboard="false"
            tabindex="-1" aria-labelledby="staticBackdropCookieLabel" aria-hidden="true"
            style=" z-index:2147483646;">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="staticBackdropCookieLabel">Cookie Policy</h1>
                        {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
                    </div>
                    <div class="modal-body">
                        @include('pdpa.cookie_policy')
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="id_div_cookiesetting">
        <!-- Button trigger modal -->
        <button id="id_btn_cookiesetting" type="button" class="btn btn-primary" data-bs-toggle="modal"
            data-bs-target="#csModalCenteredScrollable" style="display:none;;">
            Cookie setting
        </button>
        <!-- Modal -->
        <div class="modal fade modal-lg" id="csModalCenteredScrollable" tabindex="-1" data-bs-backdrop="static"
            data-bs-keyboard="false" aria-labelledby="csModalCenteredScrollableTitle" aria-hidden="true"
            style=" z-index:2147483646;">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <style>
                        .c1h9exf6 {
                            font-size: 1em;
                            min-width: 108px;
                            height: 48px;
                            padding: 0px 16px;
                            display: inline-flex;
                            align-items: center;
                            justify-content: center;
                            border-radius: 6px;
                            font-weight: 600;
                            user-select: none;
                            transition-duration: 0.2s;
                            transition-timing-function: ease-in-out;
                            transition-property: background-color;
                            white-space: pre;
                            background-color: rgb(234, 131, 79);
                            color: rgb(255, 255, 255);
                            border: 1px solid transparent;
                            /* margin: 0px !important; */
                            line-height: 1.7 !important;
                        }

                        .cwc-css-percty-cwc {
                            height: 100%;
                            /* border: 1px solid rgb(232, 232, 232); */
                        }

                        .c1l4gtob {
                              font-weight: 600;
                              margin-bottom: 4px;
                              text-transform: capitalize;
                              display: flex;
                              justify-content: space-between;
                              padding-bottom: 4px;
                              word-break: break-word;
                          }
                    </style>
                    <div class="modal-header" style="display: flex; align-items: center;">
                        {{-- <h1 class="modal-title fs-5" id="csModalCenteredScrollableTitle">Modal title</h1> --}}
                        <h1 class="modal-title fs-5" id="csModalCenteredScrollableTitle">การตั้งค่าความเป็นส่วนตัว
                        </h1>
                        <button class="ms-3 c1h9exf6 " style="display: grid; grid-auto-flow: column;"
                            onclick="$('#id-jintai-css-j2j8fb').click(); $('#id_btn_cookiesetting_close').click();">ยอมรับทั้งหมด</button>
                        <button id="id_btn_cookiesetting_close" type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="cwc-setting-content cwc-css-percty-cwc">
                            <div>
                                <div class="cwc-category-item cwc-css-36i24w-cwc p-3 " data-item="category-item">
                                    <div class="cwc-category-item-content cwc-css-11ar5r9-cwc">
                                        <div class="cwc-category-item-header c1l4gtob">
                                            <div class="cwc-category-item-title cwc-css-c2b3m3-cwc">
                                                คุกกี้พื้นฐานที่จำเป็น</div>
                                            <div class="cwc-category-item-choice cwc-css-vjcnn8-cwc">
                                                <div class="cwc-css-vllxhb-cwc">เปิดใช้งานตลอดเวลา</div>
                                            </div>
                                        </div>
                                        <div class="cwc-category-item-desc cwc-css-13t6cus-cwc">คุกกี้พื้นฐานที่จำเป็น
                                            เพื่อช่วยให้การทำงานหลักของเว็บไซต์ใช้งานได้
                                            รวมถึงการเข้าถึงพื้นที่ที่ปลอดภัยต่าง ๆ ของเว็บไซต์
                                            หากไม่มีคุกกี้นี้เว็บไซต์จะไม่สามารถทำงานได้อย่างเหมาะสม
                                            และจะใช้งานได้โดยการตั้งค่าเริ่มต้น โดยไม่สามารถปิดการใช้งานได้&nbsp;<a
                                                href="#"
                                                class="cwc-category-item-detail-link cwc-css-178qxi1-cwc">รายละเอียดคุกกี้</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="cwc-category-item cwc-css-36i24w-cwc p-3 border-top border-bottom" data-item="category-item">
                                    <div class="cwc-category-item-content cwc-css-11ar5r9-cwc">
                                        <div class="cwc-category-item-header c1l4gtob">
                                            <div class="cwc-category-item-title cwc-css-c2b3m3-cwc">
                                                คุกกี้ในส่วนวิเคราะห์</div>
                                            <div class="cwc-category-item-choice cwc-css-vjcnn8-cwc"><label
                                                    class="cwc-css-vtew1k-cwc"><input type="checkbox"
                                                        class="cwc-css-1qauc2z-cwc"
                                                        style="height: 1px !important; width: 1px !important; position: absolute !important;">
                                                    <div class="cwc-switch cwc-css-veqhpg-cwc" data-testid="switch">
                                                        <div class="cwc-switch-thumb cwc-css-1c07zl8-cwc"></div>
                                                    </div>
                                                </label></div>
                                        </div>
                                        <div class="cwc-category-item-desc cwc-css-13t6cus-cwc">คุกกี้ในส่วนวิเคราะห์
                                            จะช่วยให้เว็บไซต์เข้าใจรูปแบบการใช้งานของผู้เข้าชมและจะช่วยปรับปรุงประสบการณ์การใช้งาน
                                            โดยการเก็บรวบรวมข้อมูลและรายงานผลการใช้งานของผู้ใช้งาน&nbsp;<a
                                                href="#"
                                                class="cwc-category-item-detail-link cwc-css-178qxi1-cwc">รายละเอียดคุกกี้</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="cwc-category-item cwc-css-36i24w-cwc p-3 " data-item="category-item">
                                    <div class="cwc-category-item-content cwc-css-11ar5r9-cwc">
                                        <div class="cwc-category-item-header c1l4gtob">
                                            <div class="cwc-category-item-title cwc-css-c2b3m3-cwc">คุกกี้ในส่วนการตลาด
                                            </div>
                                            <div class="cwc-category-item-choice cwc-css-vjcnn8-cwc"><label
                                                    class="cwc-css-vtew1k-cwc"><input type="checkbox"
                                                        class="cwc-css-1qauc2z-cwc"
                                                        style="height: 1px !important; width: 1px !important; position: absolute !important;">
                                                    <div class="cwc-switch cwc-css-veqhpg-cwc" data-testid="switch">
                                                        <div class="cwc-switch-thumb cwc-css-1c07zl8-cwc"></div>
                                                    </div>
                                                </label></div>
                                        </div>
                                        <div class="cwc-category-item-desc cwc-css-13t6cus-cwc">คุกกี้ในส่วนการตลาด
                                            ใช้เพื่อติดตามพฤติกรรมผู้เข้าชมเว็บไซต์เพื่อแสดงโฆษณาที่เหมาะสมสำหรับผู้ใช้งานแต่ละรายและเพื่อเพิ่มประสิทธิผลการโฆษณาสำหรับผู้เผยแพร่และผู้โฆษณาสำหรับบุคคลที่สาม&nbsp;<a
                                                href="#"
                                                class="cwc-category-item-detail-link cwc-css-178qxi1-cwc">รายละเอียดคุกกี้</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class=" c1h9exf6" >ยืนยันตัวเลือกของฉัน</button>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- App js -->
    <script src="{{ url('app_file/js/app.js') }}"></script>

    <!-- Back To Top Button--><a id="id_top" class="btn-scroll-top" href="#top" data-scroll><span
            class="btn-scroll-top-tooltip text-muted fs-sm me-2">Top</span><i class="btn-scroll-top-icon ci-arrow-up">
        </i></a>
    <!-- Vendor scrits: js libraries and plugins-->
    {{-- product page --}}
    <script src="{{ url('template/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ url('template/vendor/simplebar/dist/simplebar.min.js') }}"></script>
    <script src="{{ url('template/vendor/tiny-slider/dist/min/tiny-slider.js') }}"></script>
    <script src="{{ url('template/vendor/smooth-scroll/dist/smooth-scroll.polyfills.min.js') }}"></script>
    <script src="{{ url('template/vendor/nouislider/dist/nouislider.min.js') }}"></script>
    <script src="{{ url('template/vendor/drift-zoom/dist/Drift.min.js') }}"></script>
    <script src="{{ url('template/vendor/lightgallery/lightgallery.min.js') }}"></script>
    <script src="{{ url('template/vendor/lightgallery/plugins/video/lg-video.min.js') }}"></script>

    <!-- Main theme script-->
    <script src="{{ url('template/js/theme.min.js') }}"></script>
    <script src="{{ url('template/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ url('template/vendor/simplebar/dist/simplebar.min.js') }}"></script>
    <script src="{{ url('template/vendor/tiny-slider/dist/min/tiny-slider.js') }}"></script>
    <script src="{{ url('template/vendor/smooth-scroll/dist/smooth-scroll.polyfills.min.js') }}"></script>
    <script src="{{ url('template/vendor/drift-zoom/dist/Drift.min.js') }}"></script>
    <script src="{{ url('template/vendor/lightgallery/lightgallery.min.js') }}"></script>
    <script src="{{ url('template/vendor/lightgallery/plugins/video/lg-video.min.js') }}"></script>

    {{-- <script defer src="{{ url('cookie/cookieconsent.umd.js') }}"></script>
          <script defer src="./cc-init.js"></script> --}}

    <script>
        //console.log(getCookie("laravel_cookie_consent"));


        // var check = localStorage.getItem("request_reg");
        var time_check = localStorage.getItem("expire_by_pass_regis");

        if (time_check == null) {
            //  localStorage.setItem("request_reg", true);
            localStorage.setItem("expire_by_pass_regis", 0);
        }
        //console.log(time_check);
        @if (isset($member))
            localStorage.setItem("login_status", true);
            // localStorage.setItem("request_reg", false);
            localStorage.setItem('by_pass_regis', true);
            localStorage.setItem("expire_by_pass_regis", 0);
        @else
            localStorage.setItem("login_status", false);
            // localStorage.setItem("request_reg", true);
            if (time_check > {{ time() }}) {
                localStorage.setItem("by_pass_regis", true);
            } else {
                localStorage.setItem("by_pass_regis", false);
            }
        @endif


        $(document).ready(function() {
            $('#id_top').trigger('click');
        });



        // COPY LINK
        function js_copy_prod_page_link(link_page) {
            // Copy the text inside the text field
            navigator.clipboard.writeText(link_page);

            // Alert the copied text
            alert("Copied link: " + link_page);
        }
    </script>


</body>

</html>
