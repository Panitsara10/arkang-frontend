
    <!-- Sign in / sign up modal-->
    <div class="modal fade" id="signin-modal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content">
            <div class="modal-header bg-secondary">
              <ul class="nav nav-tabs card-header-tabs" role="tablist">
                <li class="nav-item"><a class="nav-link fw-medium active" href="#signin-tab" data-bs-toggle="tab" role="tab" aria-selected="true"><i class="ci-unlocked me-2 mt-n1"></i>Sign in</a></li>
                @if (!isset(auth()->user()->id))
                  <li class="nav-item"><a class="nav-link fw-medium" href="#signup-tab" data-bs-toggle="tab" role="tab" aria-selected="false"><i class="ci-user me-2 mt-n1"></i>Sign up</a></li>
                @else
                  <li class="nav-item"><a class="nav-link fw-medium" href="{{ url('logout') }}" role="tab" ><i class="ci-sign-out me-2 mt-n1"></i>Sign Out</a></li>
                @endif
              </ul>
              <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body tab-content py-4">

              {{-- Login User --}}
              <form class="needs-validation tab-pane fade show active" autocomplete="off" novalidate id="signin-tab" action="{{ url('/login') }}" method="POST">
                {{-- {{ csrf_field() }} --}}
                @csrf()
                <div class="mb-3">
                  <label class="form-label" for="si-email">Email address</label>
                  <input class="form-control" type="email" id="si-email" placeholder="johndoe@example.com" name="email" required>
                  <div class="invalid-feedback">Please provide a valid email address.</div>
                </div>
                <div class="mb-3">
                  <label class="form-label" for="si-password">Password</label>
                  <div class="password-toggle">
                    <input class="form-control" type="password" id="si-password" name="password" required>
                    <label class="password-toggle-btn" aria-label="Show/hide password">
                      <input class="password-toggle-check" type="checkbox"><span class="password-toggle-indicator"></span>
                    </label>
                  </div>
                </div>
                <button class="btn btn-primary btn-shadow d-block w-100" type="submit">Sign in</button>
              </form>

              {{-- Register User --}}
              <form id="signup-tab" class="needs-validation tab-pane fade" autocomplete="off" method="POST" action="{{ url('register') }}">
                {{-- {{ csrf_field() }} --}}
                @csrf()
                <div class="mb-3">
                  <label class="form-label" for="su-name">Full name</label>
                  <input class="form-control" type="text" id="name" name="name" placeholder="John Doe" required>
                  <div class="invalid-feedback">Please fill in your name.</div>
                </div>
                <div class="mb-3">
                  <label for="su-email">Email address</label>
                  <input class="form-control" type="email" id="email" name="email" placeholder="johndoe@example.com" required>
                  <div class="invalid-feedback">Please provide a valid email address.</div>
                </div>
                <div class="mb-3">
                  <label class="form-label" for="su-password">Password</label>
                  <div class="password-toggle">
                    <input class="form-control" type="password" id="password" name="password" required>
                    <label class="password-toggle-btn" aria-label="Show/hide password">
                      <input class="password-toggle-check" type="checkbox"><span class="password-toggle-indicator"></span>
                    </label>
                  </div>
                </div>
                <button class="btn btn-primary btn-shadow d-block w-100" type="submit">Create</button>
              </form>
            </div>
          </div>
        </div>
    </div>


    <!-- Modal Description-->
    <div class="modal fade " id="id_modal_member_description" tabindex="-1"  role="dialog">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">รายละเอียดสมัครสมาชิก</h4>
            <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <img src="template/img/member_description.jpg" alt="Member">
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary btn-sm" type="button" data-bs-dismiss="modal">ปิด</button>
            <button class="btn btn-accent btn-shadow btn-sm" type="button" href="#signin-modal"  data-bs-toggle="modal">สมัครสมาชิก</button>
          </div>
        </div>
      </div>
    </div>

      
        <!-- Navbar 3 Level (Light)-->
        <header class="shadow-sm">
          <!-- Remove "navbar-sticky" class to make navigation bar scrollable with the page.-->
          <div class="navbar-sticky bg-light " style="padding-top:10px;">
            <div class="navbar navbar-expand-lg navbar-light navbar-stuck-menu mt-n2 pt-0 pb-2">
              <div class="container">
  
                <a class="navbar-brand d-none d-sm-block flex-shrink-0" href="/"><img src="{{ url('template/img/logo-dark.png') }}" width="142" alt="Cartzilla"></a>
                <a class="navbar-brand d-sm-none flex-shrink-0 me-2" href="/"><img src="{{ url('template/img/logo-dark.png') }}" width="100" alt="Cartzilla"></a>
  
                <div class="input-group d-none d-lg-flex mx-4"></div>
  
                <div class="collapse navbar-collapse" id="navbarCollapse" title="Menu">
              
                <!-- category menu-->
                <ul class="navbar-nav navbar-mega-nav pe-lg-2 me-lg-2">
                  <li class="nav-item dropdown "><a class="nav-link dropdown-toggle ps-lg-0" href="#" data-bs-toggle="dropdown"><i class="ci-view-grid me-2"></i>Shop</a>
                    <ul class="dropdown-menu">
                              @if (@isset($product_types) && count($product_types) > 0)
                              @php
                                  $count = 0 ;
                              @endphp
                                  @foreach ($product_types as $row_product_type)
                                    @php
                                        $img_src = help_prod_type_img(base64_encode($row_product_type->img_prod_type_id));
                                        $count += 1;
                                    @endphp

                                        <li class="dropdown position-static mb-0"><a class="dropdown-item {{ count($product_types)==$count?'':'border-bottom' }} py-2" href="{{ url('get_product_by_type').'/'.base64_encode($row_product_type->img_prod_type_id) }}"><span class="d-block text-heading">{{ $row_product_type->name_short }}</span></a>
                                          <div class="dropdown-menu h-100 animation-none mt-0 p-3"><a class="d-block" href="{{ url('get_product_by_type').'/'.base64_encode($row_product_type->img_prod_type_id) }}" title="Click {{ $row_product_type->name_short }} List " style="width: 250px;"><img class="d-block" src="{{ $img_src }}"   alt="{{ $row_product_type->name_short }}"></a></div>
                                        </li>
                                  @endforeach
                              @endif

                     
                    </ul>
                  </li>
                </ul>
                  
                  <!-- category menu-->
                        <ul class="navbar-nav navbar-mega-nav pe-lg-2 me-lg-2">
                          <li class="nav-item dropdown"><a class="nav-link dropdown-toggle ps-lg-0" href="#" data-bs-toggle="dropdown"><i class="ci-view-grid me-2"></i>Shop</a>
                            <div class="dropdown-menu px-2 pb-2">

                              @if (@isset($product_types) && count($product_types) > 0)
                                  @foreach ($product_types as $row_product_type)
                                    @php
                                        $img_src = help_prod_type_img(base64_encode($row_product_type->img_prod_type_id));
                                    @endphp
                    
                                          <div class="d-flex flex-wrap flex-sm-nowrap">

                                            <div class="mega-dropdown-column pt-2 pt-sm-2 px-2 px-lg-2 text-center">
                                              <div class="widget widget-links " title="Click {{ $row_product_type->name_short }} List "><a class="d-block overflow-hidden rounded-2 mb-2" href="{{ url('get_product_by_type').'/'.base64_encode($row_product_type->img_prod_type_id) }}" title="Click {{ $row_product_type->name_short }} List "><img class="d-block" src="{{ $img_src }}"   alt="{{ $row_product_type->name_short }}"></a>
                                                <h6 class="fs-base mb-2 ">{{ $row_product_type->name_short }}</h6>
                                              </div>
                                            </div>

                                          </div>
                                  @endforeach
                              @endif

                                    {{-- 1 --}}
                                      {{-- <div class="d-flex flex-wrap flex-sm-nowrap">

                                            <div class="mega-dropdown-column pt-3 pt-sm-4 px-2 px-lg-3">
                                              <div class="widget widget-links"><a class="d-block overflow-hidden rounded-3 mb-3" href="{{ url('get_product_by_category').'/'.base64_encode(1) }}" title="Ring"><img src="{{ help_prod_type_img(base64_encode(30)) }}" alt="Ring"></a>
                                                <h6 class="fs-base mb-2">Ring</h6>
                                              </div>
                                            </div>

                                            <div class="mega-dropdown-column pt-3 pt-sm-4 px-2 px-lg-3">
                                              <div class="widget widget-links"><a class="d-block overflow-hidden rounded-3 mb-3" href="{{ url('get_product_by_category').'/'.base64_encode(3) }}" title="Earring"><img src="{{ url('template/img/menu_shop/categories/earring-01.jpg') }}" alt="Earring"></a>
                                                <h6 class="fs-base mb-2">Earring</h6>
                                              </div>
                                            </div>

                                      </div> --}}

                                      {{-- 1 --}}
                                      {{-- <div class="d-flex flex-wrap flex-sm-nowrap">

                                        <div class="mega-dropdown-column pt-3 pt-sm-4 px-2 px-lg-3">
                                          <div class="widget widget-links"><a class="d-block overflow-hidden rounded-3 mb-3" href="{{ url('get_product_by_category').'/'.base64_encode(5) }}" title="Necklace"><img src="{{ url('template/img/menu_shop/categories/necklace-01.jpg') }}" alt="Necklace"></a>
                                            <h6 class="fs-base mb-2">Necklace</h6>
                                          </div>
                                        </div>

                                        <div class="mega-dropdown-column pt-3 pt-sm-4 px-2 px-lg-3">
                                          <div class="widget widget-links"><a class="d-block overflow-hidden rounded-3 mb-3" href="{{ url('get_product_by_category').'/'.base64_encode(6) }}" title="Bracelet"><img src="{{ url('template/img/menu_shop/categories/bracelet-01.jpg') }}" alt="Bracelet"></a>
                                            <h6 class="fs-base mb-2">Bracelet</h6>
                                          </div>
                                        </div>

                                  </div> --}}

                                     {{-- 2 --}}
                                      {{-- <div class="d-flex flex-wrap flex-sm-nowrap">

                                            <div class="mega-dropdown-column pt-3 pt-sm-4 px-2 px-lg-3">
                                              <div class="widget widget-links"><a class="d-block overflow-hidden rounded-3 mb-3" href="{{ url('get_product_by_category').'/'.base64_encode(7) }}" title="Ear Cuff"><img src="{{ url('template/img/menu_shop/categories/ear-cuff-01.jpg') }}" alt="Ear Cuff"></a>
                                                <h6 class="fs-base mb-2">Ear Cuff</h6>
                                              </div>
                                            </div>

                                            <div class="mega-dropdown-column pt-3 pt-sm-4 px-2 px-lg-3">
                                              <div class="widget widget-links"><a class="d-block overflow-hidden rounded-3 mb-3" href="{{ url('get_product_by_category').'/'.base64_encode(8) }}" title="MPC"><img src="{{ url('template/img/menu_shop/categories/mpc-01.jpg') }}" alt="MPCSSSS"></a>
                                                <h6 class="fs-base mb-2">MPC</h6>
                                              </div>
                                            </div>

                                      </div>   --}}
                                  
                                {{-- 3 --}}
                                  {{-- <div class="d-flex flex-wrap flex-sm-nowrap">

                                        <div class="mega-dropdown-column pt-3 pt-sm-4 px-2 px-lg-3">
                                          <div class="widget widget-links"><a class="d-block overflow-hidden rounded-3 mb-3" href="{{ url('get_product_by_category').'/'.base64_encode(10) }}" title="SYNC"><img src="{{ url('template/img/menu_shop/categories/sync-01.jpg') }}" alt="SYNC"></a>
                                            <h6 class="fs-base mb-2">SYNC</h6>
                                          </div>
                                        </div>

                                        <div class="mega-dropdown-column pt-3 pt-sm-4 px-2 px-lg-3">
                                          <div class="widget widget-links"><a class="d-block overflow-hidden rounded-3 mb-3" href="{{ url('get_product_by_category').'/'.base64_encode(13) }}" title="Hair Clip"><img src="{{ url('template/img/menu_shop/categories/hair-clip-01.jpg') }}" alt="Hair Clip"></a>
                                            <h6 class="fs-base mb-2">Hair Clip</h6>
                                          </div>
                                        </div>

                                  </div> --}}

                            </div>

                          </li>
                        </ul>
               

                  <!-- Primary menu-->
                  <ul class="navbar-nav " id="id_js_nav_tab_main_top">
                    <li class="nav-item dropdown {{ $menu_name == 'menu_home' ? 'active' : '' }}">
                      <a class="nav-link" href="{{ url('').'/' }}">Home</a>
                    </li>
  
                    <li class="nav-item dropdown {{ $menu_name == 'menu_about' ? 'active' : '' }}" >
                      <a class="nav-link" href="{{ url('show_menu_about/')}}">About</a>
                    </li>

                    <li class="nav-item dropdown {{ $menu_name == 'menu_contact' ? 'active' : '' }}" style="width:120px;">
                      <a class="nav-link" href="{{ url('show_menu_contact/')}}">Contact Us</a>
                    </li>
                  </ul>

                </div>

                <a class="navbar-tool d-none d-lg-flex" href="{{ url('get_product_by_category').'/'.base64_encode(0) }}" role="button">
                    <span class="navbar-tool-tooltip">Search Products</span>
                    <div class="navbar-tool-icon-box">
                      <i class="navbar-tool-icon ci-search"></i>
                    </div>
                </a>
  
  
                <div class="navbar-toolbar d-flex flex-shrink-0 align-items-center">
                  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse"><span class="navbar-toggler-icon"></span></button><a class="navbar-tool navbar-stuck-toggler" href="#" ><span class="navbar-tool-tooltip">Expand menu</span>
                    <div class="navbar-tool-icon-box"><i class="navbar-tool-icon ci-heart"></i></div></a><a class="navbar-tool ms-1 ms-lg-0 me-n1 me-lg-2" href="#signin-modal" data-bs-toggle="modal" title="สมัครสมาชิก(Rigister)">
                    <div class="navbar-tool-icon-box"><i class="navbar-tool-icon ci-user"></i></div>
                    <div class="navbar-tool-text ms-n3"><small>{{ isset(auth()->user()->email) ? auth()->user()->email : 'My Email' }}</small>{{ isset(auth()->user()->name) ? auth()->user()->name: 'Sign in, Sign up' }}</div></a>
                </div>

              </div>
            </div>
          </div>
        </header>
