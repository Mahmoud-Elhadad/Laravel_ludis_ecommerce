@extends("dashboard.layout.main")

@section("body")

{{--
      <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Add Admin...</h4>

                    <form class="forms-sample" enctype="multipart/form-data" action="{{ route("admin.update" , $admin->id) }}" method="post">

                        @csrf
                        @method("put")

                      <div class="form-group">

                        @error("name")
                            <p class="alert alert-danger">{{ $message }}</p>
                        @enderror

                        <label for="exampleInputName1">Name</label>
                        <input type="text" class="form-control"  id="exampleInputName1" value="{{  $admin->name }}" name="name" placeholder="Name">
                      </div>

                      <div class="form-group">

                         @error("email")
                            <p class="alert alert-danger">{{ $message }}</p>
                        @enderror
                        <label for="exampleInputEmail3">Email address</label>
                        <input type="email" class="form-control" id="exampleInputEmail3" value="{{  $admin->email }}" name="email" placeholder="Email">
                      </div>


                      <div class="form-group">
                         @error("gender")
                            <p class="alert alert-danger">{{ $message }}</p>
                        @enderror

                        <label for="exampleSelectGender">Gender</label>
                        <select class="form-control"  name="gender" id="exampleSelectGender">
                          <option @selected($admin->gender == "male") value="male">Male</option>
                          <option @selected($admin->gender == "female") value="female">Female</option>
                        </select>
                      </div>

                      <div class="form-group">
                         @error("image")
                            <p class="alert alert-danger">{{ $message }}</p>
                        @enderror

                        <label>File upload</label>
                        <input type="file"  name="image"  class="file-upload-default">
                        <div class="input-group col-xs-12">
                          <input type="text" class="form-control file-upload-info" disabled  placeholder="Upload Image">
                          <span class="input-group-append">
                            <button class="file-upload-browse btn btn-gradient-primary" type="button">Upload</button>
                          </span>
                        </div>
                      </div>

                       <div class="form-group">
                         @error("phone")
                            <p class="alert alert-danger">{{ $message }}</p>
                        @enderror

                        <label for="exampleInputPhone">Phone</label>
                        <input type="text" class="form-control" id="exampleInputPhone" value="{{  $admin->phone }}" name="phone" placeholder="Phone">
                      </div>

                       <div class="form-group">
                         @error("age")
                            <p class="alert alert-danger">{{ $message }}</p>
                        @enderror

                        <label for="exampleInputAge">Age</label>
                        <input type="text" class="form-control" id="exampleInputAge" value="{{  $admin->age }}" name="age" placeholder="Age">
                      </div>

                      <button type="submit" class="btn btn-success me-2">Update</button>
                      <button class="btn btn-light">Cancel</button>
                    </form>


                  </div>
                </div>
              </div> --}}



        <div class="row">

            <div class="col-12">
              <div class="card mb-4">
                <div class="card-header">
                  <strong>Edit <span class="text-primary">{{ $admin->name }}</span> information</strong>
                </div>
                <div class="card-body">

                  <div class="example">

                    <div class="tab-content rounded-bottom">
                      <div class="tab-pane p-3 active preview" role="tabpanel" id="preview-1004">



                        <form class="row g-3 needs-validation" novalidate enctype="multipart/form-data" method="post" action="{{ route("admin.update" , $admin->id) }}">
                            @csrf
                            @method("put")

                          <div class="col-md-4 position-relative">
                             @error("name")
                                  <p class="alert alert-danger">{{ $message  }}</p>
                              @enderror
                            <label class="form-label" for="validationTooltip01">Name</label>
                            <input class="form-control" id="validationTooltip01" type="text" name="name" value="{{ $admin->name }}" placeholder="Enter your name..." required>
                            <div class="valid-tooltip">Looks good!</div>
                          </div>


                          <div class="col-md-4 position-relative">
                             @error("email")
                                  <p class="alert alert-danger">{{ $message  }}</p>
                              @enderror
                            <label class="form-label" for="validationTooltipUsername">E-mail</label>
                            <div class="input-group has-validation">
                              <span class="input-group-text" id="validationTooltipUsernamePrepend">@</span>
                              <input class="form-control" name="email" value="{{ $admin->email }}" id="validationTooltipUsername" type="text" aria-describedby="validationTooltipUsernamePrepend" placeholder="Enter your email..." required>
                              <div class="invalid-tooltip">Please choose a unique and valid E-mail.</div>
                            </div>
                          </div>



                          <div class="col-md-3 position-relative">
                                @error("gender")
                                     <p class="alert alert-danger">{{ $message  }}</p>
                                 @enderror
                            <label class="form-label" for="validationTooltip04">Gender</label>
                            <select class="form-select" name="gender" id="validationTooltip04" required>
                              <option @selected($admin->gender == "male") value="male">Male</option>
                              <option @selected($admin->gender == "female") value="female">Female</option>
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
                            <label class="form-label" for="validationTooltip05">Phone</label>
                            <input class="form-control" id="validationTooltip05" type="text" name="phone" value="{{ $admin->phone }}" placeholder="Enter a valid egypt phone..." required>
                            <div class="valid-tooltip">Looks good!</div>
                         </div>


                         <div class="col-md-4 position-relative">
                             @error("age")
                                  <p class="alert alert-danger">{{ $message  }}</p>
                              @enderror
                            <label class="form-label" for="validationTooltip06">Age</label>
                            <input class="form-control" id="validationTooltip06" type="text" name="age" value="{{ $admin->age }}" placeholder="Enter your age..." required>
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
