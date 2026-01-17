<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laravel Blog</title>
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <!-- Font Awesome icons (free version) -->
    <!-- <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script> -->
    <!-- Google fonts -->
    <link href="https://fonts.googleapis.com/css?family=Lora:400,700,400italic,700italic" rel="stylesheet" type="text/css" />
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Core theme CSS (includes Bootstrap) -->
    <link href="{{ asset('Front/css/styles.css') }}" rel="stylesheet" />
    <style type="text/css"></style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top" id="mainNav" style="background-color: #2b0000; border-bottom: 1px white solid;">
        <div class="container px-4 px-lg-5">
            <a class="navbar-brand" href="{{ route('welcome') }}">Laravel Blog</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                Menu
                <i class="fas fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ms-auto py-4 py-lg-0">
                    <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="{{ route('welcome') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="{{ route('about') }}">About</a></li>
                    <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="{{ route('contact') }}">Contact</a></li>

                    @if (auth()->check() && auth()->user()->is_admin)
                        <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="{{ url('/admin/dashboard') }}">Dashboard</a></li>
                    @endif

                    @auth
                        <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></li>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    @else
                        <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="{{ url('/register') }}">Register</a></li>
                        <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="{{ url('/login') }}">Log In</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    <!-- Page Header -->
    <header class="masthead" style="background-image: url('{{ asset('uploads/posts/' . $post_detail->image) }}')">
        <div class="container position-relative px-4 px-lg-5">
            <div class="row gx-4 gx-lg-5 justify-content-center">
                <div class="col-md-12 col-lg-12 col-xl-12">
                    <div class="post-heading">
                        <h1>{{ $post_detail->title }}</h1>
                        <h2 class="subheading">{{ $post_detail->sub_title }}</h2>
                        <span class="meta">
                           Posted on {{ $post_detail->created_at->format('d M Y') }}
                           Category: {{ $post_detail->category }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- Post Content -->
    <article class="mb-4">
        <div class="container px-4 px-lg-5">
                <div class="row gx-4 gx-lg-5 justify-content-center">
                    <div class="col-md-10 col-lg-12 col-xl-12">
                        <p>{!! $post_detail->detail !!}</p>
                    </div>
                </div>
                <div class="d-flex">
                    <!-- Post Like Button -->
                    <form action="{{ route('posts.like', $post_detail->id) }}" method="POST" class="like-form" data-post-id="{{ $post_detail->id }}">
                        @csrf
                        <button type="button" class="btn btn-link like-btn"  data-post-id="{{ $post_detail->id }}">
                            <i class="fas fa-thumbs-up" style="font-size: 1.5rem; color: {{ $post_detail->likes()->where('user_id', auth()->id())->exists() ? '#6495ED' : '#00BFFF' }};"></i>
                            <span class="like-count">{{ $post_detail->likes()->count() }}</span>
                        </button>
                    </form>
                    
                    <!-- Comment Count with Icon -->
                    <div class="post-comments-count" style="margin-top: 15px;">
                        <i class="fas fa-comments"></i> 
                        <span>{{ $post_detail->comments_count }} Comments</span>
                    </div>
                </div>
        </div>
    </article>

    <!-- Recent Comments Section -->
    <section class="mt-5 mb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <h3 class="mb-4">Recent Comments</h3>
                    @foreach($post_comments as $post_comment)
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">{{ $post_comment->user_name }}</h5>
                                <p class="card-text">{{ $post_comment->comment }}</p>
                                <small>{{ $post_comment->created_at }}</small>

                                <!-- Comment Like Button -->
                                <form action="{{ route('comments.like', $post_comment->id) }}" method="POST" class="like-form" data-comment-id="{{ $post_comment->id }}">
                                    @csrf
                                    <button type="button" class="btn btn-link like-btn"  data-comment-id="{{ $post_comment->id }}">
                                       <i class="fas fa-thumbs-up" style="font-size: 1.3rem; color: {{ $post_comment->likes()->where('user_id', auth()->id())->exists() ? '#6495ED' : '#00BFFF' }};"></i>
                                       <span class="like-count">{{ $post_comment->likes()->count() }}</span> 
                                    </button>
                                </form>

                            </div>
                        </div>
                    @endforeach
                    <!-- Display pagination links -->
                    {{ $post_comments->links() }}
                </div>
            </div>
        </div>
    </section>

    <!-- Comment Section -->
    @auth
    <section class="mt-5 mb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <h3 class="mb-4">Leave a Comment</h3>
                    <form action="/admin/posts/comments/{{ $post_detail->id }}" method="post">
                        @csrf
                        <div class="mb-3">
                            <label for="comment" class="form-label">Your Comment:</label>
                            <textarea class="form-control" id="comment" name="comment" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit Comment</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
    @else
    <div class="" style="margin-left: 190px; margin-bottom: 50px;">
        <a href="{{ route('login') }}"><h3 class="text-danger">Sign In To Comment!</h3></a>
    </div>
    @endauth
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
        <!-- <script src="js/scripts.js"></script> -->
    </body>
</html>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('.like-btn').on('click', function() {
            var postId = $(this).data('post-id');
            var likeUrl = `/posts/${postId}/like`;

            $.ajax({
                url: likeUrl,
                type: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {

                    var icon = $(this).find('i');
                    var likeCountSpan = $(this).find('.like-count');

                    if (response.liked) {
                        // Change the color
                        $(`button[data-post-id="${postId}"] i`).css('color', '#6495ED');
                    } else {
                        // Change the color back to the original
                        $(`button[data-post-id="${postId}"] i`).css('color', '#00BFFF');
                    }
                    // Update the like count
                    likeCountSpan.text(response.likeCount);
                }.bind(this)
            });
        });

        

    });

$(document).ready(function() {
    $('.like-btn').on('click', function() {
            var commentId = $(this).data('comment-id');
            var likeUrl = `/comments/${commentId}/like`;

            $.ajax({
                url: likeUrl,
                type: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    var icon = $(this).find('i');
                    var likeCountSpan = $(this).find('.like-count');

                    if (response.liked) {
                        // Change the color to light blue
                        $(`button[data-comment-id="${commentId}"] i`).css('color', '#6495ED');
                    } else {
                        // Change the color back to the original
                        $(`button[data-comment-id="${commentId}"] i`).css('color', '#00BFFF');
                    }
                    // Update the like count
                    likeCountSpan.text(response.likeCount);
                }.bind(this)
        });
    });
});
</script>
