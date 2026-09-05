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

                                        <a href="">Signup</a></li>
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
                                    <h1 class="section__heading u-c-secondary">CREATE AN ACCOUNT</h1>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--====== End - Section Intro ======-->


                <!--====== Section Content ======-->
                <div class="section__content">
                    <div class="container">
                        <div class="row row--center">
                            <div class="col-lg-6 col-md-8 u-s-m-b-30">
                                <div class="l-f-o">
                                    <div class="l-f-o__pad-box">
                                        <h1 class="gl-h1">PERSONAL INFORMATION</h1>
                                        <form class="l-f-o__form" method="post" action="{{ route("user.store") }}">
                                            @csrf

                                            <div class="u-s-m-b-30">

                                                @error("user_name")
                                                    <p class="alert alert-danger">{{ $message }}</p>
                                                @enderror

                                                <label class="gl-label" for="reg-fname">NAME *</label>

                                                <input class="input-text input-text--primary-style" value="{{ old("user_name") }}" name="user_name" type="text" id="reg-fname" placeholder="Enter your Name"></div>


                                            <div class="u-s-m-b-30">


                                                @error("user_email")
                                                    <p class="alert alert-danger">{{ $message }}</p>
                                                @enderror

                                                <label class="gl-label" for="reg-email">E-MAIL *</label>

                                                <input class="input-text input-text--primary-style" value="{{ old("user_email") }}" name="user_email" type="text" id="reg-email" placeholder="Enter E-mail"></div>
                                            <div class="u-s-m-b-30">


                                                @error("user_phone")
                                                    <p class="alert alert-danger">{{ $message }}</p>
                                                @enderror

                                                <label class="gl-label" for="reg-phone">Phone *</label>

                                                <input class="input-text input-text--primary-style" value="{{ old("user_phone") }}" name="user_phone" type="text" id="reg-phone" placeholder="Enter your phone"></div>

                                            <div class="u-s-m-b-30">


                                                @error("user_age")
                                                    <p class="alert alert-danger">{{ $message }}</p>
                                                @enderror

                                                <label class="gl-label" for="reg-age">Age *</label>

                                                <input class="input-text input-text--primary-style" value="{{ old("user_age") }}" name="user_age" type="text" id="reg-age" placeholder="Enter your age"></div>

                                            <div class="u-s-m-b-15">

                                                @error("user_password")
                                                    <p class="alert alert-danger">{{ $message }}</p>
                                                @enderror
                                                 <div class="gl-inline">
                                                    <div class="u-s-m-b-30">



                                                        <label class="gl-label" for="reg-password">PASSWORD *</label>

                                                        <input class="input-text input-text--primary-style"  name="user_password" type="text" id="reg-password" placeholder="Enter Password"></div>

                                                    <div class="u-s-m-b-30">

                                                        <label class="gl-label" for="reg-confirm">CONFIRM PASSWORD *</label>

                                                        <input class="input-text input-text--primary-style" name="confirm" type="text" id="reg-confirm" placeholder="Confirm Password"></div>
                                                 </div>

                                            <div class="u-s-m-b-15">

                                                 <div class="gl-inline">

                                                <div class="u-s-m-b-30">


                                                @error("user_gender")
                                                    <p class="alert alert-danger">{{ $message }}</p>
                                                @enderror

                                                    <label class="gl-label" for="gender">GENDER</label><select value="{{ old("user_") }}" name="user_gender" class="select-box select-box--primary-style u-w-100" id="gender">
                                                        <option selected>Select</option>
                                                        <option @selected(old("user_gender") == "male") value="male">Male</option>
                                                        <option @selected(old("user_gender") == "female") value="female">Female</option>
                                                    </select></div>
                                            </div>

                                                <button class="btn btn--e-transparent-brand-b-2" type="submit">CREATE</button></div>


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





<x-ecomm.footer />
