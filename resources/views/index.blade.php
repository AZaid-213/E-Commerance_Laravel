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
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.05); }
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }
        
        @keyframes float-card-1 {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(5deg); }
        }
        
        @keyframes float-card-2 {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(-3deg); }
        }
        
        @keyframes float-card-3 {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(2deg); }
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(255, 107, 107, 0.4) !important;
        }
        
        .trend-card:hover {
            transform: translateY(-10px);
        }
        
        .hero-main-image:hover {
            transform: scale(1.05);
            transition: transform 0.3s ease;
        }
        
        .float-card:hover {
            transform: scale(1.05) !important;
            transition: transform 0.3s ease;
        }
        
        .fe-box:hover {
            transform: translateY(-10px) !important;
        }
        
        .hero-content a:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(255, 107, 107, 0.4);
        }
        
        .banner-content a:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.3);
        }
        
        @media (max-width: 768px) {
            .features-grid {
                grid-template-columns: 1fr !important;
                gap: 20px !important;
            }
            
            #hero {
                min-height: auto !important;
                padding: 80px 20px !important;
            }
            
            .hero-content {
                text-align: center !important;
                margin-bottom: 40px !important;
            }
            
            .hero-stats {
                justify-content: center !important;
                flex-wrap: wrap !important;
                gap: 20px !important;
            }
            
            .hero-buttons {
                justify-content: center !important;
            }
            
            .hero-visual {
                display: none !important;
            }
            
            #banner {
                padding: 60px 20px !important;
            }
            
            #banner h2 {
                font-size: 32px !important;
            }
            
            #banner h2 span {
                font-size: 42px !important;
            }
            
            .pro-contaner {
                grid-template-columns: 1fr !important;
                gap: 20px !important;
            }
            
            .products-container h2 {
                font-size: 32px !important;
            }
            
            .trending-products {
                grid-template-columns: 1fr !important;
                gap: 15px !important;
            }
            
            .trending-content {
                text-align: center !important;
                margin-bottom: 40px !important;
            }
        }
        
        .pro {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }
        
        .pro:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }
        
        .pro img {
            width: 250%;
            height: 350px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .pro:hover img {
            transform: scale(1.05);
        }
        
        .des {
            padding: 25px;
        }
        
        .des span {
            color: #667eea;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
        }
        
        .des h5 {
            color: #343a40;
            margin: 10px 0;
            font-size: 18px;
            font-weight: 600;
        }
        
        .star {
            color: #ffc107;
            margin: 10px 0;
        }
        
        .des h4 {
            color: #667eea;
            font-size: 20px;
            font-weight: 700;
            margin: 10px 0;
        }
    </style>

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

    <section id="hero" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; min-height: 100vh; display: flex; align-items: center; position: relative; overflow: hidden;">
        <div class="hero-overlay" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(45deg, rgba(255,255,255,0.05) 0%, rgba(255,255,255,0.02) 100%);"></div>

        <div class="container-fluid" style="position: relative; z-index: 2; padding: 0 20px;">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <span class="hero-badge" style="display: inline-block; background: rgba(255,255,255,0.2); color: white; padding: 8px 16px; border-radius: 50px; font-size: 14px; font-weight: 600; margin-bottom: 20px; backdrop-filter: blur(10px);">
                            <i class="fas fa-crown" style="margin-right: 8px;"></i>Premium Fashion Store
                        </span>
                        <h1 style="font-size: clamp(2.5rem, 5vw, 4.5rem); font-weight: 800; line-height: 1.1; margin-bottom: 20px; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">
                            Discover Your<br>
                            <span style="background: linear-gradient(45deg, #ff6b6b, #ffd93d); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Perfect Style</span>
                        </h1>
                        <p style="font-size: 1.25rem; line-height: 1.6; margin-bottom: 30px; opacity: 0.9;">
                            Elevate your wardrobe with our curated collection of trendy fashion. From casual wear to formal attire, find everything you need to express your unique personality.
                        </p>
                        <div class="hero-stats" style="display: flex; gap: 30px; margin-bottom: 40px;">
                            <div class="stat">
                                <h3 style="font-size: 2rem; font-weight: 700; margin: 0;">1000+</h3>
                                <p style="margin: 5px 0 0 0; opacity: 0.8;">Happy Customers</p>
                            </div>
                            <div class="stat">
                                <h3 style="font-size: 2rem; font-weight: 700; margin: 0;">500+</h3>
                                <p style="margin: 5px 0 0 0; opacity: 0.8;">Products</p>
                            </div>
                            <div class="stat">
                                <h3 style="font-size: 2rem; font-weight: 700; margin: 0;">4.9★</h3>
                                <p style="margin: 5px 0 0 0; opacity: 0.8;">Rating</p>
                            </div>
                        </div>
                        <div class="hero-buttons" style="display: flex; gap: 20px; flex-wrap: wrap;">
                            <a href="{{ route('shop') }}" class="btn-primary" style="display: inline-flex; align-items: center; background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%); color: white; padding: 16px 32px; border-radius: 50px; text-decoration: none; font-weight: 600; font-size: 1.1rem; box-shadow: 0 8px 25px rgba(255, 107, 107, 0.3); transition: all 0.3s ease; border: none;">
                                <i class="fas fa-shopping-bag" style="margin-right: 10px;"></i>Shop Collection
                            </a>
                            <a href="{{ route('about') }}" class="btn-secondary" style="display: inline-flex; align-items: center; background: rgba(255,255,255,0.1); color: white; padding: 16px 32px; border-radius: 50px; text-decoration: none; font-weight: 600; font-size: 1.1rem; backdrop-filter: blur(10px); border: 2px solid rgba(255,255,255,0.2); transition: all 0.3s ease;">
                                <i class="fas fa-info-circle" style="margin-right: 10px;"></i>Learn More
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-visual" style="position: relative; text-align: center;">
                        <div class="hero-image-container" style="position: relative; display: inline-block;">
                            <div class="hero-glow" style="position: absolute; top: -20px; left: -20px; right: -20px; bottom: -20px; background: linear-gradient(45deg, #ff6b6b, #667eea, #764ba2); border-radius: 50%; opacity: 0.3; filter: blur(40px); animation: pulse 3s ease-in-out infinite;"></div>
                            <div class="hero-main-image" style="width: 400px; height: 400px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 20px 60px rgba(0,0,0,0.2); position: relative; z-index: 2; margin: 0 auto;">
                                <i class="fas fa-tshirt" style="font-size: 120px; color: white; animation: bounce 2s ease-in-out infinite;"></i>
                            </div>
                        </div>
                        <div class="floating-elements">
                            <div class="float-card card-1" style="position: absolute; top: 10%; right: 10%; background: white; padding: 15px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); animation: float-card-1 4s ease-in-out infinite;">
                                <i class="fas fa-star" style="color: #ffd700; font-size: 20px;"></i>
                                <p style="margin: 5px 0 0 0; font-weight: 600; color: #343a40;">Premium Quality</p>
                            </div>
                            <div class="float-card card-2" style="position: absolute; bottom: 15%; left: 5%; background: white; padding: 15px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); animation: float-card-2 5s ease-in-out infinite;">
                                <i class="fas fa-truck" style="color: #667eea; font-size: 20px;"></i>
                                <p style="margin: 5px 0 0 0; font-weight: 600; color: #343a40;">Free Shipping</p>
                            </div>
                            <div class="float-card card-3" style="position: absolute; top: 50%; right: -10%; background: white; padding: 15px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); animation: float-card-3 6s ease-in-out infinite;">
                                <i class="fas fa-heart" style="color: #ff6b6b; font-size: 20px;"></i>
                                <p style="margin: 5px 0 0 0; font-weight: 600; color: #343a40;">Customer Loved</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="scroll-indicator" style="position: absolute; bottom: 30px; left: 50%; transform: translateX(-50%); color: white; opacity: 0.7; animation: bounce 2s ease-in-out infinite;">
            <i class="fas fa-chevron-down" style="font-size: 24px;"></i>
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

    <section id="trending" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); padding: 80px 0; position: relative;">
        <div class="container-fluid" style="padding: 0 20px;">
            <div class="row align-items-center">
                <div class="col-lg-4">
                    <div class="trending-content">
                        <span class="section-badge" style="display: inline-block; background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%); color: white; padding: 8px 16px; border-radius: 50px; font-size: 14px; font-weight: 600; margin-bottom: 20px;">
                            <i class="fas fa-fire" style="margin-right: 8px;"></i>Hot This Week
                        </span>
                        <h2 style="font-size: 3rem; font-weight: 800; color: #343a40; margin-bottom: 20px; line-height: 1.2;">
                            Trending<br>
                            <span style="background: linear-gradient(45deg, #667eea, #764ba2); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Fashion</span>
                        </h2>
                        <p style="font-size: 1.1rem; color: #6c757d; line-height: 1.6; margin-bottom: 30px;">
                            Discover what's hot in fashion right now. These trending pieces are flying off our shelves and loved by fashion enthusiasts everywhere.
                        </p>
                        <a href="{{ route('shop') }}" style="display: inline-flex; align-items: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 14px 28px; border-radius: 50px; text-decoration: none; font-weight: 600; transition: transform 0.3s ease;">
                            <i class="fas fa-arrow-right" style="margin-right: 10px;"></i>View All Trends
                        </a>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="trending-products" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                        <div class="trend-card" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: transform 0.3s ease; position: relative;">
                            <div class="trend-badge" style="position: absolute; top: 15px; left: 15px; background: #ff6b6b; color: white; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; z-index: 2;">HOT</div>
                            <div class="trend-image" style="height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-tshirt" style="font-size: 50px; color: white;"></i>
                            </div>
                            <div class="trend-content" style="padding: 20px;">
                                <h4 style="color: #343a40; font-size: 18px; margin-bottom: 8px;">Summer Tees</h4>
                                <p style="color: #6c757d; font-size: 14px; margin-bottom: 15px;">Lightweight & comfortable</p>
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="color: #667eea; font-weight: 700; font-size: 18px;">$29.99</span>
                                    <div class="trend-rating">
                                        <i class="fas fa-star" style="color: #ffd700;"></i>
                                        <i class="fas fa-star" style="color: #ffd700;"></i>
                                        <i class="fas fa-star" style="color: #ffd700;"></i>
                                        <i class="fas fa-star" style="color: #ffd700;"></i>
                                        <i class="fas fa-star" style="color: #ffd700;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="trend-card" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: transform 0.3s ease; position: relative;">
                            <div class="trend-badge" style="position: absolute; top: 15px; left: 15px; background: #4ecdc4; color: white; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; z-index: 2;">NEW</div>
                            <div class="trend-image" style="height: 200px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-hat-cowboy" style="font-size: 50px; color: white;"></i>
                            </div>
                            <div class="trend-content" style="padding: 20px;">
                                <h4 style="color: #343a40; font-size: 18px; margin-bottom: 8px;">Designer Hats</h4>
                                <p style="color: #6c757d; font-size: 14px; margin-bottom: 15px;">Elevate your style</p>
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="color: #667eea; font-weight: 700; font-size: 18px;">$45.99</span>
                                    <div class="trend-rating">
                                        <i class="fas fa-star" style="color: #ffd700;"></i>
                                        <i class="fas fa-star" style="color: #ffd700;"></i>
                                        <i class="fas fa-star" style="color: #ffd700;"></i>
                                        <i class="fas fa-star" style="color: #ffd700;"></i>
                                        <i class="fas fa-star-half-alt" style="color: #ffd700;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="trend-card" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: transform 0.3s ease; position: relative;">
                            <div class="trend-badge" style="position: absolute; top: 15px; left: 15px; background: #a8e6cf; color: white; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; z-index: 2;">POPULAR</div>
                            <div class="trend-image" style="height: 200px; background: linear-gradient(135deg, #ffd3a5 0%, #a8e6cf 100%); display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-socks" style="font-size: 50px; color: white;"></i>
                            </div>
                            <div class="trend-content" style="padding: 20px;">
                                <h4 style="color: #343a40; font-size: 18px; margin-bottom: 8px;">Athletic Wear</h4>
                                <p style="color: #6c757d; font-size: 14px; margin-bottom: 15px;">Performance & style</p>
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="color: #667eea; font-weight: 700; font-size: 18px;">$34.99</span>
                                    <div class="trend-rating">
                                        <i class="fas fa-star" style="color: #ffd700;"></i>
                                        <i class="fas fa-star" style="color: #ffd700;"></i>
                                        <i class="fas fa-star" style="color: #ffd700;"></i>
                                        <i class="fas fa-star" style="color: #ffd700;"></i>
                                        <i class="fas fa-star" style="color: #ffd700;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="product1" class="section-p1" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); padding: 120px 0; position: relative;">
        <div class="products-container" style="max-width: 1400px; margin: 0 auto; padding: 0 20px;">
            <div style="text-align: center; margin-bottom: 80px;">
                <h2 style="color: #343a40; font-size: 48px; margin-bottom: 20px; position: relative; display: inline-block;">
                    Featured Products
                    <span style="position: absolute; bottom: -15px; left: 50%; transform: translateX(-50%); width: 150px; height: 5px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 3px;"></span>
                </h2>
                <p style="color: #6c757d; font-size: 20px; margin-top: 40px; max-width: 700px; margin-left: auto; margin-right: auto; line-height: 1.6;">
                    <i class="fas fa-fire" style="color: #ff6b6b; margin-right: 10px;"></i>
                    Summer Collection New Modern Design - Discover our handpicked selection of trending fashion pieces
                </p>
            </div>
            <div class="container-fluid">
                <div class="row g-5">
                @forelse($products as $product)
                <div class="col-12 col-sm-6 col-md-6 col-lg-4" style="min-width: 400px;">
                    <div class="pro" data-url="{{ route('product.show', $product->id) }}" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.1); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); cursor: pointer; position: relative; padding: 0; margin-bottom: 20px; min-width: 400px;" onmouseover="this.style.transform='translateY(-15px)'; this.style.boxShadow='0 25px 50px rgba(0,0,0,0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.1)';">
                        @if($product->quantity <= 5 && $product->quantity > 0)
                            <div style="position: absolute; top: 15px; left: 15px; background: linear-gradient(135deg, #ff6b6b, #ee5a24); color: white; padding: 8px 15px; border-radius: 20px; font-size: 12px; font-weight: bold; z-index: 10; box-shadow: 0 4px 15px rgba(255,107,107,0.3);">
                                <i class="fas fa-exclamation-triangle"></i> LOW STOCK
                            </div>
                        @elseif($product->quantity == 0)
                            <div style="position: absolute; top: 15px; left: 15px; background: linear-gradient(135deg, #dc3545, #c82333); color: white; padding: 8px 15px; border-radius: 20px; font-size: 12px; font-weight: bold; z-index: 10; box-shadow: 0 4px 15px rgba(220,53,69,0.3);">
                                <i class="fas fa-times-circle"></i> OUT OF STOCK
                            </div>
                        @else
                            <div style="position: absolute; top: 15px; left: 15px; background: linear-gradient(135deg, #28a745, #20c997); color: white; padding: 8px 15px; border-radius: 20px; font-size: 12px; font-weight: bold; z-index: 10; box-shadow: 0 4px 15px rgba(40,167,69,0.3);">
                                <i class="fas fa-check-circle"></i> IN STOCK
                            </div>
                        @endif
                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" style="width: 100%; height: 400px; object-fit: cover; transition: transform 0.4s ease;" onmouseover="this.style.transform='scale(1.05)';" onmouseout="this.style.transform='scale(1)';">
                        <div class="des" style="padding: 25px; background: white;">
                            <span style="color: #6c757d; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 8px;">{{ $product->brand ?? 'Brand' }}</span>
                            <h5 style="color: #343a40; font-size: 20px; margin: 10px 0; font-weight: 600; line-height: 1.4;">{{ $product->name }}</h5>
                            <div class="star" style="margin: 15px 0;">
                                <i class="fas fa-star" style="color: #ffc107; margin-right: 3px;"></i>
                                <i class="fas fa-star" style="color: #ffc107; margin-right: 3px;"></i>
                                <i class="fas fa-star" style="color: #ffc107; margin-right: 3px;"></i>
                                <i class="fas fa-star" style="color: #ffc107; margin-right: 3px;"></i>
                                <i class="fas fa-star" style="color: #ffc107; margin-right: 3px;"></i>
                                <span style="color: #6c757d; font-size: 14px; margin-left: 8px;">(4.8)</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px;">
                                <h4 style="color: #28a745; font-size: 24px; font-weight: bold; margin: 0;">${{ number_format($product->price, 2) }}</h4>
                                <div style="display: flex; gap: 10px; align-items: center;">
                                    @auth
                                        @if($product->quantity > 0)
                                        <form action="{{ route('cart.add', $product->id) }}" method="POST" style="display: inline;" onclick="event.stopPropagation();">
                                            @csrf
                                            <button type="submit" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 50%; width: 45px; height: 45px; cursor: pointer; color: white; font-size: 18px; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(102,126,234,0.3);" onmouseover="this.style.transform='scale(1.1)'; this.style.boxShadow='0 6px 20px rgba(102,126,234,0.4)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 15px rgba(102,126,234,0.3)';">
                                                <i class="fa-solid fa-cart-plus"></i>
                                            </button>
                                        </form>
                                        @else
                                        <button style="background: #dc3545; border: none; border-radius: 50%; width: 45px; height: 45px; cursor: not-allowed; color: white; font-size: 18px; opacity: 0.6;" disabled>
                                            <i class="fa-solid fa-cart-plus"></i>
                                        </button>
                                        @endif
                                    @else
                                        <a href="{{ route('signup') }}" onclick="event.stopPropagation();" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 50%; width: 45px; height: 45px; cursor: pointer; color: white; font-size: 18px; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(102,126,234,0.3); text-decoration: none; display: inline-flex; align-items: center; justify-content: center;" onmouseover="this.style.transform='scale(1.1)'; this.style.boxShadow='0 6px 20px rgba(102,126,234,0.4)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 15px rgba(102,126,234,0.3)';">
                                            <i class="fa-solid fa-cart-plus"></i>
                                        </a>
                                    @endauth
                                    <button onclick="window.location.href=this.parentElement.parentElement.parentElement.parentElement.dataset.url;" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border: none; border-radius: 50%; width: 45px; height: 45px; cursor: pointer; color: white; font-size: 18px; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(240,147,251,0.3);" onmouseover="this.style.transform='scale(1.1)'; this.style.boxShadow='0 6px 20px rgba(240,147,251,0.4)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 15px rgba(240,147,251,0.3)';">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div style="text-align: center; padding: 80px 20px; background: white; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1);">
                        <i class="fas fa-box-open" style="font-size: 64px; color: #6c757d; margin-bottom: 20px;"></i>
                        <h3 style="color: #343a40; font-size: 24px; margin-bottom: 15px;">No Products Available</h3>
                        <p style="color: #6c757d; font-size: 16px; margin-bottom: 30px;">We're working on adding amazing products to our collection. Check back soon!</p>
                        @auth
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('products.create') }}" style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 30px; border-radius: 25px; text-decoration: none; font-weight: bold; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 25px rgba(102,126,234,0.3)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                    <i class="fas fa-plus" style="margin-right: 10px;"></i>Add Products
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </section>
    <section id="banner" class="section-m1" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; text-align: center; padding: 80px 0; position: relative; overflow: hidden;">
        <div class="banner-content" style="max-width: 800px; margin: 0 auto; position: relative; z-index: 2;">
            <h4 style="color: rgba(255,255,255,0.8); font-size: 18px; margin-bottom: 15px; text-transform: uppercase; letter-spacing: 2px;">Special Offer</h4>
            <h2 style="color: white; font-size: 48px; margin: 20px 0; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">
                Up to <span style="color: #ffd700; font-size: 60px; font-weight: 800;">70% Off</span> All t-shirts & Accessories
            </h2>
            <p style="color: rgba(255,255,255,0.9); font-size: 18px; margin: 30px 0; line-height: 1.6;">
                Don't miss out on our biggest sale of the season! Premium quality fashion at unbeatable prices.
            </p>
            <a href="{{ route('shop') }}" style="display: inline-block; background: white; color: #f5576c; padding: 16px 35px; border-radius: 50px; text-decoration: none; font-size: 18px; font-weight: bold; box-shadow: 0 8px 25px rgba(0,0,0,0.2); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                <i class="fas fa-arrow-right" style="margin-right: 10px;"></i>Explore More
            </a>
        </div>
        <div class="banner-decoration" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; overflow: hidden; z-index: 1;">
            <div style="position: absolute; top: 20%; left: 5%; width: 120px; height: 120px; background: rgba(255,255,255,0.1); border-radius: 50%; animation: float 6s ease-in-out infinite;"></div>
            <div style="position: absolute; top: 40%; right: 10%; width: 80px; height: 80px; background: rgba(255,255,255,0.1); border-radius: 50%; animation: float 8s ease-in-out infinite reverse;"></div>
            <div style="position: absolute; bottom: 30%; left: 15%; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%; animation: float 7s ease-in-out infinite;"></div>
        </div>
    </section>

      <section id="product1" class="section-p1" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); padding: 120px 0; position: relative;">
        <div class="products-container" style="max-width: 1400px; margin: 0 auto; padding: 0 20px;">
            <div style="text-align: center; margin-bottom: 80px;">
                <h2 style="color: #343a40; font-size: 48px; margin-bottom: 20px; position: relative; display: inline-block;">
                    New Arrivals
                    <span style="position: absolute; bottom: -15px; left: 50%; transform: translateX(-50%); width: 150px; height: 5px; background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%); border-radius: 3px;"></span>
                </h2>
                <p style="color: #6c757d; font-size: 20px; margin-top: 40px; max-width: 700px; margin-left: auto; margin-right: auto; line-height: 1.6;">
                    <i class="fas fa-fire" style="color: #ff6b6b; margin-right: 10px;"></i>
                    Summer Collection New Modern Design - Be the first to explore our latest fashion arrivals
                </p>
            </div>
            <div class="container-fluid">
                <div class="row g-5">
                @forelse($products->take(8) as $product)
                <div class="col-12 col-sm-6 col-md-6 col-lg-4" style="min-width: 400px;">
                    <div class="pro" data-url="{{ route('product.show', $product->id) }}" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.1); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); cursor: pointer; position: relative; padding: 0; margin-bottom: 20px; min-width: 400px;" onmouseover="this.style.transform='translateY(-15px)'; this.style.boxShadow='0 25px 50px rgba(0,0,0,0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.1)';">
                        @if($product->quantity <= 5 && $product->quantity > 0)
                            <div style="position: absolute; top: 15px; left: 15px; background: linear-gradient(135deg, #ff6b6b, #ee5a24); color: white; padding: 8px 15px; border-radius: 20px; font-size: 12px; font-weight: bold; z-index: 10; box-shadow: 0 4px 15px rgba(255,107,107,0.3);">
                                <i class="fas fa-exclamation-triangle"></i> LOW STOCK
                            </div>
                        @elseif($product->quantity == 0)
                            <div style="position: absolute; top: 15px; left: 15px; background: linear-gradient(135deg, #dc3545, #c82333); color: white; padding: 8px 15px; border-radius: 20px; font-size: 12px; font-weight: bold; z-index: 10; box-shadow: 0 4px 15px rgba(220,53,69,0.3);">
                                <i class="fas fa-times-circle"></i> OUT OF STOCK
                            </div>
                        @else
                            <div style="position: absolute; top: 15px; left: 15px; background: linear-gradient(135deg, #28a745, #20c997); color: white; padding: 8px 15px; border-radius: 20px; font-size: 12px; font-weight: bold; z-index: 10; box-shadow: 0 4px 15px rgba(40,167,69,0.3);">
                                <i class="fas fa-check-circle"></i> IN STOCK
                            </div>
                        @endif
                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" style="width: 100%; height: 400px; object-fit: cover; transition: transform 0.4s ease;" onmouseover="this.style.transform='scale(1.05)';" onmouseout="this.style.transform='scale(1)';">
                        <div class="des" style="padding: 25px; background: white;">
                            <span style="color: #6c757d; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 8px;">{{ $product->brand ?? 'Brand' }}</span>
                            <h5 style="color: #343a40; font-size: 20px; margin: 10px 0; font-weight: 600; line-height: 1.4;">{{ $product->name }}</h5>
                            <div class="star" style="margin: 15px 0;">
                                <i class="fas fa-star" style="color: #ffc107; margin-right: 3px;"></i>
                                <i class="fas fa-star" style="color: #ffc107; margin-right: 3px;"></i>
                                <i class="fas fa-star" style="color: #ffc107; margin-right: 3px;"></i>
                                <i class="fas fa-star" style="color: #ffc107; margin-right: 3px;"></i>
                                <i class="fas fa-star" style="color: #ffc107; margin-right: 3px;"></i>
                                <span style="color: #6c757d; font-size: 14px; margin-left: 8px;">(4.8)</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px;">
                                <h4 style="color: #28a745; font-size: 24px; font-weight: bold; margin: 0;">${{ number_format($product->price, 2) }}</h4>
                                <div style="display: flex; gap: 10px; align-items: center;">
                                    @auth
                                        @if($product->quantity > 0)
                                        <form action="{{ route('cart.add', $product->id) }}" method="POST" style="display: inline;" onclick="event.stopPropagation();">
                                            @csrf
                                            <button type="submit" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 50%; width: 45px; height: 45px; cursor: pointer; color: white; font-size: 18px; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(102,126,234,0.3);" onmouseover="this.style.transform='scale(1.1)'; this.style.boxShadow='0 6px 20px rgba(102,126,234,0.4)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 15px rgba(102,126,234,0.3)';">
                                                <i class="fa-solid fa-cart-plus"></i>
                                            </button>
                                        </form>
                                        @else
                                        <button style="background: #dc3545; border: none; border-radius: 50%; width: 45px; height: 45px; cursor: not-allowed; color: white; font-size: 18px; opacity: 0.6;" disabled>
                                            <i class="fa-solid fa-cart-plus"></i>
                                        </button>
                                        @endif
                                    @else
                                        <a href="{{ route('signup') }}" onclick="event.stopPropagation();" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 50%; width: 45px; height: 45px; cursor: pointer; color: white; font-size: 18px; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(102,126,234,0.3); text-decoration: none; display: inline-flex; align-items: center; justify-content: center;" onmouseover="this.style.transform='scale(1.1)'; this.style.boxShadow='0 6px 20px rgba(102,126,234,0.4)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 15px rgba(102,126,234,0.3)';">
                                            <i class="fa-solid fa-cart-plus"></i>
                                        </a>
                                    @endauth
                                    <button onclick="window.location.href=this.parentElement.parentElement.parentElement.parentElement.dataset.url;" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border: none; border-radius: 50%; width: 45px; height: 45px; cursor: pointer; color: white; font-size: 18px; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(240,147,251,0.3);" onmouseover="this.style.transform='scale(1.1)'; this.style.boxShadow='0 6px 20px rgba(240,147,251,0.4)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 15px rgba(240,147,251,0.3)';">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div style="text-align: center; padding: 80px 20px; background: white; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1);">
                        <i class="fas fa-box-open" style="font-size: 64px; color: #6c757d; margin-bottom: 20px;"></i>
                        <h3 style="color: #343a40; font-size: 24px; margin-bottom: 15px;">No Products Available</h3>
                        <p style="color: #6c757d; font-size: 16px; margin-bottom: 30px;">We're working on adding amazing products to our collection. Check back soon!</p>
                        @auth
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('products.create') }}" style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 30px; border-radius: 25px; text-decoration: none; font-weight: bold; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 25px rgba(102,126,234,0.3)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                    <i class="fas fa-plus" style="margin-right: 10px;"></i>Add Products
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="sm-banner" class="section-p1">
        <div class="banner-box">
            <h4>Crazy Deals</h4>
            <h2>Buy 1 get 1 free</h2>
            <span>The best classic dress is on sale at ZZL</span>
            <button class="white">Learn More</button>
        </div>
        <div class="banner-box banner-box2">
            <h4>Summer/Winter</h4>
            <h2>Upcomming season</h2>
            <span>The best classic dress is on sale at ZZL</span>
            <button class="white">Collection</button>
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