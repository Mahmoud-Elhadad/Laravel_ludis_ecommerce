

<!DOCTYPE html>
<html class="no-js" lang="en">
    <head>
        <meta charset="UTF-8">
        <!--[if IE]><meta http-equiv="X-UA-Compatible" content="IE=edge"><![endif]-->
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="">
        <meta name="author" content="">
        <link href="{{ asset("ecomm") }}/images/favicon.png" rel="shortcut icon">
        <title>Ludus - Electronics, Apparel, Computers, Books, DVDs & more</title>

        <!--====== Google Font ======-->
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800" rel="stylesheet">

        <!--====== Vendor Css ======-->
        <link rel="stylesheet" href="{{asset("ecomm")}}/css/bootstrap.min.css">
        <link rel="stylesheet" href="{{ asset("ecomm") }}/css/vendor.css">

        <!--====== Utility-Spacing ======-->
        <link rel="stylesheet" href="{{ asset("ecomm") }}/css/utility.css">

        <!--====== App ======-->
        <link rel="stylesheet" href="{{ asset("ecomm") }}/css/app.css">

    </head>
<body class="config">
    <div class="preloader is-active">
        <div class="preloader__wrap">

            <img class="preloader__img" src="{{ asset("ecomm") }}/images/preloader.png" alt=""></div>
    </div>

    <!--====== Main App ======-->
    <div id="app">

        <!--====== Main Header ======-->
        <header class="header--style-1 header--box-shadow">

            <!--====== Nav 1 ======-->
            <nav class="primary-nav primary-nav-wrapper--border">
                <div class="container">

                    <!--====== Primary Nav ======-->
                    <div class="primary-nav">

                        <!--====== Main Logo ======-->

                        <a class="main-logo" href="{{ route("ludis.index") }}">

                            <img src="{{ asset("ecomm") }}/images/logo/logo-1.png" alt=""></a>
                        <!--====== End - Main Logo ======-->



                          @if(Auth::guard("ecomm")->check())
                                <p class="">UserName : <span style="color: #f77737; text-transform: capitalize">{{ Auth::guard("ecomm")->user()->user_name }}</span> </p>
                            @endif




                        <!--====== Dropdown Main plugin ======-->
                        <div class="menu-init" id="navigation">

                            <button class="btn btn--icon toggle-button fas fa-cogs" type="button"></button>

                            <!--====== Menu ======-->
                            <div class="ah-lg-mode">

                                <span class="ah-close">✕ Close</span>

                                <!--====== List ======-->
                                <ul class="ah-list ah-list--design1 ah-list--link-color-secondary">

                                    <li class="has-dropdown" data-tooltip="tooltip" data-placement="left" title="Account">

                                        <a><i class="far fa-user-circle"></i></a>

                                        <!--====== Dropdown ======-->

                                        <span class="js-menu-toggle"></span>
                                        <ul style="width:120px">

                                                    @if(!Auth::guard("ecomm")->check())

                                                         <li>

                                                                <a href="{{ route("ecomm.signUp") }}"><i class="fas fa-user-plus u-s-m-r-6"></i>

                                                                    <span>Signup</span></a></li>
                                                        <li>

                                                                <a href="{{ route("ecomm.login") }}"><i class="fas fa-lock u-s-m-r-6"></i>

                                                                      <span>Signin</span></a></li>

                                                    @elseif (Auth::guard("ecomm")->check())

                                                    <li>

                                                        <a href="{{ route("show.account") }}"><i class="fas fa-user-circle u-s-m-r-6"></i>

                                                            <span>Account</span></a></li>

                                                    <li>

                                                        <a href="{{ route("ecomm.logout") }}"><i class="fas fa-lock-open u-s-m-r-6"></i>

                                                            <span class="text-danger">Signout</span></a></li>
                                                    @endif



                                                </ul>
                                        <!--====== End - Dropdown ======-->
                                    </li>

                                </ul>
                                <!--====== End - List ======-->
                            </div>
                            <!--====== End - Menu ======-->
                        </div>
                        <!--====== End - Dropdown Main plugin ======-->
                    </div>
                    <!--====== End - Primary Nav ======-->
                </div>
            </nav>
            <!--====== End - Nav 1 ======-->


            <!--====== Nav 2 ======-->
            <nav class="secondary-nav-wrapper">
                <div class="container">

                    <!--====== Secondary Nav ======-->
                    <div class="secondary-nav">



                        <!--====== Dropdown Main plugin ======-->
                        <div class="menu-init" id="navigation2">

                            <button class="btn btn--icon toggle-button fas fa-cog" type="button"></button>

                            <!--====== Menu ======-->
                            <div class="ah-lg-mode">

                                <span class="ah-close">✕ Close</span>

                                <!--====== List ======-->
                                <ul class="ah-list ah-list--design2 ah-list--link-color-secondary">


                                            <li>

                                                <a href="/">Home</a>

                                                <!--====== Dropdown ======-->


                                                <!--====== End - Dropdown ======-->
                                            </li>
                                            @if(!Auth::guard("ecomm")->check())

                                                <li class="has-dropdown ">

                                                    <a>Account<i class="fas fa-angle-down i-state-right u-s-m-l-6"></i></a>

                                                    <!--====== Dropdown ======-->

                                                    <span class="js-menu-toggle"></span>
                                                    <ul style="width:200px">
                                                        <li>

                                                            <a href="{{ route("ecomm.login") }}">Signin / Already Registered</a></li>
                                                        <li>

                                                            <a href="{{ route("ecomm.signUp") }}">Signup / Register</a></li>

                                                    </ul>
                                                    <!--====== End - Dropdown ======-->
                                                </li>
                                            @endif

                                            @if(Auth::guard("ecomm")->check())

                                                <li class="has-dropdown">

                                                    <a href="{{ route("show.account") }}">Dashboard<i class="fas fa-angle-down i-state-right u-s-m-l-6"></i></a>

                                                    <!--====== Dropdown ======-->

                                                    <span class="js-menu-toggle"></span>
                                                    <ul style="width:200px">
                                                        <li>

                                                            <a href="{{ route("show.profile") }}">My Profile</a>
                                                        </li>
                                                        <li>

                                                            <a href="{{ route("show.edit.profile") }}">Edit My Profile</a>



                                                        </li>


                                                    </ul>
                                                    <!--====== End - Dropdown ======-->
                                                </li>
                                            @endif

                                            <li>

                                                <a href="{{ route("shop.allProducts") }}">Shop Grid Full Width</a>

                                            </li>

                                            @if(Auth::guard("ecomm")->check())

                                                <li>

                                                    <a href="{{ route("ecomm.cart") }}">Cart</a>
                                                </li>
                                                <li>

                                                    <a href="{{ route("ecomm.whilist") }}">Wishlist</a></li>
                                            @endif

                                            <li>

                                                <a href="{{ route("show.about") }}">About Me</a>
                                            </li>
                                            <li>

                                                <a href="{{ route("contact.show") }}">Contact</a>
                                            </li>



                                </ul>
                                <!--====== End - List ======-->
                            </div>
                            <!--====== End - Menu ======-->
                        </div>
                        <!--====== End - Dropdown Main plugin ======-->


                        <!--====== Dropdown Main plugin ======-->
                        <div class="menu-init" id="navigation3">



                            <button class="btn btn--icon toggle-button fas fa-shopping-bag toggle-button-shop" type="button"></button>



                            <!--====== Menu ======-->
                            <div class="ah-lg-mode mini_cart_dropdown">

                                <span class="ah-close">✕ Close</span>

                                <!--====== List ======-->
                                <ul class="ah-list ah-list--design1 ah-list--link-color-secondary">
                                    <li>

                                        <a href="/"><i class="fas fa-home"></i></a>
                                    </li>
                                @if(Auth::guard("ecomm")->check())
                                        <li>

                                          <a href="{{ route("ecomm.whilist") }}"><i class="far fa-heart"></i></a>
                                        </li>


                                        <li class="has-dropdown">

                                            <a class="mini-cart-shop-link"><i class="fas fa-shopping-bag"></i>

                                                <span class="total-item-round">{{ $num_products_cart }}</span>
                                            </a>

                            <!--====== Dropdown ======-->


                                <span class="js-menu-toggle"></span>

                                <div class="mini-cart">

                                    <!--====== Mini Product Container ======-->

                                        @php
                                        $sub_total = 0;

                                    @endphp

                                    @foreach ($cart_products as $cart_product)


                                        <div class="mini-product-container gl-scroll u-s-m-b-15 rm_product_cart">

                                            <!--====== Card for mini cart ======-->
                                            <div class="card-mini-product ">
                                                <div class="mini-product">
                                                    <div class="mini-product__image-wrapper">

                                                        <a class="mini-product__link" href="{{ route("product.details" , $cart_product->product->id) }}">

                                                            <img class="u-img-fluid" src="{{ asset("storage/images/products/".$cart_product->product->image[0]['img_name']) }}" alt=""></a></div>
                                                    <div class="mini-product__info-wrapper">

                                                        <span class="mini-product__category">

                                                            <a href="shop-side-version-2.html">{{ $cart_product->product->cat->cat_name }}</a></span>

                                                        <span class="mini-product__name">

                                                            <a href="{{ route("product.details" , $cart_product->product->id) }}">{{$cart_product->product->product_name }}</a></span>

                                                        <span class="mini-product__quantity">{{ $cart_product->count }} x</span>

                                                        <span class="mini-product__price" style="color : #f77737;">${{ $cart_product->product->price - ($cart_product->product->price * $cart_product->product->sale / 100 ) }}</span></div>
                                                </div>


                                                <button type="button" style="border: none; background: transparent; cursor: pointer;" class="mini-product__delete-link far fa-trash-alt js-delete-cart-modal" data-modal-id="#staticBackdrop{{ $cart_product->id }}">

                                                </button>
                                            </div>
                                            <!--====== End - Card for mini cart ======-->


                                        </div>

                                        @php
                                            $sub_total += ($cart_product->count * ($cart_product->product->price - ($cart_product->product->price * $cart_product->product->sale / 100 )));


                                        @endphp

                                    @endforeach



                        <!--====== End - Mini Product Container ======-->


                        <!--====== Mini Product Statistics ======-->


                            <div class="mini-product-stat">
                                <div class="mini-total">

                                    <span class="subtotal-text">SUBTOTAL</span>

                                    <span class="subtotal-value">${{ $sub_total }}</span></div>
                                <div class="mini-action">



                                    <a class="mini-link btn--e-brand-b-2" href="{{ route("ecomm.cart") }}">VIEW CART</a></div>
                            </div>



                        <!--====== End - Mini Product Statistics ======-->
                                  </div>

                <!--====== End - Dropdown ======-->
                                    </li>
                                @endif
                                    </ul>
                                <!--====== End - List ======-->
                            </div>
                            <!--====== End - Menu ======-->
                        </div>
                        <!--====== End - Dropdown Main plugin ======-->
                    </div>
                    <!--====== End - Secondary Nav ======-->
                </div>
            </nav>
            <!--====== End - Nav 2 ======-->
        </header>
        <!--====== End - Main Header ======-->

        @if(Auth::guard("ecomm")->check())
            @foreach ($cart_products as $cart_product)
                @include("ecomm.layout.modalDeleteFrom_cart")
            @endforeach
        @endif


