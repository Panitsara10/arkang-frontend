<!-- Sign in / sign up modal-->
<div class="modal fade" id="signin-modal" tabindex="-1" role="dialog">
    @include('modal/login_register')
</div>


<!-- Modal Description-->
{{-- <div class="modal fade " id="id_modal_member_description" tabindex="-1"  role="dialog">
      @include('modal/doc_register')
    </div> --}}

<main class="page-wrapper">
    <!-- Navbar 3 Level (Light)-->
    <header class="shadow-sm">

        <!-- Remove "navbar-sticky" class to make navigation bar scrollable with the page.-->

        <div class="navbar-sticky bg-light" style="padding-top:10px;">
            <div class="navbar navbar-expand-lg navbar-light navbar-stuck-menu mt-n2 pt-0 pb-2">
                <div class="container">

                    <a class="navbar-brand d-none d-sm-block flex-shrink-0" href="/"
                        title="www.arkangcollection.com"><img src="{{ url('template/img/logo-dark-2.png') }}"
                            width="170" alt="Arkangcollection"></a>
                    <a class="navbar-brand d-sm-none flex-shrink-0 me-2" href="/"
                        title="www.arkangcollection.com"><img src="{{ url('template/img/logo-dark-2.png') }}"
                            width="140" alt="Arkangcollection"></a>

                    <div class="input-group d-none d-lg-flex mx-4"></div>

                    <div class="collapse navbar-collapse short-menu w-100 " id="navbarCollapse"> {{--  collapse --}}

                        <!-- Primary menu-->
                        <ul class="navbar-nav w-100">

                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle ps-lg-0" href="#" data-bs-toggle="dropdown"
                                    title="สินค้า"
                                    onclick="$('.class-dropdown-menu').removeClass('show');$('#id_product_main').addClass('show');"><i
                                        class="ci-view-grid me-2"></i>Products</a>
                                <ul id="id_product_main" class="dropdown-menu class-dropdown-menu ">
                                    @if (@isset($product_types) && count($product_types) > 0)
                                        @php
                                            $count = 0;
                                        @endphp
                                        @foreach ($product_types as $row_product_type)
                                            @php
                                                $img_src = help_prod_type_img(
                                                    base64_encode($row_product_type->img_prod_type_id),
                                                );
                                                $count += 1;
                                            @endphp

                                            <li class="dropdown position-static mb-0"><a
                                                    class="dropdown-item py-2 {{ count($product_types) == $count ? '' : 'border-bottom' }}"
                                                    href="{{ url('get_prod_by_type') . '/' . base64_encode($row_product_type->product_type_id) . '/' . base64_encode(1) }}"><span
                                                        class="ms-4 d-block text-heading">{{ $row_product_type->name_short }}</span></a>
                                                <div class="dropdown-menu h-100 animation-none ms-0 p-3 text-center "><a
                                                        class="d-block"
                                                        href="{{ url('get_prod_by_type') . '/' . base64_encode($row_product_type->product_type_id) . '/' . base64_encode(1) }}"
                                                        title="Click {{ $row_product_type->name_short }}"><img
                                                            class="mt-auto" src="{{ $img_src }}"
                                                            alt="{{ $row_product_type->name_short }}">{{ $row_product_type->name_short }}</a>
                                                </div>
                                            </li>
                                        @endforeach
                                    @endif
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle ps-lg-0" href="#" data-bs-toggle="dropdown"
                                    title="Lab Grown Diamond"
                                    onclick="$('.class-dropdown-menu').removeClass('show'); $('#id_product_main_lab_grown').addClass('show');">
                                    <i class="ci-view-grid me-2"></i>Lab Grown
                                </a>
                                <ul id="id_product_main_lab_grown" class="dropdown-menu class-dropdown-menu">
                                    @if (isset($product_types) && count($product_types) > 0)
                                        @php $count = 0; @endphp
                                        @foreach ($product_types as $row_product_type)
                                            @php
                                                $img_src = help_prod_type_img(
                                                    base64_encode($row_product_type->img_prod_type_id),
                                                );
                                                $count++;
                                            @endphp
                                            <li class="dropdown position-static mb-0">
                                                <a class="dropdown-item py-2 {{ count($product_types) == $count ? '' : 'border-bottom' }}"
                                                    href="{{ url('get_prod_lab_grown') . '/' . base64_encode($row_product_type->product_type_id) . '/' . base64_encode(9) }}">
                                                    <span
                                                        class="ms-4 d-block text-heading">{{ $row_product_type->name_short }}</span>
                                                </a>
                                                <div class="dropdown-menu h-100 animation-none ms-0 p-3 text-center">
                                                    <a class="d-block"
                                                        href="{{ url('get_prod_lab_grown') . '/' . base64_encode($row_product_type->product_type_id) . '/' . base64_encode(9) }}"
                                                        title="Click {{ $row_product_type->name_short }}">
                                                        <img class="mt-auto" src="{{ $img_src }}"
                                                            alt="{{ $row_product_type->name_short }}">
                                                        {{ $row_product_type->name_short }}
                                                    </a>
                                                </div>
                                            </li>
                                        @endforeach
                                    @endif
                                </ul>
                            </li>

                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle ps-lg-0" href="#" data-bs-toggle="dropdown"
                                    title="Hand Made"
                                    onclick="$('.class-dropdown-menu').removeClass('show');$('#id_product_handmade').addClass('show');"><i
                                        class="ci-view-grid me-2"></i>Hand Made</a>
                                <ul id="id_product_handmade" class="dropdown-menu class-dropdown-menu ">
                                    @if (@isset($prod_handmade) && count($prod_handmade) > 0)
                                        @php
                                            $count = 0;
                                        @endphp
                                        @foreach ($prod_handmade as $row_handmade)
                                            @php
                                                $img_src = help_prod_type_img(
                                                    base64_encode($row_handmade->img_prod_type_id),
                                                );
                                                $count += 1;
                                            @endphp

                                            <li class="dropdown position-static mb-0"><a
                                                    class="dropdown-item py-2 {{ count($prod_handmade) == $count ? '' : 'border-bottom' }}"
                                                    href="{{ url('get_prod_by_type') . '/' . base64_encode($row_handmade->product_type_id) . '/' . base64_encode(6) }}"><span
                                                        class="ms-4 d-block text-heading">{{ $row_handmade->name_short }}</span></a>
                                                <div class="dropdown-menu h-100 animation-none ms-0 p-3 text-center "><a
                                                        class="d-block"
                                                        href="{{ url('get_prod_by_type') . '/' . base64_encode($row_handmade->product_type_id) . '/' . base64_encode(6) }}"
                                                        title="Click {{ $row_handmade->name_short }}"><img
                                                            class="mt-auto" src="{{ $img_src }}"
                                                            alt="{{ $row_handmade->name_short }}">{{ $row_handmade->name_short }}</a>
                                                </div>
                                            </li>
                                        @endforeach
                                    @endif
                                </ul>
                            </li>

                            <li class="nav-item  {{ $menu_name == 'menu_home' ? 'active' : '' }}">
                                <a class="nav-link" href="{{ url('') . '/' }}" title="หน้าหลัก">Home</a>
                            </li>

                            <li class="nav-item  {{ $menu_name == 'menu_outlet' ? 'active' : '' }}">
                                <a class="nav-link" href="{{ url('get_prod_outlet/menu_outlet') }}"
                                    title="เอาท์เล็ท">Outlet</a>
                            </li>
                            <li class="nav-item  {{ $menu_name == 'menu_sale_70' ? 'active' : '' }}">
                                <a class="nav-link dropdown-toggle " href="{{ url('get_prod_70/menu_sale_70') }}"
                                    title="สินค้าลดราคา 70%">Clearance 70%</a>
                            </li>
                            @if (isset(auth()->user()->name))
                                <li class="nav-item  {{ $menu_name == 'menu_account' ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ url('/show_menu_account') }}"
                                        title="บัญชีผู้ใช้">Account</a>
                                </li>
                            @endif

                            <li class="nav-item  {{ $menu_name == 'menu_about' ? 'active' : '' }}">
                                <a class="nav-link" href="{{ url('/show_menu_about') }}"
                                    title="เกี่ยวกับเรา">About</a>
                            </li>

                            <li class="nav-item  {{ $menu_name == 'menu_contact' ? 'active' : '' }}">
                                <a class="nav-link " href="{{ url('/show_menu_contact') }}" style="width:8rem;"
                                    title="ติดต่อเรา">Contact us</a>
                            </li>
                        </ul>

                    </div>

                    <div class="navbar-toolbar d-flex flex-shrink-0 align-items-center ">
                        <a class="navbar-tool "
                            href="{{ url('get_prod_by_type') . '/' . base64_encode(0) . '/' . base64_encode(0) }}"
                            role="button" title="Products Search">
                            <span class="navbar-tool-tooltip">Search Products</span>
                            <div class="navbar-tool-icon-box">
                                <i class="navbar-tool-icon ci-search"></i>
                            </div>
                        </a>

                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarCollapse" title="Menu"><span
                                class="navbar-toggler-icon"></span></button>
                        <a class="navbar-tool navbar-stuck-toggler" href="#"><span
                                class="navbar-tool-tooltip">Expand menu</span>
                            <div class="navbar-tool-icon-box"><i class="navbar-tool-icon ci-heart"></i></div>
                        </a>
                        <a id="id_a" class="navbar-tool ms-1 ms-lg-0 me-n1 me-lg-2" href="#signin-modal"
                            data-bs-toggle="modal" title="ลงทะเบียน(Register)">
                            <div class="navbar-tool-icon-box"><i class="navbar-tool-icon ci-user"></i></div>
                            <div class="navbar-tool-text ms-n3">
                                @if (isset(auth()->user()->email))
                                    <small>{{ auth()->user()->email }}</small>
                                @endif
                                {{ isset(auth()->user()->name) ? auth()->user()->name : 'Login ,Register' }}
                            </div>
                        </a>
                    </div>

                </div>
            </div>

        </div>


    </header>
</main>
