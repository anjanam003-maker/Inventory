@extends('layout.app')

@section('title', 'Inventory and Billing')

@section('content')
    <form method="POST" action="/product/update/{{$product->id}}">
        @csrf
        @method('PUT') 
        
        @if ($errors->all())
            <ul>
                @foreach ($errors->all() as $error)
                    <li style="color:red">{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name',$product->name) }}">
        </div>

        <div class="form-group">
            <label>Price</label>
            <input type="number" name="price" value="{{ old('price',$product->price) }}">
        </div>

        <div class="form-group">
            <label>Quantity</label>
            <input type="number" name="quantity" value="{{ old('quantity',$product->quantity) }}">
        </div>

        <div class="form-group">
            <label>Discount</label>
            <input type="number" name="discount" value="{{ old('discount',$product->discount) }}">
        </div>

        <button value="submit">Update</button>
    </form>
@endsection