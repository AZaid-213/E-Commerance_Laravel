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
        .fe-box:hover {
            transform: translateY(-10px) !important;
        }
        
        .value-card:hover {
            transform: translateY(-5px);
            transition: transform 0.3s ease;
        }
        
        .brand-icon:hover {
            transform: scale(1.05);
            transition: transform 0.3s ease;
        }
        
        .floating-elements .float-item:hover {
            transform: scale(1.1);
            transition: transform 0.3s ease;
        }
        
        @media (max-width: 768px) {
            .about-container {
                grid-template-columns: 1fr !important;
                gap: 40px !important;
            }
            
            .features-grid {
                grid-template-columns: 1fr !important;
                gap: 20px !important;
            }
            
            .values-grid {
                grid-template-columns: 1fr !important;
                gap: 20px !important;
            }
            
            .stats {
                grid-template-columns: 1fr !important;
                gap: 20px !important;
            }
            
            #page-header h2 {
                font-size: 36px !important;
            }
            
            #about-head h2 {
                font-size: 32px !important;
            }
            
            .mission-container h1 {
                font-size: 36px !important;
            }
        }
    </style>

</head>
<body>
    <section id="Header">
        <h4>𝕫𝕫𝕝</h4>
        
        <div>
            <ul id="navbar">
               <li><a href="{{ route('index') }}">Home</a></li>
               <li><a href="{{ route('shop') }}">Shop</a></li>
               <li><a href="{{ route('blog') }}">Blog</a></li>
               <li><a class="active" href="{{ route('about') }}">About</a></li>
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

    <section id="page-header" class="about-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 80px 0; text-align: center;">
        <h2 style="color: white; font-size: 48px; margin: 0 0 15px 0; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">#About ZZL</h2>
        <p style="color: rgba(255,255,255,0.9); font-size: 20px; margin: 0; text-shadow: 1px 1px 2px rgba(0,0,0,0.3);">Discover our story, mission, and passion for fashion</p>
    </section>
    <section id="about-head" class="section-p1" style="background: #f8f9fa; padding: 80px 0;">
        <div class="about-container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px; display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;">
            <div class="about-content">
                <h2 style="color: #343a40; font-size: 42px; margin-bottom: 20px; position: relative;">
                    Who We Are?
                    <span style="position: absolute; bottom: -10px; left: 0; width: 80px; height: 4px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);"></span>
                </h2>
                <p style="color: #6c757d; font-size: 18px; line-height: 1.8; margin-bottom: 25px;">
                    Welcome to ZZL Store, where fashion meets passion! Founded with a vision to make quality fashion accessible to everyone, we curate the finest collection of trendy clothing, accessories, and lifestyle products that reflect your unique personality and style.
                </p>
                <p style="color: #6c757d; font-size: 18px; line-height: 1.8; margin-bottom: 25px;">
                    Our journey began with a simple belief: everyone deserves to look and feel their best. From our humble beginnings to becoming a trusted fashion destination, we've remained committed to providing exceptional quality, innovative designs, and outstanding customer service.
                </p>
                <div class="stats" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 40px;">
                    <div class="stat-item" style="text-align: center;">
                        <h3 style="color: #667eea; font-size: 36px; margin: 0;">1000+</h3>
                        <p style="color: #6c757d; margin: 5px 0 0 0;">Happy Customers</p>
                    </div>
                    <div class="stat-item" style="text-align: center;">
                        <h3 style="color: #667eea; font-size: 36px; margin: 0;">500+</h3>
                        <p style="color: #6c757d; margin: 5px 0 0 0;">Products</p>
                    </div>
                    <div class="stat-item" style="text-align: center;">
                        <h3 style="color: #667eea; font-size: 36px; margin: 0;">5★</h3>
                        <p style="color: #6c757d; margin: 5px 0 0 0;">Average Rating</p>
                    </div>
                </div>
            </div>
            <div class="about-visual" style="position: relative;">
                <div class="brand-icon" style="width: 300px; height: 300px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 20px 40px rgba(102, 126, 234, 0.3);">
                    <i class="fas fa-store" style="font-size: 120px; color: white;"></i>
                </div>
                <div class="floating-elements">
                    <div class="float-item" style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 20px rgba(255, 107, 107, 0.3);">
                        <i class="fas fa-heart" style="font-size: 30px; color: white;"></i>
                    </div>
                    <div class="float-item" style="position: absolute; bottom: -20px; left: -20px; width: 80px; height: 80px; background: linear-gradient(135deg, #4ecdc4 0%, #44a08d 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 20px rgba(78, 205, 196, 0.3);">
                        <i class="fas fa-star" style="font-size: 30px; color: white;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about-app" class="section-p1" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; text-align: center; padding: 80px 0;">
        <div class="mission-container" style="max-width: 1000px; margin: 0 auto; padding: 0 20px;">
            <h1 style="color: white; font-size: 48px; margin-bottom: 20px; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">Our Mission</h1>
            <p style="color: rgba(255,255,255,0.9); font-size: 20px; line-height: 1.8; margin-bottom: 40px;">
                To empower individuals to express their unique style through accessible, high-quality fashion that inspires confidence and celebrates diversity.
            </p>
            <div class="values-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin-top: 50px;">
                <div class="value-card" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border-radius: 15px; padding: 30px; border: 1px solid rgba(255,255,255,0.2);">
                    <div class="value-icon" style="width: 80px; height: 80px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-hand-holding-heart" style="font-size: 30px; color: #f5576c;"></i>
                    </div>
                    <h3 style="color: white; font-size: 24px; margin-bottom: 15px;">Customer First</h3>
                    <p style="color: rgba(255,255,255,0.8); line-height: 1.6;">Your satisfaction is our priority. We listen, we care, and we deliver exceptional experiences.</p>
                </div>
                <div class="value-card" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border-radius: 15px; padding: 30px; border: 1px solid rgba(255,255,255,0.2);">
                    <div class="value-icon" style="width: 80px; height: 80px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-leaf" style="font-size: 30px; color: #f5576c;"></i>
                    </div>
                    <h3 style="color: white; font-size: 24px; margin-bottom: 15px;">Sustainability</h3>
                    <p style="color: rgba(255,255,255,0.8); line-height: 1.6;">Committed to eco-friendly practices and sustainable fashion choices for a better tomorrow.</p>
                </div>
                <div class="value-card" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border-radius: 15px; padding: 30px; border: 1px solid rgba(255,255,255,0.2);">
                    <div class="value-icon" style="width: 80px; height: 80px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-palette" style="font-size: 30px; color: #f5576c;"></i>
                    </div>
                    <h3 style="color: white; font-size: 24px; margin-bottom: 15px;">Creativity</h3>
                    <p style="color: rgba(255,255,255,0.8); line-height: 1.6;">We celebrate individuality and empower you to express your unique style with confidence.</p>
                </div>
            </div>
        </div>
    </section>
     <section id="feature" class="section-p1" style="background: white; padding: 80px 0;">
        <div class="features-container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
            <h2 style="text-align: center; color: #343a40; font-size: 42px; margin-bottom: 20px; position: relative;">
                Why Choose ZZL?
                <span style="position: absolute; bottom: -10px; left: 50%; transform: translateX(-50%); width: 100px; height: 4px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);"></span>
            </h2>
            <p style="text-align: center; color: #6c757d; font-size: 18px; margin-bottom: 60px; max-width: 600px; margin-left: auto; margin-right: auto;">
                Discover what makes ZZL Store the perfect destination for your fashion needs
            </p>
            <div class="features-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px;">
                <div class="fe-box" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 15px; padding: 40px 30px; text-align: center; box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2); transition: transform 0.3s ease;">
                    <div class="feature-icon" style="width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-truck" style="font-size: 30px;"></i>
                    </div>
                    <h6 style="color: white; font-size: 20px; margin-bottom: 15px;">Free Shipping</h6>
                    <p style="color: rgba(255,255,255,0.8); line-height: 1.6;">Enjoy free shipping on all orders over $50. Fast and reliable delivery to your doorstep.</p>
                </div>
                <div class="fe-box" style="background: linear-gradient(135deg, #4ecdc4 0%, #44a08d 100%); color: white; border-radius: 15px; padding: 40px 30px; text-align: center; box-shadow: 0 10px 30px rgba(78, 205, 196, 0.2); transition: transform 0.3s ease;">
                    <div class="feature-icon" style="width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-shopping-cart" style="font-size: 30px;"></i>
                    </div>
                    <h6 style="color: white; font-size: 20px; margin-bottom: 15px;">Online Shopping</h6>
                    <p style="color: rgba(255,255,255,0.8); line-height: 1.6;">Shop from the comfort of your home with our user-friendly online platform and secure checkout.</p>
                </div>
                <div class="fe-box" style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%); color: white; border-radius: 15px; padding: 40px 30px; text-align: center; box-shadow: 0 10px 30px rgba(255, 107, 107, 0.2); transition: transform 0.3s ease;">
                    <div class="feature-icon" style="width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-piggy-bank" style="font-size: 30px;"></i>
                    </div>
                    <h6 style="color: white; font-size: 20px; margin-bottom: 15px;">Save Money</h6>
                    <p style="color: rgba(255,255,255,0.8); line-height: 1.6;">Get the best value for your money with our competitive prices and regular discount offers.</p>
                </div>
                <div class="fe-box" style="background: linear-gradient(135deg, #a8e6cf 0%, #ffd3a5 100%); color: white; border-radius: 15px; padding: 40px 30px; text-align: center; box-shadow: 0 10px 30px rgba(168, 230, 207, 0.2); transition: transform 0.3s ease;">
                    <div class="feature-icon" style="width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-tags" style="font-size: 30px;"></i>
                    </div>
                    <h6 style="color: white; font-size: 20px; margin-bottom: 15px;">Promotions</h6>
                    <p style="color: rgba(255,255,255,0.8); line-height: 1.6;">Stay updated with our latest promotions, flash sales, and exclusive member discounts.</p>
                </div>
                <div class="fe-box" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border-radius: 15px; padding: 40px 30px; text-align: center; box-shadow: 0 10px 30px rgba(240, 147, 251, 0.2); transition: transform 0.3s ease;">
                    <div class="feature-icon" style="width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-smile" style="font-size: 30px;"></i>
                    </div>
                    <h6 style="color: white; font-size: 20px; margin-bottom: 15px;">Happy Shopping</h6>
                    <p style="color: rgba(255,255,255,0.8); line-height: 1.6;">Experience joy in every purchase with our curated collection and exceptional service.</p>
                </div>
                <div class="fe-box" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 15px; padding: 40px 30px; text-align: center; box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2); transition: transform 0.3s ease;">
                    <div class="feature-icon" style="width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-headset" style="font-size: 30px;"></i>
                    </div>
                    <h6 style="color: white; font-size: 20px; margin-bottom: 15px;">24/7 Support</h6>
                    <p style="color: rgba(255,255,255,0.8); line-height: 1.6;">Our dedicated support team is always here to help you with any questions or concerns.</p>
                </div>
            </div>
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