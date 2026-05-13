<!DOCTYPE html>
<html class="no-js" lang="en_AU" />
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
	<title>CareerLynk | Find Best Jobs</title>
	<meta name="description" content="" />
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, maximum-scale=1, user-scalable=no" />
	<meta name="HandheldFriendly" content="True" />
	<meta name="pinterest" content="nopin" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" />
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css')}}" />
	<!-- Fav Icon -->
	<link rel="shortcut icon" type="image/x-icon" href="#" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Trumbowyg/2.27.3/ui/trumbowyg.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
</head>
<body data-instant-intensity="mousedown">
<header>
	<nav class="navbar navbar-expand-lg navbar-light bg-white shadow py-3">
		<div class="container">
			<a class="navbar-brand" href="index.html">CareerLynk</a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarSupportedContent">
				<ul class="navbar-nav ms-0 ms-sm-0 me-auto mb-2 mb-lg-0 ms-lg-4">
					<li class="nav-item">
						<a class="nav-link" aria-current="page" href="{{ route('front.home') }}">Home</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" aria-current="page" href="{{ route('front.jobs') }}">Find Jobs</a>
					</li>
				</ul>
                @auth
                 @if(Auth::user()->role === 'admin')
                     <a class="btn btn-outline-primary me-2" href="{{ route('admin.dashboard') }}">
                         Admin
                     </a>
                 @else
                     <a class="btn btn-outline-primary me-2" href="{{ route('front.account.profile') }}">
                         Account
                     </a>
                 @endif

                 <a class="btn btn-outline-primary me-2" href="{{ route('front.account.logout') }}">
                     Logout
                 </a>
                 @endauth

                 @guest
                     <a class="btn btn-outline-primary me-2" href="{{ route('front.account.login') }}">
                         Login
                     </a>
                 @endguest
				<a class="btn btn-primary" href="{{ route('front.account.job.createJob') }}" type="submit">Post a Job</a>
			</div>
		</div>
	</nav>
</header>

@yield('main')

<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title pb-0" id="exampleModalLabel">Change Profile Picture</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="{{ route('front.account.updateProfilePic') }}" method="post" name="profilePicForm" id="profilePicForm" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Profile Image</label>
                <input type="file" class="form-control" id="image"  name="image">
            </div>
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary mx-3">Update</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>

<footer class="bg-dark py-3 bg-2">
 <div class="container">
    <p class="text-center text-white pt-3 fw-bold fs-6">
        © 2026 CareerLynk. Connecting talent with opportunity. All rights reserved.
    </p>
 </div>
</footer>
<script src="{{ asset('assets/js/jquery-3.6.0.min.js')}}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.5.1.3.min.js')}}"></script>
<script src="{{ asset('assets/js/instantpages.5.1.0.min.js')}}"></script>
<script src="{{ asset('assets/js/lazyload.17.6.0.min.js')}}"></script>
{{-- <script src="{{ asset('assets/js/slick.min.js')}}"></script>
<script src="{{ asset('assets/js/lightbox.min.js')}}"></script> --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/Trumbowyg/2.27.3/trumbowyg.min.js"></script>
<script src="{{ asset('assets/js/custom.js')}}"></script>

<script>
  $('.textarea').trumbowyg();
  $.ajax({
    header:{
      'X-CSRF-TOKEN' : $('meta[name = "csrf_token"]').after('content')
    }
  })
</script>

@yield('customJs')

<script type="text/javascript">
  $("#profilePicForm").submit(function(e){
     e.preventDefault();

     var formData = new FormData(this);
     $.ajax({
       url : '{{ route('front.account.updateProfilePic') }}',
       type : 'post',
       data : formData,
       dataType : 'json',
       contentType : false,
       processData : false,
       success : function(response){
          if(response.status == false){
            var errors = response.errors;

            if(errors.image){
                $("#image").addClass('is-invalid')
                .siblings('p')
                .addClass('invalid-feedback')
                .html(errors.image)
            }else{
               $("#image").removeClass('is-invalid')
               .siblings('p')
               .removeClass('invalid-feedback')
               .html('')
            }
          }else{
             $("#image").removeClass('is-invalid')
             .siblings('p')
             .removeClass('invalid-feedback')
             .html('')

             window.location.href = '{{ url()->current() }}';
          }
       }
     })
  })
</script>
</body>
</html>
