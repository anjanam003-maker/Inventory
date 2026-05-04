
@extends('layout.app')

@section('title', 'view')

@section('content')

<div class="container">
    <div class="top-bar">
        <a href="/product/add" class="btn-add">Add product</a>
    </div>

    <form method="GET" action="/product">
        <div class="search-box">
            <input type="text" name="search" placeholder="Search product..." value="{{ $search ?? '' }}">

             <select name="status">
                <option value="all" {{ $status == 'all' ? 'selected' : '' }}>All</option>
                <option value="out_of_stock" {{ $status == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                <option value="low_stock" {{ $status == 'low_stock' ? 'selected' : '' }}>Low Stock</option>
                <option value="in_stock" {{ $status == 'in_stock' ? 'selected' : '' }}>In Stock</option>
            </select>

            <button type="submit">Search</button>
        </div>
    </form>
    @if (session('success'))
        <span>{{ session('success') }}</span>
    @endif

    @if (session('error'))
        <span>{{ session('error') }}</span>
    @endif

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Discount</th>
                <th>Final price</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($product as $products)

            <tr>
                <td>{{ $products->name }}</td>
                <td>₹{{ $products->price }}</td>
                <td>{{ $products->quantity }}</td>
                <td>{{ $products->discount }}%</td>
                <td>₹{{ $products->final_price }}</td>
                <td>
                    <a href="/product/{{$products->id}}/edit"><button value="submit">Edit</button></a>

                    <form action="/product/{{ $products->id }}/delete" method="POST" onsubmit="return confirm('Are you sure')" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>

            </tr>

            @endforeach
            
        </tbody>
    </table>
    <div class="pagination">
        {{ $product->appends(request()->query())->links() }}
    </div>
</div>

@endsection
