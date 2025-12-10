<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel CRUD-APP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    @vite(['resources/css/app.css'])
</head>
<body>
    <div class="bg-dark text-center text-white py-3">
        <h1 class="h2">Laravel CRUD-APP</h1>
    </div>
    
    <div class="container my-4">
        <div class="row">
            <div class="col-12">
                <a href="{{ route('products.create') }}" class="btn btn-dark mb-3">Create Product</a>
                
                @if(Session::has('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ Session::get('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                @if(Session::has('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ Session::get('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <div class="card shadow">
                    <div class="card-header bg-dark text-white text-center">
                        <h5 class="mb-0">Products List</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th scope="col" class="col-1">ID</th>
                                        <th scope="col" class="col-2">Image</th>
                                        <th scope="col" class="col-2">Name</th>
                                        <th scope="col" class="col-1">SKU</th>
                                        <th scope="col" class="col-1">Price</th>
                                        <th scope="col" class="col-1">Status</th>
                                        <th scope="col" class="col-2">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($products->isNotEmpty())
                                        @foreach($products as $product)
                                        <tr>
                                            <td>{{ $product->id }}</td>
                                            <td>
                                                @if($product->image)
                                                    <img src="{{ asset('uploads/images/' . $product->image) }}" 
                                                         alt="{{ $product->name }}" 
                                                         class="img-thumbnail rounded" 
                                                         style="width: 60px; height: 60px; object-fit: cover;">
                                                @else
                                                    <img src="https://placeholder.co/60x60" 
                                                         alt="No image" 
                                                         class="img-thumbnail rounded" 
                                                         style="width: 60px; height: 60px;">
                                                @endif
                                            </td>
                                            <td class="align-middle">{{ Str::limit($product->name, 30) }}</td>
                                            <td class="align-middle">{{ $product->sku }}</td>
                                            <td class="align-middle">${{ number_format($product->price, 2) }}</td>
                                            <td class="align-middle">
                                                @if($product->status == 'Active')
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-danger">Inactive</span>
                                                @endif
                                            </td>
                                            <td class="align-middle">
                                                <div class="btn-group " role="group">
                                                    <a href="{{ route('products.edit', $product->id) }}" 
                                                       class="btn btn-outline-dark btn-sm" 
                                                       title="Edit">
                                                        <i class="bi bi-pencil"></i> <span>Edit</span>
                                                    </a>
                                                    <form action="{{ route('products.destroy', $product->id) }}" 
                                                          method="POST" 
                                                          class="d-inline" 
                                                          onsubmit="return confirm('Delete this product?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete">
                                                            <i class="bi bi-trash"></i> <span>Delete</span>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="7" class="text-center py-4 text-muted">
                                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                                No products found
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" 
            crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
</script>
</body>
</html>
