<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CivicConnect - Smart City Complaint Management</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; padding: 0; display: flex; height: 100vh; overflow: hidden; background: #F1F5F9; font-family: 'Inter', sans-serif; }
        .auth-split { display: flex; width: 100%; height: 100vh; }
        
        /* Left Side: Full Height Background with Government Blue Overlay */
        .auth-left { flex: 1.2; position: relative; overflow: hidden; display: flex; flex-direction: column; justify-content: flex-end; padding: 4rem; }
        
        .slideshow-wrapper { position: absolute; inset: 0; width: 100%; height: 100%; z-index: 1; }
        .slide { position: absolute; inset: 0; width: 100%; height: 100%; background-size: cover; background-position: center; opacity: 0; transition: opacity 1.5s cubic-bezier(0.4, 0, 0.2, 1); }
        .active-slide { opacity: 1; }
        
        /* Dark Blue / Trustworthy Government Overlay - Softened */
        .auth-left::after { content: ''; position: absolute; inset: 0; background: linear-gradient(135deg, rgba(15, 23, 42, 0.5) 0%, rgba(30, 58, 138, 0.65) 100%); z-index: 2; }
        
        .left-content { position: relative; z-index: 3; color: white; max-width: 500px; margin-bottom: 2rem; }
        
        .left-content h2 { font-size: 3.5rem; font-weight: 800; letter-spacing: -1.5px; margin-bottom: 1.5rem; text-shadow: 0 4px 6px rgba(0,0,0,0.4); line-height: 1.1; color: #ffffff !important; }
        .feature-list { list-style: none; padding: 0; margin: 0 0 3rem 0; }
        .feature-list li { display: flex; align-items: center; margin-bottom: 1rem; font-size: 1.15rem; font-weight: 500; color: #E0E7FF; letter-spacing: -0.2px; }
        .feature-list li::before { content: '✓'; display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; background: rgba(255,255,255,0.2); border-radius: 50%; margin-right: 12px; font-size: 0.8rem; color: #fff; font-weight: bold; }
        
        /* Clean Government Style Slideshow Indicators */
        .dots-container { position: relative; z-index: 3; display: flex; gap: 12px; }
        .dot { cursor: pointer; height: 6px; width: 30px; background-color: rgba(255,255,255,0.3); border-radius: 4px; transition: all 0.3s ease; }
        .dot.active-dot { background-color: #fff; width: 50px; }

        /* Right Side: Trustworthy Login Form Card */
        .auth-right { flex: 1; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 2rem; overflow-y: auto; }
        
        .auth-card { width: 100%; max-width: 460px; background: #fff; padding: 3rem; border-radius: 16px; box-shadow: 0 20px 40px -10px rgba(0,0,0,0.08), 0 0 0 1px rgba(0,0,0,0.02); }
        
        .auth-logo { height: 80px; margin-bottom: 2.5rem; display: block; }
        
        /* Premium White Card Form Styles */
        .form-label { font-weight: 600 !important; color: #334155 !important; font-size: 0.9rem !important; margin-bottom: 0.5rem !important; display: block; }
        .form-control { border-radius: 8px !important; padding: 0.85rem 1rem !important; border: 1.5px solid #E2E8F0 !important; background-color: #F8FAFC !important; transition: all 0.2s ease !important; font-size: 0.95rem !important; width: 100%; box-sizing: border-box; }
        .form-control:focus { background-color: #fff !important; border-color: #2563EB !important; box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1) !important; outline: none !important; }
        
        .btn-primary { border-radius: 8px !important; font-weight: 600 !important; font-size: 1.05rem !important; padding: 0.85rem !important; background-color: #1E3A8A !important; border: none !important; transition: all 0.2s ease !important; color: #fff !important; width: 100%; display: block; text-align: center; cursor: pointer; letter-spacing: -0.2px; }
        .btn-primary:hover { background-color: #1E40AF !important; transform: translateY(-1px); box-shadow: 0 10px 15px -3px rgba(30, 58, 138, 0.2) !important; }
        
        .auth-header-text { font-size: 1.75rem; font-weight: 700; color: #0F172A; margin-bottom: 0.5rem; letter-spacing: -0.5px; }
        .auth-sub-text { color: #64748B; font-size: 0.95rem; margin-bottom: 2.5rem; }
        
        @media (max-width: 1000px) {
            .auth-left { display: none; }
            .auth-right { background-color: #fff; }
            .auth-card { box-shadow: none; padding: 2rem; }
        }
    </style>
</head>
<body>
    <div class="auth-split">
        <div class="auth-left">
            <div class="slideshow-wrapper">
                <div class="slide active-slide" id="slide1" style="background-image: url('{{ asset('track.png') }}');"></div>
                <div class="slide" id="slide2" style="background-image: url('{{ asset('fast-work.png') }}');"></div>
            </div>
            
            <div class="left-content">
                <h2>Transparent Tracking</h2>
                <ul class="feature-list">
                    <li>Live complaint updates</li>
                    <li>Fast civic response</li>
                    <li>Department monitoring</li>
                </ul>
                <div class="dots-container">
                    <span class="dot active-dot" onclick="currentSlide(1)"></span>
                    <span class="dot" onclick="currentSlide(2)"></span>
                </div>
            </div>
        </div>
        <div class="auth-right">
            <div class="auth-card">
                <a href="/">
                    <img src="{{ asset('logo.png') }}" alt="CivicConnect Logo" class="auth-logo">
                </a>
                
                @if(session('success'))
                    <div style="background-color: #EFF6FF; color: #1E40AF; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; border: 1px solid #BFDBFE; font-size: 0.9rem; font-weight: 500;">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div style="background-color: #FEF2F2; color: #DC2626; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; border: 1px solid #FECACA; font-size: 0.9rem; font-weight: 500;">
                        {{ session('error') }}
                    </div>
                @endif
                
                @yield('content')
            </div>
        </div>
    </div>

    <script>
        let slideIndex = 1;
        let slideInterval = setInterval(nextSlide, 6000);

        function nextSlide() {
            slideIndex = slideIndex === 1 ? 2 : 1;
            showSlides(slideIndex);
        }

        function currentSlide(n) { 
            clearInterval(slideInterval);
            slideIndex = n;
            showSlides(slideIndex);
            slideInterval = setInterval(nextSlide, 6000);
        }

        function showSlides(n) {
            let slides = document.getElementsByClassName("slide");
            let dots = document.getElementsByClassName("dot");
            
            for (let i = 0; i < slides.length; i++) {
                slides[i].classList.remove("active-slide");
            }
            for (let i = 0; i < dots.length; i++) {
                dots[i].classList.remove("active-dot");
            }
            
            slides[n-1].classList.add("active-slide");
            dots[n-1].classList.add("active-dot");
        }
    </script>
</body>
</html>
