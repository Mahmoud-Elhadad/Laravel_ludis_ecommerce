@extends("dashboard.layout.main")

@section("body")


        <a href="{{ route("product.create") }}" class="btn btn-primary d-block" style="width: max-content; margin: 10px" >Add Product</a>
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
            <div class="card-body">
                <h4 class="card-title text-uppercase mb-3">All Products</h4>
                <div class="table-responsive">
                <table class="table table-hover table-sm text-center" style="font-size: 0.9rem;">
                <thead class="thead-dark">
                    <tr>
                    <th style="padding: 8px;">#</th>
                    <th style="padding: 8px;">Product Name</th>
                    <th style="padding: 8px;">Price</th>
                    <th style="padding: 8px;">Discount</th>
                    <th style="padding: 8px;">Count</th>
                    <th style="padding: 8px;">Category</th>
                    <th style="padding: 8px;">Image</th>
                    <th style="padding: 8px;">Edit</th>
                    <th style="padding: 8px;">Delete</th>
                    </tr>
                </thead>
                <tbody>


                    @foreach ($products as $key => $product )

                        <tr>
                            <td style="padding: 10px; vertical-align: middle; font-weight: bold">{{ ++$key }}</td>
                            <td style="padding: 10px; vertical-align: middle; text-transform: capitalize">{{ $product->product_name }}</td>
                            <td style="padding: 10px; vertical-align: middle;" class="text-success">{{ $product->price }}$</td>
                            <td style="padding: 10px; vertical-align: middle;" class="text-danger">-{{ $product->sale }}%</td>
                            <td style="padding: 10px; vertical-align: middle;">{{ $product->count }}</td>
                            <td style="padding: 10px; vertical-align: middle;">{{ $product->cat->cat_name }}</td>
                            <td style="padding: 10px; vertical-align: middle;">
                                @foreach ($product->image as $image)
                                        <img src="{{ asset("storage/images/products/" . $image->img_name) }}"
                                         alt="{{ $image->img_name }}"
                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; margin: 2px;"
                                         class="img-thumbnail">
                                @endforeach
                            </td>
                            <td style="padding: 10px; vertical-align: middle;">
                                <a href="{{ route("product.edit" , $product->id) }}" class="btn btn-primary text-light btn-sm" style="padding: 4px 12px; font-size: 0.85rem;">Edit</a>
                            </td>
                            <td style="padding: 10px; vertical-align: middle;">

                                <button class="btn btn-danger text-light btn-sm" style="padding: 4px 12px; font-size: 0.85rem;" data-coreui-toggle="modal" data-coreui-target="#staticBackdrop{{ $product->id }}">Delete</button>

                            </td>
                        </tr>



                        @include("dashboard.layout.modal_delete_product")

                    @endforeach
                </tbody>
                </table>
                </div>
            </div>
            </div>
        </div>




@endsection
