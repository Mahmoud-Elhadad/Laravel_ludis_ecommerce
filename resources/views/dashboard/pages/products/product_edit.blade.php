@extends("dashboard.layout.main")

@section("body")





        <div class="row m-2">

            <div class="col-12">
              <div class="card mb-4">
                <div class="card-header">
                  <strong>Edit <span class="text-primary">{{ $product->product_name }}</span> details</strong>
                </div>
                <div class="card-body">

                  <div class="example">

                    <div class="tab-content rounded-bottom">
                      <div class="tab-pane p-3 active preview" role="tabpanel" id="preview-1004">



                        <form class="row g-3 needs-validation" novalidate enctype="multipart/form-data" method="post" action="{{ route("product.update" , $product->id) }}">
                            @csrf
                            @method("put")

                          <div class="col-md-4 position-relative">
                             @error("product_name")
                                  <p class="alert alert-danger">{{ $message  }}</p>
                              @enderror
                            <label class="form-label" for="validationTooltip01">Product Name</label>
                            <input class="form-control" id="validationTooltip01" type="text" name="product_name" value="{{ $product->product_name }}" placeholder="Enter product name..." required>
                            <div class="valid-tooltip">Looks good!</div>
                          </div>

                           <div class="col-md-4 position-relative">
                             @error("price")
                                  <p class="alert alert-danger">{{ $message  }}</p>
                              @enderror
                            <label class="form-label" for="validationTooltipPrice">Product price</label>
                            <div class="input-group has-validation">
                              <span class="input-group-text" id="validationTooltipPricePrepend">$</span>
                              <input class="form-control" name="price" value="{{ $product->price }}" id="validationTooltipPrice" type="text" aria-describedby="validationTooltipPricePrepend" placeholder="Enter product price..." required>
                              <div class="valid-tooltip">Looks good!</div>
                            </div>
                          </div>

                          <div class="col-md-4 position-relative">
                             @error("count")
                                  <p class="alert alert-danger">{{ $message  }}</p>
                              @enderror
                            <label class="form-label" for="validationTooltip03">Product count</label>
                            <input class="form-control" id="validationTooltip03" type="text" name="count" value="{{ $product->count }}" placeholder="Enter product count..." required>
                            <div class="valid-tooltip">Looks good!</div>
                          </div>

                           <div class="col-md-4 position-relative">
                             @error("sale")
                                  <p class="alert alert-danger">{{ $message  }}</p>
                              @enderror
                            <label class="form-label" for="validationTooltipSale">Product sale</label>
                            <div class="input-group has-validation">
                              <span class="input-group-text" id="validationTooltipSalePrepend">%</span>
                              <input class="form-control" name="sale" value="{{ $product->sale }}" id="validationTooltipSale" type="text" aria-describedby="validationTooltipSalePrepend" placeholder="Enter product sale..." required>
                              <div class="valid-tooltip">Looks good!</div>
                            </div>
                          </div>


                          <div class="col-md-3 position-relative">
                                @error("cat_id")
                                     <p class="alert alert-danger">{{ $message  }}</p>
                                 @enderror
                            <label class="form-label" for="validationTooltip05">Category</label>
                            <select class="form-select" name="cat_id" id="validationTooltip05" required>
                                @foreach ($cats as $cat)

                                     <option @selected($product->cat_id == $cat->id)  value="{{ $cat->id }}">{{ $cat->cat_name }}</option>

                                @endforeach
                            </select>
                            <div class="invalid-tooltip">Please select a valid state.</div>
                          </div>

                          <div class="col-md-5 position-relative">
                            @error("image")
                                <p class="alert alert-danger">{{ $message  }}</p>
                            @enderror
                            <label>File upload</label>
                            <input type="file"  name="image[]" multiple  class="file-upload-default">
                            <div class="input-group">
                            <input type="text" class="form-control file-upload-info" disabled  placeholder="Upload Image">
                            <span class="input-group-append">
                                <button class="file-upload-browse btn btn-gradient-primary" type="button">Upload</button>
                            </span>
                            </div>
                         </div>


                          <div class="col-12">
                            <button class="btn btn-primary" type="submit">Update</button>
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
