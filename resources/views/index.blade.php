<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Gul Tech Blog</title>
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Lora:400,700,400italic,700italic" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800" rel="stylesheet" type="text/css" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="{{asset('Front/css/styles.css')}}" rel="stylesheet" />
    </head>
    <body>
        <!-- Navigation-->
        <nav class="navbar navbar-expand-lg navbar-light" id="mainNav">
            <div class="container px-4 px-lg-5">
                <a class="navbar-brand" href="{{url('/')}}">Gul Tech Blog</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                    Menu
                    <i class="fas fa-bars"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarResponsive">
                    <ul class="navbar-nav ms-auto py-4 py-lg-0">
                        <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="">Home</a></li>
                        <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="{{route('about')}}">About</a></li>
                        <!-- <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="post.html">Sample Post</a></li> -->
                        <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="{{route('contact')}}">Contact</a></li>
                        
                        @if (auth()->check() && auth()->user()->is_admin)

                            <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="{{url('/admin/dashboard')}}">Dashboard</a></li>

                        @endif

                        @auth
                            <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></li>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        @else
                            <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="{{url('/register')}}">Register</a></li>
                            <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="{{url('/login')}}">Log In</a></li>
                        @endauth
                        
                    </ul>
                </div>
            </div>
        </nav>
        <!-- Page Header-->
        <header class="masthead" style="background-image: url('{{ asset('Front/assets/img/cyberwarfare.jpg') }}')">
            <div class="container position-relative px-4 px-lg-5">
                <div class="row gx-4 gx-lg-5 justify-content-center">
                    <div class="col-md-10 col-lg-8 col-xl-7">
                        <div class="site-heading">
                            <h1>Gul Tech Blog</h1>
                            <span class="subheading">A Blog Project by Being Programmer</span>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- Main Content-->
        
                <!-- Blog List Start -->
                @foreach($posts as $index => $post)
                    <div class="container bg-white pt-5">
                        <div class="row blog-item px-3 pb-5">
                            @if($index % 2 == 0) <!-- Check if the post index is even -->
                                <div class="col-md-5">
                                    <a href="admin/posts/post_detail/{{$post->id}}"><img style="width: 400px; height: 300px;" class="img-fluid mb-4 mb-md-0" src="{{ asset('uploads/posts/' . $post->image) }}" alt="Image"></a>
                                </div>
                            @endif
                            <div class="col-md-7">
                                <a href="admin/posts/post_detail/{{$post->slug}}"><h3 class=" mb-2 py-2 bg-white font-weight-bold">{{$post->title}}</h3></a>
                                <div class="d-flex mb-3">
                                    <small class=" mr-3 text-muted"><i class="fa fa-calendar-alt me-2"></i>{{$post->created_at->format('d M Y')}}</small>
                                    <small class="ms-2 mr-3 text-muted"><i class="fa fa-folder me-2"></i> {{$post->category}}</small>
                                    <small class="ms-2 mr-3 text-muted">
                                        <i class="fa fa-comments me-2"></i>
                                        {{ isset($comments[$post->id]) ? $comments[$post->id]->count() : 0 }} Comments
                                    </small>
                                </div>
                                <p>
                                    {{$post->sub_title}}
                                </p>
                                <a class="btn btn-link p-0" href="admin/posts/post_detail/{{$post->slug}}">Read More <i class="fa fa-angle-right"></i></a>
                            </div>
                            @if($index % 2 != 0) <!-- Check if the post index is odd -->
                                <div class="col-md-5">
                                    <a href="admin/posts/post_detail/{{$post->id}}"><img style="width: 400px; height: 300px;" class="img-fluid mb-4 mb-md-0" src="{{ asset('uploads/posts/' . $post->image) }}" alt="Image"></a>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
                <!-- Pagination links -->
                    <div class="d-flex justify-content-center">
                        {{ $posts->onEachSide(2)->links('vendor.pagination.bootstrap-4') }}
                    </div>

                





<!-- Footer -->
<footer class="text-light" style="background-color: #2b0000;">
    <div class="container py-5">
        <div class="row">
            <div class="col-md-4">
                <h5>Gul Tech Blog</h5>
                <img src="{{ asset('Back/Images/White logo - no background.png') }}" width="350px" height="150px">
            </div>
            <div class="col-md-4">
                <h5>About Us</h5>
                <p>This is an practice project named as  'Gul Tech Blog' by BeingProgrammer. This is a detailed blog website with both the userend and an advanced admin pannel. Further more this is completely user friendly and responsive.</p>
            </div>
            <div class="col-md-4">
                <h5>Contact Us</h5>
                <p>Email: beingprogrammer99@gmail.com</p>
                <p>Phone: +92 3459557709</p>
            </div>
        </div>
        <div class="row gx-4 gx-lg-5 justify-content-center">
                    <div class="col-md-4 col-lg-12 col-xl-12">
                        <ul class="list-inline text-center">
                            <li class="list-inline-item">
                                <a href="#!">
                                    <span class="fa-stack fa-lg">
                                        <i class="fas fa-circle fa-stack-2x"></i>
                                        <i class="fab fa-twitter fa-stack-1x fa-inverse"></i>
                                    </span>
                                </a>
                            </li>
                            <li class="list-inline-item">
                                <a href="#!">
                                    <span class="fa-stack fa-lg">
                                        <i class="fas fa-circle fa-stack-2x"></i>
                                        <i class="fab fa-facebook-f fa-stack-1x fa-inverse"></i>
                                    </span>
                                </a>
                            </li>
                            <li class="list-inline-item">
                                <a href="#!">
                                    <span class="fa-stack fa-lg">
                                        <i class="fas fa-circle fa-stack-2x"></i>
                                        <i class="fab fa-github fa-stack-1x fa-inverse"></i>
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
    </div>
</footer>

        <!-- Footer-->
        <footer class="border-top" style="background-color: #2b0000;">
            <div class="container px-4 px-lg-5">
                <div class="small text-center text-light fst-italic">Copyright &copy; Gul Tech Blog 2023</div>
            </div>
        </footer>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
    </body>
</html>
