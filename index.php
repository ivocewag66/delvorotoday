<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delvorotoday Coffee Shop - Authentic Coffee Experience Since 2018</title>
    <meta name="description" content="Delvorotoday Coffee Shop offers freshly roasted coffee beans, artisan beverages, and homemade pastries in a cozy atmosphere. Visit us for the perfect coffee experience with locally sourced ingredients and friendly service.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Georgia', serif;
            line-height: 1.6;
            color: #2c1810;
            background-color: #faf8f5;
        }

        .nav-container-x7k9 {
            background: linear-gradient(135deg, #8b4513, #a0522d);
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav-wrapper-m3p8 {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo-brand-q5w2 {
            font-size: 2rem;
            font-weight: bold;
            color: #fff;
            text-decoration: none;
        }

        .nav-menu-r8t4 {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-link-b6y1 {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
            cursor: pointer;
        }

        .nav-link-b6y1:hover {
            color: #f4e4bc;
        }

        .hero-section-z9n5 {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.pexels.com/photos/302899/pexels-photo-302899.jpeg') center/cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 80px;
        }

        .hero-content-l4h7 {
            max-width: 800px;
            padding: 2rem;
        }

        .hero-title-k8m3 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero-subtitle-p2v9 {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-button-w5x1 {
            background: #d2691e;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .cta-button-w5x1:hover {
            background: #b8860b;
            transform: translateY(-2px);
        }

        .section-wrapper-j7k2 {
            max-width: 1200px;
            margin: 0 auto;
            padding: 4rem 2rem;
        }

        .section-title-n4m8 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #8b4513;
        }

        .about-grid-f3q6 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
            margin-bottom: 4rem;
        }

        .about-text-s9r7 {
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .about-image-t2y5 {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .about-image-t2y5 img {
            width: 100%;
            height: 300px;
            object-fit: cover;
        }

        .services-grid-u8i4 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .service-card-v6o3 {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .service-card-v6o3:hover {
            transform: translateY(-5px);
        }

        .service-icon-a1d8 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .service-title-c7h9 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #8b4513;
        }

        .history-timeline-x4n2 {
            position: relative;
            padding: 2rem 0;
        }

        .timeline-item-e5p1 {
            display: flex;
            margin-bottom: 3rem;
            align-items: center;
        }

        .timeline-year-g8k7 {
            background: #8b4513;
            color: white;
            padding: 1rem;
            border-radius: 50%;
            font-weight: bold;
            min-width: 80px;
            text-align: center;
            margin-right: 2rem;
        }

        .timeline-content-h3m6 {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
            flex: 1;
        }

        .reviews-container-i9q4 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .review-card-j2w8 {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            position: relative;
        }

        .review-stars-k6t3 {
            color: #ffd700;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .review-text-l8r5 {
            font-style: italic;
            margin-bottom: 1rem;
            line-height: 1.6;
        }

        .review-author-m4y7 {
            font-weight: bold;
            color: #8b4513;
        }

        .specialty-section-n7u9 {
            background: linear-gradient(135deg, #f4e4bc, #deb887);
            padding: 4rem 0;
            margin: 4rem 0;
        }

        .specialty-grid-o3i6 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .specialty-item-p8e2 {
            text-align: center;
            padding: 2rem;
        }

        .specialty-image-q5a4 {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 1rem;
            display: block;
            border: 5px solid white;
        }

        .community-section-r9s7 {
            background: white;
            padding: 4rem 0;
        }

        .community-content-s2f1 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .footer-main-t6h8 {
            background: #2c1810;
            color: white;
            padding: 3rem 0 1rem;
        }

        .footer-grid-u4k3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section-v7m9 h3 {
            margin-bottom: 1rem;
            color: #d2691e;
        }

        .footer-link-w1n5 {
            color: #ccc;
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
            transition: color 0.3s ease;
        }

        .footer-link-w1n5:hover {
            color: #d2691e;
        }

        .phone-link-x8p2 {
            color: #d2691e;
            text-decoration: none;
            font-weight: bold;
        }

        .modal-overlay-y3q7 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
        }

        .modal-content-z5r4 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 15px;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            width: 90%;
        }

        .modal-close-a9b6 {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: none;
            border: none;
            font-size: 2rem;
            cursor: pointer;
            color: #8b4513;
        }

        .brewing-methods-b4c8 {
            background: #f9f7f4;
            padding: 4rem 0;
        }

        .method-cards-c7d2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .method-card-d1e5 {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-left: 4px solid #8b4513;
        }

        @media (max-width: 768px) {
            .nav-menu-r8t4 {
                flex-direction: column;
                gap: 1rem;
            }
            
            .hero-title-k8m3 {
                font-size: 2.5rem;
            }
            
            .about-grid-f3q6,
            .community-content-s2f1 {
                grid-template-columns: 1fr;
            }
            
            .timeline-item-e5p1 {
                flex-direction: column;
                text-align: center;
            }
            
            .timeline-year-g8k7 {
                margin-right: 0;
                margin-bottom: 1rem;
            }
        }
    </style>
</head>
<body>
    <nav class="nav-container-x7k9">
        <div class="nav-wrapper-m3p8">
            <a href="#home" class="logo-brand-q5w2">Delvorotoday</a>
            <ul class="nav-menu-r8t4">
                <li><a href="#home" class="nav-link-b6y1">Home</a></li>
                <li><a href="#about" class="nav-link-b6y1">About Us</a></li>
                <li><a href="#services" class="nav-link-b6y1">Services</a></li>
                <li><a href="#specialties" class="nav-link-b6y1">Specialties</a></li>
                <li><a href="#brewing" class="nav-link-b6y1">Brewing Methods</a></li>
                <li><a href="#history" class="nav-link-b6y1">Our Story</a></li>
                <li><a href="#community" class="nav-link-b6y1">Community</a></li>
                <li><a href="#reviews" class="nav-link-b6y1">Reviews</a></li>
                <li><a href="#" class="nav-link-b6y1" onclick="openModal('privacy')">Privacy</a></li>
                <li><a href="#" class="nav-link-b6y1" onclick="openModal('terms')">Terms</a></li>
            </ul>
        </div>
    </nav>

    <section id="home" class="hero-section-z9n5">
        <div class="hero-content-l4h7">
            <h1 class="hero-title-k8m3">Welcome to Delvorotoday</h1>
            <p class="hero-subtitle-p2v9">Where every cup tells a story of passion, craftsmanship, and community connection</p>
            <a href="#about" class="cta-button-w5x1">Discover Our Journey</a>
        </div>
    </section>

    <section id="about" class="section-wrapper-j7k2">
        <h2 class="section-title-n4m8">About Delvorotoday Coffee</h2>
        <div class="about-grid-f3q6">
            <div class="about-text-s9r7">
                <p>At Delvorotoday, we believe that coffee is more than just a beverage – it's a moment of connection, a daily ritual that brings people together. Since our founding in 2018, we have been dedicated to serving exceptional coffee experiences that celebrate both tradition and innovation.</p>
                <p>Our commitment extends beyond the perfect cup. We work directly with coffee farmers, ensuring fair trade practices while bringing you the finest beans from around the world. Every morning, our skilled baristas craft each drink with precision and care, creating an atmosphere where conversations flow as smoothly as our coffee.</p>
                <p>Located in the heart of downtown, Delvorotoday has become a gathering place for students, professionals, artists, and coffee enthusiasts who appreciate quality and authenticity in every sip.</p>
            </div>
            <div class="about-image-t2y5">
                <img src="https://images.pexels.com/photos/1307698/pexels-photo-1307698.jpeg" alt="Delvorotoday Coffee Shop Interior">
            </div>
        </div>
    </section>

    <section id="services" class="section-wrapper-j7k2">
        <h2 class="section-title-n4m8">Our Services</h2>
        <div class="services-grid-u8i4">
            <div class="service-card-v6o3">
                <div class="service-icon-a1d8">☕</div>
                <h3 class="service-title-c7h9">Artisan Coffee</h3>
                <p>Hand-crafted espresso drinks, pour-over coffee, and cold brew made with freshly roasted beans sourced from sustainable farms worldwide.</p>
            </div>
            <div class="service-card-v6o3">
                <div class="service-icon-a1d8">🥐</div>
                <h3 class="service-title-c7h9">Fresh Pastries</h3>
                <p>Daily baked croissants, muffins, scones, and seasonal treats made with locally sourced ingredients and traditional recipes.</p>
            </div>
            <div class="service-card-v6o3">
                <div class="service-icon-a1d8">📚</div>
                <h3 class="service-title-c7h9">Study Space</h3>
                <p>Comfortable seating areas with free WiFi, perfect for students, remote workers, and anyone seeking a productive environment.</p>
            </div>
            <div class="service-card-v6o3">
                <div class="service-icon-a1d8">🎵</div>
                <h3 class="service-title-c7h9">Live Music</h3>
                <p>Weekly acoustic performances featuring local musicians, creating an intimate atmosphere for music lovers and coffee enthusiasts.</p>
            </div>
            <div class="service-card-v6o3">
                <div class="service-icon-a1d8">🌱</div>
                <h3 class="service-title-c7h9">Coffee Education</h3>
                <p>Monthly cupping sessions and brewing workshops where customers can learn about coffee origins, processing methods, and brewing techniques.</p>
            </div>
            <div class="service-card-v6o3">
                <div class="service-icon-a1d8">🎉</div>
                <h3 class="service-title-c7h9">Private Events</h3>
                <p>Host your book club, business meeting, or celebration in our cozy space with customized catering and beverage options.</p>
            </div>
        </div>
    </section>

    <section id="specialties" class="specialty-section-n7u9">
        <div class="section-wrapper-j7k2">
            <h2 class="section-title-n4m8">Our Signature Specialties</h2>
            <div class="specialty-grid-o3i6">
                <div class="specialty-item-p8e2">
                    <img src="https://images.pexels.com/photos/851555/pexels-photo-851555.jpeg" alt="Signature Blend" class="specialty-image-q5a4">
                    <h3>Delvorotoday Signature Blend</h3>
                    <p>A carefully balanced medium roast combining Ethiopian and Colombian beans, offering notes of chocolate and citrus with a smooth finish.</p>
                </div>
                <div class="specialty-item-p8e2">
                    <img src="https://images.pexels.com/photos/312418/pexels-photo-312418.jpeg" alt="Cold Brew" class="specialty-image-q5a4">
                    <h3>Slow-Steeped Cold Brew</h3>
                    <p>Our signature cold brew is steeped for 18 hours, creating a smooth, naturally sweet concentrate perfect for any season.</p>
                </div>
                <div class="specialty-item-p8e2">
                    <img src="https://images.pexels.com/photos/1251175/pexels-photo-1251175.jpeg" alt="Latte Art" class="specialty-image-q5a4">
                    <h3>Artisan Latte Creations</h3>
                    <p>Our skilled baristas create beautiful latte art using locally sourced milk, turning each drink into a work of art.</p>
                </div>
                <div class="specialty-item-p8e2">
                    <img src="https://images.pexels.com/photos/1251176/pexels-photo-1251176.jpeg" alt="Seasonal Drinks" class="specialty-image-q5a4">
                    <h3>Seasonal Specialties</h3>
                    <p>Rotating seasonal menu featuring unique flavors like maple cinnamon in fall and refreshing fruit-infused drinks in summer.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="brewing" class="brewing-methods-b4c8">
        <div class="section-wrapper-j7k2">
            <h2 class="section-title-n4m8">Brewing Methods We Master</h2>
            <div class="method-cards-c7d2">
                <div class="method-card-d1e5">
                    <h3>Pour Over V60</h3>
                    <p>Our baristas use the Hario V60 method to highlight the unique characteristics of single-origin coffees, controlling water temperature and pour technique for optimal extraction.</p>
                </div>
                <div class="method-card-d1e5">
                    <h3>French Press</h3>
                    <p>A classic immersion method that produces a full-bodied cup with rich oils and sediment, perfect for those who enjoy a robust coffee experience.</p>
                </div>
                <div class="method-card-d1e5">
                    <h3>Espresso Machine</h3>
                    <p>Our professional-grade espresso machine ensures consistent pressure and temperature, creating the perfect foundation for lattes, cappuccinos, and americanos.</p>
                </div>
                <div class="method-card-d1e5">
                    <h3>Chemex</h3>
                    <p>The elegant Chemex brewing method produces a clean, bright cup by filtering out oils and fine particles, showcasing the coffee's natural flavors.</p>
                </div>
                <div class="method-card-d1e5">
                    <h3>AeroPress</h3>
                    <p>This innovative brewing device combines immersion and pressure to create a smooth, concentrated coffee that's perfect for experimenting with different recipes.</p>
                </div>
                <div class="method-card-d1e5">
                    <h3>Siphon Brewing</h3>
                    <p>Our weekend specialty features the theatrical siphon method, using vacuum pressure to create a clean, aromatic cup that's as entertaining to watch as it is to drink.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="history" class="section-wrapper-j7k2">
        <h2 class="section-title-n4m8">Our Story Through Time</h2>
        <div class="history-timeline-x4n2">
            <div class="timeline-item-e5p1">
                <div class="timeline-year-g8k7">2018</div>
                <div class="timeline-content-h3m6">
                    <h3>The Beginning</h3>
                    <p>Sarah Martinez and David Chen, two coffee enthusiasts who met at a cupping event, decided to open Delvorotoday in a small 800-square-foot space downtown. With just three tables and a dream, they began serving hand-crafted coffee to early morning commuters and local students.</p>
                </div>
            </div>
            <div class="timeline-item-e5p1">
                <div class="timeline-year-g8k7">2019</div>
                <div class="timeline-content-h3m6">
                    <h3>Community Growth</h3>
                    <p>Word spread quickly about the exceptional coffee and warm atmosphere. We introduced our first signature blend and began hosting weekly open mic nights, establishing ourselves as a cultural hub in the neighborhood. Our customer base grew from 50 to over 300 regular visitors.</p>
                </div>
            </div>
            <div class="timeline-item-e5p1">
                <div class="timeline-year-g8k7">2020</div>
                <div class="timeline-content-h3m6">
                    <h3>Adaptation and Innovation</h3>
                    <p>During challenging times, we pivoted to offer online ordering, contactless pickup, and home delivery services. We also launched our coffee subscription service, allowing customers to enjoy our freshly roasted beans at home while supporting local coffee farmers.</p>
                </div>
            </div>
            <div class="timeline-item-e5p1">
                <div class="timeline-year-g8k7">2021</div>
                <div class="timeline-content-h3m6">
                    <h3>Expansion and Recognition</h3>
                    <p>We expanded to our current 1,500-square-foot location, doubling our seating capacity and adding a dedicated roasting area. Delvorotoday was featured in the City Coffee Guide as "Best Neighborhood Coffee Shop" and began supplying beans to three local restaurants.</p>
                </div>
            </div>
            <div class="timeline-item-e5p1">
                <div class="timeline-year-g8k7">2022</div>
                <div class="timeline-content-h3m6">
                    <h3>Sustainability Focus</h3>
                    <p>We achieved our goal of sourcing 100% fair-trade, organic coffee beans and implemented comprehensive recycling and composting programs. Our partnership with Green Earth Initiative helped us reduce waste by 75% and earned us the Sustainable Business Award.</p>
                </div>
            </div>
            <div class="timeline-item-e5p1">
                <div class="timeline-year-g8k7">2023</div>
                <div class="timeline-content-h3m6">
                    <h3>Educational Outreach</h3>
                    <p>We launched our coffee education program, offering monthly workshops on brewing techniques, coffee origins, and sustainable farming practices. Our "Coffee & Conversation" series has hosted over 50 events, featuring guest speakers from the coffee industry and local community leaders.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="community" class="community-section-r9s7">
        <div class="section-wrapper-j7k2">
            <h2 class="section-title-n4m8">Community Connection</h2>
            <div class="community-content-s2f1">
                <div>
                    <h3>Supporting Local Artists</h3>
                    <p>Our walls showcase rotating exhibitions featuring work from local artists, photographers, and craftspeople. Each month, we host an opening reception where the community can meet the artists and enjoy special coffee pairings inspired by the featured artwork.</p>
                    
                    <h3>Student-Friendly Environment</h3>
                    <p>We understand the importance of having a quiet, comfortable space for studying. Our designated study areas feature ample power outlets, comfortable seating, and a "quiet hours" policy during exam periods. Students receive a 10% discount with valid ID.</p>
                    
                    <h3>Environmental Responsibility</h3>
                    <p>Beyond fair-trade sourcing, we've implemented a comprehensive sustainability program including biodegradable cups, a customer cup discount program, and partnerships with local urban farms for our food ingredients. Our coffee grounds are donated to community gardens.</p>
                </div>
                <div>
                    <img src="https://images.pexels.com/photos/1797103/pexels-photo-1797103.jpeg" alt="Community gathering at Delvorotoday" style="width: 100%; border-radius: 15px;">
                </div>
            </div>
        </div>
    </section>

    <section id="reviews" class="section-wrapper-j7k2">
        <h2 class="section-title-n4m8">What Our Customers Say</h2>
        <div class="reviews-container-i9q4">
            <div class="review-card-j2w8">
                <div class="review-stars-k6t3">★★★★★</div>
                <p class="review-text-l8r5">"Delvorotoday has become my second home. The coffee is consistently excellent, and the atmosphere is perfect for both work and relaxation. Sarah and her team remember my order and always greet me with a smile. It's rare to find such genuine hospitality these days."</p>
                <div class="review-author-m4y7">- Emily Rodriguez, Graphic Designer</div>
            </div>
            <div class="review-card-j2w8">
                <div class="review-stars-k6t3">★★★★★</div>
                <p class="review-text-l8r5">"As a coffee enthusiast who's traveled extensively, I can confidently say that Delvorotoday serves some of the best coffee I've ever had. Their single-origin Ethiopian is phenomenal, and the baristas really know their craft. The latte art is just a bonus!"</p>
                <div class="review-author-m4y7">- Michael Thompson, Software Engineer</div>
            </div>
            <div class="review-card-j2w8">
                <div class="review-stars-k6t3">★★★★★</div>
                <p class="review-text-l8r5">"I love bringing my book club here every month. The staff is accommodating, the pastries are fresh and delicious, and the ambiance is perfect for our discussions. The seasonal drinks are always a hit with our group."</p>
                <div class="review-author-m4y7">- Jennifer Park, Teacher</div>
            </div>
            <div class="review-card-j2w8">
                <div class="review-stars-k6t3">★★★★★</div>
                <p class="review-text-l8r5">"Delvorotoday isn't just a coffee shop; it's a community hub. I've attended several of their educational workshops and learned so much about coffee. The owners are passionate about what they do, and it shows in every cup."</p>
                <div class="review-author-m4y7">- Robert Kim, Local Business Owner</div>
            </div>
            <div class="review-card-j2w8">
                <div class="review-stars-k6t3">★★★★★</div>
                <p class="review-text-l8r5">"The cold brew here is absolutely incredible - smooth, rich, and never bitter. I've tried to recreate it at home but nothing comes close. The staff is knowledgeable and always happy to explain their brewing process."</p>
                <div class="review-author-m4y7">- Amanda Foster, Marketing Manager</div>
            </div>
            <div class="review-card-j2w8">
                <div class="review-stars-k6t3">★★★★★</div>
                <p class="review-text-l8r5">"I'm a regular here and have never been disappointed. The consistency in quality is remarkable, and I appreciate their commitment to sustainability. Knowing that my coffee purchase supports fair-trade farmers makes each cup taste even better."</p>
                <div class="review-author-m4y7">- Daniel Martinez, Environmental Consultant</div>
            </div>
        </div>
    </section>

    <footer class="footer-main-t6h8">
        <div class="section-wrapper-j7k2">
            <div class="footer-grid-u4k3">
                <div class="footer-section-v7m9">
                    <h3>Contact Information</h3>
                    <p>📍 428 Maple Street, Downtown District</p>
                    <p>📧 hello@delvorotoday.com</p>
                    <p>📞 <a href="tel:+15551234567" class="phone-link-x8p2">(555) 123-4567</a></p>
                    <p>🕒 Mon-Fri: 6:30 AM - 8:00 PM</p>
                    <p>🕒 Sat-Sun: 7:00 AM - 9:00 PM</p>
                </div>
                <div class="footer-section-v7m9">
                    <h3>Quick Links</h3>
                    <a href="#about" class="footer-link-w1n5">About Us</a>
                    <a href="#services" class="footer-link-w1n5">Our Services</a>
                    <a href="#specialties" class="footer-link-w1n5">Specialties</a>
                    <a href="#brewing" class="footer-link-w1n5">Brewing Methods</a>
                    <a href="#history" class="footer-link-w1n5">Our Story</a>
                    <a href="#community" class="footer-link-w1n5">Community</a>
                </div>
                <div class="footer-section-v7m9">
                    <h3>Connect With Us</h3>
                    <p>Follow us for daily coffee inspiration, brewing tips, and community events.</p>
                    <p>📧 Newsletter: Subscribe for weekly coffee education and exclusive offers</p>
                    <p>🎵 Live Music: Every Friday 7-9 PM</p>
                    <p>📚 Coffee Workshops: First Saturday of each month</p>
                </div>
                <div class="footer-section-v7m9">
                    <h3>Our Commitment</h3>
                    <p>✓ 100% Fair Trade Certified</p>
                    <p>✓ Organic & Sustainable Sourcing</p>
                    <p>✓ Supporting Local Farmers</p>
                    <p>✓ Zero Waste Initiative</p>
                    <p>✓ Community Education Programs</p>
                </div>
            </div>
            <div style="text-align: center; padding-top: 2rem; border-top: 1px solid #444; margin-top: 2rem;">
                <p>© 2024 Delvorotoday Coffee Shop. All rights reserved. | 
                <a href="#" onclick="openModal('privacy')" class="footer-link-w1n5">Privacy Policy</a> | 
                <a href="#" onclick="openModal('terms')" class="footer-link-w1n5">Terms of Service</a></p>
            </div>
        </div>
    </footer>

    <!-- Privacy Policy Modal -->
    <div id="privacy-modal" class="modal-overlay-y3q7">
        <div class="modal-content-z5r4">
            <button class="modal-close-a9b6" onclick="closeModal('privacy')">×</button>
            <h2>Privacy Policy</h2>
            <p><strong>Last updated: January 2024</strong></p>
            
            <h3>Information We Collect</h3>
            <p>At Delvorotoday Coffee Shop, we collect information you provide directly to us, such as when you create an account, make a purchase, sign up for our newsletter, or contact us for support.</p>
            
            <h3>How We Use Your Information</h3>
            <p>We use the information we collect to:</p>
            <ul>
                <li>Process transactions and send related information</li>
                <li>Send you technical notices and support messages</li>
                <li>Communicate with you about products, services, and events</li>
                <li>Monitor and analyze trends and usage</li>
                <li>Improve our services and develop new features</li>
            </ul>
            
            <h3>Information Sharing</h3>
            <p>We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except as described in this policy.</p>
            
            <h3>Data Security</h3>
            <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.</p>
            
            <h3>Cookies</h3>
            <p>We use cookies to enhance your experience, analyze site usage, and assist in our marketing efforts. You can control cookie settings through your browser.</p>
            
            <h3>Contact Us</h3>
            <p>If you have questions about this Privacy Policy, please contact us at privacy@delvorotoday.com or call <a href="tel:+15551234567" class="phone-link-x8p2">(555) 123-4567</a>.</p>
        </div>
    </div>

    <!-- Terms of Service Modal -->
    <div id="terms-modal" class="modal-overlay-y3q7">
        <div class="modal-content-z5r4">
            <button class="modal-close-a9b6" onclick="closeModal('terms')">×</button>
            <h2>Terms of Service</h2>
            <p><strong>Last updated: January 2024</strong></p>
            
            <h3>Acceptance of Terms</h3>
            <p>By accessing and using Delvorotoday Coffee Shop services, you accept and agree to be bound by the terms and provision of this agreement.</p>
            
            <h3>Use of Services</h3>
            <p>You may use our services for lawful purposes only. You agree not to use the services:</p>
            <ul>
                <li>In any way that violates applicable laws or regulations</li>
                <li>To transmit or procure sending of any unsolicited advertising</li>
                <li>To impersonate or attempt to impersonate the company or employees</li>
                <li>To engage in any conduct that restricts others' use of services</li>
            </ul>
            
            <h3>Orders and Payment</h3>
            <p>All orders are subject to acceptance and availability. We reserve the right to refuse or cancel orders at our discretion. Payment is due at time of order unless other arrangements have been made.</p>
            
            <h3>Intellectual Property</h3>
            <p>The service and its original content, features, and functionality are owned by Delvorotoday Coffee Shop and are protected by international copyright, trademark, and other intellectual property laws.</p>
            
            <h3>Limitation of Liability</h3>
            <p>In no event shall Delvorotoday Coffee Shop be liable for any indirect, incidental, special, consequential, or punitive damages resulting from your use of our services.</p>
            
            <h3>Changes to Terms</h3>
            <p>We reserve the right to modify these terms at any time. Changes will be effective immediately upon posting on our website.</p>
            
            <h3>Contact Information</h3>
            <p>Questions about the Terms of Service should be sent to us at legal@delvorotoday.com or <a href="tel:+15551234567" class="phone-link-x8p2">(555) 123-4567</a>.</p>
        </div>
    </div>

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Modal functions
        function openModal(type) {
            const modal = document.getElementById(type + '-modal');
            if (modal) {
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden';
            }
        }

        function closeModal(type) {
            const modal = document.getElementById(type + '-modal');
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        }

        // Close modal when clicking outside
        window.addEventListener('click', function(e) {
            if (e.target.classList.contains('modal-overlay-y3q7')) {
                e.target.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });

        // Add scroll effect to navigation
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('.nav-container-x7k9');
            if (window.scrollY > 100) {
                nav.style.background = 'linear-gradient(135deg, rgba(139, 69, 19, 0.95), rgba(160, 82, 45, 0.95))';
                nav.style.backdropFilter = 'blur(10px)';
            } else {
                nav.style.background = 'linear-gradient(135deg, #8b4513, #a0522d)';
                nav.style.backdropFilter = 'none';
            }
        });

        // Animate elements on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.addEventListener('DOMContentLoaded', function() {
            const animateElements = document.querySelectorAll('.service-card-v6o3, .review-card-j2w8, .timeline-item-e5p1, .method-card-d1e5');
            
            animateElements.forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(30px)';
                el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(el);
            });
        });

        // Add hover effects to service cards
        document.querySelectorAll('.service-card-v6o3').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.boxShadow = '0 15px 35px rgba(0,0,0,0.15)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.boxShadow = '0 5px 20px rgba(0,0,0,0.1)';
            });
        });

        // Dynamic year update
        document.addEventListener('DOMContentLoaded', function() {
            const currentYear = new Date().getFullYear();
            const copyrightText = document.querySelector('footer p');
            if (copyrightText) {
                copyrightText.innerHTML = copyrightText.innerHTML.replace('2024', currentYear);
            }
        });

        // Add loading animation
        window.addEventListener('load', function() {
            document.body.style.opacity = '0';
            document.body.style.transition = 'opacity 0.5s ease';
            setTimeout(() => {
                document.body.style.opacity = '1';
            }, 100);
        });

        // Mobile menu toggle (if needed for smaller screens)
        function toggleMobileMenu() {
            const navMenu = document.querySelector('.nav-menu-r8t4');
            navMenu.classList.toggle('mobile-active');
        }

        // Add CSS for mobile menu
        const mobileStyles = `
            @media (max-width: 768px) {
                .nav-menu-r8t4.mobile-active {
                    position: absolute;
                    top: 100%;
                    left: 0;
                    width: 100%;
                    background: rgba(139, 69, 19, 0.98);
                    padding: 1rem;
                    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
                }
            }
        `;

        // Add mobile styles to head
        const styleSheet = document.createElement('style');
        styleSheet.textContent = mobileStyles;
        document.head.appendChild(styleSheet);
    </script>
</body>
</html>

