<style>
  
</style>

<div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header bg-secondary">
        <ul class="nav nav-tabs card-header-tabs" role="tablist">
          @if (!isset(auth()->user()->id))
            <li class="nav-item"><a id="id_login" class="nav-link fw-medium active" href="#signin-tab" data-bs-toggle="tab" role="tab" aria-selected="true" title="เข้าระบบ"><i class="ci-unlocked me-2 mt-n1"></i>Login</a></li>
            <!-- <li class="nav-item"><a id="id_reg" class="nav-link fw-medium" href="#signup-tab" data-bs-toggle="tab" role="tab" aria-selected="false" title="ลงทะเบียนสมัครสมาชิก"><i class="ci-user me-2 mt-n1"></i>Register</a></li> -->
          @else
            <li class="nav-item"><a class="nav-link fw-medium" href="{{ url('logout') }}" role="tab" title="ออกจากระบบ"><i class="ci-sign-out me-2 mt-n1"></i>Logout</a></li>
          @endif
        </ul>
        <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body tab-content py-4">

        {{-- Login User --}}
        @if (!isset(auth()->user()->id))
            <form class="needs-validation tab-pane fade show active" autocomplete="off" novalidate id="signin-tab" action="{{ url('/login') }}" method="POST" >
              <input class="form-control" type="hidden" id="id_curloc"  name="curloc" value=""/>
              {{-- {{ csrf_field() }} --}}
              @csrf()
              <div class="mb-3">
                <label class="form-label" for="si-email">Email</label>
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
              <button  class="btn btn-primary btn-shadow d-block w-100" type="submit" id="submit">Sign in</button>
              <script>
                  var curloc = $(location).attr('href');
                  $('#id_curloc').val(curloc);
                  //console.log($('#id_curloc').val());
              </script>
            </form>
        @endif

        {{-- Register User --}}
        <!-- <form id="signup-tab" class="needs-validation tab-pane fade" autocomplete="off" method="POST" action="{{ url('/register') }}" onsubmit="$('#id_btn_submit').prop('disabled','true');">
          {{-- {{ csrf_field() }} --}}
          @csrf()
          <div class="mb-3">
            <label class="form-label" >Name <span class="text-danger">*</span></label>
            <input class="form-control" type="text" id="name" name="name" placeholder="John Doe" required>
            <div class="invalid-feedback">Please fill in your name.</div>
          </div>
          <div class="mb-3">
            <label class="form-label" for="su-member_code">Member Code </label>
            <div class="member_code-toggle">
              <input class="form-control" type="text" id="member_code" name="member_code">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label" for="su-birthday_ddmmyyyy">Birthday </label>
            <div class="birthday_ddmmyyyy-toggle">
              <input class="form-control date-picker rounded pe-5" type="text"  name="birthday_ddmmyyyy" placeholder="Choose date dd/mm/yyyy" data-datepicker-options='{"altInput": true, "altFormat": "d/m/Y", "dateFormat": "d/m/Y"}'>
              <i class="fi-calendar position-absolute top-50 end-0 translate-middle-y me-3"></i>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Email <span class="text-danger">*</span></label>
            <input class="form-control" type="email" id="email" name="email" placeholder="johndoe@example.com" required>
            <div class="invalid-feedback">Please provide a valid email address.</div>
          </div>
          <div class="mb-3">
            <label class="form-label" for="su-password">Password <span class="text-danger">*</span></label>
            <div class="password-toggle">
              <input class="form-control" type="password" id="password" name="password" required>
              <label class="password-toggle-btn" aria-label="Show/hide password">
                <input class="password-toggle-check" type="checkbox"><span class="password-toggle-indicator"></span>
                <div class="invalid-feedback">Please provide a valid Password.</div>
              </label>
            </div>
          </div>

          <button id="id_btn_submit" class="btn btn-primary btn-shadow d-block w-100" type="submit" >Create</button>

        </form> -->

        {{-- Login User --}}
        {{-- Login User --}}
        @if (isset(auth()->user()->id))
          <div>
            <h4 class="pb-3">Hello, see you later.</h4>
            <a class="btn btn-primary btn-shadow d-block w-100" type="button" href="{{ url('logout') }}" title="ออกจากระบบ" onclick="localStorage.removeItem('login_status');localStorage.removeItem('by_pass_regis');localStorage.removeItem('expire_by_pass_regis');">Sign out</a>
          </div>
        @endif

      </div>
    </div>
  </div>