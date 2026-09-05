@extends("dashboard.layout.main")

@section("body")





        <div class="row m-2">

            <div class="col-12">
              <div class="card mb-4">
                <div class="card-header">
                  <strong>Add new admin</strong>
                </div>
                <div class="card-body">

                  <div class="example">

                    <div class="tab-content rounded-bottom">
                      <div class="tab-pane p-3 active preview" role="tabpanel" id="preview-1004">



                        <form class="row g-3 needs-validation" novalidate enctype="multipart/form-data" method="post" action="{{ route("admin.store") }}">
                            @csrf

                          <div class="col-md-4 position-relative">
                             @error("name")
                                  <p class="alert alert-danger">{{ $message  }}</p>
                              @enderror
                            <label class="form-label" for="validationTooltip01">Name</label>
                            <input class="form-control" id="validationTooltip01" type="text" name="name" value="{{ old("name") }}" placeholder="Enter your name..." required>
                            <div class="valid-tooltip">Looks good!</div>
                          </div>


                          <div class="col-md-4 position-relative">
                             @error("email")
                                  <p class="alert alert-danger">{{ $message  }}</p>
                              @enderror
                            <label class="form-label" for="validationTooltipUsername">E-mail</label>
                            <div class="input-group has-validation">
                              <span class="input-group-text" id="validationTooltipUsernamePrepend">@</span>
                              <input class="form-control" name="email" value="{{ old("email") }}" id="validationTooltipUsername" type="text" aria-describedby="validationTooltipUsernamePrepend" placeholder="Enter your email..." required>
                              <div class="invalid-tooltip">Please choose a unique and valid E-mail.</div>
                            </div>
                          </div>

                           <div class="col-md-4 position-relative">
                                @error("password")
                                    <p class="alert alert-danger">{{ $message  }}</p>
                                @enderror
                                <label class="form-label" for="validationTooltip02">Password</label>
                                <input class="form-control" id="validationTooltip02" type="password" name="password" placeholder="Enter a strong password..." required>
                                <div class="valid-tooltip">Looks good!</div>
                          </div>
                           <div class="col-md-4 position-relative">
                                <label class="form-label" for="validationTooltip03">Password confirmation</label>
                                <input class="form-control" id="validationTooltip03" type="password" name="confirm" placeholder="Confirm the password..." required>
                                <div class="valid-tooltip">Looks good!</div>
                          </div>

                          <div class="col-md-3 position-relative">
                                @error("gender")
                                     <p class="alert alert-danger">{{ $message  }}</p>
                                 @enderror
                            <label class="form-label" for="validationTooltip04">Gender</label>
                            <select class="form-select" name="gender" id="validationTooltip04" required>
                              <option @selected(old("gender") == "male") value="male">Male</option>
                              <option @selected(old("gender") == "female") value="female">Female</option>
                            </select>
                            <div class="invalid-tooltip">Please select a valid state.</div>
                          </div>

                          <div class="col-md-5 position-relative">
                            @error("image")
                                <p class="alert alert-danger">{{ $message  }}</p>
                            @enderror
                            <label>File upload</label>
                            <input type="file"  name="image"  class="file-upload-default">
                            <div class="input-group">
                            <input type="text" class="form-control file-upload-info" disabled  placeholder="Upload Image">
                            <span class="input-group-append">
                                <button class="file-upload-browse btn btn-gradient-primary" type="button">Upload</button>
                            </span>
                            </div>
                         </div>

                          <div class="col-md-4 position-relative">
                             @error("phone")
                                  <p class="alert alert-danger">{{ $message  }}</p>
                              @enderror
                            <label class="form-label" for="validationTooltipPhone">Phone</label>
                            <div class="input-group has-validation">
                              <span class="input-group-text" id="validationTooltipPhonePrepend">+20</span>
                              <input class="form-control" name="phone" value="{{ old("phone") }}" id="validationTooltipPhone" type="text" aria-describedby="validationTooltipPhonePrepend" placeholder="Enter your phone..." required>
                              <div class="invalid-tooltip">Please choose a unique and valid egypt phone</div>
                            </div>
                          </div>

                         <div class="col-md-4 position-relative">
                             @error("age")
                                  <p class="alert alert-danger">{{ $message  }}</p>
                              @enderror
                            <label class="form-label" for="validationTooltip06">Age</label>
                            <input class="form-control" id="validationTooltip06" type="text" name="age" value="{{ old("age") }}" placeholder="Enter your age..." required>
                            <div class="valid-tooltip">Looks good!</div>
                          </div>


                          <div class="col-12">
                            <button class="btn btn-primary" type="submit">Submit form</button>
                          </div>
                        </form>




                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
         </div>

@endsection
