<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Main10| Registration</title>

    @include('admin.auth.layout.header')
</head>

<body class="hold-transition login-page">
    <div class="login-box">
        <!-- /.login-logo -->
        <div class="card card-outline card-primary">
            <div class="card-header text-center">
                <a href="{{url('/')}}" class="h1"><b>Main</b>10</a>
            </div>
            <div class="card-body">
                <p class="login-box-msg">Sign up to start your session</p>

                <form action="{{ route('adminRegister') }}" method="post" id="registerForm">
                    @csrf
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" placeholder="first name" name="first_name"
                            id="first_name" value="{{ old('first_name') }}">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                        @error('first_name')
                        <span>{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" placeholder="last name" name="last_name" id="last_name"
                            value="{{ old('last_name') }}">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                        @error('last_name')
                        <span>{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="input-group mb-3">
                        <input type="email" class="form-control" placeholder="Email" name="email" id="email"
                            value="{{ old('email') }}">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                        @error('email')
                        <span>{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="input-group mb-3">
                        <input type="password" class="form-control" placeholder="Password" name="password"
                            value="{{ old('password') }}" id="password">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>
                    <div class="input-group mb-3">
                        <input type="password" class="form-control" placeholder="Confirm Password" name="cpassword"
                            value="{{ old('cpassword') }}" id="cpassword">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">

                        <!-- /.col -->
                        <div class="col-4">
                            <button type="submit" class="btn btn-primary btn-block">Sign Up</button>
                        </div>
                        <!-- /.col -->
                    </div>
                </form>

                {{-- <div class="social-auth-links text-center mt-2 mb-3">
                    <a href="#" class="btn btn-block btn-primary">
                        <i class="fab fa-facebook mr-2"></i> Sign in using Facebook
                    </a>
                    <a href="#" class="btn btn-block btn-danger">
                        <i class="fab fa-google-plus mr-2"></i> Sign in using Google+
                    </a>
                </div> --}}
                <!-- /.social-auth-links -->

                <p class="mb-1">
                    <a href="{{ route('admin.forgetPassword') }}">I forgot my password</a>
                    <a href="{{ route('adminLogin') }}" class="ml-5 text-center">Sign In</a>
                </p>
                <p class="mb-0">
                </p>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
    <!-- /.login-box -->
    @include('admin.auth.layout.footer')
    <!-- Page specific script -->
    <script>
        $( function () {
            $.validator.setDefaults( {
                submitHandler: function () {
                    $( "#registerForm" ).submit();
                }
            } );
            $( '#registerForm' ).validate( {
                rules: {
                    email: {
                        required: true,
                        email: true,
                    },
                    password: {
                        required: true,
                        minlength: 8
                    },
                    cpassword: {
                        required: true,
                        minlength: 8,
                        equalTo: "#password"
                    },
                },
                messages: {
                    email: {
                        required: "Please enter a email address",
                        email: "Please enter a valid email address"
                    },
                    password: {
                        required: "Please provide a password",
                        minlength: "Your password must be at least 8 characters long"
                    },
                    cpassword: {
                        required: "Please provide a confirm password",
                        minlength: "Your confirm password must be at least 8 characters long.",
                        equalTo: "The confirm password should be the same as password."
                    }
                },
                errorElement: 'span',
                errorPlacement: function ( error, element ) {
                    error.addClass( 'invalid-feedback' );
                    element.closest( '.input-group' ).append( error );
                },
                highlight: function ( element, errorClass, validClass ) {
                    $( element ).addClass( 'is-invalid' );
                },
                unhighlight: function ( element, errorClass, validClass ) {
                    $( element ).removeClass( 'is-invalid' );
                }
            } );
        } );

    </script>

</body>

</html>
