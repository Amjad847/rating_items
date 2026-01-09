@extends('layout')

@section('title','My Items - ExperienceHub')

@section('content')

<h2 style="text-align:center; margin:40px 0;">My Items</h2>

<div class="products-grid">
    @if($items->isEmpty())
        <div style="text-align:center; width:100%; margin-top:50px;">
            <img src="{{ url('images/empty-box.png') }}" style="width:80px; margin-bottom:20px;">
            <h3>No items yet</h3>
            <p>Start sharing your experiences! Add your first item and let others discover what you love.</p>
            <button id="openAddItemModal" class="add-item-btn" style="margin-top:20px;">Add Your First Item</button>
        </div>
    @endif

   @foreach($items as $item)
<div class="item-card">
    <div class="item-card-header">
        <span class="category-tag">{{ ucfirst($item->category) }}</span>
        <span class="price-tag">${{ $item->price }}</span>
    </div>
    <img class="item-img" src="{{ $item->image }}" alt="{{ $item->title }}">
    <div class="item-content">
        <h3 class="item-title">{{ $item->title }}</h3>
        <p class="item-description">{{ $item->description }}</p>
        <p class="item-experience"><strong>Experience:</strong> {{ $item->experience }}</p>
        <div class="item-footer">
            <span class="author">
                <img src="{{ asset('images/icons/profile.jpg') }}" alt="" class="footer-icon">
                {{ $item->user->name ?? 'Unknown' }}
            </span>
            <span class="date">
                <img src="{{ asset('images/icons/date.png') }}" alt="" class="footer-icon">
                {{ $item->created_at->format('d/m/Y') }}
            </span>
        </div>

        @if(Auth::user()->isAdmin() || $item->user_id === Auth::id())
        <div class="user-actions" style="margin-top:15px;">
            <a href="/items/{{ $item->id }}/edit" class="add-item-btn" style="background:#ffac38;">Update</a>
            <form method="POST" action="/items/{{ $item->id }}" onsubmit="return confirm('Are you sure to delete this item?')">
                @csrf
                @method('DELETE')
                <button type="submit" style="background:#ff6b00; color:white; border:none; padding:10px 15px; border-radius:8px; cursor:pointer;">Delete</button>
            </form>
        </div>
        @endif

    </div>
</div>
@endforeach

</div>



@endsection

