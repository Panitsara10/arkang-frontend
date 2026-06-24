<section >
          <div class="pt-2 px-4 ps-lg-0 pe-xl-5">
            <h1 class="h3 mb-4 pt-2 text-center text-sm-start">Profile Settings</h1>
            <div id="id_msg_profile"></div>
            <form id="id_form_profile" autocomplete="off"  action="javascript:;" onsubmit=" js_update_user() ">
            
            @csrf()

              <div class="row gy-3 mb-4 pb-md-3 mb-2">
                <div class="col-sm-6">
                  <label class="form-label" for="profile-name">Name <span class="text-danger">*</span></label>
                  <input class="form-control" id="profile-name" type="text" name="name" value="{{ $users->name }}" required>
                  <div class="invalid-feedback">Please provide a valid name.</div>
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="su-birthday_ddmmyyyy">Birthday </label>
                  <div class="birthday_ddmmyyyy-toggle">
                    <input class="form-control date-picker rounded pe-5" type="text"  name="birthday_ddmmyyyy" placeholder="Choose date dd/mm/yyyy"  data-datepicker-options='{"altInput": true, "altFormat": "d/m/Y", "dateFormat": "d/m/Y"}'  value="{{ $users->birthday_ddmmyyyy }}" >
                    <i class="fi-calendar position-absolute top-50 end-0 translate-middle-y me-3"></i>
                  </div>
                </div>
                <div class="col-sm-6">
                    <label class="form-label" for="profile-email">Email <span class="text-danger">*</span></label>
                    <input class="form-control" id="profile-email" type="email" name="email" value="{{ $users->email }}" required readonly style="background-color: rgb(246, 246, 246); cursor: not-allowed;">
                    <div class="invalid-feedback">Please provide a valid email address.</div>
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="profile-mobile">Mobile <span class="text-danger">*</span></label>
                  <input class="form-control" id="profile-mobile" type="text" name="mobile" value="{{ $users->mobile }}" required onkeypress="return app_check_input_numeric(event);">
                  <div class="invalid-feedback">Please provide a valid mobile.</div>
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="profile-line">Line ID</label>
                  <input class="form-control" id="profile-line" type="text" name="line_id" value="{{ $users->line_id }}">
                </div>
                <div class="col-12">
                  <label class="form-label" for="profile-Address">Address</label>
                  <input class="form-control" id="profile-Address" type="text" name="address" value="{{ $users->address }}">
                </div>
                <div class="col-sm-6">
                    <label class="form-label" for="profile-sub-district">Sub district</label>
                    <input class="form-control" id="profile-sub-district" type="text" name="sub_district" value="{{ $users->sub_district }}">
                  </div>
                  <div class="col-sm-6">
                    <label class="form-label" for="profile-district">District</label>
                    <input class="form-control" id="profile-district" type="text" name="district" value="{{ $users->district }}">
                  </div>
                  <div class="col-sm-6">
                    <label class="form-label" for="profile-zipcode">Zip/Postal Code</label>
                    <input class="form-control" id="profile-zipcode" type="text" name="zip_code" value="{{ $users->zip_code }}">
                  </div>
                  <div class="col-sm-6">
                    <label class="form-label" for="profile-city">City</label>
                    <input class="form-control" id="profile-city" type="text" name="city" value="{{ $users->city }}">
                  </div>
                  <div class="col-sm-6">
                    <label class="form-label" for="profile-province">Province</label>
                    <input class="form-control" id="profile-province" type="text" name="province" value="{{ $users->province }}">
                  </div>
                  <div class="col-sm-6">
                    <label class="form-label" for="profile-country">Country</label>
                    <input class="form-control" id="profile-country" type="text" name="country" value="{{ $users->country }}">
                  </div>
              </div>
              <div class="d-flex flex-sm-row flex-column" id="id_after_update_toast"></div>
              <!-- Submit-->
              <div class="d-flex flex-sm-row flex-column">
               
                <button class="btn btn-primary" type="submit">Update profile</button>
              </div>
            </form>
          </div>

         
        </section>