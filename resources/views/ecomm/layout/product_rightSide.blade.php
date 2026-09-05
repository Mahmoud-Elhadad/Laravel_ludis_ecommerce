 <div class="modal fade quick-look" id="quick-look{{$product->id}}">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content modal--shadow">

                    <button class="btn dismiss-button fas fa-times" type="button" data-dismiss="modal"></button>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-5">

                                <!--====== Product Breadcrumb ======-->
                                <div class="pd-breadcrumb u-s-m-b-30">
                                    <ul class="pd-breadcrumb__list">
                                        <li class="has-separator">

                                            <a href="/">Home</a></li>
                                        <li class="has-separator">

                                            <a href="{{ route("shop.allProducts") }}">{{ $product->cat->cat_name }}</a></li>
                                        <li class="is-marked">

                                            <a href="{{ route("product.details" , $product->id) }}">{{ $product->product_name }}</a></li>
                                    </ul>
                                </div>
                                <!--====== End - Product Breadcrumb ======-->


                                <!--====== Product Detail ======-->
                                <div class="pd u-s-m-b-30">
                                    <div class="pd-wrap">
                                        <div id="{{ asset("ecomm") }}/js-product-detail-modal">
                                            <div>

                                                <img class="u-img-fluid" src="{{ asset("storage/images/products/".$product['image'][0]['img_name']) }}"  alt="">
                                            </div>

                                        </div>
                                    </div>

                                </div>
                                <!--====== End - Product Detail ======-->
                            </div>
                            <div class="col-lg-7">

                                <!--====== Product Right Side Details ======-->
                                <div class="pd-detail">
                                    <div>

                                        <span class="pd-detail__name">{{ $product->product_name }}</span></div>
                                    <div>
                                        <div class="pd-detail__inline">

                                            <span class="pd-detail__price">${{ $product->price - ($product->price * ($product->sale / 100)) }}</span>

                                            <span class="pd-detail__discount">({{ $product->sale }}% OFF)</span><del class="pd-detail__del">{{ $product->price }}</del></div>
                                    </div>
                                    <div class="u-s-m-b-15">
                                        <div class="pd-detail__rating gl-rating-style"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>

                                            </div>
                                    </div>
                                    <div class="u-s-m-b-15">
                                        <div class="pd-detail__inline">

                                            <span class="pd-detail__stock">{{ $product->count }} in stock</span>

                                          </div>
                                    </div>
                                    <div class="u-s-m-b-15">

                                        <span class="pd-detail__preview-desc">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</span></div>

                                        @if (Auth::guard("ecomm")->check())

                                            <div class="u-s-m-b-15">
                                                <div class="pd-detail__inline">

                                                    <span class="pd-detail__click-wrap"><i class="far fa-heart u-s-m-r-6"></i>

                                                        <a product_id = "{{ $product->id }}" class="whilist_store  ser_icon" data-modal="modal" data-modal-id="#add-to-whilist{{ $product->id }}">Add to Wishlist</a>

                                                    </div>
                                            </div>
                                      

                                        @endif


                                    @if(Auth::guard("ecomm")->check())

                                        <div class="u-s-m-b-15">

                                                <div class="pd-detail-inline-2">
                                                    <div class="u-s-m-b-15">

                                                        <!--====== Input Counter ======-->
                                                        <div class="input-counter">

                                                            <span class="input-counter__minus fas fa-minus"></span>

                                                            <input class="num_count input-counter__text input-counter--text-primary-style"  type="text" value="1" data-min="1" data-max="{{ $product->count }}">

                                                            <span class="input-counter__plus fas fa-plus"></span></div>
                                                        <!--====== End - Input Counter ======-->
                                                    </div>
                                                    <style>
                                                        .add_right_side:hover{
                                                            background: #fff !important;
                                                            transition: 0.2s !important;

                                                        }
                                                    </style>
                                                    <div class="u-s-m-b-15">

                                                        <a style="width: 120px; height: 50px;" class=" d-flex justify-content-center align-items-center btn btn--e-brand-b-2 text-white add_cart add_right_side" product_id = "{{ $product->id }}" data-modal="modal" data-modal-id="#add-to-cart{{ $product->id }}">Add to Cart</a>
                                                    </div>
                                                </div>

                                        </div>

                                    @endif
                                    <div class="u-s-m-b-15">

                                        <span class="pd-detail__label u-s-m-b-8">Product Policy:</span>
                                        <ul class="pd-detail__policy-list">
                                            <li><i class="fas fa-check-circle u-s-m-r-8"></i>

                                                <span>Buyer Protection.</span></li>
                                            <li><i class="fas fa-check-circle u-s-m-r-8"></i>

                                                <span>Full Refund if you don't receive your order.</span></li>
                                            <li><i class="fas fa-check-circle u-s-m-r-8"></i>

                                                <span>Returns accepted if product not as described.</span></li>
                                        </ul>
                                    </div>
                                </div>
                                <!--====== End - Product Right Side Details ======-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include("ecomm.layout.AddWhilist_modal")

