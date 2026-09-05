

@foreach($best_products_sold as  $product)

    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 u-s-m-b-30 filter__item outwear">
        <div class="product-bs">
            <div class="product-bs__container">
                <div class="product-bs__wrap">

                    <a class="aspect aspect--bg-grey aspect--square u-d-block" href="{{ route("product.details" , $product->id) }}">

                        <img class="aspect__img" src="{{ asset("storage/images/products/".$product['image'][0]['img_name']) }}" alt=""></a>
                    <div class="product-bs__action-wrap">
                        <ul class="product-bs__action-list">
                                <style>

                                    .add_cart:hover , .add_not:hover{
                                        color : #ff4500!important;
                                    }
                                    .ser_icon:hover{
                                        color : #ff4500!important;
                                    }
                                </style>
                            <li>

                                <a class="ser_icon text-white"  data-modal="modal" data-modal-id="#quick-look{{$product->id}}"><i class="fas fa-search-plus"></i></a>
                            </li>

                                @if (Auth::guard("ecomm")->check())
                                    <li>
                                            <a  class="add_cart text-white" product_id = "{{ $product->id }}" data-modal="modal" data-modal-id="#add-to-cart{{ $product->id }}"><i class="fas fa-plus-circle"></i></a>
                                    </li>
                                     <li>

                                        <a  product_id = "{{ $product->id }}" class="whilist_store text-white ser_icon" data-modal="modal" data-modal-id="#add-to-whilist{{ $product->id }}"><i class="fas fa-heart"></i></a>
                                     </li>
                                @else
                                    <li>
                                        <a class="text-white add_not " href="{{ route("ecomm.login") }}" ><i class="fas fa-plus-circle"></i></a>
                                    </li>
                                    <li>

                                        <a class="text-white ser_icon"  href="{{ route("ecomm.login") }}" ><i class="fas fa-heart"></i></a>
                                     </li>
                                @endif



                        </ul>
                    </div>
                </div>

                <span class="product-bs__category">

                    <a href="{{ route("shop.allProducts") }}" style="text-transform: capitalize">{{ $product->cat->cat_name }}</a></span>

                <span class="product-bs__name">

                    <a href="{{ route("product.details" , $product->id) }}" style="text-transform: capitalize">{{ $product->product_name }}</a></span>
                <div class="product-bs__rating gl-rating-style"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i>

                    <span class="product-bs__review">(23)</span></div>

                <span class="product-bs__price" style="color: green">${{ $product->price - ($product->price * ($product->sale / 100)) }}

                    <span class="product-bs__discount" style="color: brown">${{ $product->price }}</span></span>
            </div>
        </div>
    </div>



    @include("ecomm.layout.AddCart_modal")
    @include("ecomm.layout.product_rightSide")
     @include("ecomm.layout.AddWhilist_modal")



@endforeach




