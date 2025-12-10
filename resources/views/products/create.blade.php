<!-- <!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel CRUD-APP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    
  </head>
  <body>
    
    <div class="bg-dark text-center text-white py-3"> 
        <h1 class="h2">Laravel CRUD-APP</h1> 
     </div>
     <div class="container">
        <div class="row">
            <div class="d-flex justify-content-end p-0 mt-3"> <a href="{{route('products.index')}}" class="btn btn-dark"> Back</a></div>
       

            <div class="card p-0 mt-3">
                <div class="card-heading bg-dark text-white">Create Products</div>
                <div class="card-body shadow-lg">
                 <form action="{{route('products.store')}}" method="post"  enctype="multipart/form-data">
                    @csrf
                   <div class="mb-3">
                     <label for="name" class="form-label">Name</label>
                    <input value="{{ old('name')}}" type="text" class="form-control @error('name') is-invalid  @enderror" id="name" name="name" placeholder="name">
                    @error('name')
                    <p class="invalid-feedback">{{$message}}</p>
                     @enderror
                   </div>
                     <div class="mb-3 m-auto">
                     <label for="image" class="form-label">Image</label>
                    <input value="{{ old('image')}}" type="file" class="form-control @error('image') is-invalid  @enderror" id="image" name="image" >
                     @error('image')
                    <p class="invalid-feedback">{{$message}}</p>
                     @enderror
                   </div>
                    <div class="mb-3">
                     <label for="sku" class="form-label">SKU</label>
                    <input value="{{ old('sku')}}" type="text" class="form-control @error('sku') is-invalid  @enderror" id="sku" name="sku" placeholder="SKU">
                    @error('sku')
                    <p class="invalid-feedback">{{$message}}</p>
                     @enderror
                   </div>
                   <div class="mb-3">
                     <label for="price" class="form-label">Price</label>
                    <input value="{{ old('price')}}" type="text" class="form-control @error('price') is-invalid  @enderror" id="price" name="price" placeholder="Price">
                     @error('price')
                    <p class="invalid-feedback">{{$message}}</p>
                     @enderror
                   </div>
                    <div class="mb-3">
                     <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                   </div>
                   <button class="btn btn-dark">Submit</button>
                 </form>
                </div>
            </div>
        </div>
     </div>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
  </body>
</html>
 -->


 <!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel CRUD-APP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65"
          crossorigin="anonymous">
</head>
<body>

<div class="bg-dark text-center text-white py-3">
    <h1 class="h2 mb-0">Laravel CRUD-APP</h1>
</div>

<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
                    &larr; Back
                </a>
                <span class="fw-semibold">Create Product</span>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Create Product</h5>
                </div>

                <div class="card-body">
                    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                placeholder="Name"
                                value="{{ old('name') }}"
                                class="form-control @error('name') is-invalid @enderror">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Image</label>
                            <input
                                type="file"
                                id="image"
                                name="image"
                                class="form-control @error('image') is-invalid @enderror">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <label for="sku" class="form-label">SKU</label>
                                <input
                                    type="text"
                                    id="sku"
                                    name="sku"
                                    placeholder="SKU"
                                    value="{{ old('sku') }}"
                                    class="form-control @error('sku') is-invalid @enderror">
                                @error('sku')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6 mb-3">
                                <label for="price" class="form-label">Price</label>
                                <input
                                    type="text"
                                    id="price"
                                    name="price"
                                    placeholder="Price"
                                    value="{{ old('price') }}"
                                    class="form-control @error('price') is-invalid @enderror">
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status" class="form-select">
                                <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                                <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-dark">
                                Submit
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4"
        crossorigin="anonymous"></script>
</body>
</html>
