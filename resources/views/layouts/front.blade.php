<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css"
        integrity="sha512-aOG0c6nPNzGk+5zjwyJaoRUgCdOrfSDhmMID2u4+OIslr0GjpLKo7Xm0Ao3xmpM4T8AmIouRkqwj1nrdVsLKEQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css"
        integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
        integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@600&family=Karla&family=Lora&display=swap"
        rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
</head>

<body>
    <header class="shadow-sm">
        <div class="top-bar-wrap text-white">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 top-bar-social">
                        <ul class="list-inline m-0">
                            <li class="list-inline-item"><span>Connect with us :</span></li>
                            <li class="list-inline-item m-0"><a href="{{$contents['social']->facebook}}"
                                    target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                            <li class="list-inline-item m-0"><a href="" target="_blank"><i
                                        class="fab fa-twitter"></i></a></li>
                            <li class="list-inline-item m-0"><a href="" target="_blank"><i
                                        class="fab fa-linkedin-in"></i></a></li>
                        </ul>
                    </div>
                    <div class="col-md-8 top-bar-link">
                        <ul class="list-inline text-right">
                            <li class="list-inline-item">
                                <a class="" href="#">About</a>
                            </li>
                            <li class="list-inline-item">
                                <a class="" href="#">Help Center</a>
                            </li>
                            <li class="list-inline-item">
                                <a class="" href="#">Privacy</a>
                            </li>
                            <li class="list-inline-item">
                                <a class="" href="#">Terms</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="sticky-header">
            <div class="navbar navbar-expand-lg navbar-light">
                <div class="container">
                    <a class="navbar-brand  flex-shrink-0" href="index.html">
                        <img src="https://d-themes.com/html/panda/images/logo.png" alt="logo" width="130" height="auto">
                    </a>
                    <form id="search-query" class="input-group d-none d-lg-flex mx-4 position-relative">

                        <select id="search-category" class="form-select w-25 text-center">
                            @php
                            $sCategories = \App\Models\Category::select(['title'])->get();

                            @endphp
                            <option value="">Select...</option>
                            @foreach($sCategories as $sCategory)
                            <option value="{{$sCategory->title}}">{{$sCategory->title}}</option>
                            @endforeach
                        </select>
                        <input id="header-search" class="form-control rounded-end pe-5 border-right-0" type="text"
                            placeholder="Search for products">
                        <i class="ci-search top-50 end-0 translate-middle-y text-muted fs-base me-3"></i>
                        <button class="btn btn-outline-secondary rounded-0 search-button" style="border-color: #ced4da"
                            type="button">
                            <i class="fas fa-search"></i>
                        </button>
                        <div class="autosearch-wrap" style="display: none;">
                            <ul class="autosearch">
                            </ul>
                        </div>

                    </form>
                    <!-- <div class="navbar-toolbar d-flex flex-shrink-0 align-items-center">
                <div class="my-auto">
                    <ul class="pl-0">
                        <li class="">
                            <i class="fas fa-user fa-lg"></i>
                            <span class="align-top" style="font-size: 11px;">Hello, User</span>
                            <span class="align-top" style="font-size: 11px;">My Account</span>
                        </li>
                        <li class="ml-2">
                            <i class="fas fa-shopping-cart fa-lg"></i>
                        </li>
                    </ul>
                </div>
                </div> -->
                    <div class="navbar-toolbar d-flex flex-shrink-0 align-items-center">
                        <button class="navbar-toggler" type="button" data-toggle="collapse"
                            data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <a class="navbar-tool ms-1 ms-lg-0 me-n1 me-lg-2" href="#" data-toggle="modal"
                            @if(!Auth::check()) data-target="#login-register-form" @endif>
                            <div class="navbar-tool-icon-box"><i class="navbar-tool-icon fas fa-user fa-2x"></i></div>
                            <div class="navbar-tool-text ms-n3 pl-0"><small>Hello,
                                    @if(!Auth::check())
                                    Sign In
                                    @endif
                                </small>My Account</div>
                        </a>
                        <div class="modal fade" id="login-register-form" tabindex="-1" role="dialog"
                            aria-labelledby="login-register-formTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header bg-light">
                                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="login-tab" data-toggle="tab"
                                                    href="#login" role="tab" aria-controls="login"
                                                    aria-selected="true">Sign in</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="register-tab" data-toggle="tab" href="#register"
                                                    role="tab" aria-controls="register" aria-selected="false">Sign
                                                    up</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="modal-body tab-content user-auth">
                                        <form class="tab-pane fade show active" id="login" role="tabpanel"
                                            aria-labelledby="login-tab" method="POST" action="{{ route('login') }}">
                                            @csrf
                                            <div class="mb-3">
                                                <label class="form-label">Email address</label>
                                                <input type="email" name="email" class="form-control form-control-md"
                                                    placeholder="Email">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Password</label>
                                                <input type="password" name="password" class="form-control"
                                                    placeholder="Password">
                                            </div>
                                            <div class="text-center mt-3">
                                                <input type="submit" class="btn btn-primary" value="Login">
                                            </div>
                                        </form>
                                        <form class="tab-pane fade" id="register" role="tabpanel"
                                            aria-labelledby="register-tab" method="POST"
                                            action="{{ route('register') }}">
                                            @csrf
                                            <div class="mb-3">
                                                <label class="form-label">Name</label>
                                                <input type="text" name="name" class="form-control" placeholder="Name">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Email address</label>
                                                <input type="email" name="email" class="form-control"
                                                    placeholder="Email">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Password</label>
                                                <input type="password" name="password" class="form-control"
                                                    placeholder="Password">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Confirm Password</label>
                                                <input type="password" name="password_confirmation" class="form-control"
                                                    placeholder="Confirm Password">
                                            </div>
                                            <div class="text-center mt-3">
                                                <input type="submit" class="btn btn-primary" value="Register">
                                            </div>
                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        <div class="mx-auto">
                                            <a href="{{ route('facebook')}}" class="btn btn-primary"><i
                                                    class="fab fa-facebook-f"></i> Facebook</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="navbar-tool dropdown cart-drop ml-3">
                            <a class="navbar-tool-icon-box bg-secondary dropdown-toggle" href="shop-cart.html">
                                <!-- <span class="navbar-tool-label">4</span> -->
                                <i class="fas fa-cart-arrow-down fa-2x navbar-tool-icon ci-cart"></i>
                            </a>
                            <a class="navbar-tool-text dropdown-toggle" href="#" data-bs-toggle="dropdown"><small>My
                                    Cart</small>$265.00</a>
                            <div class="dropdown-menu cart-dropdown ">
                                <div class="cart-container" style="width: 17rem; height:15rem; overflow-y:auto">
                                    @if(Auth::check() && count(App\Models\Cart::where('user_id',Auth::id())->get()))
                                    @php
                                    $products = App\Models\Cart::where('user_id',Auth::id())->get();
                                    @endphp
                                    @foreach($products as $product)
                                    <div class="dropdown-item d-flex align-items-center border-bottom">
                                        <div class="pl-2">
                                            <h6>{{$product->prodInfo->title}}</h6>
                                            <span class="text-accent me-2">Rs .{{$product->prodInfo->price}}</span>
                                            <span class="text-muted">x {{$product->quantity}}</span>
                                        </div>
                                    </div>
                                    @endforeach

                                    @elseif(Session::has('cart'))
                                    @php
                                    $products = Session::get('cart');
                                    @endphp
                                    @foreach($products->items as $key => $product)
                                    <div class="dropdown-item d-flex align-items-center border-bottom">
                                        <div class="pl-2">
                                            <h6>{{$product['item']['title']}}</h6>
                                            <span class="text-accent me-2">Rs .{{$product['item']['price']}}</span>
                                            <span class="text-muted">x {{$product['qty']}}</span>
                                        </div>
                                    </div>
                                    @endforeach
                                    @else
                                    <h1>Nothing in cart</h1>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <!-- <div class="navbar-tool dropdown ms-3"><a class="navbar-tool-icon-box bg-secondary dropdown-toggle" href="shop-cart.html"><span class="navbar-tool-label">4</span><i class="navbar-tool-icon fas fa-shopping-cart fa-lg"></i></a><a class="navbar-tool-text" href="shop-cart.html"><small>My Cart</small>$265.00</a>
                
                </div> -->
                    </div>

                    <!-- <div class="input-group d-none d-lg-flex mx-4">
                <form class="inline-form border border-1">

                    <div class="input-group">
                        <select class="form-select w-25 text-center" style="background-color: #fff;">
                            <option>Select...</option>
                            <option>One</option>
                            <option>Two</option>
                            <option>Three</option>
                        </select>
                        <input type="text" class="form-control border-0" placeholder="Search…" aria-label="Search">
                        <button class="btn" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
                </div> -->
                </div>
            </div>
        </div>
        <!-- <div class="sticky-header pt-3 pt-md-5">
            <div class="container">
                <div class="row">
                    <div class="col-md-3 mb-4 mb-md-0">
                        <a href="#">
                            <img src="https://d-themes.com/html/panda/images/logo.png" alt="logo" width="171" height="41">
                        </a>
                    </div>
                    <div class="col-md-7">
                        <form class="inline-form border border-1">

                            <div class="input-group">
                                <select class="form-select w-25 text-center" style="background-color: #fff;">
                                    <option>Select...</option>
                                    <option>One</option>
                                    <option>Two</option>
                                    <option>Three</option>
                                </select>
                                <input type="text" class="form-control border-0" placeholder="Search…" aria-label="Search">
                                <button class="btn" type="button">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-2 my-auto">
                        <ul class="pl-0">
                            <li class="">
                                <i class="fas fa-user fa-lg"></i>
                                <span class="align-top" style="font-size: 11px;">Hello, User</span>
                                <span class="align-top" style="font-size: 11px;">My Account</span>
                            </li>
                            <li class="ml-2">
                                <i class="fas fa-shopping-cart fa-lg"></i>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div> -->
        <div class="header-bottom">
            <div class="container pl-0">
                <nav class="navbar navbar-expand-lg navbar-dark pl-0">

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <div class="input-group d-flex d-sm-none bg-white" style="border-radius: 20px;">
                            <select class="form-select w-30 text-center bg-white border-0" style="border-radius: 20px;">
                                <option>Select...</option>
                                <option>One</option>
                                <option>Two</option>
                                <option>Three</option>
                            </select>
                            <input class="form-control rounded-end pe-5" type="text"
                                placeholder="Search for products"><i
                                class="ci-search position-absolute top-50 end-0 translate-middle-y text-muted fs-base me-3"></i>
                            <button class="btn header-search-btn" type="button">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>

                        <ul class="navbar-nav">
                            <li class="nav-item active"> <a class="nav-link" href="#">Home </a> </li>
                            <li class="nav-item"><a class="nav-link" href="#"> About </a></li>
                            <li class="nav-item"><a class="nav-link" href="#"> Services </a></li>
                            <?php
                            \App\Models\Menu::loadMenu(\App\Models\MenuItem::where('menu_id', 1)->orderBy('menu_order')->get())
                            ?>
                        </ul>

                    </div> <!-- navbar-collapse.// -->
                </nav>
            </div>
        </div>
    </header>
    @yield('content')
    <footer>
        <div class="footer-custom">
            <div class="footer-container">
                <div class="footer-section">
                    <div class="footer-content">
                        <div class="footer-about">
                            <div class="footer-logo">
                                <img src="logo.png" alt="">
                            </div>
                            <p>
                                We approach advertising with a passion for taking on challenges and creating new ones.
                            </p>
                        </div>
                        <ul class="social-content">
                            <li class="social-item">
                                <a href="#" target="_blank">
                                    <i class='bx bxl-facebook-square'></i>
                                </a>
                            </li>
                            <li class="social-item">
                                <a href="#" target="_blank">
                                    <i class='bx bxl-twitter'></i>
                                </a>
                            </li>
                            <li class="social-item">
                                <a href="#" target="_blank">
                                    <i class='bx bxl-youtube'></i>
                                </a>
                            </li>
                            <li class="social-item">
                                <a href="#" target="_blank">
                                    <i class='bx bxl-linkedin-square'></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="footer-content">
                        <h4>Quick Link</h4>
                        <ul class="footer-nav">
                            <li><a href="#">Home</a></li>
                            <li><a href="#">Account</a></li>
                            <li><a href="#">Cart</a></li>
                            <li><a href="#">Sitemap</a></li>
                            <li><a href="#">Blog</a></li>
                        </ul>
                    </div>
                    <div class="footer-content">
                        <h4>Get in touch!</h4>
                        <ul class="footer-nav">
                            <li><a href="#">Home</a></li>
                            <li><a href="#">About</a></li>
                            <li><a href="#">Team</a></li>
                            <li><a href="#">CSR</a></li>
                            <li><a href="#">Contact</a></li>
                        </ul>
                    </div>
                    <div class="footer-content">
                        <h4>Contact</h4>
                        <ul class="footer-contact">
                            <li class="femail">
                                <i class='bx bx-envelope'></i>
                                <span>jane@gmail.com</span>
                            </li>
                            <li class="fphone">
                                <i class='bx bx-phone'></i>
                                <span>(704) 555-0127<br>(704) 555-0129</span>
                            </li>
                            <li class="flocation">
                                <i class='bx bxs-map'></i>
                                <span>4517 Washington Ave.
                                    <br>
                                    Manchter, Kentucky</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-copyright">
            <div class="footer-container">
                <div class="copyright">
                    <div class="copyright-text">
                        <p>Copyright 2020. All Rights Reserved.</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"
        integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>
    <script type="text/javascript" src="https://cdn.rawgit.com/igorlino/elevatezoom-plus/1.1.6/src/jquery.ez-plus.js">
    </script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"
        integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"
        integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous">
    </script>
    <script type="text/javascript" src="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    @stack('body-scripts')
    <script>
    var ajax_url = "{{url('ajax')}}";
    </script>
    <script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    </script>
</body>

</html>