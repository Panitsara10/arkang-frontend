@extends('main_view')
@section('main_content')

<main class="container-fluid px-0">
    <!-- Row: Arkamg Logo-->
    <section class="row g-0">
      <div class="col-md-6 bg-position-center bg-size-cover bg-secondary" style="min-height: 15rem; background-image: url('template/img/about/01.jpg');"></div>
      <div class="col-md-6 px-3 px-md-5 py-5" style="min-height: 35rem;">
        <div class="mx-auto py-lg-5 text-center" style="max-width: 35rem;">
          <img src="{{ url('template/img/about/AKlogo-2023.png') }}" alt="">
        </div>
      </div>

    </section>
    <!-- Row: Story-->
    <section class="row g-0">
      <div class="col-md-6 bg-position-center bg-size-cover bg-secondary order-md-2" style="min-height: 15rem; background-image: url('template/img/about/02.jpg');"></div>
      <div class="col-md-6 px-3 px-md-5 py-5 order-md-1" style="min-height: 40rem;">
        <div class="mx-auto py-lg-5" style="max-width: 35rem;">
            <h2 class=" pb-3">Story</h2>
            <p class="fs-m pb-3 text-muted">Our journey began in 1978, established our first factory in Taiwan by founder. In 1994, with the desire to expand our production capacity, Jintai Chituan (Thailand) Co., Ltd. officially relocated to Thailand.</p>
            <p class="fs-m pb-2 text-muted">Over 29 years of experiences , We intend to create quality jewelry in Thai Jewelry Brand , AR-KANG Collection for Thai people can be worn every day.</p>           
        </div>
      </div>
    </section>


    <!-- Row: AR-KANG COLLECTION-->
    <section class="row g-0">
      <div class="col-md-6 bg-position-center bg-size-cover bg-secondary" style="min-height: 15rem; background-image: url('template/img/about/03.jpg');"></div>
      <div class="col-md-6 px-3 px-md-5 py-5" style="min-height: 40rem;">
        <div class="mx-auto py-lg-5" style="max-width: 35rem;">
            <h2 class=" pb-3">AR-KANG COLLECTION</h2>
            <p class="fs-m pb-3 text-muted">To being the most preferred and trusted jewelry online store today. AR-KANG Collection have varied designs of the jewelry. Customers are assured of high quality and all brand new items.</p>
            <p class="fs-m pb-2 text-muted">AR-KANG Collection is a place of wide selection tens of thousands jewelry pieces, where customers can choose from vast selections of necklaces, pendants, bracelets, earrings, and rings.</p> 

            <h5 class=" pb-3">We always focus on our Quality & Services & Cost we give to our customers.</h5>
            <ul>
              <li>Search, Select, Mult-platform online</li>
              <li>Fast contact response</li>
              <li>Fast delivery</li>
            </ul>
            <p></p>
        </div>
      </div>
    </section>

  </section>
  <!-- Row: Fair Exhibition-->
  <section class="row g-0">
    <div class="col-md-6 bg-position-center bg-size-cover bg-secondary order-md-2" style="min-height: 15rem; background-image: url('template/img/about/fair.jpg');"></div>
    <div class="col-md-6 px-3 px-md-5 py-5 order-md-1" style="min-height: 40rem;">
      <div class="mx-auto py-lg-5" style="max-width: 35rem;">
          <h2 class=" pb-3">See you at</h2>
          <h4 class=" pb-1">Bangkok Gems & Jewelry Fair 70<sup>th</sup>  </h4>
          <h6 class=" pb-3">9-13 SEP 2024</h6>
          <h6 class=" pb-3">At Queen Sirikit National Convention Center</h6>   
          <h6 class=" pb-3">Bangkok, Thailand</h6>
          <h6 class="pb-3">Booth : S-14,16 / T-13,15 Level G Hall 3 Zone Siver </h6>
          <div class="fs-sm text-primary"><a href="https://www.bkkgems.com" target="blank" title="www.bkkgems.com">Click to www.bkkgems.com<i class="ci-arrow-right align-middle ms-1"></i></a> </div>    
      </div>
    </div>
  </section>


   
 
@endsection