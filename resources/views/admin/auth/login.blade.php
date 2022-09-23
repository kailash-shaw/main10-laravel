<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Main10| Log in</title>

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
                @if (Session::has('msg'))
                <p class="login-box-msg text-{{ Session::get('color') }}">{{ Session::get('msg') }}</p>
                @endif
                <p class="login-box-msg">Sign in to start your session</p>

                <form action="{{ route('adminLogin') }}" method="post" id="loginForm">
                    @csrf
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
                        @error('password')
                        <span>{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="row">
                        <div class="col-8">
                            <div class="icheck-primary">
                                <input type="checkbox" id="remember" name="remember">
                                <label for="remember">
                                    Remember Me
                                </label>
                            </div>
                        </div>
                        <!-- /.col -->
                        <div class="col-4">
                            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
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

                {{-- <p class="mb-1">
                    <a href="{{ route('admin.forgetPassword') }}">I forgot my password</a>
                </p>
                <p class="mb-0">
                    <a href="{{ route('adminRegister') }}" class="text-center">Register a new membership</a>
                </p> --}}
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
                    $( "#loginForm" ).submit();
                }
            } );
            $( '#loginForm' ).validate( {
                rules: {
                    email: {
                        required: true,
                        email: true,
                    },
                    password: {
                        required: true,
                        minlength: 5
                    },
                },
                messages: {
                    email: {
                        required: "Please enter a email address",
                        email: "Please enter a valid email address"
                    },
                    password: {
                        required: "Please provide a password",
                        minlength: "Your password must be at least 5 characters long"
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
