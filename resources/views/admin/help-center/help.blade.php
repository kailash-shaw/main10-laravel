@extends('admin.layouts.index')
@section('title')
Help Center
@endsection
@section('inlineCss')

<!-- summernote -->
<link rel="stylesheet" href="{{ asset('AdminLTE') }}/plugins/summernote/summernote-bs4.min.css">
@endsection


@section('pageHeading')
Help Center
@endsection

@section('breadcrumb')
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item"><a href="{{ route('adminDashboard')}}">Home</a></li>
    <li class="breadcrumb-item active">Help</li>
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
            @if(isset($pageInfo))
            {!! Form::model($pageInfo, ['route' => ['help-center.update',
            $pageInfo->id],'method'=>'post','enctype'=>'multipart/form-data' ,'class'=>'row g-1'])
            !!}
            @method('PUT')
            @else
            {!! Form::open(['route'
            =>['help-center.store'],'method'=>'post','enctype'=>'multipart/form-data' ,'class'=>'row
            g-1'])
            !!}
            @endif
            @csrf

            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="help_type">Help Type</label>
                            {!! Form::select('help_type', [1=>'Service Taker',2=>'Service Provider'], null,
                            ['class'=>'form-control','id'=>'help_type']) !!}
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="title">Title</label>
                            {!! Form::text('title', null, ['class'=>'form-control','placeholder'=>'Enter
                            title','id'=>'title']) !!}
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="status">Status</label>
                            {!! Form::select('status', [1=>'Active',2=>'Inactive'], null,
                            ['class'=>'form-control','id'=>'status']) !!}
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="descriptions">Descriptions</label>
                            {!! Form::textarea('descriptions', null,
                            ['class'=>'form-control1','id'=>'descriptions','row'=>15])
                            !!}
                        </div>
                    </div>


                </div>
            </div>
        </div>
        <!-- /.card-body -->
        <div class="card-footer">
            <a href="{{route('help-center.index') }}" class="btn btn-primary btn-dark">Back</a>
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
<!-- Summernote -->
<script src="{{ asset('AdminLTE') }}/plugins/summernote/summernote-bs4.min.js"></script>

<script>
    $( function () {
        // Summernote
        $( '#descriptions' ).summernote()
    } )

</script>
@endsection
