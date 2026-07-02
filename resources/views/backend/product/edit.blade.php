@extends('backend.layouts.master')

@section('main-content')
<style>
body {font-family: Arial;}

/* Style the tab */
.tab {
  overflow: hidden;
  border: 1px solid #ccc;
  background-color: #f1f1f1;
}

/* Style the buttons inside the tab */
.tab button {
  background-color: inherit;
  float: left;
  border: none;
  outline: none;
  cursor: pointer;
  padding: 14px 16px;
  transition: 0.3s;
  font-size: 17px;
}

/* Change background color of buttons on hover */
.tab button:hover {
  background-color: #ddd;
}

/* Create an active/current tablink class */
.tab button.active {
  background-color: #ccc;
}

/* Style the tab content */
.tabcontent {
  display: none;
  padding: 6px 12px;
  border: 1px solid #ccc;
  border-top: none;
}
</style>
<!-- DataTales Example -->
<div class="card shadow mb-4">
<div class="tab">
  <button class="tablinks" <?php if( !empty($tabName) && $tabName == 'edit')   {?>   id="defaultOpen" <?php }?> onclick="opentab(event, 'edit')"    >Edit Product {{ $tabName}}</button>
  <button class="tablinks"  <?php if( !empty($tabName) && $tabName == 'gallery')   {?>   id="defaultOpen" <?php }?>
  onclick="opentab(event, 'gallery')">Gallery {{ $tabName}}</button>
  <button class="tablinks" <?php if( !empty($tabName) && $tabName == 'size')   {?>   id="defaultOpen" <?php }?>  onclick="opentab(event, 'size')">Sizes {{ $tabName}}</button>
  
</div>

<div id="edit" class="tabcontent">
<form method="post" action="{{route('admin.product.update',$product->id)}}" enctype="multipart/form-data">
        @csrf 
        @method('PATCH')
        <div class="form-group">
          <label for="inputTitle" class="col-form-label">Title <span class="text-danger">*</span></label>
          <input id="inputTitle" type="text" name="title" placeholder="Enter title"  value="{{$product->title}}" class="form-control">
          @error('title')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="summary" class="col-form-label">Summary <span class="text-danger">*</span></label>
          <textarea class="form-control" id="summary" name="summary">{{ urldecode(urldecode(urldecode($product['summary'])))}}</textarea>
          @error('summary')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="description" class="col-form-label">Description</label>
          <textarea class="form-control" id="description" name="description">{{ urldecode(urldecode(urldecode($product['description'])))}}</textarea>
          @error('description')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		<div class="form-group">
          <label for="description" class="col-form-label">specification</label>
          <textarea class="form-control" id="specification" name="specification">{{ urldecode(urldecode(urldecode($product['specification'])))}}</textarea>
          @error('specification')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>


        <div class="form-group">
          <label for="is_featured">Is Featured</label><br>
          <input type="checkbox" name='is_featured' id='is_featured' value='1' {{(($product->is_featured)? 'checked':'')}}> Yes                        
        </div>
		
		
		
		
		
		
		
		
              {{-- {{$categories}} --}}

        <div class="form-group">
          <label for="cat_id">Category <span class="text-danger">*</span></label>
          <select name="cat_id" id="cat_id" class="form-control">
              <option value="">--Select any category--</option>
              @foreach($categories as $key=>$cat_data)
                  <option value='{{$cat_data->id}}' {{(($product->cat_id==$cat_data->id)? 'selected' : '')}}>{{$cat_data->title}}</option>
              @endforeach
          </select>
        </div>
		
		
		<div class="form-group">
          <label for="brand_id">Brand</label>
          <select name="brand_id" class="form-control">
              <option value="">--Select Brand--</option>
             @foreach($brands as $brand)
              <option value="{{$brand->id}}" {{(($product->brand_id==$brand->id)? 'selected':'')}}>{{$brand->title}}</option>
             @endforeach
          </select>
        </div>
		<div class="form-group">
          <label for="brand_id">Disease</label>
          {{-- {{$diseases}} --}}

          <select name="disease[]" data-live-search="true" class="form-control selectpicker" multiple>
              <option value="">--Select Disease--</option>
             @foreach($diseases as $disease)
              <option value="{{$disease->id}}" @if($disease->status == 1)  selected="selected" @endif>{{$disease->title}}</option>
             @endforeach
          </select>
        </div>
		
		
		
		
        @php 
          $sub_cat_info=DB::table('categories')->select('title')->where('id',$product->child_cat_id)->get();
        // dd($sub_cat_info);

        @endphp
        {{-- {{$product->child_cat_id}} --}}
        <div class="form-group {{(($product->child_cat_id)? '' : 'd-none')}}" id="child_cat_div">
          <label for="child_cat_id">Sub Category</label>
          <select name="child_cat_id" id="child_cat_id" class="form-control">
              <option value="">--Select any sub category--</option>
              
          </select>
        </div>

        <div class="form-group">
          <label for="price" class="col-form-label">Price(INR) <span class="text-danger">*</span></label>
          <input id="price" type="number" name="price" placeholder="Enter price"  value="{{$product->price}}" class="form-control">
          @error('price')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		<div class="form-group">
          <label for="price" class="col-form-label">Sale Price(INR) <span class="text-danger">*</span></label>
          <input id="price" type="number" name="sale_price" placeholder="Enter price"  value="{{$product->sale_price}}" class="form-control">
          @error('sale_price')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		<div class="form-group">
          <label for="price" class="col-form-label">HSN Code<span class="text-danger">*</span></label>
          <input id="price" type="number" name="hsn_code" placeholder="Enter HSN Code"  value="{{$product->hsn_code}}" class="form-control">
          @error('hsn_code')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		<div class="form-group">
          <label for="price" class="col-form-label">SIZE<span class="text-danger">*</span></label>
          <input id="price" type="text" name="size" placeholder="Enter size "  value="{{$product->size}}" class="form-control">
          @error('size')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="price" class="col-form-label">WEIGHT<span class="text-danger">*</span> (0.001 = 1gm)</label>
          <input id="price" type="text" name="weight" placeholder="Enter Weight"  value="{{$product->weight}}" class="form-control">
          @error('weight')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		
        <div class="form-group">
          <label for="discount" class="col-form-label">Tax(%)</label>
          <input id="discount" type="number" name="tax"  placeholder="Enter discount"  value="{{$product->tax}}" class="form-control">
          @error('tax')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
        
        

       

        <div class="form-group">
          <label for="stock">Quantity <span class="text-danger">*</span></label>
          <input id="quantity" type="number" name="stock" min="0" placeholder="Enter quantity"  value="{{$product->stock}}" class="form-control">
          @error('stock')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		<div class="form-group">
          <label for="stock">Sort Order </label>
          <input id="sort_order" type="number" name="sort_order" min="0" placeholder="Enter Order"  value="{{$product->sort_order}}" class="form-control">
          @error('sort_order')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
        <div class="form-group">
          <label for="inputPhoto" class="col-form-label">Photo <span class="text-danger">*</span>(Size:600X600)</label>
          <div class="input-group">
              
          <input  type="file" id="thumbnail" class="form-control-file" type="text" name="photo" value="{{$product->photo}}">
        </div>
        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
          @error('photo')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
        
        <div class="form-group">
          <label for="status" class="col-form-label">Status <span class="text-danger">*</span></label>
          <select name="status" class="form-control">
            <option value="active" {{(($product->status=='active')? 'selected' : '')}}>Active</option>
            <option value="inactive" {{(($product->status=='inactive')? 'selected' : '')}}>Inactive</option>
        </select>
          @error('status')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
        <div class="form-group mb-3">
           <button class="btn btn-success" type="submit">Update</button>
        </div>
      </form>
    </div>

<div id="gallery" class="tabcontent">
 
     <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary float-left">Product Gallery Lists</h6>
      <a href="#" class="btn btn-primary btn-sm float-right" type="button"  data-toggle="modal" data-target="#exampleModal"><i class="fas fa-plus"></i> Add Gallery</a>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        @if(count($gallery)>0)
        <table class="table table-bordered" id="product-dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>S.N.</th>
              <th>Title</th>
              <th>Alt</th>
              <th>Image</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
           
            @foreach($gallery as $key=>$image)   
              
                <tr>
                    <td>{{ $key+1}}</td>
                    <td>{{$image->title}}</td>
                    <td>{{$image->alt}}</td>
                    <td><img src="{{ asset('images/product/gallery'.'/'.$image->image) }}" style="width:100px;" class="img-fluid "></td>
					<td>
                        
                    <form method="POST" action="{{route('admin.gallery.destroy',[$image->id])}}">
                      @csrf 
                      @method('delete')
                          <button class="btn btn-danger btn-sm dltBtn" data-id={{$image->id}}  data-toggle="tooltip" data-placement="bottom" title="Delete">Delete</button>
                        </form>
                    </td>
                   
                </tr>  
            @endforeach
          </tbody>
        </table>
        
        @else
          <h6 class="text-center">No Gallery found!!! Please create Gallery</h6>
        @endif
      </div>
    </div>
</div>
</div>




<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" >
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add Image</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
	   <form action="{{ route('admin.gallery.store')}}" method="POST" enctype="multipart/form-data">
	   @csrf
      <div class="modal-body">
		<input type="hidden" name="product_id" value="{{ $product_id}}">
	  
			<div class="form-group">
		   <div class="row"> 
			   <div class="col-lg-4">
					<label class="form-group">Title</label>
			   </div>
			   <div class="col-lg-8">
					<input type="text" name="title" class="form-control">
			   </div>
		   </div>
		   </div>
		   <div class="form-group">
		   <div class="row">
				<div class="col-lg-4">
					 <label class="form-group">Alt</label>
			   </div>
			   <div class="col-lg-8">
					<input type="text" name="alt" class="form-control">
			   </div>
		   </div>
		   </div>
		   <div class="form-group">
		   <div class="row">
		   
				<div class="col-lg-4">
					<label class="form-group">Image 600x600</label>
			   </div>
			   <div class="col-lg-8">
					<input type="file" name="image" class="form-control-file">
			   </div>
		   </div>
		   </div>
	  
	   
	   
	   
      </div>
      <div class="modal-footer">
       
        <button type="submit" class="btn btn-primary">Save changes</button>
      </div>
	   </form>
    </div>
  </div>
</div>



<div id="size" class="tabcontent">
<div class="container">
	<div class="size-form">
			<form action="{{ route('admin.size_variant.store')}}" method="POST">
			@csrf
			<input type="hidden" name="product_id" value="{{ $product_id}}">
				<div class="row">
					<div class="col-md-3">
						<div> 
							<label>Size</label>
						</div>
						<div>
							<input class="form-control" type="text" placeholder="Enter Size" name="size")>
						</div>
					</div>
					<div class="col-md-3">
						<div> 
							<label>Weight (0.001 = 1gm)</label>
						</div>
						<div>
							<input class="form-control" type="text" placeholder="Enter weight" name="weight">
						</div>
					</div>
				<div class="col-md-3">
						<div> 
							<label>Price</label>
						</div>
						<div>
							<input class="form-control" type="text" placeholder="Enter Title" name="price">
						</div>
				</div>
        
				<div class="col-md-3">
						<div> 
							<label>Sale Price</label>
						</div>
						<div>
							<input class="form-control" type="text" placeholder="Enter Title" name="sale_price">
						</div>
				</div>
				<div class="col-md-3">
						<div> 
							<label>Image</label>
						</div>
						<div>
							<select  class="form-control" name="image">
							<option value="">-- Please Select Image --</option>
								@foreach($gallery as $image)
									<option value="{{ $image->id}}">{{ $image->title}} </option>
								@endforeach
							</select>
						</div>
				</div>
				<div class="col-md-3">
						<div> 
							<label>Stock</label>
						</div>
						<div>
							<input class="form-control" type="text" placeholder="Enter Title" name="stock">
						</div>
				</div>
				
				</div>
				<div class="row">
					<div class="col-md-12">
						<button type="submit" style="float: right; background-color: #4d6f28;" >Submit</button>
					</div >
				</div>
			</form>
	</div>
</div>
  <div class="card shadow mb-4">
    
    <div class="card-body">
      <div class="table-responsive">
        @if(count($sizes)>0)
        <table class="table table-bordered" id="product-dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>S.N.</th>
              <th>Weight</th>
              <th>Price</th>
              <th>Sale Price</th>
              <th>Image</th>
              <th>Stock</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
           
            @foreach($sizes as $key=>$size)   
              
                <tr>
                    <td>{{$key+1}}</td>
                    <td>{{$size->weight}}</td>
                    <td>{{$size->sale_price}}</td>
                    <td>{{$size->price}}</td>
                    <td>{{$size->price}}</td>
                    <td>
					@if($size->image)
						@php
							$image=DB::table('gallery')->find($size->image);
              
						@endphp
            @if($image)
            <img src="{{ asset('images/product/gallery'.'/'.$image->image) }}" style="width:100px;" class="img-fluid ">
            @endif
					@endif
					</td>
					<td>{{$size->stock}}</td>
					<td>
                        
                    <form method="POST" action="{{route('admin.size_variant.destroy',[$size->id])}}">
                      @csrf 
                      @method('delete')
                          <button class="btn btn-danger btn-sm dltBtn" data-id={{$size->id}}  data-toggle="tooltip" data-placement="bottom" title="Delete">Delete</button>
                    </form>
                    </td>
                   
                </tr>  
            @endforeach
          </tbody>
        </table>
        
        @else
          <h6 class="text-center">No Size found!!! Please create Size</h6>
        @endif
      </div>
    </div>

</div>
</div>
  
 
  
</div>
@push('styles')

<link rel="stylesheet" href="{{asset('backend/summernote/summernote.min.css')}}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />
@endpush
@push('scripts')

<script src="{{asset('backend/summernote/summernote.min.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>
<script>
  

    $(document).ready(function() {
    $('#summary').summernote({
      placeholder: "Write short description.....",
        tabsize: 2,
        height: 150
    });
    });
	$(document).ready(function() {
      $('#specification').summernote({
        placeholder: "Write short specification.....",
          tabsize: 2,
          height: 100
      });
    });
    $(document).ready(function() {
      $('#description').summernote({
        placeholder: "Write detail Description.....",
          tabsize: 2,
          height: 150
      });
    });
</script>

<script>
  var  child_cat_id='{{$product->child_cat_id}}';
        // alert(child_cat_id);
        $('#cat_id').change(function(){
            var cat_id=$(this).val();

            if(cat_id !=null){
                // ajax call
                $.ajax({
                    // url:"admin/category/"+cat_id+"/child",
                    url:"{{ url('admin/category/')  }}/"+cat_id+"/child",
                    type:"POST",
                    data:{
                        _token:"{{csrf_token()}}"
                    },
                    success:function(response){
                        if(typeof(response)!='object'){
                            response=$.parseJSON(response);
                        }
                        var html_option="<option value=''>--Select any one--</option>";
                        if(response.status){
                            var data=response.data;
                            if(response.data){
                                $('#child_cat_div').removeClass('d-none');
                                $.each(data,function(id,title){
                                    html_option += "<option value='"+id+"' "+(child_cat_id==id ? 'selected ' : '')+">"+title+"</option>";
                                });
                            }
                            else{
                                console.log('no response data');
                            }
                        }
                        else{
                            $('#child_cat_div').addClass('d-none');
                        }
                        $('#child_cat_id').html(html_option);

                    }
                });
            }
            else{

            }

        });
        if(child_cat_id!=null){
            $('#cat_id').change();
        }
</script>

<script>
   document.getElementById("defaultOpen").click();
  function opentab(evt, tabname) {
    var i, tabcontent, tablinks;
    tabcontent = document.getElementsByClassName("tabcontent");
    for (i = 0; i < tabcontent.length; i++) {
      tabcontent[i].style.display = "none";
    }
    tablinks = document.getElementsByClassName("tablinks");
    for (i = 0; i < tablinks.length; i++) {
      tablinks[i].className = tablinks[i].className.replace(" active", "");
    }
    document.getElementById(tabname).style.display = "block";
    evt.currentTarget.className += " active";
  }
</script>
<script>
  
  $(document).ready(function () {
    $('#summary').summernote({
      placeholder: "Write short description.....",
      tabsize: 2,
      height: 150
    });
  });

  $(document).ready(function () {
    $('#quote').summernote({
      placeholder: "Write short Quote.....",
      tabsize: 2,
      height: 100
    });
  });
  $(document).ready(function () {
    $('#description').summernote({
      placeholder: "Write detail description.....",
      tabsize: 2,
      height: 150
    });
  });
</script>
@endpush
@endsection

@push('styles')




@endpush