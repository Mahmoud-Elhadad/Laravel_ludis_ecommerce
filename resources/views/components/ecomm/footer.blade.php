

        <!--====== Main Footer ======-->
        <footer>
            <div class="outer-footer">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 col-md-8">
                            <div class="outer-footer__content u-s-m-b-40">

                                <span class="outer-footer__content-title">Contact Us</span>
                                <div class="outer-footer__text-wrap"><i class="fas fa-home"></i>

                                    <span>Faqous , Sharqia EGY</span></div>
                                <div class="outer-footer__text-wrap"><i class="fas fa-phone-volume"></i>

                                    <span style="letter-spacing: 2px">(+20) 1092842953</span></div>
                                <div class="outer-footer__text-wrap"><i class="far fa-envelope"></i>

                                    <span>mahmoudelhadad3124@gmail.com</span></div>
                                <div class="outer-footer__social">
                                    <ul>
                                        <li>

                                            <a class="s-fb--color-hover"  href="https://www.facebook.com/share/19TLKA4X6F/" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                                        <li>

                                            <a class="s-tw--color-hover" href="https://x.com/mahmoud_el37242" target="_blank"><i class="fab fa-twitter"></i></a></li>
                                        <li>

                                                <a class="s-linked--bgcolor-hover" href="https://www.linkedin.com/in/mahmoud-elhadad-05937a376?utm_source=share_via&utm_content=profile&utm_medium=member_android" target="_blank"><i class="fab fa-linkedin"></i></a></li>
                                        <li>

                                            <a class="s-insta--color-hover" href="https://www.instagram.com/mahmoudelhadad2005?igsi=OGI3aHZlbjE2a29y" target="_blank"><i class="fab fa-instagram"></i></a></li>

                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-8">
                            <div class="row">
                                <div class="col-lg-6 col-md-6">
                                    <div class="outer-footer__content u-s-m-b-40">

                                        <span class="outer-footer__content-title">Information</span>
                                        <div class="outer-footer__list-wrap">
                                            <ul>
                                                <li>

                                                    <a href="{{ route("ecomm.cart") }}">Cart</a></li>
                                                <li>

                                                    <a href="{{ route("show.account") }}">Account</a></li>
                                                <li>

                                                    <a href="{{ route("shop.allProducts") }}">Manufacturer</a></li>

                                                <li>

                                                    <a href="{{ route("shop.allProducts") }}">Shop</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="outer-footer__content u-s-m-b-40">
                                        <div class="outer-footer__list-wrap">

                                            <span class="outer-footer__content-title">Our Company</span>
                                            <ul>
                                                <li>

                                                    <a href="{{ route("show.about") }}">About us</a></li>
                                                <li>

                                                    <a href="{{ route("contact.show") }}">Contact Us</a></li>

                                                <li>

                                                    <a href="{{ route("shop.allProducts") }}">Store</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="lower-footer">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="lower-footer__content">
                                <div class="lower-footer__copyright">

                                    <span>Copyright © 2018</span>

                                    <a href="/">Reshop</a>

                                    <span>All Right Reserved</span></div>
                                <div class="lower-footer__payment">
                                    <ul>
                                        <li><i class="fab fa-cc-stripe"></i></li>
                                        <li><i class="fab fa-cc-paypal"></i></li>
                                        <li><i class="fab fa-cc-mastercard"></i></li>
                                        <li><i class="fab fa-cc-visa"></i></li>
                                        <li><i class="fab fa-cc-discover"></i></li>
                                        <li><i class="fab fa-cc-amex"></i></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>


    </div>
    <!--====== End - Main App ======-->


    <!--====== Google Analytics: change UA-XXXXX-Y to be your site's ID ======-->
    <script>
        window.ga = function() {
            ga.q.push(arguments)
        };
        ga.q = [];
        ga.l = +new Date;
        ga('create', 'UA-XXXXX-Y', 'auto');
        ga('send', 'pageview')
    </script>
    <script src="https://www.google-analytics.com/analytics.js" async defer></script>

    <!--====== Vendor Js ======-->
    <script src="{{ asset("ecomm") }}/js/vendor.js"></script>

    <!--====== jQuery Shopnav plugin ======-->
    <script src="{{ asset("ecomm") }}/js/jquery.shopnav.js"></script>

    <!--====== App ======-->
    <script src="{{ asset("ecomm") }}/js/app.js"></script>
    <script src="{{asset("ecomm")}}/js/bootstrap.bundle.min.js"></script>

 <script>
    setTimeout(() => {

        let message = document.getElementById("ms_success");
        if(message){
            message.style.transition = "opacity 0.5s";
            message.style.opacity = "0";

            setTimeout(() => {
                message.remove()
            }, 500);

        }

    }, 3000);
 </script>

 <script>
    $(document).on("click" , ".add_cart" , function(e) {

        e.preventDefault();

        let product_id = $(this).attr("product_id");
        let _token = "{{ csrf_token() }}";
        let num_count = $(this).closest(".pd-detail-inline-2").find(".num_count").val() || 1;

        $.ajax({
            url : "{{ route('store.cart') }}" ,
            method : "post" ,
            data :{
                product_id , _token , num_count
            },success:function(success){
               $(".mini_cart_dropdown").load(location.href+" .mini_cart_dropdown" , function(){

               })


            },erorr:function(erorr){
                console.log(erorr);

            }
        })

    });


    $(document).on("click", ".js-delete-cart-modal", function (e) {
        e.preventDefault();
        e.stopPropagation();

        let modalId = $(this).attr("data-modal-id");
        $(modalId).modal({
            backdrop: "static",
            keyboard: false,
            show: true
        });
    });

     $(document).on("click" , ".rm_cart" , function(e) {
         e.preventDefault();

        let cart_id = $(this).attr("cart_id");
        let _token = "{{ csrf_token() }}";
        $(this).closest(".rm_product_cart").remove();
        $("#staticBackdrop" + cart_id).modal("hide");

        $.ajax({
            url : "{{ route('delete.cart') }}" ,
            method : "post" ,
            data : {
                cart_id , _token
            },success:function(success){
               $(".mini_cart_dropdown").load(location.href+" .mini_cart_dropdown" , function(){

               });
               $(".cart_container").load(location.href+" .cart_container" , function(){

               })

            }
        })

    })

 </script>

<script>
     $(document).on("click" , ".update_cart" , function(e) {
        let products_count = [];
        let _token = "{{ csrf_token() }}"

        $('.All_cart_product_user').each(function(){
            let productId = $(this).find(".input_count").attr("product_id");
            let quantity = $(this).find(".input_count").val();

            products_count.push({
                product_id:productId ,
                quantity:quantity
            });
        });

       $.ajax({
        url : "{{ route('ecomm.updateCart') }}" ,
        method : "post" ,
        data:{
            products_count , _token
        },success:function(success){


        }
       })

     })
</script>

<script>
    $(document).on("click" , ".whilist_store" , function(e){
        e.preventDefault();

        let product_id = $(this).attr("product_id");
        let _token = "{{ csrf_token() }}";

        $.ajax({
            url : "{{ route('store.whilist') }}" ,
            method : "post" ,
            data : {
                product_id , _token
            },success:function(success){
                $(".success_add_whilist").text(success)

            }
        })

    })

    $(document).on("click" , ".remove_whilist" , function(e){
        e.preventDefault();

        let whilist_id = $(this).attr("whilist_id");
        let _token = "{{ csrf_token() }}";

        $.ajax({
            url : "{{ route('remove.whilist') }}" ,
            method : "post" ,
            data : {
                whilist_id , _token
            },success:function(success){
                $(".whilist_container").load(location.href+" .whilist_container" , function(){

               })


            }
        })

    })
</script>




</body>
</html>
