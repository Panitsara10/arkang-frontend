@extends('main_view')
@section('main_content')


            @include('home/content0_hero_slider_view')

            @include('home/content1_new_view')

            @include('home/content2_bestsellers_view')

            @include('home/content3_type_view')

            {{-- @include('home/content6_tiktok_link_view') --}}

            @include('home/content7_social_media_view')

    <script>
        window.onload = function()
        {    
            setInterval(function(){
              $("[aria-controls='tns1'][data-controls='next']").trigger('click');
              // console.log('click');
            },9000);  // this will make it click again every 1000 miliseconds

            setInterval(function(){
              $("[aria-controls='tns2'][data-controls='next']").trigger('click');
              // console.log('click');
            },7000);  // this will make it click again every 1000 miliseconds

            setInterval(function(){
              $("[aria-controls='tns3'][data-controls='next']").trigger('click');
              // console.log('click');
            },8000);  // this will make it click again every 1000 miliseconds
        };
    </script>

@endsection