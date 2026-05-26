<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .testimonials {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }
        
        .testimonial-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid #dee2e6;
        }
        
        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .testimonial-icon {
            font-size: 40px;
            color: #667eea;
            margin-bottom: 15px;
        }
        
        .testimonial-card p {
            color: #495057;
            font-size: 16px;
            line-height: 1.6;
            margin: 15px 0;
        }
        
        .testimonial-author {
            margin: 15px 0;
        }
        
        .testimonial-author strong {
            color: #343a40;
            font-size: 18px;
            display: block;
        }
        
        .testimonial-author span {
            color: #6c757d;
            font-size: 14px;
        }
        
        .rating {
            color: #ffc107;
            margin-top: 10px;
        }
        
        .testimonial-card h4 {
            color: #343a40;
            margin: 15px 0;
            font-size: 20px;
        }
        
        @media (max-width: 768px) {
            .testimonials {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .testimonial-card {
                padding: 20px;
            }
            
            #form-details form {
                padding: 20px !important;
            }
            
            #form-details h2 {
                font-size: 24px !important;
            }
        }
        
        input:focus, textarea:focus {
            outline: none;
            border-color: #667eea !important;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .contact-info li {
            list-style: none;
            transition: transform 0.2s;
        }
        
        .contact-info li:hover {
            transform: translateX(5px);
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
               <li><a href="{{ route('blog') }}">Blog</a></li>
               <li><a  href="{{ route('about') }}">About</a></li>
               <li><a class="active"  href="{{ route('contact') }}">Contact</a></li>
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

    <section id="page-header" class="contact-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 80px 0; text-align: center;">
        <h2 style="color: white; font-size: 48px; margin: 0 0 15px 0; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">#Contact Us</h2>
        <p style="color: rgba(255,255,255,0.9); font-size: 20px; margin: 0; text-shadow: 1px 1px 2px rgba(0,0,0,0.3);">We'd love to hear from you! Get in touch with our team</p>
    </section>
   <section id="contact-details" class="section-p1">
<div class="details">
    <span style="color: #667eea; font-weight: bold; font-size: 14px; text-transform: uppercase; letter-spacing: 1px;">GET IN TOUCH</span>
    <h2 style="color: #343a40; margin: 15px 0 30px 0; font-size: 32px;">Visit one of our store locations or contact us today</h2>
    <h3 style="color: #495057; margin-bottom: 20px;">Head Office</h3>
    <div class="contact-info">
        <li style="margin-bottom: 15px;"><i class="fa-solid fa-map" style="color: #667eea; margin-right: 10px;"></i>
        <p style="display: inline; color: #495057;">Gujrat Institute of Management Sciences (GIMS)</p>
        </li>
        <li style="margin-bottom: 15px;"><i class="fa-solid fa-envelope" style="color: #667eea; margin-right: 10px;"></i>
        <a href="mailto:zaidahmed20042004@gmail.com" style="color: #495057; text-decoration: none;">zaidahmed20042004@gmail.com</a>
        </li>
        <li style="margin-bottom: 15px;">
        <i class="fa-brands fa-whatsapp" style="color: #25d366; margin-right: 10px;"></i>
        <a href="https://wa.me/923422454713" target="_blank" style="color: #495057; text-decoration: none;">WhatsApp: +923422454713</a>
        </li>
        <li style="margin-bottom: 15px;">
        <i class="fab fa-instagram" style="color: #e4405f; margin-right: 10px;"></i>
        <a href="https://instagram.com/zaidahmed20042004" target="_blank" style="color: #495057; text-decoration: none;">@zaidahmed20042004</a>
        </li>
        <li style="margin-bottom: 15px;">
<i class="fa-solid fa-clock" style="color: #667eea; margin-right: 10px;"></i>
<p style="display: inline; color: #495057;">Monday to Friday: 9:00am to 9:00pm</p>
        </li>
    </div>
</div>
<div id="map">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3363.3484413773817!2d74.09193797640455!3d32.54354467376207!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x391f1ba44869e439%3A0x6236d4a47f42c9b5!2sGujrat%20Institute%20of%20Management%20Sciences%20PMAS%20Arid%20Agriculture%20University%20Rwp%20(Gujrat)!5e0!3m2!1sen!2s!4v1751093990261!5m2!1sen!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>

   </section>
<section id="form-details" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); padding: 60px 0; margin-top: 40px;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        <form action="" style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            <span style="color: #667eea; font-weight: bold; font-size: 14px; text-transform: uppercase; letter-spacing: 1px;">LEAVE A MESSAGE</span>
            <h2 style="color: #343a40; margin: 15px 0 30px 0; font-size: 32px;">We love to hear from you</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 20px;">
                <input type="text" placeholder="Your Name" name="" id="" style="padding: 15px; border: 2px solid #dee2e6; border-radius: 8px; font-size: 16px; transition: border-color 0.3s;">
                <input type="text" placeholder="Email" name="" id="" style="padding: 15px; border: 2px solid #dee2e6; border-radius: 8px; font-size: 16px; transition: border-color 0.3s;">
            </div>
            <input type="text" placeholder="Subject" name="" id="" style="width: 100%; padding: 15px; border: 2px solid #dee2e6; border-radius: 8px; font-size: 16px; margin-bottom: 20px; transition: border-color 0.3s;">
            <textarea name="" id="" cols="30" rows="8" placeholder="Your MESSAGE" style="width: 100%; padding: 15px; border: 2px solid #dee2e6; border-radius: 8px; font-size: 16px; resize: vertical; transition: border-color 0.3s;"></textarea>
            <button class="normal" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 15px 40px; border-radius: 8px; font-size: 18px; font-weight: bold; cursor: pointer; transition: transform 0.3s; margin-top: 20px;">Submit</button>
        </form>
    <div class="testimonials">
        <div class="testimonial-card">
            <div class="testimonial-icon">
                <i class="fas fa-quote-left"></i>
            </div>
            <p>"Amazing shopping experience! Fast delivery and excellent customer service. Highly recommend ZZL Store!"</p>
            <div class="testimonial-author">
                <strong>Zoha Faisal</strong>
                <span>Verified Customer</span>
            </div>
            <div class="rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
        </div>
        <div class="testimonial-card">
            <div class="testimonial-icon">
                <i class="fas fa-truck"></i>
            </div>
            <h4>Free Shipping</h4>
            <p>On orders over $50. Fast and reliable delivery to your doorstep.</p>
        </div>
        <div class="testimonial-card">
            <div class="testimonial-icon">
                <i class="fas fa-shield-alt"></i>
            </div>
            <h4>Secure Payments</h4>
            <p>100% secure checkout with multiple payment options available.</p>
        </div>
        <div class="testimonial-card">
            <div class="testimonial-icon">
                <i class="fas fa-headset"></i>
            </div>
            <h4>24/7 Support</h4>
            <p>Our customer service team is always ready to help you with any questions.</p>
        </div>
        <div class="testimonial-card">
            <div class="testimonial-icon">
                <i class="fas fa-undo"></i>
            </div>
            <h4>Easy Returns</h4>
            <p>30-day return policy for your peace of mind when shopping with us.</p>
        </div>
        <div class="testimonial-card">
            <div class="testimonial-icon">
                <i class="fas fa-award"></i>
            </div>
            <h4>Quality Guarantee</h4>
            <p>All our products come with quality assurance and satisfaction guarantee.</p>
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