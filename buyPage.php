<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Choose the perfect plan for your needs">
    <title>Pricing Plans - Darko</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="buy.css">
</head>

<body>
    <div class="pricing-container">
        <div class="pricing-header">
            <h1>Choose Your Perfect Plan</h1>
            <p>Select the plan that best fits your needs and start your journey today</p>
        </div>

        <div class="pricing-grid">
            <!-- Free Trial Plan -->
            <div class="pricing-card">
                <div class="card-header">
                    <i class="fas fa-rocket"></i>
                    <h2>Free Trial</h2>
                    <div class="price">$0.00</div>
                    <div class="duration">2 weeks</div>
                </div>
                <div class="card-features">
                    <ul>
                        <li><i class="fas fa-check"></i> Basic features access</li>
                        <li><i class="fas fa-check"></i> Limited storage</li>
                        <li><i class="fas fa-check"></i> Community support</li>
                        <li><i class="fas fa-times"></i> Advanced features</li>
                        <li><i class="fas fa-times"></i> Priority support</li>
                    </ul>
                </div>
                <a href="home.php" class="btn btn-outline">Start Free Trial</a>
            </div>

            <!-- Monthly Plan -->
            <div class="pricing-card featured">
                <div class="popular-tag">Most Popular</div>
                <div class="card-header">
                    <i class="fas fa-star"></i>
                    <h2>Monthly</h2>
                    <div class="price">$6.99</div>
                    <div class="duration">per month</div>
                </div>
                <div class="card-features">
                    <ul>
                        <li><i class="fas fa-check"></i> All basic features</li>
                        <li><i class="fas fa-check"></i> 50GB storage</li>
                        <li><i class="fas fa-check"></i> Priority support</li>
                        <li><i class="fas fa-check"></i> Advanced features</li>
                        <li><i class="fas fa-check"></i> Monthly updates</li>
                    </ul>
                </div>
                <a href="#" class="btn btn-primary" onclick="payment();">Get Started</a>
            </div>

            <!-- Yearly Plan -->
            <div class="pricing-card">
                <div class="card-header">
                    <i class="fas fa-crown"></i>
                    <h2>Yearly</h2>
                    <div class="price">$55.99</div>
                    <div class="duration">per year</div>
                </div>
                <div class="card-features">
                    <ul>
                        <li><i class="fas fa-check"></i> All monthly features</li>
                        <li><i class="fas fa-check"></i> 100GB storage</li>
                        <li><i class="fas fa-check"></i> 24/7 support</li>
                        <li><i class="fas fa-check"></i> Premium features</li>
                        <li><i class="fas fa-check"></i> Save 20%</li>
                    </ul>
                </div>
                <a href="#" class="btn btn-outline"onclick="payment();">Choose Yearly</a>
            </div>
        </div>

        <div class="pricing-footer">
            <p>All plans include a 30-day money-back guarantee</p>
            <p>Need help choosing? <a href="#">Contact our sales team</a></p>
        </div>
    </div>

    <script type="text/javascript" src="https://www.payhere.lk/lib/payhere.js"></script>
    <script src="script.js"></script>
</body>
</html>