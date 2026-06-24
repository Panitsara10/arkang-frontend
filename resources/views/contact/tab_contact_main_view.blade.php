@extends('main_view')
@section('main_content')
    <!-- Page Title (Light)-->
    <div class="py-4" style="background-color:#a97a4e;">
        <div class="container d-lg-flex justify-content-between py-2 py-lg-3">
            <div class="order-lg-2 mb-3 mb-lg-0 pt-lg-2">
                {{-- <nav aria-label="breadcrumb">
              <ol class="breadcrumb flex-lg-nowrap justify-content-center justify-content-lg-start">
                <li class="breadcrumb-item"><a class="text-nowrap" href="index.html"><i class="ci-home"></i>Home</a></li>
                <li class="breadcrumb-item text-nowrap active" aria-current="page">Contacts</li>
              </ol>
            </nav> --}}
            </div>
            <div class="order-lg-1 pe-lg-4 text-center text-lg-start">
                <h1 class="h3 mb-0 col-white">Contacts</h1>
            </div>
        </div>
    </div>


    <!-- Contact detail cards-->
    <section class="container-fluid pt-grid-gutter">
        <div class="row">
            <div class="col-xl-3 col-sm-6 mb-grid-gutter">
                <a class="card h-100" target="blank" href="https://www.facebook.com/arkangcollection">
                    <div class="card-body text-center"><i class="ci-facebook h3 mt-2 mb-4 txt-brown200"></i>
                        <h3 class="h6 mb-2">Follow on Facebook</h3>
                        <p class="text-muted fs-sm">#arkangcollection</p>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6 mb-grid-gutter">
                <a class="card h-100" target="blank" href="https://www.instagram.com/arkang888">
                    <div class="card-body text-center"><i class="ci-instagram h3 mt-2 mb-4 txt-brown200"></i>
                        <h3 class="h6 mb-3">Follow on instagram</h3>
                        <p class="text-muted fs-sm">#arkang888</p>
                    </div>
                </a>
            </div>

            <div class="col-xl-3 col-sm-6 mb-grid-gutter">
                <a class="card h-100" target="blank" href="https://www.tiktok.com/@arkangcollection">
                    <div class="card-body text-center"><i class="ci-tiktok h3 mt-2 mb-4 txt-brown200 "></i>
                        <h3 class="h6 mb-3">Follow on tiktok</h3>
                        <p class="text-muted fs-sm">#arkangcollection</p>
                    </div>
                </a>
            </div>

            <div class="col-xl-3 col-sm-6 mb-grid-gutter">
                <a class="card h-100" href="#line-qr" data-bs-toggle="modal">
                    <div class="card-body text-center"><i class="fa-brands fa-line h3 mt-2 mb-4 txt-brown200"></i>
                        <h3 class="h6 mb-3">Line</h3>
                        <p class="text-muted fs-sm">@arkang888</p>
                    </div>
                </a>
            </div>

        </div>
    </section>


    <!-- Contact Address cards-->
    <section class="container-fluid pt-grid-gutter">
        <div class="row">

            <div class="col-xl-3 col-sm-6 mb-grid-gutter">
                <div class="card h-100">
                    <div class="card-body text-center"><i class="ci-location h3 mt-2 mb-4 txt-brown200"></i>
                        <h3 class="h6 mb-3">Main store address</h3>
                        <ul class="list-unstyled fs-sm text-muted mb-0">
                            <li>7 Ramkhamhaeng Soi 81/1, Huamark, Bangkapi, Bangkok 10240</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 mb-grid-gutter">
                <div class="card h-100">
                    <div class="card-body text-center"><i class="ci-time h3 mt-2 mb-4 txt-brown200"></i>
                        <h3 class="h6 mb-3">Working hours</h3>
                        <ul class="list-unstyled fs-sm text-muted mb-0">
                            <li>All The Time</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 mb-grid-gutter">
                <div class="card h-100">
                    <div class="card-body text-center"><i class="ci-phone h3 mt-2 mb-4 txt-brown200"></i>
                        <h3 class="h6 mb-3">Phone numbers</h3>
                        <ul class="list-unstyled fs-sm mb-0">
                            <li><span class="text-muted me-1"></span><a class="nav-link-style" href="tel:+66982894869">(66)
                                    098-289-4869</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 mb-grid-gutter">
                <div class="card h-100">
                    <div class="card-body text-center"><i class="ci-mail h3 mt-2 mb-4 txt-brown200"></i>
                        <h3 class="h6 mb-3">Email addresses</h3>
                        <ul class="list-unstyled fs-sm mb-0">
                            <li><span class="text-muted me-1"></span><a class="nav-link-style"
                                    href="mailto:info@arkangcollection.com">info@arkangcollection.com</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Quick View Modal-->
    <div class="modal fade" id="line-qr" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered ">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Line QR</h4>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Product gallery-->
                        <div class="col-lg-12 col-md-6 pe-lg-0"><img src="{{ url('template/img/contacts/line-qr.png') }}"
                                alt="Line"></div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
