
   @foreach($products as  $product)

        <div class="col-lg-3 col-md-4 col-sm-6 u-s-m-b-30">
                <div class="product-r u-h-100">
                    <div class="product-r__container">

                        <a class="aspect aspect--bg-grey aspect--square u-d-block" href="{{ route("product.details" , $product->id) }}">

                            <img class="aspect__img" src="{{ asset("storage/images/products/".$product['image'][0]['img_name']) }}" alt=""></a>
                        <div class="product-r__action-wrap">
                            <ul class="product-r__action-list">

                            <li>

                                <a class="ser_icon " style="color: #f77737"  data-modal="modal" data-modal-id="#quick-look{{$product->id}}"><i class="fas fa-search-plus"></i></a>
                            </li>

                                @if (Auth::guard("ecomm")->check())
                                    <li>
                                            <a  class="add_cart " style="color: #f77737" product_id = "{{ $product->id }}" data-modal="modal" data-modal-id="#add-to-cart{{ $product->id }}"><i class="fas fa-plus-circle"></i></a>
                                    </li>

                                     <li>

                                        <a style="color: #f77737" product_id = "{{ $product->id }}" class="whilist_store" data-modal="modal" data-modal-id="#add-to-whilist{{ $product->id }}"><i class="fas fa-heart"></i></a>
                                     </li>
                                @else
                                    <li>
                                        <a style="color: #f77737" href="{{ route("ecomm.login") }}" ><i class="fas fa-plus-circle add_not "></i></a>

                                    </li>
                                     <li>

                                        <a style="color: #f77737" href="{{ route("ecomm.login") }}" ><i class="fas fa-heart"></i></a>
                                     </li>
                                @endif


                            </ul>
                        </div>
                    </div>
                    <div class="product-r__info-wrap">

                        <span class="product-r__category">

                            <a href="{{ route("shop.allProducts") }}">{{ $product->cat->cat_name }}</a></span>
                        <div class="product-r__n-p-wrap">

                            <span class="product-r__name">

                                <a href="{{ route("product.details" , $product->id) }}" class="text-capitalize">{{ $product->product_name }}</a></span>

                            <span class="product-r__price">${{ $product->price - ($product->price * ($product->sale / 100)) }}
                            </span>
                        </div>

                        <span class="product-r__description">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</span>
                    </div>
                </div>
        </div>

           @include("ecomm.layout.AddCart_modal")
           @include("ecomm.layout.product_rightSide")
           @include("ecomm.layout.AddWhilist_modal")

    @endforeach
