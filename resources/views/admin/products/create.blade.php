@extends('admin.layouts.app')
@section('title', 'Products')


@section('content')

<section class="content-header">                    
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Add New Product</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{route('product.index')}}" class="btn reset-btn">Back</a>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <form action="{{ route('product.store') }}" method="post">
        @csrf
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-3">
                    <div class="card-body">                             
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="name">Product Name</label>
                                    <input type="text" value="{{ old('name') }}" name="name" id="name" 
                                        class="form-control @error('name') is-invalid @enderror" autocomplete="off" placeholder="Product Name...">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror    
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="description">Description</label>
                                    <textarea type="text" value="{{ old('description') }}" name="description" id="description" class="form-control @error('description') is-invalid @enderror" autocomplete="off"  rows="4" placeholder="Description"></textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>                 
                        </div>
                    </div>                                                                        
                </div>

                {{-- Hidden Input --}}
                <input type="hidden" name="image_id" id="image_id" value="">

                <div class="card mb-3">
                    <div class="card-body">
                        <h2 class="h4 mb-3">Media</h2>                              
                        <div id="image" class="dropzone dz-clickable">
                            <div class="dz-message needsclick">    
                                <br>Drop files here or click to upload.<br><br>                                            
                            </div>
                        </div>
                    </div>                                                                        
                        <small style="font-size: 0.7rem;" class="my-2 mx-3">Image size must be 310px*180px</small>
                </div>
                <div class="card mb-3">
                    <div class="card-body">
                        <h2 class="h4 mb-3">Pricing & Inventory</h2>                                
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="price">Price</label>
                                    <input autocomplete="off" type="text" value="{{ old('price') }}" name="price" id="price" class="form-control @error('price') is-invalid @enderror" placeholder="Price">  
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror  
                                </div>
                            </div><div class="col-md-12 mb-3">
                                <label for="stock">Stock Qty</label>
                                <input autocomplete="off" type="number" min="0" value="{{ old('stock') }}" name="stock" id="stock" class="form-control  @error('stock') is-invalid @enderror" placeholder="Qty">  
                                @error('stock')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror  
                            </div>
                            <div class="mb-3">
                                <label for="sku">SKU (Stock Keeping Unit)</label>
                                <input autocomplete="off" type="text" name="sku" value="{{ old('sku') }}" id="sku"
                                     class="form-control  @error('sku') is-invalid @enderror" placeholder="sku">  
                                @error('sku')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                            </div>
                        </div>
                    </div>                                                                        
                </div>
            </div>
            <div class="col-md-4">
                <div class="card mb-3">
                    <div class="card-body"> 
                        <h2 class="h4 mb-3">Product status</h2>
                        <div class="mb-3">
                            <select name="status" id="status" class="form-control" 
                                style="appearance: auto; -webkit-appearance: auto;">
                                <option value="1">Active</option>
                                <option value="0">Block</option>
                            </select>
                        </div>
                    </div>
                </div> 
                <div class="card">
                    <div class="card-body"> 
                        <h2 class="h4  mb-3">Product category</h2>
                        <div class="mb-3">
                            <select name="category" id="category" class="form-control" 
                                style="appearance: auto; -webkit-appearance: auto;">
                                <option value="Electronics">Electronics</option>
                                <option value="Mobiles">Mobiles</option>
                                <option value="Cloth">Cloth</option>
                                <option value="Shoes">Shoes</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card mb-3">
                    <div class="card-body"> 
                        <h2 class="h4 mb-3">Featured product</h2>
                        <div class="mb-3">
                            <select name="is_featured" id="is_featured" class="form-control" 
                                style="appearance: auto; -webkit-appearance: auto;">
                                <option value="0">No</option>
                                <option value="1">Yes</option>                                                
                            </select>
                        </div>
                    </div>
                </div>                                 
            </div>
        </div>
        
        <div class="pb-5 pt-3">
            <button type="submit" class="btn btn-primary">Create</button>
            <a href="{{route('product.index')}}" class="btn btn-outline-dark ml-3">Cancel</a>
        </div>
        </form>
    </div>
</section>

@endsection

@section('customJs')
<script>

{{--********** Image Upload DropZone JS ********************--}} 

Dropzone.autoDiscover = false;              {{--this dropzone code was copypasted by dropzone.dev web--}}
const dropzone = $('#image').dropzone({

    init: function() {
        this.on('addedfile', function(file) {     {{--we add js/css cdn link in app blade  for dropzone--}}
            if (this.files.length > 4) {
                    this.removeFile(this.files[0]);
            }
        });
    },
    url: "{{ route('product.uploadImage') }}",
    maxFiles: 4,
    paramName: 'image',
    addRemoveLinks: true,
    acceptedFiles: "image/jpeg,image/png,image/gif",
    headers: {
        'X-CSRF-TOKEN' : $('meta[name="csrf-token"]').attr('content')
    }, 
    success : function(file, response) {

        // store image_id on the file object itself
        file.image_id = response.image_id;

        let existing = $('#image_id').val();            //append each image_id as comma separated
        $('#image_id').val(existing ? existing + ',' + response.image_id : response.image_id);
    },
    removedfile: function(file) {
        // only call delete if image was successfully uploaded
        if (file.image_id) {
            $.ajax({
                url: '{{ route("product.deleteImage") }}',
                method: 'DELETE',
                data: { image_id: file.image_id },
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    // also remove image_id from hidden input
                    let ids = $('#image_id').val().split(',').filter(id => id != file.image_id);
                    $('#image_id').val(ids.join(','));
                },
                error: function() {
                    console.log('Failed to delete image.');
                }
            });
        }
        // remove dropzone preview element
        file.previewElement.remove();
        }
    });
</script>
@endsection
