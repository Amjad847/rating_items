<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ url('css/style.css') }}">
    <title>@yield('title')</title>
</head>

<body class="home-page">


<header class="head">
    <div class="title">
        <div class="letterE">E &nbsp;</div>
        &nbsp;Experience<span style="color:#ffac38;">Hub</span>
    </div>

    <div class="login">
        @guest
            <a href="{{ route('login') }}">Sign in</a>
        @endguest

        @auth
            <button type="button" id="openAddItemModal" class="add-item-btn">
                + Add Item
            </button>

            <span class="username">{{ Auth::user()->name }}</span>

            <span class="user-icon" id="logoutIcon" style="cursor:pointer;">
                <img style="width:25px;height:25px;" src="{{ asset('images/icons/exit.jpg') }}" >
            </span>

           

     <form id="logoutForm" method="POST" action="{{ route('logout') }}" style="display:none;">
                @csrf
            </form>

 @if(!request()->is('items'))
            
    <a href="/items" class="add-item-btn my-items-btn">My Items</a>@endif

        @endauth
    </div>
</header>


@yield('content')
<div id="addItemModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Add New Item</h2>
        <form id="addItemForm" method="POST" action="/items">
            @csrf
            <div class="form-group">
                <label>Title *</label>
                <input type="text" name="title" placeholder="What's the item called?" required>
            </div>

            <div class="form-group">
                <label>Category *</label>
                <select name="category" required>
                    <option value="">Select category</option>
                    <option value="electronics">Electronics</option>
                    <option value="fashion">Fashion</option>
                    <option value="home">Home & Living</option>
                    <option value="sports">Sports</option>
                    <option value="books">Books</option>
                    <option value="arts">Art & Crafts</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <div class="form-group">
                <label>Price ($) *</label>
                <input type="number" step="0.01" name="price" value="0.00" required>
            </div>

            <div class="form-group">
                <label>Short Description *</label>
                <textarea name="description" placeholder="Brief description of the item" required></textarea>
            </div>

            <div class="form-group">
                <label>Your Experience *</label>
                <textarea name="experience" placeholder="Share your personal experience..." required></textarea>
            </div>

            <div class="form-group">
                <label>Image URL</label>
                <input type="url" name="image" placeholder="https://example.com/image.jpg" required>
            </div>

            <div class="form-group">
                <label>Your First Name *</label>
                <input type="text" name="firstname" placeholder="First name" required>
            </div>

            <div class="form-group">
                <label>Your Last Name *</label>
                <input type="text" name="lastname" placeholder="Last name" required>
            </div>

            <div class="form-actions">
                <button type="button" id="cancelAddItem">Cancel</button>
                <button type="submit">Add Item</button>
            </div>
        </form>
    </div>
</div>


<script>
const logoutIcon = document.getElementById('logoutIcon');
if (logoutIcon) {
    logoutIcon.addEventListener('click', () => {
        document.getElementById('logoutForm').submit();
    });
}
</script>

<script>
const addItemModal = document.getElementById('addItemModal');
const openAddItemBtn = document.getElementById('openAddItemModal');
const closeAddItemBtn = document.querySelector('#addItemModal .close');
const cancelAddItemBtn = document.getElementById('cancelAddItem');

if (openAddItemBtn) {
    openAddItemBtn.addEventListener('click', () => {
        addItemModal.style.display = 'block';
    });
}

closeAddItemBtn.addEventListener('click', () => {
    addItemModal.style.display = 'none';
});

cancelAddItemBtn.addEventListener('click', () => {
    addItemModal.style.display = 'none';
});

window.addEventListener('click', (e) => {
    if (e.target === addItemModal) {
        addItemModal.style.display = 'none';
    }
});
</script>



@yield('scripts')

</body>
</html>
