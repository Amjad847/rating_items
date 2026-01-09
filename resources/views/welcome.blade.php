@extends('layout')

@section('title','ExperienceHub')

@section('content')


<div class="herosection">
    <div class="smalllabel">✨ Discover Authentic Experience</div>
    <h1 class="maintitle">
        Share Your Story,<br>
        <span style="color: #ffac38;">Inspire Others</span>
    </h1>
    <p class="smallmaindescription">
        A community-driven platform where real people share their genuine experiences.
    </p>

   
    <form method="GET" id="filterForm">
        <div>
    <input class="search" type="text" placeholder="Search..." name="search" value="{{ request('search') }}" autocomplete="off">
                  </div>
        <div class="itemssection">
            <input type="hidden" name="category" id="categoryInput" value="{{ request('category') }}">
          <div class="filter-buttons">
    <button type="button" data-cat="">
        <img src="{{ asset('images/icons/allitems.jpg') }}" alt="" class="btn-icon"> All Items
    </button>
    <button type="button" data-cat="electronics">
        <img style="width: 40px; height: 40px;" src="{{ asset('images/icons/electronic.jpg') }}" alt="" class="btn-icon"> Electronics
    </button>
    <button type="button" data-cat="fashion">
        <img src="{{ asset('images/icons/fashion.jpg') }}" alt="" class="btn-icon"> Fashion
    </button>
    <button type="button" data-cat="home">
        <img src="{{ asset('images/icons/home.jpg') }}" alt="" class="btn-icon"> Home & Living
    </button>
        <button type="button" data-cat="sports">
        <img src="{{ asset('images/icons/sprot.jpg') }}" alt="" class="btn-icon"> Sports
    </button>
        <button type="button" data-cat="books">
        <img style="width: 40px; height: 40px;" src="{{ asset('images/icons/book.jpg') }}" alt="" class="btn-icon"> Books
    </button>
        <button type="button" data-cat="arts">
        <img src="{{ asset('images/icons/art.png') }}" alt="" class="btn-icon"> Art & Crafts
    </button>
        <button type="button" data-cat="other">
        <img src="{{ asset('images/icons/other.jpg') }}" alt="" class="btn-icon"> Other
    </button>
  
</div>


            <div class="price-filter">
                <label>Price Range</label>
                <input type="range" name="price" id="priceRange" min="0" max="{{ $maxPrice }}" value="{{ request('price', 0) }}">
                <div class="range-values">
                    <span id="minPrice">${{ request('price', 0) }}</span>
                    <span id="maxPrice">${{ $maxPrice }}</span>
                </div>
            </div>
        </div>
    </form>
</div>


<div class="products-grid">
    @if($items->isEmpty())
        <p>No items found.</p>
    @endif

    @foreach($items as $product)
        <div class="item-card">
            <div class="item-card-header">
                <span class="category-tag">{{ ucfirst($product->category) }}</span>
                <span class="price-tag">${{ $product->price }}</span>
            </div>
            <img class="item-img" src="{{ asset($product->image) }}" alt="{{ $product->title }}">
            <div class="item-content">
                <h3 class="item-title">{{ $product->title }}</h3>
                <p class="item-description">{{ $product->description }}</p> <!-- يبقى short description هنا -->
          <div class="item-footer">
    <span class="author">
        <img src="{{ asset('images/icons/profile.jpg') }}" alt="" class="footer-icon">
        {{ $product->firstname }} {{ $product->lastname }}
    </span>
    <span class="date">
        <img src="{{ asset('images/icons/date.png') }}" alt="" class="footer-icon">
        {{ $product->created_at->format('d/m/Y') }}
    </span>
</div>

            </div>
            <!-- hidden experience for modal -->
            <div class="item-experience" style="display:none;">{{ $product->experience }}</div>
        </div>
    @endforeach
</div>


<div id="itemModal" class="modal">
    <div class="modal-box">
        <span class="close">&times;</span>

        <img id="modalImg" class="modal-img" src="" alt="">

        <p id="modalDescription" class="modal-description"></p>

        <div class="experience-box">
            <h4>✨ My Experience</h4>
            <p id="modalExperience"></p>
        </div>

        <div class="modal-footer">

            <div class="footer-item">
                <img src="{{ asset('images/icons/profile.jpg') }}" alt="">
                
                    <span class="label"></span>
                    <span id="modalAuthor"></span>
                
            </div>

            <div class="footer-item">
                <img src="{{ asset('images/icons/date.png') }}" alt="">
                <span id="modalDate"></span>
            </div>


            <div class="footer-item">
                <img src="{{ asset('images/icons/category.jpg') }}" alt="">
                <span id="modalCategory"></span>
            </div>
        </div>
    </div>
</div>


</div>

@endsection

@section("scripts")
<script>
const form = document.getElementById("filterForm");
const searchInput = document.querySelector(".search");
const priceRange = document.getElementById("priceRange");
const minPrice = document.getElementById("minPrice");
const categoryInput = document.getElementById("categoryInput");
const buttons = document.querySelectorAll('.filter-buttons button');


if (searchInput) {
    searchInput.addEventListener("input", () => {
        form.submit();
    });
}


if (priceRange) {
    minPrice.textContent = "$" + priceRange.value;

    priceRange.addEventListener("input", () => {
        minPrice.textContent = "$" + priceRange.value;
    });

    priceRange.addEventListener("change", () => {
        form.submit();
    });
}


const selectedCategory = "{{ request('category') }}";
buttons.forEach(btn => {
    const cat = btn.dataset.cat;

    if (cat === selectedCategory) {
        btn.classList.add("active");
    }

    btn.addEventListener("click", () => {
        categoryInput.value = cat;
        buttons.forEach(b => b.classList.remove("active"));
        btn.classList.add("active");
        form.submit();
    });
});


const modal = document.getElementById('itemModal');
const modalImg = document.getElementById('modalImg');
const modalDescription = document.getElementById('modalDescription');
const modalExperience = document.getElementById('modalExperience');
const modalAuthor = document.getElementById('modalAuthor');
const modalDate = document.getElementById('modalDate');
const modalCategory = document.getElementById('modalCategory');
const closeBtn = document.querySelector('#itemModal .close');

document.querySelectorAll('.item-card').forEach(card => {
    card.addEventListener('click', () => {
        modal.style.display = 'block';

        modalImg.src = card.querySelector('.item-img').src;
        modalDescription.textContent = card.querySelector('.item-description').textContent;
        modalExperience.textContent = card.querySelector('.item-experience').textContent;

        modalAuthor.textContent =
            "Shared by " + card.querySelector('.author').textContent;

        modalDate.textContent =
            card.querySelector('.date').textContent;

        modalCategory.textContent =
            card.querySelector('.category-tag').textContent;
    });
});

closeBtn.addEventListener('click', () => {
    modal.style.display = 'none';
});

window.addEventListener('click', (e) => {
    if (e.target === modal) {
        modal.style.display = 'none';
    }
});



</script>

@endsection





