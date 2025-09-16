@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{__('Create Product')}}</div>

                <div class="card-body">
                    <form action="{{route('store.product')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label>Name</label>
                            <input class="form-control" type="text" name="name" placeholder="Name Product">
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <input class="form-control" type="textarea" name="description" placeholder="Description">
                        </div>

                        <div class="form-group">
                            <label>Price</label>
                            <input class="form-control" type="number" name="price" placeholder="Price">
                        </div>

                        <div class="form-group">
                            <label>Stock</label>
                            <input class="form-control" type="number" name="stock" placeholder="Stock">
                        </div>

                        <div class="form-group">
                            <label>Image</label>
                            <input class="form-control" type="file" name="image">
                        </div>

                        <button class="btn btn-primary mt-3" type="submit">Submit Product</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection