 <!-- Footer-->
 <footer class="footer pt-5" style="background-color:#a97a4e ;">
     <div class="container">
         <div class="row pb-2">

             <div class="col-md-4 col-sm-3">
                 <div class="text-nowrap mb-3">
                     <a class="d-inline-block align-middle mt-n2 me-2" href="#">
                         <img class="d-block" src="{{ url('template/img/footer-logo-dark.png') }}" width="70"
                             alt="Arkang Collection">
                     </a>
                     <span class="d-inline-block align-middle h5 fw-light text-white mb-0">Ar-Kang Collection</span>
                 </div>

                 <p class="fs-sm text-white opacity-70 pb-1">Unleash your inner beauty</p>
                 @if (isset($show_footer_detail) && $show_footer_detail == false)
                     {{-- case new register waiting email confirm --}}
                 @else
                     <h6 class="d-inline-block pe-1 me-1 border-end border-light"><span
                             style="color:#321502;">{{ $count_product }}</span> <span
                             class="fw-normal text-white">Products</span></h6>
                     <h6 class="d-inline-block pe-1 me-1 border-end border-light"><span class=""
                             style="color:#321502;">{{ $count_member < 490 ? '490' : $count_member }} </span><span
                             class="fw-normal text-white">Members</span></h6>
                     <h6 class="d-inline-block pe-1 me-1 "><span class=""
                             style="color:#321502;">{{ $count_visit < 1000 ? '4732' : $count_visit }} </span><span
                             class="fw-normal text-white">Visits</span></h6>
                 @endif
             </div>
             <!-- Customer Care -->
             <div class="col-md-2 col-sm-3">
                 <div class="widget widget-links widget-light pb-2 mb-4">
                     <h3 class="widget-title text-light">Customer Care</h3>
                     <ul class="widget-list">
                         <li class="widget-list-item"><a class="widget-list-link" href="{{ route('ring_size') }}">Ring
                                 Size Guide</a></li>

                         <li class="widget-list-item"><a class="widget-list-link" href="{{ route('care_card') }}">Care
                                 Card</a></li>
                         <li class="widget-list-item"><a class="widget-list-link"
                                 href="{{ route('membership') }}">Membership Card</a></li>
                         <li class="widget-list-item"><a class="widget-list-link" href="{{ route('payment') }}">Payment
                                 Methods</a></li>
                     </ul>
                 </div>
             </div>

             <!-- Help & Info -->
             <div class="col-md-2 col-sm-3">
                 <div class="widget widget-links widget-light pb-2 mb-4">
                     <h3 class="widget-title text-light">Help & Info</h3>
                     <ul class="widget-list">
                         <li class="widget-list-item"><a class="widget-list-link"
                                 href="{{ url('show_menu_faq') }}">FAQ</a></li>
                         <li class="widget-list-item"><a class="widget-list-link"
                                 href="{{ url('show_menu_contact') }}">Contact Us</a></li>
                         <li class="widget-list-item"><a class="widget-list-link"
                                 href="{{ url('show_menu_about') }}">About Us</a></li>
                         <li class="widget-list-item"><a class="widget-list-link" href="#"
                                 onclick="$('#id_btn_privacy_policy').click();">Privacy Policy</a></li>
                         <li class="widget-list-item"><a class="widget-list-link" href="#"
                                 onclick="$('#id_btn_cookiepolicy').click()">Cookie Policy</a></li>
                     </ul>
                 </div>
             </div>
             <!-- Follow Us -->
             <div class="col-lg-2 col-sm-3">
                 <div class="widget widget-links widget-light pb-2 mb-4">
                     <h3 class="widget-title text-light">Follow us</h3>
                     <ul class="widget-list">
                         <li class="widget-list-item"><a class="widget-list-link"
                                 href="https://www.facebook.com/arkangcollection" target="blank">Facebook</a></li>
                         <li class="widget-list-item"><a class="widget-list-link"
                                 href="https://www.instagram.com/arkang888" target="blank">Instagram</a></li>
                         <li class="widget-list-item"><a class="widget-list-link"
                                 href="https://www.tiktok.com/@arkangcollection" target="blank">Tiktok</a></li>
                     </ul>
                 </div>
             </div>
             <div class="col-lg-2 col-sm-3">
                 <div class="widget widget-links widget-light pb-2 mb-4">
                     <h3 class="widget-title text-light">Legal</h3>
                     <ul class="widget-list">
                         <li class="widget-list-item">
                             <a class="widget-list-link" href="{{ route('terms') }}">Terms and Conditions</a>
                         </li>

                         <li class="widget-list-item"><a class="widget-list-link"
                                 href="{{ route('warranty') }}">Product
                                 Warranty</a></li>
                         <li class="widget-list-item">
                             <a class="widget-list-link" href="{{ route('shipping') }}">Shipping Methods</a>
                         </li>
                     </ul>
                 </div>
             </div>
         </div>
     </div>

     <div class="pt-2" style="background-color:#321502;">
         <div class="container">
             <div class="row align-items-center py-4">
                 <div class="col-sm-6 py-3">
                     <div class="fs-xs text-light opacity-50 text-center text-md-start">© All rights reserved. Made by
                         <a class="text-light" href="/" target="_blank" rel="noopener">Ar-Kang Collection </a>
                     </div>
                 </div>
                 <div class="col-sm-6 py-3 text-center text-sm-end">
                     {{-- <div class="mb-0"></div><img class="d-inline-block" src="{{ url('template/img/cards-alt.png') }}" width="187" alt="Payment methods"> --}}
                 </div>
             </div>
         </div>
     </div>
 </footer>
