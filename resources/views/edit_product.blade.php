@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-mid-8">
            <div class="card">
                <div class="card-header">{{__('Update Product')}}</div>

                <div class="card-body">
                    <form action="{{route('update.product', $product)}}" method="post" enctype="multipart/form-data">
                        @method('patch')
                        @csrf
                        <div class="form-group">
                            <label>Name</label>
                            <input class="form-control" type="text" name="name" placeholder="Name Product" value="{{$product->name}}">
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <input class="form-control" type="textarea" name="description" placeholder="Description your product" value="{{$product->description}}">
                        </div>

                        <div class="form-group">
                            <label>Price</label>
                            <input class="form-control" type="number" name="price" placeholder="Price" value="{{$product->price}}">
                        </div>

                        <div class="form-group">
                            <label>Stock</label>
                            <input class="form-control" type="number" name="stock" placeholder="Stock" value="{{$product->stock}}">
                        </div>

                        <div class="form-group">
                            <label>Image</label>
                            <input class="form-control" type="file" name="image">
                        </div>

                        <button class="btn btn-primary mt-3" type="submit">Update Product</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection