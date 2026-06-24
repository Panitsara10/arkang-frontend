
@extends('main_view')

@section('main_content')


  <!-- Body-->
      <main>
        @php
          if( isset($validate) && $validate==true ){
            switch($status){
              case 'waiting': $bgcolor = " bg-warning text-light "; $text1 = " กรุณายืนยันการสมัครผ่าน E-mail ที่ให้ไว้ : $email "; $text2 = "(ภายใน 7 วันหลังจากสมัครสมาชิก)"; break;
              case 'confirm': $bgcolor = " bg-success text-light "; $text1 = " ยินดีต้อนรับสู่ Ar-Kang Collection "; $text2 = " เข้าสู่ระบบ ด้วย Email ที่ลงทะเบียนไว้เพื่อรับสิทธิ์พิเศษ "; break;
              case 'confirm_dup': $bgcolor = " bg-success text-light "; $text1 = " ข้อมูลการสมัครนี้ถูกลงทะเบียนเรียบร้อยแล้ว "; $text2 = " เข้าสู่ระบบ ด้วย Email ที่ลงทะเบียนไว้เพื่อรับสิทธิ์พิเศษ "; break;
              default: $bgcolor = " bg-danger "; $text1 = " N/A 1"; $text2 = " N/A 2"; break;
            }
          }else{
            $bgcolor = " bg-danger text-light "; $text1 = $email ?? ''; $text2 = $message_error ?? 'No Message error.';
          }

            

        @endphp
          <div class="container py-4 h-100">
            <div class="p-5 mb-4  {{ $bgcolor  }} border rounded-3 ">
              <div class="container-fluid py-5">
                <h1 class="display-5 fw-bold" style="color:white !important;">Register Status</h1>
                <p class="col-md-8 fs-4">{{ $text1 }}</p>
                <p class="col-md-8 fs-5">{{ $text2 }}</p>
              </div>
            </div>
          </div>
      </main>

     
    
      <!-- Back To Top Button--><a class="btn-scroll-top" href="#top" data-scroll><span class="btn-scroll-top-tooltip text-muted fs-sm me-2">Top</span><i class="btn-scroll-top-icon ci-arrow-up">   </i></a>

        <script>
            history.pushState(null, null, "{{ url('').'/' }}");
        </script>

  
@endsection