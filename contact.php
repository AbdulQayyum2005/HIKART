<?php
session_start();
require 'db.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Hikart Apparel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <nav class="navbar sticky">
        <div class="container nav-content">
            <a href="home.php" class="nav-brand">HIKART</a>
            <div class="nav-links">
                <a href="home.php">Shop</a>
                <a href="cart.php">Cart</a>
            </div>
        </div>
    </nav>

    <div class="container" style="margin-top: 5rem; margin-bottom: 5rem;">
        <div style="max-width: 900px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1.5fr; gap: 4rem;">
            <div>
                <h1
                    style="font-size: 3rem; font-weight: 800; letter-spacing: -0.05em; line-height: 1; margin-bottom: 2rem;">
                    Get in Touch</h1>
                <p style="color: var(--text-light); font-size: 1.1rem; line-height: 1.6; margin-bottom: 3rem;">Our
                    concierge team is available 24/7 to assist with your inquiries and style consultations.</p>

                <div style="display: flex; flex-direction: column; gap: 2rem;">
                    <div style="display: flex; align-items: flex-start; gap: 1rem;">
                        <i class="fas fa-map-marker-alt" style="color: var(--accent-color); margin-top: 0.25rem;"></i>
                        <div>
                            <h4 style="font-weight: 700;">Flagship Boutique</h4>
                            <p style="color: var(--text-light); font-size: 0.9rem;">123 Luxury Lane, Fashion
                                District<br>Mumbai, MH 400001</p>
                        </div>
                    </div>
                    <div style="display: flex; align-items: flex-start; gap: 1rem;">
                        <i class="fas fa-envelope" style="color: var(--accent-color); margin-top: 0.25rem;"></i>
                        <div>
                            <h4 style="font-weight: 700;">Email</h4>
                            <p style="color: var(--text-light); font-size: 0.9rem;">concierge@hikartapparel.com</p>
                        </div>
                    </div>
                    <div style="display: flex; align-items: flex-start; gap: 1rem;">
                        <i class="fas fa-phone" style="color: var(--accent-color); margin-top: 0.25rem;"></i>
                        <div>
                            <h4 style="font-weight: 700;">Phone</h4>
                            <p style="color: var(--text-light); font-size: 0.9rem;">+91 1800-HIKART-001</p>
                        </div>
                    </div>
                </div>
            </div>

            <div
                style="background: white; padding: 3rem; border-radius: var(--border-radius-lg); box-shadow: var(--shadow-lg); border: 1px solid var(--glass-border);">
                <form action="#" method="POST" style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                        <div class="form-group">
                            <label
                                style="font-weight: 700; margin-bottom: 0.5rem; display: block; font-size: 0.85rem;">Full
                                Name</label>
                            <input type="text" placeholder="John Doe"
                                style="width: 100%; padding: 0.8rem; border: 1.5px solid #e5e7eb; border-radius: 0.5rem;">
                        </div>
                        <div class="form-group">
                            <label
                                style="font-weight: 700; margin-bottom: 0.5rem; display: block; font-size: 0.85rem;">Email
                                Address</label>
                            <input type="email" placeholder="john@example.com"
                                style="width: 100%; padding: 0.8rem; border: 1.5px solid #e5e7eb; border-radius: 0.5rem;">
                        </div>
                    </div>
                    <div class="form-group">
                        <label
                            style="font-weight: 700; margin-bottom: 0.5rem; display: block; font-size: 0.85rem;">Subject</label>
                        <select
                            style="width: 100%; padding: 0.8rem; border: 1.5px solid #e5e7eb; border-radius: 0.5rem; background: white;">
                            <option>General Inquiry</option>
                            <option>Order Support</option>
                            <option>Style Consultation</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label
                            style="font-weight: 700; margin-bottom: 0.5rem; display: block; font-size: 0.85rem;">Message</label>
                        <textarea rows="5" placeholder="How can we assist you today?"
                            style="width: 100%; padding: 0.8rem; border: 1.5px solid #e5e7eb; border-radius: 0.5rem; resize: none;"></textarea>
                    </div>
                    <button type="submit" class="btn-primary"
                        style="padding: 1rem; width: 100%; text-transform: uppercase; letter-spacing: 0.1em; font-weight: 800;">Send
                        Message</button>
                </form>
            </div>
        </div>
    </div>

    <footer style="background: var(--primary-color); color: white; padding: 4rem 0; margin-top: 5rem;">
        <div class="container text-center">
            <p>&copy; 2026 Hikart Apparel. All rights reserved.</p>
        </div>
    </footer>
</body>

</html>