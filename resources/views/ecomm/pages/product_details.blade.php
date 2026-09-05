<x-ecomm.navbar />
        <!--====== App Content ======-->
        <div class="app-content">

            <!--====== Section 1 ======-->
            <div class="u-s-p-t-90">
                <div class="container">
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


                            <!--====== Product Detail Zoom ======-->
                            <div class="pd u-s-m-b-30">
                                <div class="slider-fouc pd-wrap">
                                    <div id="pd-o-initiate">
                                        @foreach($product->image as $img )

                                            <div class="pd-o-img-wrap" data-src="{{ asset("storage/images/products/".$img->img_name) }}">

                                                <img class="u-img-fluid" src="{{ asset("storage/images/products/".$img->img_name) }}" data-zoom-image="{{ asset("storage/images/products/".$img->img_name) }}" alt="">
                                            </div>
                                        @endforeach


                                    </div>

                                    <span class="pd-text">Click for larger zoom</span>
                                </div>
                                <div class="u-s-m-t-15">
                                    <div class="slider-fouc">
                                        <div id="pd-o-thumbnail">

                                            @foreach($product->image as  $img)

                                                <div>

                                                    <img class="u-img-fluid" src="{{ asset("storage/images/products/".$img->img_name) }}" alt="">
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--====== End - Product Detail Zoom ======-->
                        </div>
                        <div class="col-lg-7">

                            <!--====== Product Right Side Details ======-->
                            <div class="pd-detail">
                                <div>

                                    <span class="pd-detail__name" style="text-transform: capitalize; font-size: 30px">{{ $product->product_name }}</span></div>
                                <div>
                                    <div class="pd-detail__inline">

                                        <span class="pd-detail__price">${{ $product->price - ($product->price * $product->sale / 100) }}</span>

                                        <span class="pd-detail__discount">({{ $product->sale }}% OFF)</span><del class="pd-detail__del">${{ $product->price }}</del></div>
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

                                                    </span></div>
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
                                                    .add_cart_details:hover{
                                                                background: #fff !important;
                                                                color: #f77737 !important ;
                                                                transition: 0.2s !important;

                                                            }
                                                </style>

                                                <div class="u-s-m-b-15">

                                                    <a style="width: 120px; height: 50px;" class=" d-flex justify-content-center align-items-center btn btn--e-brand-b-2 text-white add_cart add_cart_details" product_id = "{{ $product->id }}" data-modal="modal" data-modal-id="#add-to-cart{{ $product->id }}">Add to Cart</a>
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

            <!--====== Product Detail Tab ======-->
           <br>
           <br>
           <br>
            <!--====== End - Product Detail Tab ======-->
            <div class="u-s-p-b-90">

                <!--====== Section Intro ======-->
                <div class="section__intro u-s-m-b-46">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="section__text-wrap">
                                    <h1 class="section__heading u-c-secondary u-s-m-b-12">CUSTOMER ALSO VIEWED</h1>

                                    <span class="section__span u-c-grey">PRODUCTS THAT SAME CATEGOTY </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--====== End - Section Intro ======-->


                <!--====== Section Content ======-->
                <div class="section__content">
                    <div class="container">
                        <div class="slider-fouc">
                            <div class="owl-carousel product-slider" data-item="4">
                                @foreach($category_products as $product_cat)


                                    <div class="u-s-m-b-30">
                                        <div class="product-o product-o--hover-on">


                                                <a class="aspect aspect--bg-grey aspect--square u-d-block" href="{{ route("product.details" , $product_cat->id) }}">

                                                    <img class="aspect__img" src="{{ asset("storage/images/products/".$product_cat->image[0]['img_name']) }}" alt="">
                                                </a>



                                            <span class="product-o__category">

                                                <a href="{{ route("shop.allProducts") }}" style="text-transform: capitalize">{{ $product->cat->cat_name }}</a></span>


                                            <span class="product-o__name">

                                                <a href="{{ route("product.details" , $product_cat->id) }}" style="text-transform: capitalize">{{ $product_cat->product_name }}</a>
                                            </span>
                                            <div class="product-o__rating gl-rating-style"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>

                                               </div>

                                            <span class="product-o__price" style="color: green">${{ $product_cat->price - ($product_cat->price * $product_cat->sale/100) }}

                                                <span class="product-o__discount" style="color: brown">${{ $product_cat->price }}</span></span>
                                        </div>
                                    </div>

                                @endforeach

                            </div>
                        </div>
                    </div>
                </div>
                <!--====== End - Section Content ======-->
            </div>
            <!--====== End - Section 1 ======-->
        </div>
        <!--====== End - App Content ======-->






        <!--====== Add to Cart Modal ======-->
        @include("ecomm.layout.AddCart_modal")
        @include("ecomm.layout.AddWhilist_modal")
        <!--====== End - Add to Cart Modal ======-->

    </div>
    <!--====== End - Main App ======-->

     <!--====== Main Footer ======-->
       <x-ecomm.footer />

</body>
</html>
