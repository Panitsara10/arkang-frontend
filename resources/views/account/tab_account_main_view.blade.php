@extends('main_view')
@section('main_content')

{{-- TOP CONTENT --}}
<div class="page-title-overlap pt-4" style="background-color:#a97a4e;">
    <div class="container d-flex flex-wrap flex-sm-nowrap justify-content-center justify-content-sm-between align-items-center mb-2 pt-2">
      <div class="d-flex align-items-center">
        <div class="ps-3">
          <h3 class="h5 mb-2 text-light">{{ isset($users->email)?$users->email:'?' }}</h3><span class="d-block text-light fs-sm opacity-60">{{ isset($users->name)?$users->name:'?' }}</span>
        </div>
      </div>
      <div class="my-sm-0 my-3 text-sm-end pt-1">
        <div class="d-flex align-items-center text-nowrap fs-sm">
          <div class="mb-2 me-sm-3 me-2 text-muted"><span class="fw-medium text-light">{{ isset($member->cur_score_point)?$member->cur_score_point:0 }}</span> <span class="text-white opacity-70">Point</span></div>
          <div class="mb-2 ps-sm-3 ps-2 me-3 border-start border-light text-muted"><span class="fw-medium text-light">{{ isset($member->mbtype_name_en)?$member->mbtype_name_en:'-' }}</span> <span class="text-white opacity-70">Type</span></div>
          <div class="mb-2 ps-sm-3 ps-2 border-start border-light text-muted"><span class="fw-medium text-light">{{ isset($member->member_code)?$member->member_code:'00000' }}</span> <span class="text-white opacity-70">Member</span></div>
        </div><span class="d-block text-light fs-sm opacity-60">{{ isset($users->updated_at)?$users->updated_at:'?' }}</span>
      </div>
    </div>
  </div>

{{-- CONTENT --}}
  <div class="container mb-5 pb-3">
    <div class="bg-light shadow-lg rounded-3 overflow-hidden">
      <div class="row">

        <!-- Menu Left Sidebar -->
        @include('account/menu_left_sidebar')

        <!-- Content-->
        
        <div id="id_div_tab_acc_content" class="col-lg-9 pt-lg-4 pb-4 mb-3"> 
          <div id="id_top_content"></div>
          @include('account/profile')
        </div>
      </div>
    </div>
  </div>

  <script>
      // AJAX SHOW MODAL
      function js_update_user()
      {
            event.preventDefault(); // avoid to execute the actual submit of the form.

            var actionUrl3 = '{{ url('update_user') }}';
            var form = $('#id_form_profile').serialize();

            $.ajax({
                type: "POST",
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                url: actionUrl3,
                dataType: "JSON",
                data: form,
                success:function(data) {
                    console.log(data);
                    if(data.status == 'successfully')
                    {
                        $("#id_msg_profile").html('');
                        $('#id_div_tab_acc_content').html(data.html1);
                    }else{
                      if(data.status == 'completed')
                      {
                        $("#id_after_update_toast").html('');
                        $("#id_after_update_toast").html(data.html1);
                      }else{
                        $('html, body').animate({
                            scrollTop: ($('#id_top_content').offset().top)
                        }, 1000);
                        $("#id_msg_profile").html(data.error_msg);
                      }
                    }
                },
                error: function (data) {
                    console.log('An error occurred.');
                    console.log(data);
                }
            });
        }// END
  </script>


@endsection