


 <x-ecomm.navbar />


    <!--====== App Content ======-->
        <div class="app-content">

            <!--====== Section 1 ======-->
            <div class="u-s-p-y-90">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="shop-p">
                                <div class="shop-p__toolbar u-s-m-b-30">

                                    <div class="shop-p__tool-style">
                                        <div class="tool-style__group u-s-m-b-8">



                                            <span class="js-shop-grid-target is-active">Grid</span>

                                            <span class="js-shop-list-target">List</span></div>

                                    </div>
                                </div>
                                <div class="shop-p__collection">
                                    <div class="row is-grid-active">

                                      @foreach ($all_products as $product)

                                        <div class="col-lg-3 col-md-4 col-sm-6">
                                            <div class="product-m">
                                                <div class="product-m__thumb">

                                                    <a class="aspect aspect--bg-grey aspect--square u-d-block" href="{{ route("product.details" , $product->id) }}">

                                                        <img class="aspect__img" src="{{ asset("storage/images/products/".$product->image[0]['img_name']) }}" alt=""></a>
                                                    <div class="product-m__quick-look">


                                                        <a data-modal="modal" data-modal-id="#quick-look{{$product->id}}"><i class="fas fa-search-plus"></i></a>

                                                    </div>
                                                    @if(Auth::guard("ecomm")->check())

                                                        <div class="product-m__add-cart">

                                                            <a  class="add_cart text-white btn" style="background: #ff4500" product_id = "{{ $product->id }}" data-modal="modal" data-modal-id="#add-to-cart{{ $product->id }}">Add To Cart</a>
                                                        </div>
                                                    @else
                                                        <div class="product-m__add-cart">

                                                            <a class="btn--e-brand" href="{{ route("ecomm.login") }}">Add to Cart</a>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="product-m__content">
                                                    <div class="product-m__category">

                                                        <a href="{{ route("shop.allProducts") }}">{{ $product->cat->cat_name }}</a></div>
                                                    <div class="product-m__name">

                                                        <a href="{{ route("product.details" , $product->id) }}">{{ $product->product_name }}</a></div>
                                                    <div class="product-m__rating gl-rating-style"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><i class="far fa-star"></i><i class="far fa-star"></i>

                                                       </div>
                                                    <div class="product-m__price">${{ $product->price - ($product->price * $product->sale / 100) }}</div>
                                                    <div class="product-m__hover">
                                                        <div class="product-m__preview-description">

                                                            <span>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</span>
                                                        </div>


                                                       @if(Auth::guard("ecomm")->check())

                                                                <div class="product-m__wishlist">

                                                                    <a  product_id = "{{ $product->id }}" class="whilist_store ser_icon" data-modal="modal" data-modal-id="#add-to-whilist{{ $product->id }}"><i class="far fa-heart"></i></a>


                                                                </div>
                                                        @else
                                                                <div class="product-m__wishlist">

                                                                    <a href="{{ route("ecomm.login") }}" class="ser_icon"><i class="far fa-heart"></i></a>


                                                                </div>

                                                        @endif

                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        @include("ecomm.layout.AddCart_modal")
                                        @include("ecomm.layout.product_rightSide")
                                        @include("ecomm.layout.AddWhilist_modal")

                                      @endforeach

                                    </div>
                                </div>
                                <div class="u-s-p-y-60">


                                    <!--====== Pagination ======-->
                                  {{ $all_products->links('vendor.pagination.custom') }}
                                    <!--====== End - Pagination ======-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--====== End - Section 1 ======-->
        </div>
    <!--====== End - App Content ======-->




 <x-ecomm.footer />
