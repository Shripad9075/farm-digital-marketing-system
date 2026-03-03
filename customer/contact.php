<?php
session_start();
include('../config.php');

// Get logged-in customer
$customer_id = $_SESSION['user_id'] ?? 1;
$customer_query = mysqli_query($conn, "SELECT * FROM customers WHERE customer_id = $customer_id");
$customer = mysqli_fetch_assoc($customer_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us | Customer Panel</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Montserrat', sans-serif;
    margin:0; padding:0;
    min-height:100vh;
    background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)),
                url('../assets/farm7.jpg') no-repeat center center/cover;
    color:#fff;
    animation: fadeBody 1s ease forwards;
}
@keyframes fadeBody { from {opacity:0;} to {opacity:1;} }

.header {
    background:#FFD700;
    padding:25px 0;
    text-align:center;
    color:#333;
    font-weight:600;
    border-bottom-left-radius:20px;
    border-bottom-right-radius:20px;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
}
.header h1 { margin:0; font-size:2rem; }

.container {
    width:90%;
    max-width:1200px;
    margin:40px auto;
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap:30px;
}

.card {
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(15px);
    border-radius:20px;
    padding:25px;
    box-shadow:0 10px 30px rgba(0,0,0,0.4);
    transition:0.4s;
    animation: fadeIn 1s ease forwards;
}
.card:hover {
    transform: translateY(-5px) scale(1.02);
    box-shadow:0 15px 35px rgba(0,0,0,0.5);
}

.card h2 {
    margin-top:0;
    color:#FFD700;
    font-size:1.6rem;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
}

.card p {
    color:#fff;
    font-size:1rem;
    margin:8px 0;
}

.card a {
    color:#FFD700;
    text-decoration:none;
    font-weight:600;
}
.card a:hover { text-decoration:underline; }

.map-container {
    margin-top:15px;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 8px 25px rgba(0,0,0,0.3);
}
iframe {
    width:100%;
    height:250px;
    border:0;
}

.back-btn {
    grid-column: span 2;
    text-align:center;
    margin-top:20px;
}
.back-btn a {
    color:#333;
    background:#FFD700;
    padding:12px 25px;
    border-radius:10px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}
.back-btn a:hover {
    background:#e6c200;
    transform: translateY(-2px) scale(1.05);
    box-shadow:0 8px 25px rgba(0,0,0,0.3);
}

@keyframes fadeIn { from {opacity:0; transform: translateY(-20px);} to {opacity:1; transform:translateY(0);} }
</style>
</head>
<body>

<div class="header">
    <h1>📞 Contact Us</h1>
</div>

<div class="container">
    <!-- Market Info Card -->
    <div class="card">
        <h2>🌾 Market Information</h2>
        <p><strong>Market Name:</strong> Green Farm Market</p>
        <p><strong>Address:</strong> 123 Agriculture Street, Farmville, India</p>
        <p><strong>Phone:</strong> +91 98765 43210</p>
        <p><strong>Email:</strong> <a href="mailto:info@greenfarmmarket.com">info@greenfarmmarket.com</a></p>
        <p><strong>Follow Us:</strong>
            <a href="#" target="_blank">Facebook</a> |
            <a href="#" target="_blank">Instagram</a> |
            <a href="#" target="_blank">Twitter</a>
        </p>
    </div>

    <!-- Google Map Card -->
    <div class="card">
        <h2>📍 Location Map</h2>
        <div class="map-container">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d387190.2799157116!2d-74.25987568767288!3d40.69767006495517!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c250b9a6b8c4b7%3A0x3063e2b8260c0d63!2sFarmville!5e0!3m2!1sen!2sin!4v1696437837084!5m2!1sen!2sin" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>

    <!-- Back Button -->
    <div class="back-btn">
        <a href="dashboard.php">⬅ Back to Dashboard</a>
    </div>
</div>

</body>
</html>
