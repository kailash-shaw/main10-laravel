@extends('admin.layouts.index')
@section('title')
password changed
@endsection
@section('inlineCss')


@endsection


@section('pageHeading')
Change Password
@endsection

@section('breadcrumb')
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item"><a href="{{ route('adminDashboard')}}">Home</a></li>
    <li class="breadcrumb-item active">change password</li>
</ol>
@endsection


@section('mainContent')
<!-- Small boxes (Stat box) -->
<div class="row">
    <!-- left column -->
    <div class="col-md-12">
        <!-- jquery validation -->
        <div class="card card-primary">
            <div class="card-header">
                {{-- <h3 class="card-title">Quick Example <small>jQuery Validation</small></h3> --}}
            </div>
            <!-- /.card-header -->
            <!-- form start -->
            <form id="adminChangePassword" action="{{ route('adminChangePassword') }}" method="POST">
                @csrf

                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="input-group mb-3">
                                <input type="password" class="form-control" placeholder="New Password" name="password"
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
                            <div class="input-group mb-3">
                                <input type="password" class="form-control" placeholder="Confirm Password"
                                    name="cpassword" value="{{ old('cpassword') }}" id="cpassword">
                                <div class="input-group-append">
                                    <div class="input-group-text">
                                        <span class="fas fa-lock"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    <a href="{{route('adminDashboard') }}" class="btn btn-primary btn-dark">Back</a>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
        <!-- /.card -->
    </div>
    <!--/.col (left) -->
    <!-- right column -->
    <div class="col-md-6">

    </div>
    <!--/.col (right) -->
</div>
<!-- /.row -->
@endsection

@section('footerInlineJs')
<!-- jquery-validation -->
<script src="{{ asset('AdminLTE') }}/plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="{{ asset('AdminLTE') }}/plugins/jquery-validation/additional-methods.min.js"></script>


<script>
    $( function () {
        $.validator.setDefaults( {
            submitHandler: function () {
                $( "#adminChangePassword" ).submit();
            }
        } );
        $( '#adminChangePassword' ).validate( {
            rules: {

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



<script>
    // $( function () {
    //     $.validator.setDefaults( {
    //         submitHandler: function () {
    //             alert( "Form successful submitted!" );
    //         }
    //     } );
    //     $( '#quickForm' ).validate( {
    //         rules: {
    //             email: {
    //                 required: true,
    //                 email: true,
    //             },
    //             password: {
    //                 required: true,
    //                 minlength: 5
    //             },
    //             terms: {
    //                 required: true
    //             },
    //         },
    //         messages: {
    //             email: {
    //                 required: "Please enter a email address",
    //                 email: "Please enter a valid email address"
    //             },
    //             password: {
    //                 required: "Please provide a password",
    //                 minlength: "Your password must be at least 5 characters long"
    //             },
    //             terms: "Please accept our terms"
    //         },
    //         errorElement: 'span',
    //         errorPlacement: function ( error, element ) {
    //             error.addClass( 'invalid-feedback' );
    //             element.closest( '.form-group' ).append( error );
    //         },
    //         highlight: function ( element, errorClass, validClass ) {
    //             $( element ).addClass( 'is-invalid' );
    //         },
    //         unhighlight: function ( element, errorClass, validClass ) {
    //             $( element ).removeClass( 'is-invalid' );
    //         }
    //     } );
    // } );

</script>
@endsection
