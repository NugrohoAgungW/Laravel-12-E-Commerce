@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-mid-8">
            @if (Auth::check() && Auth::user()->is_admin)
            <div class="d-flex justify-content-end mb-3">
                <form action="{{route('create.product')}}" method="get">
                    @csrf
                    <button class="btn btn-primary" type="submit">Add Product</button>
                </form>
            </div>
            @endif
            <div class="card">
                <div class="card-header">{{__('Products')}}</div>

                <div class="card-group m-auto">
                    @foreach ($products as $product)
                    <div class="card m-3" style="width: 18rem">
                        <img class="card-img-top" src="{{ url('storage/product/' . $product->image) }}" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">{{$product->name}}</h5>

                            <form action="{{route('show.product', $product)}}" method="get">
                                @csrf
                                <button type="submit" class="btn btn-primary">Show Detail</button>
                            </form>

                            @if (Auth::check() && Auth::user()->is_admin)
                            <form action="{{route('delete.product', $product)}}" method="post">
                                @method('delete')
                                @csrf
                                <button type="submit" class="btn btn-danger mt-2">Delete Product</button>
                            </form>
                            @endif

                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@endsection