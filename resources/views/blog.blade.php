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
    <style>
        .blog-box:hover {
            transform: translateY(-10px) !important;
        }
        
        .blog-icon {
            transition: transform 0.3s ease;
        }
        
        .blog-box:hover .blog-icon {
            transform: scale(1.1);
        }
        
        @media (max-width: 768px) {
            .blog-container {
                padding: 0 15px !important;
            }
            
            .blog-details {
                padding: 20px !important;
            }
            
            .blog-details h4 {
                font-size: 20px !important;
            }
            
            #page-header h2 {
                font-size: 36px !important;
            }
            
            #page-header p {
                font-size: 16px !important;
            }
        }
    </style>

</head>
<body>
    <section id="Header">
        <h4>𝕫𝕫𝕝</h4>
        
        <div>
            <ul id="navbar">
               <li><a  href="{{ route('index') }}">Home</a></li>
               <li><a  href="{{ route('shop') }}">Shop</a></li>
               <li><a class="active" href="{{ route('blog') }}">Blog</a></li>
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

    <section id="page-header" class="blog-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 80px 0; text-align: center;">
        <h2 style="color: white; font-size: 48px; margin: 0 0 15px 0; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">#Fashion Blog</h2>
        <p style="color: rgba(255,255,255,0.9); font-size: 20px; margin: 0; text-shadow: 1px 1px 2px rgba(0,0,0,0.3);">Discover the latest trends, style tips, and fashion insights</p>
    </section>
    <section id="blog" style="background: #f8f9fa; padding: 60px 0;">
        <div class="blog-container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
            <div class="blog-box" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 30px; transition: transform 0.3s ease;">
                <div class="blog-icon" style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%); height: 200px; display: flex; align-items: center; justify-content: center; color: white;">
                    <i class="fas fa-tshirt" style="font-size: 60px;"></i>
                </div>
                <div class="blog-details" style="padding: 30px;">
                    <h4 style="color: #343a40; font-size: 24px; margin-bottom: 15px;">Summer Collection 2025</h4>
                    <p style="color: #6c757d; line-height: 1.7; margin-bottom: 20px;">
                        Discover our vibrant summer collection featuring breathable fabrics, bold colors, and trendy designs perfect for the warm season. From lightweight dresses to casual wear, find your perfect summer look that combines comfort with style.
                    </p>
                    <a href="#" style="color: #667eea; text-decoration: none; font-weight: bold; border-bottom: 2px solid #667eea; padding-bottom: 5px;">Continue Reading →</a>
                </div>
                <div class="blog-date" style="background: #667eea; color: white; padding: 15px; text-align: center; font-weight: bold;">19/DEC</div>
            </div>
            
            <div class="blog-box" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 30px; transition: transform 0.3s ease;">
                <div class="blog-icon" style="background: linear-gradient(135deg, #4ecdc4 0%, #44a08d 100%); height: 200px; display: flex; align-items: center; justify-content: center; color: white;">
                    <i class="fas fa-palette" style="font-size: 60px;"></i>
                </div>
                <div class="blog-details" style="padding: 30px;">
                    <h4 style="color: #343a40; font-size: 24px; margin-bottom: 15px;">Color Trends for 2025</h4>
                    <p style="color: #6c757d; line-height: 1.7; margin-bottom: 20px;">
                        Explore the hottest color palettes dominating fashion this year. From earthy tones to vibrant neons, learn how to incorporate these trending colors into your wardrobe and create stunning outfits that express your unique style.
                    </p>
                    <a href="#" style="color: #667eea; text-decoration: none; font-weight: bold; border-bottom: 2px solid #667eea; padding-bottom: 5px;">Continue Reading →</a>
                </div>
                <div class="blog-date" style="background: #667eea; color: white; padding: 15px; text-align: center; font-weight: bold;">18/DEC</div>
            </div>
            
            <div class="blog-box" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 30px; transition: transform 0.3s ease;">
                <div class="blog-icon" style="background: linear-gradient(135deg, #a8e6cf 0%, #ffd3a5 100%); height: 200px; display: flex; align-items: center; justify-content: center; color: white;">
                    <i class="fas fa-star" style="font-size: 60px;"></i>
                </div>
                <div class="blog-details" style="padding: 30px;">
                    <h4 style="color: #343a40; font-size: 24px; margin-bottom: 15px;">Style Your Wardrobe Essentials</h4>
                    <p style="color: #6c757d; line-height: 1.7; margin-bottom: 20px;">
                        Master the art of styling your basic wardrobe pieces. Learn creative ways to mix and match your essentials to create fresh, fashionable looks every day. From jeans and tees to dresses and accessories, unlock endless possibilities.
                    </p>
                    <a href="#" style="color: #667eea; text-decoration: none; font-weight: bold; border-bottom: 2px solid #667eea; padding-bottom: 5px;">Continue Reading →</a>
                </div>
                <div class="blog-date" style="background: #667eea; color: white; padding: 15px; text-align: center; font-weight: bold;">17/DEC</div>
            </div>
            
            <div class="blog-box" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 30px; transition: transform 0.3s ease;">
                <div class="blog-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 200px; display: flex; align-items: center; justify-content: center; color: white;">
                    <i class="fas fa-gem" style="font-size: 60px;"></i>
                </div>
                <div class="blog-details" style="padding: 30px;">
                    <h4 style="color: #343a40; font-size: 24px; margin-bottom: 15px;">Luxury Fashion on a Budget</h4>
                    <p style="color: #6c757d; line-height: 1.7; margin-bottom: 20px;">
                        Discover how to achieve high-fashion looks without breaking the bank. Our expert tips on finding quality pieces, mixing affordable basics with statement items, and building a versatile wardrobe that looks expensive.
                    </p>
                    <a href="#" style="color: #667eea; text-decoration: none; font-weight: bold; border-bottom: 2px solid #667eea; padding-bottom: 5px;">Continue Reading →</a>
                </div>
                <div class="blog-date" style="background: #667eea; color: white; padding: 15px; text-align: center; font-weight: bold;">16/DEC</div>
            </div>
            
            <div class="blog-box" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 30px; transition: transform 0.3s ease;">
                <div class="blog-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); height: 200px; display: flex; align-items: center; justify-content: center; color: white;">
                    <i class="fas fa-magic" style="font-size: 60px;"></i>
                </div>
                <div class="blog-details" style="padding: 30px;">
                    <h4 style="color: #343a40; font-size: 24px; margin-bottom: 15px;">Sustainable Fashion Guide</h4>
                    <p style="color: #6c757d; line-height: 1.7; margin-bottom: 20px;">
                        Join the sustainable fashion movement! Learn about eco-friendly materials, ethical brands, and how to build a conscious wardrobe. Discover tips for caring for your clothes longer and making environmentally responsible fashion choices.
                    </p>
                    <a href="#" style="color: #667eea; text-decoration: none; font-weight: bold; border-bottom: 2px solid #667eea; padding-bottom: 5px;">Continue Reading →</a>
                </div>
                <div class="blog-date" style="background: #667eea; color: white; padding: 15px; text-align: center; font-weight: bold;">15/DEC</div>
            </div>
        </div>
    </section>

    <section id="pagination" class="section-p1" style="background: white; padding: 40px 0; border-top: 1px solid #e9ecef;">
        <div style="display: flex; justify-content: center; align-items: center; gap: 10px;">
            <a href="#" style="display: inline-block; padding: 12px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 8px; font-weight: bold; transition: background 0.3s;">1</a>
            <a href="#" style="display: inline-block; padding: 12px 20px; background: #f8f9fa; color: #667eea; text-decoration: none; border-radius: 8px; font-weight: bold; border: 2px solid #667eea; transition: all 0.3s;">2</a>
            <a href="#" style="display: inline-block; padding: 12px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 8px; font-weight: bold; transition: background 0.3s;">
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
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

    <script>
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
        
    </script>
    
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>