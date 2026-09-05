

<x-ecomm.navbar />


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

                                        <a href="{{ route("show.profile") }}">My Profile</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--====== End - Section 1 ======-->


            <!--====== Section 2 ======-->
            <div class="u-s-p-b-60">

                <!--====== Section Content ======-->
                <div class="section__content">
                    <div class="dash">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-3 col-md-12">

                                    <!--====== Dashboard Features ======-->

                                    <div class="dash__box dash__box--bg-white dash__box--shadow dash__box--w">
                                        <div class="dash__pad-1">
                                            <ul class="dash__w-list">
                                                <li>
                                                    <div class="dash__w-wrap">

                                                        <span class="dash__w-icon dash__w-icon-style-1"><i class="fas fa-cart-arrow-down"></i></span>

                                                        <span class="dash__w-text">{{ $num_cart }}</span>

                                                        <span class="dash__w-name">Orders Placed</span></div>
                                                </li>

                                                <li>
                                                    <div class="dash__w-wrap">

                                                        <span class="dash__w-icon dash__w-icon-style-3"><i class="far fa-heart"></i></span>

                                                        <span class="dash__w-text">{{ $num_whilist }}</span>

                                                        <span class="dash__w-name">Wishlist</span></div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!--====== End - Dashboard Features ======-->
                                </div>
                                <div class="col-lg-9 col-md-12">
                                    <div class="dash__box dash__box--shadow dash__box--radius dash__box--bg-white">
                                        <div class="dash__pad-2">
                                            <h1 class="dash__h1 u-s-m-b-14">Edit Profile</h1>

                                            <span class="dash__text u-s-m-b-30">Looks like you haven't update your profile</span>

                                            <div class="row">
                                                <div class="col-lg-12">

                                                    <form class="dash-edit-p" action="{{ route("update.profile" , $user->id) }}" method="post">
                                                        @csrf
                                                        @method("put")

                                                        <div class="gl-inline">
                                                            <div class="u-s-m-b-30">

                                                                <label class="gl-label" for="reg-fname">FULL NAME *</label>

                                                                <input class="input-text input-text--primary-style" type="text" id="reg-fname" name="user_name" value="{{ $user->user_name }}" placeholder="Enter your name!"></div>
                                                            <div class="u-s-m-b-30">

                                                                <label class="gl-label" for="reg-email">E-MAIL*</label>

                                                                <input class="input-text input-text--primary-style" type="text" id="reg-email" name="user_email" type="email" value="{{ $user->user_email }}" placeholder="Enter your email!">
                                                            </div>

                                                        </div>
                                                        <div class="gl-inline">

                                                            <div class="u-s-m-b-30">

                                                                <label class="gl-label" for="gender">GENDER</label><select class="select-box select-box--primary-style u-w-100" name="user_gender" id="gender">
                                                                    <option selected>Select</option>
                                                                    <option @selected($user->user_gender == "male") value="male">Male</option>
                                                                    <option @selected($user->user_gender == "female") value="female">Female</option>
                                                                </select></div>
                                                        </div>
                                                        <div class="gl-inline">
                                                            <div class="u-s-m-b-30">

                                                                <label class="gl-label" for="reg-age">AGE*</label>

                                                                <input class="input-text input-text--primary-style" type="text" id="reg-age" name="user_age"  value="{{ $user->user_age }}" placeholder="Enter your age!">
                                                            </div>
                                                            <div class="u-s-m-b-30">

                                                                <label class="gl-label" for="reg-phone">PHONE*</label>

                                                                <input class="input-text input-text--primary-style" type="text" id="reg-phone" name="user_phone"  value="{{ $user->user_phone }}" placeholder="Enter your phone!">
                                                            </div>
                                                        </div>

                                                        <button class="btn btn--e-brand-b-2" type="submit">SAVE</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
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


<x-ecomm.footer />
