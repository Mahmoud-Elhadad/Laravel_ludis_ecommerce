@extends("dashboard.layout.main")

@section("body")



        <div class="row m-2">

            <div class="col-12">
              <div class="card mb-4">
                <div class="card-header">
                  <strong>Add new Category</strong>
                </div>
                <div class="card-body">

                  <div class="example">

                    <div class="tab-content rounded-bottom">
                      <div class="tab-pane p-3 active preview" role="tabpanel" id="preview-1004">



                        <form class="row g-3 needs-validation" novalidate enctype="multipart/form-data" method="post" action="{{ route("cat.store") }}">
                            @csrf

                          <div class="col-md-8 position-relative">
                             @error("cat_name")
                                  <p class="alert alert-danger">{{ $message  }}</p>
                              @enderror
                            <label class="form-label" style="font-style: italic; font-weight: bold" for="validationTooltip01">Category Name</label>
                            <input class="form-control" id="validationTooltip01" type="text" name="cat_name" value="{{ old("cat_name") }}" placeholder="Enter valid category..." required>
                            <div class="valid-tooltip">Looks good!</div>
                          </div>


                          <div class="col-12">
                            <button class="btn btn-primary" type="submit">Add category</button>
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
