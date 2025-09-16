@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{__('Cart')}}</div>

                <div class="card-body">
                    @if($errors->any())
                    @foreach ($errors->all() as $error)
                    <p>{{$error}}</p>
                    @endforeach
                    @endif

                    @php
                    $total_price = 0;
                    @endphp

                    <div class="card-group m-auto">
                        @foreach ($carts as $cart)
                        <div class="card m-3" style="width: 14rem">
                            <img class="card-img-top" src="{{url('storage/product/' . $cart->product->image)}}" alt="">
                            <div class="card-body">
                                <h5 class="card-title">{{$cart->product->name}}</h5>
                                <form action="{{route('update.cart', $cart)}}" method="post">
                                    @method('patch')
                                    @csrf
                                    <div class="input-group mb-3">
                                        <input class="form-control m-1" type="number" aria-describedby="basic-addon2" name="amount" value="{{$cart->amount}}">
                                        <div class="input-group-append m-1">
                                            <button class="btn btn-outline-secondary" type="submit">Update Amount</button>
                                        </div>
                                    </div>
                                </form>

                                <form action="{{route('delete.cart', $cart)}}" method="post">
                                    @method('delete')
                                    @csrf
                                    <button class="btn btn-danger" type="submit">Delete</button>
                                </form>
                            </div>
                        </div>
                        @php
                        $total_price += $cart->product->price * $cart->amount;
                        @endphp

                        @endforeach

                    </div>
                    <div class="d-flex flex-column justify-content-end align-items-end">
                        <h5 class="fw-bold">Total : Rp {{$total_price}}</h5>
                        <form action="{{route('checkout')}}" method="post">
                            @csrf
                            <button class="btn btn-primary" type="submit" @if ($carts->isEmpty()) disabled @endif >Checkout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection