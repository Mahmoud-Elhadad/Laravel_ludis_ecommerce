
<x-ecomm.navbar />



        @if(count($all_whilists) !== 0)

            <!--====== App Content ======-->
                <div class="app-content">

                    <!--====== Section 1 ======-->
                    <div class="u-s-p-y-60">

                        <!--====== Section Content ======-->
                        <div class="section__content">
                            <div class="container">
                                <div class="breadcrumb">
                                    <div class="breadcrumb__wrap">
                                        <ul class="breadcrumb__list">
                                            <li class="has-separator">

                                                <a href="/">Home</a></li>
                                            <li class="is-marked">

                                                <a href="{{ route("ecomm.whilist") }}">Wishlist</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--====== End - Section 1 ======-->


                    <!--====== Section 2 ======-->
                    <div class="u-s-p-b-60">

                        <!--====== Section Intro ======-->
                        <div class="section__intro u-s-m-b-60">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="section__text-wrap">
                                            <h1 class="section__heading u-c-secondary">Wishlist</h1>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--====== End - Section Intro ======-->


                        <!--====== Section Content ======-->
                        <div class="section__content">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 whilist_container">



                                        <!--====== Wishlist Product ======-->
                                        @foreach ($all_whilists as $whilist)

                                            <div class="w-r u-s-m-b-30">
                                                <div class="w-r__container">
                                                    <div class="w-r__wrap-1">
                                                        <div class="w-r__img-wrap">

                                                            <img class="u-img-fluid" src="{{ asset("storage/images/products/".$whilist->product->image[0]['img_name']) }}" alt=""></div>
                                                        <div class="w-r__info">

                                                            <span class="w-r__name">

                                                                <a href="{{ route("product.details" , $whilist->product->id) }}">{{ $whilist->product->product_name }}</a></span>

                                                            <span class="w-r__category">

                                                                <a href="{{ route("shop.allProducts") }}">{{ $whilist->product->cat->cat_name }}</a></span>

                                                            <span class="w-r__price">${{ $whilist->product->price -($whilist->product->price * $whilist->product->sale / 100) }}

                                                                <span class="w-r__discount">${{ $whilist->product->price }}</span></span></div>
                                                    </div>
                                                    <div class="w-r__wrap-2">

                                                        @php
                                                            $product = $whilist->product;
                                                        @endphp

                                                        <a class="add_cart w-r__link btn--e-brand-b-2 text-white"  product_id = "{{ $product->id }}" data-modal="modal" data-modal-id="#add-to-cart{{ $product->id }}">ADD TO CART</a>

                                                        <a class="w-r__link btn--e-transparent-platinum-b-2" href="{{ route("product.details" , $whilist->product->id) }}">VIEW</a>

                                                        <a class="text-dark remove_whilist w-r__link btn--e-transparent-platinum-b-2" whilist_id = "{{ $whilist->id }}">REMOVE</a></div>
                                                </div>
                                            </div>

                                            @include("ecomm.layout.AddCart_modal")

                                        @endforeach
                                        <!--====== End - Wishlist Product ======-->



                                    </div>
                                    <div class="col-lg-12">
                                        <div class="route-box">
                                            <div class="route-box__g">

                                                <a class="route-box__link" href="{{ route("shop.allProducts") }}"><i class="fas fa-long-arrow-alt-left"></i>

                                                    <span>CONTINUE SHOPPING</span></a></div>
                                            <div class="route-box__g">
                                                <form action="{{ route("ecomm.deleteWhilist") }}" method="post">
                                                    @csrf
                                                    @method("delete")

                                                    <button style="border: none; cursor: pointer;" class="route-box__link" type="submit"><i class="fas fa-trash"></i>

                                                        CLEAR WISHLIST
                                                    </button>

                                                </form>


                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--====== End - Section Content ======-->
                    </div>
                    <!--====== End - Section 2 ======-->
                </div>
            <!--====== End - App Content ======-->
        @else

             <!--====== App Content ======-->
                <div class="app-content">

                    <!--====== Section 1 ======-->
                    <div class="u-s-p-y-60">

                        <!--====== Section Content ======-->
                        <div class="section__content">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 u-s-m-b-30">
                                        <div class="empty">
                                            <div class="empty__wrap">

                                                <span class="empty__big-text">EMPTY</span>

                                                <span class="empty__text-1">No items found on your wishlist.</span>

                                                <a class="empty__redirect-link btn--e-brand" href="{{ route("shop.allProducts") }}">CONTINUE SHOPPING</a></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--====== End - Section Content ======-->
                    </div>
                    <!--====== End - Section 1 ======-->
                </div>
             <!--====== End - App Content ======-->

        @endif



<x-ecomm.footer />

