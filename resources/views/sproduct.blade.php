<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>
<body>
     <section id="Header">
        <h4>𝕫𝕫𝕝</h4>
        
        <div>
            <ul id="navbar">
               <li><a class="active" href="{{ route('index') }}">Home</a></li>
               <li><a href="{{ route('shop') }}">Shop</a></li>
               <li><a href="{{ route('blog') }}">Blog</a></li>
               <li><a href="{{ route('about') }}">About</a></li>
               <li><a href="{{ route('contact') }}">Contact</a></li>
               @auth
                   @if(Auth::user()->isAdmin())
                   <li><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                   @endif
                   <li><a href="#"><i class="fa-solid fa-user"></i> {{ Auth::user()->name }}</a></li>
                   <li>
                       <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                           @csrf
                           <button type="submit" style="background: none; border: none; color: inherit; cursor: pointer; padding: 0;">
                               <i class="fa-solid fa-sign-out-alt"></i> Logout
                           </button>
                       </form>
                   </li>
               @else
                   <li><a href="{{ route('signup') }}"><i class="fa-solid fa-user-plus"></i> Sign Up</a></li>
                   <li><a href="{{ route('login') }}"><i class="fa-solid fa-sign-in-alt"></i> Admin Login</a></li>
               @endauth
               @auth
               <li><a href="{{ route('cart.index') }}"><i class="fa-solid fa-cart-shopping"></i></a></li>
               @else
               <li><a href="{{ route('signup') }}" title="Sign up to access cart"><i class="fa-solid fa-cart-shopping"></i></a></li>
               @endauth
               <a href="#" id="close"><i class="far fa-times"></i></a>
            </ul>
</div>
<div id="mobile"> 
    <a href="{{ route('cart.index') }}"><i class="fa-solid fa-cart-shopping"></i></a>
    <i id="bar" class="fas fa-outdent"></i>
</div>
    </section>
<section id="prodetails" class="section-p1">
    <div>
    <div class="single-pro-imgage">
        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" width="100%" id="mainimg">
    </div>
    <div class="small-img-group">
        <div class="small-img-col">
            <img src="{{ asset($product->image) }}" class="small-img" width="100%" alt="" data-product-id="{{ $product->id }}" data-url="{{ route('product.show', $product->id) }}">
        </div>
        @if(isset($relatedProducts) && $relatedProducts->count() > 0)
            @foreach($relatedProducts->take(3) as $related)
            <div class="small-img-col">
                <img src="{{ asset($related->image) }}" class="small-img" width="100%" alt="" data-product-id="{{ $related->id }}" data-url="{{ route('product.show', $related->id) }}">
            </div>
            @endforeach
        @endif
    </div>
    </div>
                    

    <div class="single-pro-details">
        <h6>Home / {{ $product->brand ?? 'Product' }}</h6>
        <h4>{{ $product->name }}</h4>
        <h2>${{ number_format($product->price, 2) }}</h2>
        @if($product->quantity > 0)
            <p style="color: green; font-weight: bold;">{{ $product->quantity }} items left in stock</p>
        @else
            <p style="color: red; font-weight: bold;">Out of Stock</p>
        @endif
        
        @if($product->colors && count($product->colors) > 0)
        <div class="color-selection" style="margin: 15px 0;">
            <h5>Select Color:</h5>
            <div class="color-options" style="display: flex; gap: 10px; flex-wrap: wrap;">
                @foreach($product->colors as $color)
                <div class="color-option" data-color="{{ strtolower($color) }}" style="cursor: pointer; padding: 8px 15px; border: 2px solid #ddd; border-radius: 5px; text-align: center; min-width: 60px;" 
                     onclick="selectColor('{{ $color }}', this)">
                    {{ $color }}
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if($product->sizes && count($product->sizes) > 0)
        <div class="size-selection" style="margin: 15px 0;">
            <h5>Select Size:</h5>
            <div class="size-options" style="display: flex; gap: 10px; flex-wrap: wrap;">
                @foreach($product->sizes as $size)
                <div class="size-option" style="cursor: pointer; padding: 8px 15px; border: 2px solid #ddd; border-radius: 5px; background-color: #f8f9fa; text-align: center; min-width: 50px;" 
                     onclick="selectSize('{{ $size }}', this)">
                    {{ $size }}
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @auth
            @if($product->quantity > 0)
            <form action="{{ route('cart.add', $product->id) }}" method="POST" id="addToCartForm">
                @csrf
                <input type="hidden" name="selected_color" id="selectedColor" value="">
                <input type="hidden" name="selected_size" id="selectedSize" value="">
                <div style="display: flex; align-items: center; gap: 10px; margin: 15px 0;">
                    <label for="quantity">Quantity:</label>
                    <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->quantity }}" style="width: 80px; padding: 10px;">
                    <button type="submit" class="normal">Add To Cart</button>
                </div>
            </form>
            @else
            <button class="normal" disabled>Out of Stock</button>
            @endif
        @else
            <a href="{{ route('signup') }}" class="normal">Sign Up to Add to Cart</a>
        @endauth
        <h4>Product Details</h4>
        <span>{{ $product->description ?? 'A soft, breathable jersey which is an excellent choice for the warmest day. It will mix great with any pair of jeans or pants.' }}</span>
    </div>
</section>
         <section id="product1" class="section-p1">
        <h2 id="A">Related Products</h2>
        <p id="A">Summer Collection New Modren Design </p>
        <div class="pro-contaner">
            @forelse($relatedProducts as $related)
            <div class="pro" data-url="{{ route('product.show', $related->id) }}" onclick="goToProduct(this.getAttribute('data-url'))">
                <img src="{{ asset($related->image) }}" alt="{{ $related->name }}">
                <div class="des">
                    <span>{{ $related->brand ?? 'Brand' }}</span>
                    <h5>{{ $related->name }}</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>${{ number_format($related->price, 2) }}</h4>
                    @if($related->quantity > 0)
                        <small style="color: green;">{{ $related->quantity }} left</small>
                    @else
                        <small style="color: red;">Out of Stock</small>
                    @endif
                </div>
                @auth
                    @if($related->quantity > 0)
                    <form action="{{ route('cart.add', $related->id) }}" method="POST" style="display: inline;" onclick="event.stopPropagation();">
                        @csrf
                        <button type="submit" style="background: none; border: none; cursor: pointer; padding: 0;">
                            <a href="#"><i class="fa-solid fa-cart-plus"></i></a>
                        </button>
                    </form>
                    @else
                    <a href="#" style="opacity: 0.5; cursor: not-allowed;" onclick="event.stopPropagation();"><i class="fa-solid fa-cart-plus"></i></a>
                    @endif
                @else
                    <a href="{{ route('signup') }}" onclick="event.stopPropagation();" title="Sign up to add to cart"><i class="fa-solid fa-cart-plus"></i></a>
                @endauth
            </div>
            @empty
            <div class="col-12">
                <p>No related products available.</p>
            </div>
            @endforelse
    </section>

    <section id="newsletter" class="section-p1">
        <div class="newstext">
            <h4>Sign Up For NewsLetters</h4>
            <p>Get Email Update about our latest shop and <span>special offers</span>.</p>
        </div>
        <div class="form">
            <input type="text" placeholder="Your email adress">
            <button class="normal">Sign Up</button>
        </div>
    </section>

    <script data-product-id="{{ $product->id }}">
        const bar =document.getElementById('bar');
        const close =document.getElementById('close');
        const nav =document.getElementById('navbar');
        if(bar){
            bar.addEventListener('click',()=>{
            nav.classList.add('active');

            })
        }
        if(close){
            close.addEventListener('click',()=>{
            nav.classList.remove('active');

            })
        }
        var mainimg=document.getElementById('mainimg');
         var smalimg=document.getElementsByClassName('small-img');
         var currentProductId = document.currentScript.getAttribute('data-product-id');
        for (let i = 0; i < smalimg.length; i++) {
            smalimg[i].onclick = function() {
                var productId = this.getAttribute('data-product-id');
                if (productId != currentProductId) {
                    window.location.href = this.getAttribute('data-url');
                } else {
                    mainimg.src = this.src;
                }
            };
        }

        function goToProduct(url) {
            window.location.href = url;
        }

        // Set color option styles
        var colorOptions = document.querySelectorAll('.color-option');
        colorOptions.forEach(function(option) {
            var color = option.getAttribute('data-color');
            option.style.backgroundColor = color;
            option.style.color = (color === 'white' || color === 'yellow') ? 'black' : 'white';
        });

        // Color and Size Selection Functions
        function selectColor(color, element) {
            // Remove active class from all color options
            document.querySelectorAll('.color-option').forEach(option => {
                option.style.border = '2px solid #ddd';
                option.style.transform = 'scale(1)';
            });
            
            // Add active style to selected color
            element.style.border = '2px solid #333';
            element.style.transform = 'scale(1.05)';
            
            // Set selected color in hidden input
            document.getElementById('selectedColor').value = color;
        }

        function selectSize(size, element) {
            // Remove active class from all size options
            document.querySelectorAll('.size-option').forEach(option => {
                option.style.border = '2px solid #ddd';
                option.style.backgroundColor = '#f8f9fa';
                option.style.transform = 'scale(1)';
            });
            
            // Add active style to selected size
            element.style.border = '2px solid #333';
            element.style.backgroundColor = '#007bff';
            element.style.color = 'white';
            element.style.transform = 'scale(1.05)';
            
            // Set selected size in hidden input
            document.getElementById('selectedSize').value = size;
        }

        // Form validation
        document.getElementById('addToCartForm')?.addEventListener('submit', function(e) {
            const hasColors = document.querySelectorAll('.color-option').length > 0;
            const hasSizes = document.querySelectorAll('.size-option').length > 0;
            const selectedColor = document.getElementById('selectedColor').value;
            const selectedSize = document.getElementById('selectedSize').value;

            if (hasColors && !selectedColor) {
                e.preventDefault();
                alert('Please select a color');
                return false;
            }

            if (hasSizes && !selectedSize) {
                e.preventDefault();
                alert('Please select a size');
                return false;
            }
        });
        
    </script>
    
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>