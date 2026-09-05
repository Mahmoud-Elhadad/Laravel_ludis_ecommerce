<x-ecomm.navbar />


    @if (count($cart_user) !== 0)

        <!--====== App Content ======-->
            <div class="app-content cart_container">

                <!--====== Section 1 ======-->
                <div class="u-s-p-y-60">

                    <!--====== Section Content ======-->
                    <div class="section__content">
                        <div class="container">
                            <div class="breadcrumb">
                                <div class="breadcrumb__wrap">
                                    <ul class="breadcrumb__list">
                                        <li class="has-separator">

                                            <a href="{{ route("ludis.index") }}">Home</a></li>
                                        <li class="is-marked">

                                            <a href="{{ route("ecomm.cart") }}">Cart</a></li>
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
                                        <h1 class="section__heading u-c-secondary">SHOPPING CART</h1>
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
                                <div class="col-lg-12 col-md-12 col-sm-12 u-s-m-b-30">
                                    <div class="table-responsive">
                                        <table class="table-p">
                                            <tbody>
                                                @php
                                                    $grand_total = 0;
                                                @endphp
                                                @foreach ($cart_user as $cart_product)

                                                    <!--====== Row ======-->
                                                    <tr class="All_cart_product_user">
                                                        <td>
                                                            <div class="table-p__box">
                                                                <div class="table-p__img-wrap">

                                                                    <img class="u-img-fluid" src="{{ asset("storage/images/products/".$cart_product->product->image[0]['img_name']) }}" alt=""></div>
                                                                <div class="table-p__info">

                                                                    <span class="table-p__name">

                                                                        <a href="{{ route("product.details" , $cart_product->product->id) }}">{{ $cart_product->product->product_name }}</a></span>

                                                                    <span class="table-p__category">

                                                                        <a href="{{ route("shop.allProducts") }}">{{ $cart_product->product->cat->cat_name }}</a></span>

                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>

                                                            <span class="table-p__price">${{ $cart_product->product->price - ($cart_product->product->price * $cart_product->product->sale / 100) }}</span></td>
                                                        <td>
                                                            <div class="table-p__input-counter-wrap">

                                                                <!--====== Input Counter ======-->
                                                                <div class="input-counter">

                                                                    <span class="input-counter__minus fas fa-minus"></span>

                                                                    <input class="input-counter__text input-counter--text-primary-style input_count" type="text" value="{{ $cart_product->count }}" data-min="1" data-max="{{ $cart_product->product->count }}" product_id = "{{ $cart_product->product->id }}">

                                                                    <span class="input-counter__plus fas fa-plus"></span></div>
                                                                <!--====== End - Input Counter ======-->
                                                            </div>
                                                        </td>
                                                        <td>

                                                              <button type="button" style="border: none; background: transparent; cursor: pointer;" class="mini-product__delete-link far fa-trash-alt js-delete-cart-modal" data-modal-id="#staticBackdrop{{ $cart_product->id }}">
                                                        </td>
                                                    </tr>
                                                    <!--====== End - Row ======-->

                                                    @php

                                                        $grand_total += ($cart_product->count * ($cart_product->product->price - ($cart_product->product->price * $cart_product->product->sale / 100 )));


                                                    @endphp
                                                @endforeach


                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="route-box">
                                        <div class="route-box__g1">

                                            <a class="route-box__link" href="{{ route("shop.allProducts") }}"><i class="fas fa-long-arrow-alt-left"></i>

                                                <span>CONTINUE SHOPPING</span></a></div>
                                        <div class="route-box__g2 d-flex align-items-center">

                                            <form action="{{ route("ecomm.deleteCart") }}" method="post">
                                                @csrf
                                                @method("delete")

                                                 <button style="border: none; cursor: pointer;" class="route-box__link" href="{{ route("ecomm.deleteCart") }}"><i class="fas fa-trash"></i>

                                                <span>CLEAR CART</span></button>
                                            </form>



                                            <a class="route-box__link update_cart" href=""><i class="fas fa-sync"></i>

                                                <span>UPDATE CART</span></a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--====== End - Section Content ======-->
                </div>
                <!--====== End - Section 2 ======-->


                <!--====== Section 3 ======-->
                <div class="u-s-p-b-60">

                    <!--====== Section Content ======-->
                    <div class="section__content">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 u-s-m-b-30">
                                    <form class="f-cart">
                                        <div class="row">

                                            <div class="col-lg-4 col-md-6 u-s-m-b-30">
                                                <div class="f-cart__pad-box">
                                                    <div class="u-s-m-b-30">
                                                        <table class="f-cart__table">
                                                            <tbody>

                                                                <tr>
                                                                    <td>GRAND TOTAL</td>
                                                                    <td>${{$grand_total}}</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                  
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--====== End - Section Content ======-->
                </div>
                <!--====== End - Section 3 ======-->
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

                                        <span class="empty__text-1">No items found on your cart.</span>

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
