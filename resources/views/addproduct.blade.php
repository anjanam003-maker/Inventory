@extends('layout.app')

@section('title', 'Inventory and Billing')

@section('content')
<div class="page-wrapper">
    <form method="POST" action="/product/save">
        @csrf
        
        @if ($errors->all())
            <ul>
                @foreach ($errors->all() as $error)
                    <li style="color:red">{{ $error }}</li>
                @endforeach
            </ul>
        @endif 

        <div class="form-group">
            <label>Name</label><br>
            <input type="text" name="name" ><br><br>
        </div>

        <div class="form-group">
            <label>Price</label><br>
            <input type="number" name="price" ><br><br>
        </div>

        <div class="form-group">
            <label>Quantity</label><br>
            <input type="number" name="quantity"><br><br>
        </div>

        <div class="form-group">
            <label>Discount</label><br>
            <input type="number" name="discount"><br><br>
        </div>


        <button value="submit">Save</button>
    </form>
</div>
@endsection