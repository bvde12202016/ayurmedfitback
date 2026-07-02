@extends('backend.layouts.master')

@section('main-content')

<div class="card">
    <h5 class="card-header">Upload a  CSV file</h5>
    
    <div class="card-body">

        <form action="{{ route('admin.product.process_upload_csv') }}" method="post" enctype="multipart/form-data" >
        @csrf 
        <label for="upload">upload only csv file</label>
        <input type="file" class="form-controller" name="product_file">
        <input class="form-controller" value="Upload" type="submit">
        </form>

    </div>
</div>



@endsection





