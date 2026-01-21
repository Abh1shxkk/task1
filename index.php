<?php
require_once 'config/database.php';

// Initialize database on first load
initDatabase();

$success = isset($_GET['success']) ? true : false;
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Your Dream Car | CarDekho Style</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'cd-orange': '#FF6B35',
                        'cd-orange-dark': '#E85A2B',
                        'cd-blue': '#0066CC',
                        'cd-dark': '#1A1A2E',
                        'cd-gray': '#F5F5F5',
                        'cd-light': '#FFFFFF',
                    },
                    fontFamily: {
                        'poppins': ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #FF6B35 0%, #E85A2B 50%, #FF8C5A 100%);
        }

        .hero-gradient {
            background: linear-gradient(180deg, #1A1A2E 0%, #16213E 100%);
        }

        .card-shadow {
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .car-card {
            transition: all 0.3s ease;
        }

        .car-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 50px rgba(255, 107, 53, 0.2);
        }

        .checkbox-custom {
            accent-color: #FF6B35;
        }

        .input-focus:focus {
            border-color: #FF6B35;
            box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.2);
        }

        .btn-primary {
            background: linear-gradient(135deg, #FF6B35 0%, #E85A2B 100%);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(255, 107, 53, 0.4);
        }

        .floating-car {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }

        .pulse-ring {
            animation: pulse-ring 2s infinite;
        }

        @keyframes pulse-ring {
            0% { transform: scale(1); opacity: 1; }
            100% { transform: scale(1.3); opacity: 0; }
        }

        .slide-in {
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .car-type-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .car-type-card:hover {
            border-color: #FF6B35;
            background: linear-gradient(135deg, #FFF5F2 0%, #FFFFFF 100%);
        }

        .car-type-card.selected {
            border-color: #FF6B35;
            background: linear-gradient(135deg, #FFF5F2 0%, #FFE8E0 100%);
            box-shadow: 0 4px 20px rgba(255, 107, 53, 0.25);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 gradient-bg rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold text-cd-dark">Car<span class="text-cd-orange">Dekho</span></span>
                </div>

                <!-- Navigation -->
                <nav class="hidden md:flex items-center space-x-8">
                    <a href="#" class="text-gray-600 hover:text-cd-orange font-medium transition">New Cars</a>
                    <a href="#" class="text-gray-600 hover:text-cd-orange font-medium transition">Used Cars</a>
                    <a href="#" class="text-gray-600 hover:text-cd-orange font-medium transition">Compare</a>
                    <a href="#" class="text-gray-600 hover:text-cd-orange font-medium transition">Reviews</a>
                </nav>

                <!-- CTA Button -->
                <button class="hidden md:block btn-primary text-white px-6 py-2 rounded-lg font-semibold">
                    Get Quote
                </button>

                <!-- Mobile Menu -->
                <button class="md:hidden text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-gradient relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-20 left-20 w-72 h-72 bg-cd-orange rounded-full filter blur-3xl"></div>
            <div class="absolute bottom-20 right-20 w-96 h-96 bg-blue-500 rounded-full filter blur-3xl"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 relative">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="text-white slide-in">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                        Find Your <span class="text-cd-orange">Dream Car</span> Today
                    </h1>
                    <p class="text-lg text-gray-300 mb-8 max-w-lg">
                        Explore thousands of cars from India's most trusted platform. Get the best deals on Hatchbacks, Sedans, and SUVs.
                    </p>
                    
                    <!-- Quick Stats -->
                    <div class="flex flex-wrap gap-8 mb-8">
                        <div>
                            <div class="text-3xl font-bold text-cd-orange">1M+</div>
                            <div class="text-gray-400 text-sm">Happy Customers</div>
                        </div>
                        <div>
                            <div class="text-3xl font-bold text-cd-orange">5000+</div>
                            <div class="text-gray-400 text-sm">Car Listings</div>
                        </div>
                        <div>
                            <div class="text-3xl font-bold text-cd-orange">24/7</div>
                            <div class="text-gray-400 text-sm">Support</div>
                        </div>
                    </div>
                </div>

                <!-- Right - Car Image -->
                <div class="relative floating-car">
                    <img src="https://images.unsplash.com/photo-1617531653332-bd46c24f2068?w=600&h=400&fit=crop" 
                         alt="Featured Car" 
                         class="w-full max-w-md mx-auto drop-shadow-2xl rounded-2xl">
                    
                    <!-- Price Badge -->
                    <div class="absolute -bottom-4 left-1/2 transform -translate-x-1/2 bg-white rounded-full px-6 py-3 shadow-xl">
                        <span class="text-cd-dark font-bold">Starting at ₹15.99 Lakh*</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Success/Error Messages -->
    <?php if ($success): ?>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl flex items-center slide-in">
            <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <span class="font-medium">Thank you! Your enquiry has been submitted successfully. We'll contact you soon!</span>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($error): ?>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <div class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-xl flex items-center slide-in">
            <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <span class="font-medium"><?php echo htmlspecialchars($error); ?></span>
        </div>
    </div>
    <?php endif; ?>

    <!-- Main Form Section -->
    <section class="py-16" id="enquiry-form">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 slide-in">
                <span class="inline-block bg-cd-orange/10 text-cd-orange font-semibold px-4 py-2 rounded-full text-sm mb-4">
                    GET STARTED
                </span>
                <h2 class="text-3xl md:text-4xl font-bold text-cd-dark mb-4">
                    Select Your Preferred Car Type
                </h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Tell us what you're looking for and we'll help you find the perfect match
                </p>
            </div>

            <form action="submit.php" method="POST" class="max-w-4xl mx-auto" id="enquiryForm" novalidate>
                <!-- Car Type Selection -->
                <div class="mb-12">
                    <h3 class="text-xl font-semibold text-cd-dark mb-6 flex items-center">
                        <span class="w-8 h-8 gradient-bg text-white rounded-full flex items-center justify-center text-sm font-bold mr-3">1</span>
                        Choose Car Type(s)
                    </h3>
                    
                    <div class="grid md:grid-cols-3 gap-6">
                        <!-- Hatchback -->
                        <label class="car-type-card bg-white border-2 border-gray-200 rounded-2xl p-6 block card-shadow">
                            <input type="checkbox" name="car_types[]" value="Hatchback" class="hidden peer">
                            <div class="text-center">
                                <div class="w-24 h-24 mx-auto mb-4 relative">
                                    <img src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=200&h=200&fit=crop" 
                                         alt="Hatchback" 
                                         class="w-full h-full object-cover rounded-xl">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent rounded-xl"></div>
                                </div>
                                <h4 class="text-lg font-bold text-cd-dark mb-2">Hatchback</h4>
                                <p class="text-sm text-gray-500 mb-4">Compact & fuel efficient</p>
                                <div class="flex items-center justify-center space-x-1">
                                    <span class="w-5 h-5 rounded-full border-2 border-cd-orange flex items-center justify-center peer-checked:bg-cd-orange transition">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    </span>
                                    <span class="text-sm text-gray-600">Select</span>
                                </div>
                            </div>
                        </label>

                        <!-- Sedan -->
                        <label class="car-type-card bg-white border-2 border-gray-200 rounded-2xl p-6 block card-shadow">
                            <input type="checkbox" name="car_types[]" value="Sedan" class="hidden peer">
                            <div class="text-center">
                                <div class="w-24 h-24 mx-auto mb-4 relative">
                                    <img src="https://images.unsplash.com/photo-1555215695-3004980ad54e?w=200&h=200&fit=crop" 
                                         alt="Sedan" 
                                         class="w-full h-full object-cover rounded-xl">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent rounded-xl"></div>
                                </div>
                                <h4 class="text-lg font-bold text-cd-dark mb-2">Sedan</h4>
                                <p class="text-sm text-gray-500 mb-4">Comfort & elegance</p>
                                <div class="flex items-center justify-center space-x-1">
                                    <span class="w-5 h-5 rounded-full border-2 border-cd-orange flex items-center justify-center peer-checked:bg-cd-orange transition">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    </span>
                                    <span class="text-sm text-gray-600">Select</span>
                                </div>
                            </div>
                        </label>

                        <!-- SUV -->
                        <label class="car-type-card bg-white border-2 border-gray-200 rounded-2xl p-6 block card-shadow">
                            <input type="checkbox" name="car_types[]" value="SUV" class="hidden peer">
                            <div class="text-center">
                                <div class="w-24 h-24 mx-auto mb-4 relative">
                                    <img src="https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=200&h=200&fit=crop" 
                                         alt="SUV" 
                                         class="w-full h-full object-cover rounded-xl">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent rounded-xl"></div>
                                </div>
                                <h4 class="text-lg font-bold text-cd-dark mb-2">SUV</h4>
                                <p class="text-sm text-gray-500 mb-4">Power & adventure</p>
                                <div class="flex items-center justify-center space-x-1">
                                    <span class="w-5 h-5 rounded-full border-2 border-cd-orange flex items-center justify-center peer-checked:bg-cd-orange transition">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    </span>
                                    <span class="text-sm text-gray-600">Select</span>
                                </div>
                            </div>
                        </label>
                    </div>
                    <p class="error-message text-red-500 text-sm mt-3 hidden text-center" id="carTypesError"></p>
                </div>

                <!-- Contact Details -->
                <div class="bg-white rounded-3xl card-shadow p-8 md:p-10">
                    <h3 class="text-xl font-semibold text-cd-dark mb-8 flex items-center">
                        <span class="w-8 h-8 gradient-bg text-white rounded-full flex items-center justify-center text-sm font-bold mr-3">2</span>
                        Your Contact Details
                    </h3>

                    <div class="grid md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <div>
                            <label class="block text-sm font-semibold text-cd-dark mb-2">
                                Full Name <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </span>
                                <input type="text" name="name" id="name"
                                       class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-xl input-focus outline-none transition"
                                       placeholder="Enter your full name">
                            </div>
                            <p class="error-message text-red-500 text-sm mt-1 hidden" id="nameError"></p>
                        </div>

                        <!-- Phone -->
                        <div>
                            <label class="block text-sm font-semibold text-cd-dark mb-2">
                                Phone Number <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                </span>
                                <input type="tel" name="phone" id="phone"
                                       class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-xl input-focus outline-none transition"
                                       placeholder="Enter 10-digit phone number">
                            </div>
                            <p class="error-message text-red-500 text-sm mt-1 hidden" id="phoneError"></p>
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-semibold text-cd-dark mb-2">
                                Email Address <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </span>
                                <input type="text" name="email" id="email"
                                       class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-xl input-focus outline-none transition"
                                       placeholder="Enter your email address">
                            </div>
                            <p class="error-message text-red-500 text-sm mt-1 hidden" id="emailError"></p>
                        </div>

                        <!-- Address -->
                        <div>
                            <label class="block text-sm font-semibold text-cd-dark mb-2">
                                Address <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-4 text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </span>
                                <textarea name="address" id="address" rows="2"
                                          class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-xl input-focus outline-none transition resize-none"
                                          placeholder="Enter your full address"></textarea>
                            </div>
                            <p class="error-message text-red-500 text-sm mt-1 hidden" id="addressError"></p>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-10 text-center">
                        <button type="submit" 
                                class="btn-primary text-white px-12 py-4 rounded-xl font-bold text-lg inline-flex items-center space-x-3">
                            <span>Submit Enquiry</span>
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </button>
                        <p class="text-sm text-gray-500 mt-4">
                            By submitting, you agree to our <a href="#" class="text-cd-orange hover:underline">Terms & Conditions</a>
                        </p>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <div class="text-center p-6">
                    <div class="w-16 h-16 gradient-bg rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h4 class="font-bold text-cd-dark mb-2">Verified Cars</h4>
                    <p class="text-gray-500 text-sm">All cars are inspected & verified</p>
                </div>
                <div class="text-center p-6">
                    <div class="w-16 h-16 gradient-bg rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h4 class="font-bold text-cd-dark mb-2">Best Prices</h4>
                    <p class="text-gray-500 text-sm">Compare prices across dealers</p>
                </div>
                <div class="text-center p-6">
                    <div class="w-16 h-16 gradient-bg rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/>
                        </svg>
                    </div>
                    <h4 class="font-bold text-cd-dark mb-2">Expert Support</h4>
                    <p class="text-gray-500 text-sm">Get help from car experts</p>
                </div>
                <div class="text-center p-6">
                    <div class="w-16 h-16 gradient-bg rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h4 class="font-bold text-cd-dark mb-2">Secure Process</h4>
                    <p class="text-gray-500 text-sm">100% secure transaction</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="hero-gradient text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-10 h-10 gradient-bg rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/>
                            </svg>
                        </div>
                        <span class="text-2xl font-bold">Car<span class="text-cd-orange">Dekho</span></span>
                    </div>
                    <p class="text-gray-400 text-sm">Your trusted partner in finding the perfect car.</p>
                </div>
                <div>
                    <h5 class="font-bold mb-4">New Cars</h5>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="#" class="hover:text-cd-orange transition">Hatchback</a></li>
                        <li><a href="#" class="hover:text-cd-orange transition">Sedan</a></li>
                        <li><a href="#" class="hover:text-cd-orange transition">SUV</a></li>
                        <li><a href="#" class="hover:text-cd-orange transition">Electric Cars</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="font-bold mb-4">Popular Brands</h5>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="#" class="hover:text-cd-orange transition">Maruti Suzuki</a></li>
                        <li><a href="#" class="hover:text-cd-orange transition">Hyundai</a></li>
                        <li><a href="#" class="hover:text-cd-orange transition">Tata Motors</a></li>
                        <li><a href="#" class="hover:text-cd-orange transition">Mahindra</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="font-bold mb-4">Contact Us</h5>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li>support@cardekho.com</li>
                        <li>+91 1800-123-4567</li>
                        <li>Jaipur, India</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 pt-8 text-center text-gray-500 text-sm">
                <p>© 2026 CarDekho Style Demo. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript for Card Selection and Validation -->
    <script>
        // Car type card selection
        document.querySelectorAll('.car-type-card').forEach(card => {
            card.addEventListener('click', function() {
                const checkbox = this.querySelector('input[type="checkbox"]');
                checkbox.checked = !checkbox.checked;
                this.classList.toggle('selected', checkbox.checked);
                validateCarTypes();
            });
        });

        // Phone number input - only allow digits
        document.getElementById('phone').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
            validatePhone();
        });

        // Real-time validation on input
        document.getElementById('name').addEventListener('input', validateName);
        document.getElementById('email').addEventListener('input', validateEmail);
        document.getElementById('address').addEventListener('input', validateAddress);

        // Validation functions
        function showError(fieldId, message) {
            const errorEl = document.getElementById(fieldId + 'Error');
            const inputEl = document.getElementById(fieldId);
            errorEl.textContent = message;
            errorEl.classList.remove('hidden');
            if (inputEl) {
                inputEl.classList.remove('border-gray-200');
                inputEl.classList.add('border-red-400');
            }
        }

        function hideError(fieldId) {
            const errorEl = document.getElementById(fieldId + 'Error');
            const inputEl = document.getElementById(fieldId);
            errorEl.classList.add('hidden');
            if (inputEl) {
                inputEl.classList.remove('border-red-400');
                inputEl.classList.add('border-gray-200');
            }
        }

        function validateName() {
            const name = document.getElementById('name').value.trim();
            if (name === '') {
                showError('name', 'Please enter your full name');
                return false;
            } else if (name.length < 2) {
                showError('name', 'Name must be at least 2 characters');
                return false;
            } else if (!/^[a-zA-Z\s]+$/.test(name)) {
                showError('name', 'Name should only contain letters and spaces');
                return false;
            }
            hideError('name');
            return true;
        }

        function validatePhone() {
            const phone = document.getElementById('phone').value.trim();
            if (phone === '') {
                showError('phone', 'Please enter your phone number');
                return false;
            } else if (phone.length !== 10) {
                showError('phone', 'Phone number must be exactly 10 digits');
                return false;
            }
            hideError('phone');
            return true;
        }

        function validateEmail() {
            const email = document.getElementById('email').value.trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (email === '') {
                showError('email', 'Please enter your email address');
                return false;
            } else if (!emailRegex.test(email)) {
                showError('email', 'Please enter a valid email address');
                return false;
            }
            hideError('email');
            return true;
        }

        function validateAddress() {
            const address = document.getElementById('address').value.trim();
            if (address === '') {
                showError('address', 'Please enter your address');
                return false;
            } else if (address.length < 10) {
                showError('address', 'Address must be at least 10 characters');
                return false;
            }
            hideError('address');
            return true;
        }

        function validateCarTypes() {
            const checkboxes = document.querySelectorAll('input[name="car_types[]"]');
            const checked = Array.from(checkboxes).some(cb => cb.checked);
            if (!checked) {
                showError('carTypes', 'Please select at least one car type');
                return false;
            }
            hideError('carTypes');
            return true;
        }

        // Form submission
        document.getElementById('enquiryForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Run all validations
            const isNameValid = validateName();
            const isPhoneValid = validatePhone();
            const isEmailValid = validateEmail();
            const isAddressValid = validateAddress();
            const isCarTypesValid = validateCarTypes();
            
            // If all valid, submit the form
            if (isNameValid && isPhoneValid && isEmailValid && isAddressValid && isCarTypesValid) {
                this.submit();
            } else {
                // Scroll to first error
                const firstError = document.querySelector('.error-message:not(.hidden)');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
    </script>
</body>
</html>
