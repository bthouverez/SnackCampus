@extends('layouts/delicious')

@section('content')
    <!--banner-->
    <section id="banner">
        <div class="bg-color">
            <header id="header">
                <div class="container">
                    <div id="mySidenav" class="sidenav">
                        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
                        <a href="login">Login</a>
                        <a href="#about">About</a>
                        <a href="#event">Event</a>
                        <a href="#menu-list">Menu</a>
                    </div>
                    <!-- Use any element to open the sidenav -->
                    <span onclick="openNav()" class="pull-right menu-icon">☰</span>
                </div>
            </header>
            <div class="container">
                <div class="row">
                    <div class="inner text-center">
                        <h1 class="logo-name">SnackCampus</h1>
                        <h2>Order and manage your meals at Business School's snack</h2>
                        <p>Login to dive into!</p>
                        <a href="login">
                            <button class="delicious-btn-lg">Login</button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- / banner -->
    <!--about-->
    <section id="about" class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center marb-35">
                    <h1 class="header-h">Delicious Journey</h1>
                    <p class="header-p">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy
                        <br>nibh euismod tincidunt ut laoreet dolore magna aliquam. </p>
                </div>
                <div class="col-md-1"></div>
                <div class="col-md-10">
                    <div class="col-md-6 col-sm-6">
                        <div class="about-info">
                            <h2 class="heading">vel illum qui dolorem eum</h2>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Libero impedit inventore culpa
                                vero accusamus in nostrum dignissimos modi, molestiae. Autem iusto esse necessitatibus
                                ex corporis earum quaerat voluptates quibusdam dicta!</p>
                            <div class="details-list">
                                <ul>
                                    <li><i class="fa fa-check"></i>Lorem ipsum dolor sit amet, consectetur adipiscing
                                        elit
                                    </li>
                                    <li><i class="fa fa-check"></i>Quisque finibus eu lorem quis elementum</li>
                                    <li><i class="fa fa-check"></i>Vivamus accumsan porttitor justo sed</li>
                                    <li><i class="fa fa-check"></i>Curabitur at massa id tortor fermentum luctus</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-6">
                        <img src="Delicious/img/res01.jpg" alt="" class="img-responsive">
                    </div>
                </div>
                <div class="col-md-1"></div>
            </div>
        </div>
    </section>
    <!--/about-->
    <!-- event -->
    <section id="event">
        <div class="bg-color" class="section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12 text-center" style="padding:60px;">
                        <h1 class="header-h">Up Coming events</h1>
                        <p class="header-p">Decorations 100% complete here</p>
                    </div>
                    <div class="col-md-12" style="padding-bottom:60px;">
                        <div class="item active left">
                            <div class="col-md-6 col-sm-6 left-images">
                                <img src="Delicious/img/res02.jpg" class="img-responsive">
                            </div>
                            <div class="col-md-6 col-sm-6 details-text">
                                <div class="content-holder">
                                    <h2>Joyful party</h2>
                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Labore eos suscipit
                                        earum voluptas aliquam recusandae, quae iure adipisci, inventore quia, quos
                                        delectus quaerat praesentium id expedita nihil illo accusantium, tempora.</p>
                                    <address>
                                        <strong>Place: </strong>
                                        1612 Collins Str, Victoria 8007
                                        <br>
                                        <strong>Time: </strong>
                                        07:30pm
                                    </address>
                                    <a class="btn delicious-btn" href="events-details.html">Read more</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--/ event -->
    <!-- menu -->
    <section id="menu-list" class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center marb-35">
                    <h1 class="header-h">Menu List</h1>
                    <p class="header-p">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy
                        <br>nibh euismod tincidunt ut laoreet dolore magna aliquam. </p>
                </div>

                <div class="col-md-12  text-center" id="menu-flters">
                    <ul>
                        <li><a class="filter active" data-filter=".menu-restaurant">Show All</a></li>
                        <li><a class="filter" data-filter=".breakfast">Breakfast</a></li>
                        <li><a class="filter" data-filter=".lunch">Lunch</a></li>
                        <li><a class="filter" data-filter=".drink">Drink</a></li>
                    </ul>
                </div>

                <div id="menu-wrapper">

                    <div class="breakfast menu-restaurant">
                        <span class="clearfix">
                          <a class="menu-title" href="#"
                             data-meal-img="assets/img/restaurant/rib.jpg">Muffin</a>
                          <span style="left: 166px; right: 44px;" class="menu-line"></span>
                          <span class="menu-price">$20.99</span>
                        </span>
                        <span class="menu-subtitle">Neque porro quisquam est qui dolorem</span>
                    </div>

                    <div class="breakfast menu-restaurant">
                        <span class="clearfix">
                          <a class="menu-title" href="#"
                             data-meal-img="assets/img/restaurant/rib.jpg">Croissant</a>
                          <span style="left: 166px; right: 44px;" class="menu-line"></span>
                          <span class="menu-price">$20.99</span>
                        </span>
                        <span class="menu-subtitle">Neque porro quisquam est qui dolorem</span>
                    </div>

                    <div class="breakfast menu-restaurant">
                        <span class="clearfix">
                          <a class="menu-title" href="#" data-meal-img="assets/img/restaurant/rib.jpg">Fried egg</a>
                          <span style="left: 166px; right: 44px;" class="menu-line"></span>
                          <span class="menu-price">$20.99</span>
                        </span>
                        <span class="menu-subtitle">Neque porro quisquam est qui dolorem</span>
                    </div>

                    <div class="breakfast menu-restaurant">
                        <span class="clearfix">
                          <a class="menu-title" href="#" data-meal-img="assets/img/restaurant/rib.jpg">Bacon</a>
                          <span style="left: 166px; right: 44px;" class="menu-line"></span>
                          <span class="menu-price">$20.99</span>
                        </span>
                        <span class="menu-subtitle">Neque porro quisquam est qui dolorem</span>
                    </div>

                    <div class="lunch menu-restaurant">
                        <span class="clearfix">
                          <a class="menu-title" href="#" data-meal-img="assets/img/restaurant/rib.jpg">Kebab</a>
                          <span style="left: 166px; right: 44px;" class="menu-line"></span>
                          <span class="menu-price">$20.99</span>
                        </span>
                        <span class="menu-subtitle">Neque porro quisquam est qui dolorem</span>
                    </div>

                    <div class="lunch menu-restaurant">
                        <span class="clearfix">
                          <a class="menu-title" href="#" data-meal-img="assets/img/restaurant/rib.jpg">Veggy burger</a>
                          <span style="left: 166px; right: 44px;" class="menu-line"></span>
                          <span class="menu-price">$20.99</span>
                        </span>
                        <span class="menu-subtitle">Neque porro quisquam est qui dolorem</span>
                    </div>

                    <div class="lunch menu-restaurant">
                        <span class="clearfix">
                          <a class="menu-title" href="#" data-meal-img="assets/img/restaurant/rib.jpg">Pastas</a>
                          <span style="left: 166px; right: 44px;" class="menu-line"></span>
                          <span class="menu-price">$20.99</span>
                        </span>
                        <span class="menu-subtitle">Neque porro quisquam est qui dolorem</span>
                    </div>

                    <div class="lunch menu-restaurant">
                        <span class="clearfix">
                          <a class="menu-title" href="#" data-meal-img="assets/img/restaurant/rib.jpg">Beefsteak</a>
                          <span style="left: 166px; right: 44px;" class="menu-line"></span>
                          <span class="menu-price">$20.99</span>
                        </span>
                        <span class="menu-subtitle">Neque porro quisquam est qui dolorem</span>
                    </div>

                    <div class="lunch menu-restaurant">
                        <span class="clearfix">
                          <a class="menu-title" href="#" data-meal-img="assets/img/restaurant/rib.jpg">Panini</a>
                          <span style="left: 166px; right: 44px;" class="menu-line"></span>
                          <span class="menu-price">$20.99</span>
                        </span>
                        <span class="menu-subtitle">Neque porro quisquam est qui dolorem</span>
                    </div>

                    <div class="drink menu-restaurant">
                        <span class="clearfix">
                          <a class="menu-title" href="#" data-meal-img="assets/img/restaurant/rib.jpg">Coffee</a>
                          <span style="left: 166px; right: 44px;" class="menu-line"></span>
                          <span class="menu-price">$20.99</span>
                        </span>
                        <span class="menu-subtitle">Neque porro quisquam est qui dolorem</span>
                    </div>

                    <div class="drink menu-restaurant">
                        <span class="clearfix">
                          <a class="menu-title" href="#" data-meal-img="assets/img/restaurant/rib.jpg">Can</a>
                          <span style="left: 56px; right: 44px;" class="menu-line"></span>
                          <span class="menu-price">$20.99</span>
                        </span>
                        <span class="menu-subtitle">Coca Cola, Ice Tea, Sprite</span>
                    </div>

                    <div class="drink menu-restaurant">
                        <span class="clearfix">
                          <a class="menu-title" href="#" data-meal-img="assets/img/restaurant/rib.jpg">Orange juice</a>
                          <span style="left: 186px; right: 44px;" class="menu-line"></span>
                          <span class="menu-price">$20.99</span>
                        </span>
                        <span class="menu-subtitle">Neque porro quisquam est qui dolorem</span>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!--/ menu -->
    <!-- footer -->
    <footer class="footer text-center">
        <div class="footer-top">
            <div class="row">
                <div class="col-md-offset-3 col-md-6 text-center">
                    <div class="widget">
                        <h4 class="widget-title">SnackCampus</h4>
                        <address><a href="https://www.bs-beaujolais.fr/" target="_blank">Business School by CSND</a><br>96
                            rue Henri Depagneux<br>69400 Limas, France
                        </address>
                        {{--                    <div class="social-list">--}}
                        {{--                        <a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a>--}}
                        {{--                        <a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a>--}}
                        {{--                    </div>--}}
                        <p class="copyright clear-float">
                        <div class="credits">
                            Powered up by <a href="https://laravel.com/">Laravel</a>
                            <br>
                            Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
                        </div>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- / footer -->

@endsection
