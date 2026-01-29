<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zorellahome Nail Salon - Professional Nail Care Services</title>
    <meta name="description" content="Zorellahome Nail Salon offers exceptional nail care services including manicures, pedicures, nail art, and gel treatments. Visit us for beautiful, healthy nails in a relaxing environment.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #2c3e50;
            background-color: #fef5f8;
        }

        .nav8x4m2p {
            background: linear-gradient(135deg, #ff6b9d 0%, #c44569 100%);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav8x4m2p ul {
            list-style: none;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .nav8x4m2p ul li {
            margin: 0 15px;
        }

        .nav8x4m2p ul li a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            padding: 5px 10px;
            border-radius: 5px;
        }

        .nav8x4m2p ul li a:hover {
            background-color: rgba(255,255,255,0.2);
        }

        .hero9k2l5w {
            background: linear-gradient(rgba(255,107,157,0.8), rgba(196,69,105,0.8)), url('https://images.pexels.com/photos/3997379/pexels-photo-3997379.jpeg?auto=compress&cs=tinysrgb&w=1200') center/cover;
            color: white;
            text-align: center;
            padding: 120px 20px;
        }

        .hero9k2l5w h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .hero9k2l5w p {
            font-size: 1.3rem;
            max-width: 800px;
            margin: 0 auto 30px;
        }

        .cta7n3x9q {
            display: inline-block;
            background-color: white;
            color: #c44569;
            padding: 15px 40px;
            text-decoration: none;
            border-radius: 30px;
            font-weight: bold;
            font-size: 1.1rem;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .cta7n3x9q:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }

        .container4p8m1z {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 20px;
        }

        .section6t2k9r {
            margin-bottom: 80px;
        }

        .section6t2k9r h2 {
            font-size: 2.5rem;
            color: #c44569;
            margin-bottom: 30px;
            text-align: center;
            position: relative;
            padding-bottom: 15px;
        }

        .section6t2k9r h2:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, #ff6b9d, #c44569);
            border-radius: 2px;
        }

        .grid3w7h5n {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .card5m9p2x {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }

        .card5m9p2x:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .card5m9p2x h3 {
            color: #c44569;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .card5m9p2x p {
            color: #555;
            line-height: 1.8;
        }

        .img8r4n2k {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .history2x9m5p {
            background: linear-gradient(135deg, #ffeef5 0%, #ffe0ec 100%);
            padding: 60px 20px;
            margin: 60px 0;
        }

        .timeline4k8n3r {
            max-width: 900px;
            margin: 0 auto;
        }

        .timeline4k8n3r .item7p2m9x {
            background: white;
            padding: 25px;
            margin-bottom: 25px;
            border-left: 5px solid #c44569;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .timeline4k8n3r .item7p2m9x h4 {
            color: #c44569;
            font-size: 1.3rem;
            margin-bottom: 10px;
        }

        .reviews9n5k2m {
            background: white;
            padding: 60px 20px;
        }

        .review6x3p8n {
            background: #fef5f8;
            padding: 30px;
            margin-bottom: 25px;
            border-radius: 12px;
            border: 2px solid #ffd4e5;
        }

        .review6x3p8n .name4m7k2p {
            color: #c44569;
            font-weight: bold;
            font-size: 1.2rem;
            margin-bottom: 10px;
        }

        .review6x3p8n .stars2n8k5x {
            color: #ffa500;
            font-size: 1.3rem;
            margin-bottom: 10px;
        }

        .footer3k9m7p {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 50px 20px 30px;
        }

        .footer3k9m7p .content8x2n5k {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 30px;
        }

        .footer3k9m7p h3 {
            color: #ff6b9d;
            margin-bottom: 20px;
        }

        .footer3k9m7p a {
            color: #ecf0f1;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer3k9m7p a:hover {
            color: #ff6b9d;
        }

        .footer3k9m7p .phone5k2m9x {
            font-size: 1.3rem;
            font-weight: bold;
            display: block;
            margin: 10px 0;
        }

        .copyright7n3k8m {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: #bdc3c7;
        }

        .modal2k9n5x {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.6);
            overflow-y: auto;
        }

        .modal2k9n5x .content9m3k7p {
            background-color: white;
            margin: 50px auto;
            padding: 40px;
            border-radius: 15px;
            max-width: 800px;
            position: relative;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }

        .close8x4n2k {
            color: #c44569;
            float: right;
            font-size: 35px;
            font-weight: bold;
            cursor: pointer;
            line-height: 20px;
        }

        .close8x4n2k:hover {
            color: #ff6b9d;
        }

        .modal2k9n5x h2 {
            color: #c44569;
            margin-bottom: 20px;
        }

        .modal2k9n5x h3 {
            color: #c44569;
            margin-top: 25px;
            margin-bottom: 15px;
        }

        .modal2k9n5x p, .modal2k9n5x ul {
            margin-bottom: 15px;
            line-height: 1.8;
            color: #555;
        }

        .modal2k9n5x ul {
            margin-left: 20px;
        }

        .link4n8k2m {
            color: #c44569;
            cursor: pointer;
            text-decoration: underline;
        }

        .link4n8k2m:hover {
            color: #ff6b9d;
        }

        .process3k7m9n {
            background: white;
            padding: 60px 20px;
        }

        .step5n2k8x {
            display: flex;
            align-items: center;
            margin-bottom: 40px;
            gap: 30px;
        }

        .step5n2k8x:nth-child(even) {
            flex-direction: row-reverse;
        }

        .step5n2k8x .number7k3m2p {
            background: linear-gradient(135deg, #ff6b9d, #c44569);
            color: white;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: bold;
            flex-shrink: 0;
        }

        .step5n2k8x .text9m4k7n {
            flex: 1;
        }

        .benefits8k2n5m {
            background: linear-gradient(135deg, #ffeef5 0%, #ffe0ec 100%);
            padding: 60px 20px;
        }

        .benefit4m7k3n {
            background: white;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 10px;
            border-left: 5px solid #ff6b9d;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        }

        .team9k3m7x {
            background: white;
            padding: 60px 20px;
        }

        .member5n8k2m {
            text-align: center;
            padding: 20px;
        }

        .member5n8k2m img {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
            border: 5px solid #ffd4e5;
        }

        .member5n8k2m h4 {
            color: #c44569;
            font-size: 1.3rem;
            margin-bottom: 10px;
        }

        @media (max-width: 768px) {
            .hero9k2l5w h1 {
                font-size: 2rem;
            }

            .hero9k2l5w p {
                font-size: 1rem;
            }

            .section6t2k9r h2 {
                font-size: 2rem;
            }

            .step5n2k8x {
                flex-direction: column !important;
                text-align: center;
            }

            .nav8x4m2p ul {
                flex-direction: column;
                align-items: center;
            }

            .nav8x4m2p ul li {
                margin: 5px 0;
            }
        }

        .faq7k3m9n {
            background: white;
            padding: 60px 20px;
        }

        .faq7k3m9n .question2n8k5m {
            background: #fef5f8;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            border-left: 4px solid #c44569;
        }

        .faq7k3m9n .question2n8k5m h4 {
            color: #c44569;
            margin-bottom: 10px;
        }

        .gallery5m9k3x {
            padding: 60px 20px;
            background: linear-gradient(135deg, #ffeef5 0%, #ffe0ec 100%);
        }

        .gallery5m9k3x .images8k2n7m {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }

        .gallery5m9k3x .images8k2n7m img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .gallery5m9k3x .images8k2n7m img:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body>

    <nav class="nav8x4m2p">
        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#services">Services</a></li>
            <li><a href="#about">About Us</a></li>
            <li><a href="#history">Our History</a></li>
            <li><a href="#process">Our Process</a></li>
            <li><a href="#benefits">Benefits</a></li>
            <li><a href="#team">Our Team</a></li>
            <li><a href="#gallery">Gallery</a></li>
            <li><a href="#faq">FAQ</a></li>
            <li><a href="#reviews">Reviews</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>

    <section id="home" class="hero9k2l5w">
        <h1>Zorellahome Nail Salon</h1>
        <p>Welcome to Zorellahome, where your nails receive the exceptional care they deserve. Our experienced technicians specialize in creating beautiful, healthy nails that make you feel confident and radiant. <a href="#services" class="cta7n3x9q" style="color: #c44569; background: white; padding: 5px 15px; border-radius: 20px; text-decoration: none; font-size: 0.9rem;">Click here to continue</a> exploring our comprehensive range of nail care services tailored to your unique style and preferences.</p>
        <a href="#services" class="cta7n3x9q">Explore Our Services</a>
    </section>

    <div class="container4p8m1z">
        <section id="services" class="section6t2k9r">
            <h2>Our Nail Services</h2>
            <div class="grid3w7h5n">
                <div class="card5m9p2x">
                    <img src="https://images.pexels.com/photos/3997386/pexels-photo-3997386.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Manicure Services" class="img8r4n2k">
                    <h3>Classic Manicure</h3>
                    <p>Our classic manicure treatment includes nail shaping, cuticle care, hand massage, and polish application. We use high-quality products that nourish your nails while providing long-lasting color and shine. Each session is customized to address your specific nail health needs and aesthetic preferences.</p>
                </div>
                <div class="card5m9p2x">
                    <img src="https://images.pexels.com/photos/3997987/pexels-photo-3997987.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Pedicure Services" class="img8r4n2k">
                    <h3>Deluxe Pedicure</h3>
                    <p>Experience ultimate relaxation with our deluxe pedicure service featuring foot soaking, exfoliation, callus removal, nail trimming, cuticle treatment, massage, and polish. We focus on both beauty and foot health, ensuring your feet feel refreshed and rejuvenated after every visit to our salon.</p>
                </div>
                <div class="card5m9p2x">
                    <img src="https://images.pexels.com/photos/3997392/pexels-photo-3997392.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Gel Nails" class="img8r4n2k">
                    <h3>Gel Nail Application</h3>
                    <p>Our gel nail services provide chip-resistant, glossy nails that last for weeks. The gel formula strengthens natural nails while offering vibrant color options. Our technicians are trained in proper application and removal techniques to maintain the health and integrity of your natural nails throughout the process.</p>
                </div>
                <div class="card5m9p2x">
                    <img src="https://images.pexels.com/photos/3997399/pexels-photo-3997399.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Nail Art" class="img8r4n2k">
                    <h3>Creative Nail Art</h3>
                    <p>Express your personality through custom nail art designs. From simple accents to intricate patterns, our artists create unique designs that reflect your individual style. We stay current with the latest trends while also offering timeless classic designs that never go out of fashion.</p>
                </div>
                <div class="card5m9p2x">
                    <img src="https://images.pexels.com/photos/3997388/pexels-photo-3997388.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Acrylic Nails" class="img8r4n2k">
                    <h3>Acrylic Extensions</h3>
                    <p>Achieve the length and shape you desire with our professional acrylic nail extensions. We carefully sculpt each nail to create a natural appearance while providing durability and strength. Our acrylics are applied with precision to ensure comfort and longevity without damaging your natural nails.</p>
                </div>
                <div class="card5m9p2x">
                    <img src="https://images.pexels.com/photos/3997390/pexels-photo-3997390.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Nail Repair" class="img8r4n2k">
                    <h3>Nail Repair & Treatment</h3>
                    <p>Restore damaged or weak nails with our specialized repair treatments. We use strengthening formulas and techniques to rebuild nail structure and promote healthy growth. Our treatments address various nail concerns including brittleness, splitting, and discoloration to bring your nails back to optimal health.</p>
                </div>
            </div>
        </section>

        <section id="about" class="section6t2k9r">
            <h2>About Zorellahome Nail Salon</h2>
            <div class="card5m9p2x">
                <p>Zorellahome Nail Salon has been serving our community with dedication and passion for beautiful nails. Our establishment focuses on providing exceptional nail care services in a comfortable and welcoming environment. We believe that nail care is not just about aesthetics but also about maintaining healthy nails and promoting overall well-being.</p>
                <p>Our team consists of certified nail technicians who continuously update their skills and knowledge to bring you the latest techniques and trends in nail care. We prioritize hygiene and safety, using sterilized tools and following strict sanitation protocols to ensure your complete peace of mind during every visit.</p>
                <p>At Zorellahome, we understand that each client has unique needs and preferences. That's why we offer personalized consultations to help you choose the perfect services and designs that complement your lifestyle and personality. <a href="#contact" class="cta7n3x9q" style="padding: 8px 20px; font-size: 0.95rem;">Click here to continue</a> and schedule your appointment today to experience the Zorellahome difference.</p>
            </div>
        </section>
    </div>

    <section id="history" class="history2x9m5p">
        <div class="container4p8m1z">
            <h2 style="text-align: center; color: #c44569; font-size: 2.5rem; margin-bottom: 50px;">Our Journey Through Time</h2>
            <div class="timeline4k8n3r">
                <div class="item7p2m9x">
                    <h4>2015 - The Beginning</h4>
                    <p>Zorellahome Nail Salon opened its doors with a vision to revolutionize nail care in our community. Starting with just three technicians and a small space, we focused on building relationships with our clients and delivering exceptional service that exceeded expectations. Our founder, inspired by years of experience in the beauty industry, wanted to create a space where artistry met professionalism.</p>
                </div>
                <div class="item7p2m9x">
                    <h4>2017 - Expansion and Growth</h4>
                    <p>Due to overwhelming support from our loyal clients, we expanded our salon space and doubled our team of skilled technicians. This growth allowed us to introduce new services including advanced nail art techniques and specialized treatments. We invested in state-of-the-art equipment and premium products to ensure our clients received the best possible care.</p>
                </div>
                <div class="item7p2m9x">
                    <h4>2019 - Innovation and Excellence</h4>
                    <p>We introduced eco-friendly and health-conscious nail care options, becoming one of the first salons in the area to offer non-toxic polish alternatives. Our commitment to sustainability and client health set us apart in the industry. We also launched our signature nail treatment line, developed specifically to address common nail concerns while promoting natural beauty.</p>
                </div>
                <div class="item7p2m9x">
                    <h4>2021 - Community Recognition</h4>
                    <p>Zorellahome received recognition from local business associations for outstanding service and community involvement. We began hosting nail care workshops and educational sessions, sharing our expertise with aspiring nail technicians and beauty enthusiasts. Our commitment to giving back to the community became an integral part of our mission.</p>
                </div>
                <div class="item7p2m9x">
                    <h4>2023 - Present Day Excellence</h4>
                    <p>Today, Zorellahome stands as a trusted name in nail care, serving hundreds of satisfied clients monthly. We continue to evolve, incorporating the latest technologies and techniques while maintaining the personal touch that has been our hallmark since day one. Our team has grown to include specialists in various nail care disciplines, ensuring comprehensive service for all your nail needs.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="process" class="process3k7m9n">
        <div class="container4p8m1z">
            <h2 style="text-align: center; color: #c44569; font-size: 2.5rem; margin-bottom: 50px;">Our Service Process</h2>
            <div class="step5n2k8x">
                <div class="number7k3m2p">1</div>
                <div class="text9m4k7n">
                    <h3>Consultation and Assessment</h3>
                    <p>Every service begins with a thorough consultation where we discuss your nail goals, assess the current condition of your nails, and recommend appropriate treatments. We take time to understand your lifestyle, preferences, and any specific concerns you may have. This personalized approach ensures that we create a treatment plan tailored specifically to your needs.</p>
                </div>
            </div>
            <div class="step5n2k8x">
                <div class="number7k3m2p">2</div>
                <div class="text9m4k7n">
                    <h3>Preparation and Sanitization</h3>
                    <p>We prepare your nails using professional-grade tools that have been thoroughly sterilized according to industry standards. Our preparation process includes gentle cleaning, shaping, and cuticle care. We believe that proper preparation is essential for achieving beautiful, long-lasting results while maintaining the health of your natural nails.</p>
                </div>
            </div>
            <div class="step5n2k8x">
                <div class="number7k3m2p">3</div>
                <div class="text9m4k7n">
                    <h3>Treatment Application</h3>
                    <p>Our skilled technicians apply your chosen treatment with precision and care. Whether it's polish, gel, acrylics, or nail art, we use high-quality products and proven techniques to ensure flawless application. Throughout the process, we maintain open communication, checking in with you to ensure your comfort and satisfaction with the results.</p>
                </div>
            </div>
            <div class="step5n2k8x">
                <div class="number7k3m2p">4</div>
                <div class="text9m4k7n">
                    <h3>Finishing Touches and Aftercare</h3>
                    <p>We complete your service with finishing touches that enhance the longevity and appearance of your nails. Before you leave, we provide detailed aftercare instructions and product recommendations to help you maintain your beautiful nails at home. We're always available to answer questions and provide support between appointments.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="benefits" class="benefits8k2n5m">
        <div class="container4p8m1z">
            <h2 style="text-align: center; color: #c44569; font-size: 2.5rem; margin-bottom: 50px;">Why Choose Zorellahome</h2>
            <div class="benefit4m7k3n">
                <h3>Experienced Professional Technicians</h3>
                <p>Our team consists of licensed and certified nail technicians with years of experience in the industry. Each member undergoes continuous training to stay updated with the latest techniques, trends, and safety protocols. Their expertise ensures that you receive top-quality service every time you visit our salon.</p>
            </div>
            <div class="benefit4m7k3n">
                <h3>Strict Hygiene Standards</h3>
                <p>We maintain the highest standards of cleanliness and sanitation. All tools are sterilized using hospital-grade equipment, and we follow comprehensive hygiene protocols that exceed industry requirements. Your safety and health are our top priorities, and we never compromise on sanitation practices.</p>
            </div>
            <div class="benefit4m7k3n">
                <h3>Quality Products and Materials</h3>
                <p>We exclusively use professional-grade products from reputable brands known for their quality and safety. Our polish selection includes options for every preference, including long-lasting formulas, quick-dry varieties, and health-conscious alternatives. We regularly evaluate and update our product inventory to ensure we're offering the best available options.</p>
            </div>
            <div class="benefit4m7k3n">
                <h3>Personalized Service Approach</h3>
                <p>We recognize that every client is unique, and we tailor our services accordingly. From the initial consultation to the final result, we focus on understanding and meeting your individual needs. Our personalized approach has earned us a reputation for exceptional customer service and client satisfaction.</p>
            </div>
            <div class="benefit4m7k3n">
                <h3>Comfortable Relaxing Environment</h3>
                <p>Our salon is designed to provide a peaceful escape from daily stress. We've created a welcoming atmosphere where you can relax and enjoy your nail care experience. Comfortable seating, soothing ambiance, and attentive service combine to make each visit a pleasant and rejuvenating experience.</p>
            </div>
            <div class="benefit4m7k3n">
                <h3>Flexible Scheduling Options</h3>
                <p>We understand that our clients have busy schedules, which is why we offer flexible appointment times including evenings and weekends. Our efficient booking system makes it easy to schedule appointments at your convenience. Walk-ins are also welcome when availability permits, ensuring you can get the nail care you need when you need it.</p>
            </div>
        </div>
    </section>

    <section id="team" class="team9k3m7x">
        <div class="container4p8m1z">
            <h2 style="text-align: center; color: #c44569; font-size: 2.5rem; margin-bottom: 50px;">Meet Our Expert Team</h2>
            <div class="grid3w7h5n">
                <div class="member5n8k2m">
                    <img src="https://images.pexels.com/photos/3992656/pexels-photo-3992656.jpeg?auto=compress&cs=tinysrgb&w=400" alt="Sarah Martinez">
                    <h4>Sarah Martinez</h4>
                    <p>Lead Nail Technician</p>
                    <p>With over 12 years of experience, Sarah specializes in intricate nail art and gel applications. Her attention to detail and creative vision have made her a favorite among clients seeking unique designs.</p>
                </div>
                <div class="member5n8k2m">
                    <img src="https://images.pexels.com/photos/3992675/pexels-photo-3992675.jpeg?auto=compress&cs=tinysrgb&w=400" alt="Jennifer Thompson">
                    <h4>Jennifer Thompson</h4>
                    <p>Senior Manicurist</p>
                    <p>Jennifer brings 9 years of expertise in classic and modern manicure techniques. She's known for her gentle touch and ability to transform damaged nails into healthy, beautiful ones.</p>
                </div>
                <div class="member5n8k2m">
                    <img src="https://images.pexels.com/photos/3992511/pexels-photo-3992511.jpeg?auto=compress&cs=tinysrgb&w=400" alt="Michelle Chen">
                    <h4>Michelle Chen</h4>
                    <p>Acrylic Specialist</p>
                    <p>Michelle is our go-to expert for acrylic extensions and sculpting. Her 8 years of experience ensure perfectly shaped, natural-looking enhancements that clients love.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="gallery" class="gallery5m9k3x">
        <div class="container4p8m1z">
            <h2 style="text-align: center; color: #c44569; font-size: 2.5rem; margin-bottom: 20px;">Our Work Gallery</h2>
            <p style="text-align: center; max-width: 800px; margin: 0 auto 40px; color: #555;">Explore our collection of beautiful nail designs and transformations. Each image represents our commitment to excellence and artistic expression. <a href="#contact" class="link4n8k2m">Click here to continue</a> to our contact section to book your appointment.</p>
            <div class="images8k2n7m">
                <img src="https://images.pexels.com/photos/3997376/pexels-photo-3997376.jpeg?auto=compress&cs=tinysrgb&w=400" alt="Nail Design 1">
                <img src="https://images.pexels.com/photos/3997378/pexels-photo-3997378.jpeg?auto=compress&cs=tinysrgb&w=400" alt="Nail Design 2">
                <img src="https://images.pexels.com/photos/3997381/pexels-photo-3997381.jpeg?auto=compress&cs=tinysrgb&w=400" alt="Nail Design 3">
                <img src="https://images.pexels.com/photos/3997383/pexels-photo-3997383.jpeg?auto=compress&cs=tinysrgb&w=400" alt="Nail Design 4">
                <img src="https://images.pexels.com/photos/3997393/pexels-photo-3997393.jpeg?auto=compress&cs=tinysrgb&w=400" alt="Nail Design 5">
                <img src="https://images.pexels.com/photos/3997395/pexels-photo-3997395.jpeg?auto=compress&cs=tinysrgb&w=400" alt="Nail Design 6">
            </div>
        </div>
    </section>

    <section id="faq" class="faq7k3m9n">
        <div class="container4p8m1z">
            <h2 style="text-align: center; color: #c44569; font-size: 2.5rem; margin-bottom: 50px;">Frequently Asked Questions</h2>
            <div class="question2n8k5m">
                <h4>How long does a typical manicure appointment take?</h4>
                <p>A standard manicure typically takes between 45 to 60 minutes, depending on the specific services included. Gel manicures may require additional time for proper curing. We recommend allowing extra time if you're adding nail art or other enhancements to ensure we can complete your service without rushing.</p>
            </div>
            <div class="question2n8k5m">
                <h4>How often should I get my nails done?</h4>
                <p>For regular polish, we recommend visits every 1-2 weeks. Gel manicures typically last 2-3 weeks, while acrylic fills are usually needed every 2-3 weeks. The frequency depends on your nail growth rate, lifestyle, and personal preferences. Our technicians can provide personalized recommendations during your consultation.</p>
            </div>
            <div class="question2n8k5m">
                <h4>Do you accept walk-in appointments?</h4>
                <p>Yes, we welcome walk-in clients based on availability. However, we recommend scheduling an appointment to ensure your preferred time slot and technician are available. You can call us or book online for guaranteed service at your convenience.</p>
            </div>
            <div class="question2n8k5m">
                <h4>What should I do to prepare for my nail appointment?</h4>
                <p>Please arrive with clean hands and remove any existing polish if possible. Avoid cutting your cuticles at home before your appointment, as our technicians will properly care for them. If you have any nail concerns or allergies, please inform us when booking so we can prepare accordingly.</p>
            </div>
            <div class="question2n8k5m">
                <h4>Are your products safe and non-toxic?</h4>
                <p>We prioritize your health and safety by offering a range of products including non-toxic and eco-friendly options. Our standard products meet all safety regulations, and we're happy to discuss specific product ingredients and alternatives if you have sensitivities or preferences.</p>
            </div>
            <div class="question2n8k5m">
                <h4>Can you accommodate special requests or custom designs?</h4>
                <p>Absolutely! We love creating custom designs tailored to your vision. Bring inspiration photos or describe your ideas, and our talented nail artists will work with you to bring them to life. For complex designs, we may recommend booking extra time to ensure perfect execution.</p>
            </div>
        </div>
    </section>

    <section id="reviews" class="reviews9n5k2m">
        <div class="container4p8m1z">
            <h2 style="text-align: center; color: #c44569; font-size: 2.5rem; margin-bottom: 50px;">What Our Clients Say</h2>
            <div class="review6x3p8n">
                <div class="name4m7k2p">Amanda Richardson</div>
                <div class="stars2n8k5x">★★★★★</div>
                <p>I've been coming to Zorellahome for over two years now and I couldn't be happier with the service. Sarah always knows exactly what I want and executes it perfectly. The salon is always clean, the staff is friendly, and my nails always look amazing. I've tried other salons but nothing compares to the quality and care I receive here.</p>
            </div>
            <div class="review6x3p8n">
                <div class="name4m7k2p">Rebecca Foster</div>
                <div class="stars2n8k5x">★★★★★</div>
                <p>Best nail salon experience I've ever had! The attention to detail is incredible and they really take their time to make sure everything is perfect. I came in with damaged nails and after a few treatments, they're healthier than ever. The atmosphere is relaxing and I always leave feeling pampered and beautiful.</p>
            </div>
            <div class="review6x3p8n">
                <div class="name4m7k2p">Jessica Morgan</div>
                <div class="stars2n8k5x">★★★★★</div>
                <p>Zorellahome has become my go-to spot for all my nail needs. Jennifer is absolutely wonderful and always makes me feel welcome. The gel manicures last for weeks without chipping, which is perfect for my busy lifestyle. I appreciate how they prioritize hygiene and use quality products. Highly recommend!</p>
            </div>
            <div class="review6x3p8n">
                <div class="name4m7k2p">Lisa Patterson</div>
                <div class="stars2n8k5x">★★★★★</div>
                <p>I'm extremely particular about my nails and Zorellahome exceeds my expectations every single time. Michelle did an amazing job on my acrylic extensions - they look so natural and feel comfortable. The entire team is professional, skilled, and genuinely cares about their clients. This is the only salon I trust with my nails.</p>
            </div>
            <div class="review6x3p8n">
                <div class="name4m7k2p">Karen Williams</div>
                <div class="stars2n8k5x">★★★★★</div>
                <p>What a fantastic salon! I discovered Zorellahome through a friend's recommendation and I'm so glad I did. The nail art designs are creative and beautifully executed. The staff takes time to understand what you want and offers helpful suggestions. The prices are reasonable for the exceptional quality of service you receive.</p>
            </div>
            <div class="review6x3p8n">
                <div class="name4m7k2p">Michelle Davis</div>
                <div class="stars2n8k5x">★★★★★</div>
                <p>I've been a loyal client for three years and have never been disappointed. The consistency in quality is remarkable. Whether I'm getting a simple manicure or elaborate nail art, the results are always stunning. The salon is beautiful, comfortable, and the staff makes you feel like family. Worth every visit!</p>
            </div>
        </div>
    </section>

    <section id="contact" class="footer3k9m7p">
        <div class="content8x2n5k">
            <div>
                <h3>Zorellahome Nail Salon</h3>
                <p>Your destination for beautiful, healthy nails. We're committed to providing exceptional service in a welcoming environment.</p>
                <p style="margin-top: 20px;">Visit us today and experience the difference that professional nail care can make.</p>
            </div>
            <div>
                <h3>Contact Information</h3>
                <p><strong>Phone:</strong> <a href="tel:+15558742390" class="phone5k2m9x">+1 (555) 874-2390</a></p>
                <p><strong>Email:</strong> <a href="mailto:info@zorellahome.com">info@zorellahome.com</a></p>
                <p><strong>Address:</strong> 2847 Blossom Street, Springfield, IL 62701</p>
            </div>
            <div>
                <h3>Business Hours</h3>
                <p>Monday - Friday: 9:00 AM - 7:00 PM</p>
                <p>Saturday: 9:00 AM - 6:00 PM</p>
                <p>Sunday: 10:00 AM - 5:00 PM</p>
                <p style="margin-top: 15px;"><em>Walk-ins welcome, appointments preferred</em></p>
            </div>
            <div>
                <h3>Quick Links</h3>
                <p><a href="#services">Our Services</a></p>
                <p><a href="#about">About Us</a></p>
                <p><a href="#gallery">Gallery</a></p>
                <p><span class="link4n8k2m" onclick="openModal('privacy')">Privacy Policy</span></p>
                <p><span class="link4n8k2m" onclick="openModal('terms')">Terms of Service</span></p>
            </div>
        </div>
        <div class="copyright7n3k8m">
            <p>&copy; 2024 Zorellahome Nail Salon. All rights reserved. Professional nail care services for beautiful, healthy nails.</p>
        </div>
    </section>

    <div id="privacyModal" class="modal2k9n5x">
        <div class="content9m3k7p">
            <span class="close8x4n2k" onclick="closeModal('privacy')">&times;</span>
            <h2>Privacy Policy</h2>
            <p><strong>Last Updated: January 2024</strong></p>
            
            <h3>Information We Collect</h3>
            <p>Zorellahome Nail Salon collects personal information that you provide to us when booking appointments, including your name, phone number, email address, and service preferences. We may also collect information about your nail health and any allergies or sensitivities to ensure we provide safe and appropriate services.</p>
            
            <h3>How We Use Your Information</h3>
            <p>We use the information we collect to:</p>
            <ul>
                <li>Schedule and manage your appointments</li>
                <li>Communicate with you about services and promotions</li>
                <li>Maintain records of your service history and preferences</li>
                <li>Improve our services and customer experience</li>
                <li>Send appointment reminders and follow-up communications</li>
            </ul>
            
            <h3>Information Protection</h3>
            <p>We implement appropriate security measures to protect your personal information from unauthorized access, alteration, disclosure, or destruction. Your information is stored securely and accessed only by authorized personnel who need it to provide services to you.</p>
            
            <h3>Information Sharing</h3>
            <p>We do not sell, trade, or rent your personal information to third parties. We may share information with service providers who assist us in operating our business, but only to the extent necessary and under strict confidentiality agreements.</p>
            
            <h3>Your Rights</h3>
            <p>You have the right to access, correct, or delete your personal information at any time. You may also opt out of promotional communications while still receiving appointment-related messages. Contact us to exercise these rights.</p>
            
            <h3>Cookies and Tracking</h3>
            <p>Our website may use cookies to enhance your browsing experience. These cookies help us understand how visitors use our site and allow us to improve functionality. You can disable cookies in your browser settings if you prefer.</p>
            
            <h3>Changes to Privacy Policy</h3>
            <p>We may update this privacy policy periodically to reflect changes in our practices or legal requirements. We will notify you of significant changes through our website or direct communication.</p>
            
            <h3>Contact Us</h3>
            <p>If you have questions about this privacy policy or how we handle your information, please contact us at <a href="tel:+15558742390">+1 (555) 874-2390</a> or <a href="mailto:info@zorellahome.com">info@zorellahome.com</a>.</p>
        </div>
    </div>

    <div id="termsModal" class="modal2k9n5x">
        <div class="content9m3k7p">
            <span class="close8x4n2k" onclick="closeModal('terms')">&times;</span>
            <h2>Terms of Service</h2>
            <p><strong>Last Updated: January 2024</strong></p>
            
            <h3>Acceptance of Terms</h3>
            <p>By booking and receiving services at Zorellahome Nail Salon, you agree to comply with and be bound by these Terms of Service. Please read them carefully before using our services. If you do not agree with these terms, please do not book appointments or use our services.</p>
            
            <h3>Appointment Policies</h3>
            <p>Appointments can be scheduled by phone, online, or in person. We recommend booking in advance to secure your preferred time slot. If you need to cancel or reschedule, please provide at least 24 hours notice. Late cancellations or no-shows may result in a cancellation fee.</p>
            
            <h3>Service Guidelines</h3>
            <p>Our technicians will provide services according to professional standards and your specifications. We reserve the right to refuse service if we determine that a requested service may damage your nails or if you arrive with a contagious nail condition. Your safety and nail health are our priorities.</p>
            
            <h3>Payment Terms</h3>
            <p>Payment is due at the time of service. We accept cash, credit cards, and debit cards. Gratuities are appreciated but not required. All service fees are subject to applicable taxes.</p>
            
            <h3>Client Responsibilities</h3>
            <p>Clients are expected to:</p>
            <ul>
                <li>Arrive on time for scheduled appointments</li>
                <li>Inform us of any allergies or sensitivities before service</li>
                <li>Follow aftercare instructions provided by technicians</li>
                <li>Treat staff and other clients with respect</li>
                <li>Maintain appropriate hygiene standards</li>
            </ul>
            
            <h3>Liability Limitations</h3>
            <p>While we take every precaution to ensure safe and satisfactory services, Zorellahome Nail Salon is not liable for allergic reactions to products, nail damage resulting from failure to follow aftercare instructions, or dissatisfaction with services that were performed according to your specifications.</p>
            
            <h3>Health and Safety</h3>
            <p>We maintain strict sanitation protocols and use sterilized equipment. However, clients with compromised immune systems, diabetes, or other health conditions should consult their healthcare provider before receiving nail services. Please inform us of any health concerns before your appointment.</p>
            
            <h3>Refund and Satisfaction Policy</h3>
            <p>If you are unsatisfied with your service, please inform us immediately so we can address your concerns. We will make reasonable efforts to correct any issues. Refunds are evaluated on a case-by-case basis and are at the discretion of management.</p>
            
            <h3>Modifications to Terms</h3>
            <p>We reserve the right to modify these Terms of Service at any time. Changes will be effective immediately upon posting to our website or display in our salon. Continued use of our services constitutes acceptance of modified terms.</p>
            
            <h3>Contact Information</h3>
            <p>For questions about these Terms of Service, please contact us at <a href="tel:+15558742390">+1 (555) 874-2390</a> or visit us at 2847 Blossom Street, Springfield, IL 62701.</p>
        </div>
    </div>

    <script>
        function openModal(type) {
            if (type === 'privacy') {
                document.getElementById('privacyModal').style.display = 'block';
            } else if (type === 'terms') {
                document.getElementById('termsModal').style.display = 'block';
            }
            document.body.style.overflow = 'hidden';
        }

        function closeModal(type) {
            if (type === 'privacy') {
                document.getElementById('privacyModal').style.display = 'none';
            } else if (type === 'terms') {
                document.getElementById('termsModal').style.display = 'none';
            }
            document.body.style.overflow = 'auto';
        }

        window.onclick = function(event) {
            const privacyModal = document.getElementById('privacyModal');
            const termsModal = document.getElementById('termsModal');
            if (event.target === privacyModal) {
                closeModal('privacy');
            } else if (event.target === termsModal) {
                closeModal('terms');
            }
        }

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
    </script>

</body>
</html>
