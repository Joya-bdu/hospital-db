<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <style>
        body {
            background: linear-gradient(135deg, #e0e0e0 0%, #f4f4f4 100%);
            font-family: 'Arial', sans-serif;
            color: #333;
            padding: 0;
            margin: 0;
            background-image: url('https://www.transparenttextures.com/patterns/soft-paper-3.png');
            background-size: cover;
            background-position: center;
        }

        .header {
            text-align: center;
            padding: 40px 20px;
            background: linear-gradient(145deg, #8a2be2, #6a5acd);
            color: white;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border-bottom-left-radius: 25px;
            border-bottom-right-radius: 25px;
            position: relative;
        }

        .header h1 {
            font-size: 40px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .header p {
            font-size: 18px;
            margin-top: 10px;
        }

        .home-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            padding: 10px 20px;
            background-color: #ffffff;
            color: #8A2BE2;
            font-weight: bold;
            border: none;
            border-radius: 30px;
            font-size: 18px;
            cursor: pointer;
            text-transform: uppercase;
            transition: all 0.3s ease;
        }

        .home-btn:hover {
            background-color: #8A2BE2;
            color: white;
            transform: scale(1.1);
        }

        .contact-info {
            margin-top: 40px;
            padding: 30px 20px;
        }

        .contact-info h2 {
            color: #8A2BE2;
            text-align: center;
            font-size: 32px;
            border-bottom: 4px solid #8A2BE2;
            padding-bottom: 10px;
            margin-bottom: 40px;
            font-weight: bold;
            text-transform: uppercase;
            font-family: 'Georgia', serif;
        }

        .contact-details {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 30px;
        }

        .contact-box {
            flex: 1;
            min-width: 250px;
            max-width: 30%;
            background: linear-gradient(145deg, #ffffff, #f7f7f7);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
            margin-bottom: 30px;
            text-align: left;
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out, background-color 0.3s ease;
        }

        .contact-box:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
            background-color: #f3f3f3;
        }

        .contact-box h3 {
            color: #8A2BE2;
            font-size: 22px;
            margin-bottom: 15px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .contact-box p {
            font-size: 16px;
            color: #555;
            margin-bottom: 10px;
            line-height: 1.6;
        }

        .contact-box p a {
            color: #8A2BE2;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        .contact-box p a:hover {
            color: #4b2a8e;
            text-decoration: underline;
        }

        /* Icon Styles */
        .icon {
            margin-right: 10px;
            transition: transform 0.3s ease;
        }

        .icon:hover {
            transform: scale(1.1);
        }

        /* Social Icons */
        .facebook-icon {
            color: #3b5998;
        }

        .instagram-icon {
            color: #E1306C;
        }

        .twitter-icon {
            color: #1DA1F2;
        }

        /* Office Address Styling */
        .office-address {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
            margin-top: 30px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .office-address:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        }

        .cta-btn {
            background: linear-gradient(145deg, #6a5acd, #8a2be2);
            color: white;
            padding: 15px 30px;
            border-radius: 30px;
            text-align: center;
            font-size: 20px;
            text-decoration: none;
            display: inline-block;
            margin-top: 30px;
            transition: transform 0.3s ease-in-out, background 0.3s ease-in-out;
        }

        .cta-btn:hover {
            transform: translateY(-5px);
            background: linear-gradient(145deg, #8a2be2, #6a5acd);
        }

        .footer {
            margin-top: 60px;
            text-align: center;
            color: #999;
            padding: 20px;
            background: #2E8B57;
            border-radius: 20px;
        }

        .footer a {
            text-decoration: none;
            color: white;
            font-weight: bold;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        .contact-info .line-divider {
            width: 80%;
            height: 2px;
            margin: 50px auto;
            background: #8A2BE2;
        }

        .contact-details div {
            flex: 1;
            margin: 10px;
        }

    </style>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>
<body>

    <div class="header">
        <h1>Contact Us</h1>
        <p>We're here to assist you. Reach out to us!</p>
        <!-- Home Button -->
        <a href="index.html" class="home-btn">Home</a>
    </div>

    <div class="contact-info">
        <h2>Contact Information</h2>
        <div class="line-divider"></div>

        <div class="contact-details">
            <div class="contact-box">
                <h3>1. Takia Yasmin</h3>
                <p><i class="fas fa-phone-alt icon"></i>+8801611631706</p>
                <p><i class="fas fa-envelope icon"></i><a href="mailto:takia0001@std.bdu.ac.bd">takia0001@std.bdu.ac.bd</a></p>
                <p><i class="fab fa-facebook-square facebook-icon"></i><a href="https://www.facebook.com/Takia.Yasmin">Facebook</a></p>
                <p><i class="fab fa-instagram instagram-icon"></i><a href="https://www.instagram.com/takiayasmin">Instagram</a></p>
                <p><i class="fab fa-twitter twitter-icon"></i><a href="https://twitter.com/Takia_Yasmin">Twitter</a></p>
            </div>

            <div class="contact-box">
                <h3>2. Rawnak Mahzabin Jyoti</h3>
                <p><i class="fas fa-phone-alt icon"></i>+8801643765007</p>
                <p><i class="fas fa-envelope icon"></i><a href="mailto:jyoti0001@std.bdu.ac.bd">jyoti0001@std.bdu.ac.bd</a></p>
                <p><i class="fab fa-facebook-square facebook-icon"></i><a href="https://www.facebook.com/Rawnak.Mahzabin.Jyoti">Facebook</a></p>
                <p><i class="fab fa-instagram instagram-icon"></i><a href="https://www.instagram.com/rawnakhazabin">Instagram</a></p>
                <p><i class="fab fa-twitter twitter-icon"></i><a href="https://twitter.com/Rawnak_MJ">Twitter</a></p>
            </div>

            <div class="contact-box">
    <h3>3. Joya Rani Saha</h3>
    <p><i class="fas fa-phone-alt icon"></i>+8801992433516</p>
    <p><i class="fas fa-envelope icon"></i><a href="mailto:joya0001@std.bdu.ac.bd">joya0001@std.bdu.ac.bd</a></p>
    <p><i class="fab fa-facebook-square facebook-icon"></i><a href="https://www.facebook.com/joya.saha.3192479?mibextid=ZbWKwL">Facebook</a></p>
    <p><i class="fab fa-instagram instagram-icon"></i><a href="https://www.instagram.com/joyasaha120/profilecard/?igsh=MWI4aTg2NXBuOWc4NQ==">Instagram</a></p>
    <p><i class="fab fa-twitter twitter-icon"></i><a href="https://twitter.com/Joya_Rani">Twitter</a></p>
</div>

        </div>
    </div>

    <div class="footer">
        &copy; 2025. Developed with ❤️ by <a href="index.html">TakiaJyotiJoya</a>. All Rights Reserved.
    </div>
</body>
</html>
