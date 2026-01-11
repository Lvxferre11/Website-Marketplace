<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($data['title']) ? $data['title'] : 'King Desain - Premium Digital Assets'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            DEFAULT: '#C5A059', // Metallic Gold
                            dark: '#A38448',
                            light: '#E5C686',
                        },
                        secondary: {
                            DEFAULT: '#0F172A', // Rich Dark Blue/Black
                            light: '#1E293B',
                        },
                        neutral: {
                            50: '#F9FAFB',
                            100: '#F3F4F6',
                            800: '#1F2937',
                            900: '#111827',
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        display: ['Playfair Display', 'serif'],
                    },
                    boxShadow: {
                        'soft': '0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03)',
                        'hover': '0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.025)',
                    }
                }
            }
        }
    </script>
    <!-- Fonts: Plus Jakarta Sans (Modern) & Playfair Display (Luxury) -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASEURL; ?>/css/style.css">
    
    <!-- SEO Meta Tags -->
    <?php if(isset($data['meta_description'])): ?>
        <meta name="description" content="<?= htmlspecialchars($data['meta_description']); ?>">
    <?php endif; ?>
    <?php if(isset($data['meta_keywords'])): ?>
        <meta name="keywords" content="<?= htmlspecialchars($data['meta_keywords']); ?>">
    <?php endif; ?>

    <!-- Google Analytics (Placeholder) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=GA_MEASUREMENT_ID"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'GA_MEASUREMENT_ID');
    </script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F9FAFB; }
        h1, h2, h3, h4 { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-neutral-50 text-neutral-800 flex flex-col min-h-screen">

<header class="w-full bg-white/90 backdrop-blur-md z-50">
    <div class="flex justify-center mt-5 mb-4 px-4 w-full max-w-full">
        <img src="<?= BASEURL; ?>/img/pic10.png" 
             alt="Logo King Desain" 
             class="w-full max-w-[200px] h-auto object-contain"
             loading="lazy"
             decoding="async">
    </div>
</header>

<nav class="bg-white/90 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex items-center">
                <a href="<?= BASEURL; ?>" class="flex items-center gap-3 group">
                    <span class="text-2xl font-bold text-secondary tracking-tight group-hover:text-primary transition-colors">King Desain</span>
                </a>
                
                <div class="hidden md:ml-12 md:flex md:space-x-8">
                    <a href="<?= BASEURL; ?>" class="text-gray-500 hover:text-primary px-1 pt-1 text-sm font-medium tracking-wide transition-colors">
                        Beranda
                    </a>
                    <a href="<?= BASEURL; ?>/product" class="text-gray-500 hover:text-primary px-1 pt-1 text-sm font-medium tracking-wide transition-colors">
                        Katalog
                    </a>
                    <a href="<?= BASEURL; ?>/product/free" class="text-green-600 hover:text-green-700 px-1 pt-1 text-sm font-bold tracking-wide transition-colors">
                        Konten Gratis
                    </a>
                </div>
            </div>
            
            <div class="hidden md:flex md:items-center space-x-6">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <span class="text-gray-500 text-sm">Halo, <span class="font-semibold text-secondary"><?= $_SESSION['user_name']; ?></span></span>
                    
                    <?php if($_SESSION['user_role'] == 'admin'): ?>
                        <a href="<?= BASEURL; ?>/admin" class="text-gray-600 hover:text-primary text-sm font-medium transition-colors">Dashboard</a>
                    <?php else: ?>
                        <a href="<?= BASEURL; ?>/dashboard" class="text-gray-600 hover:text-primary text-sm font-medium transition-colors">Dashboard</a>
                    <?php endif; ?>

                    <a href="<?= BASEURL; ?>/user/orders" class="text-gray-600 hover:text-primary text-sm font-medium transition-colors">Pesanan Saya</a>
                    <a href="<?= BASEURL; ?>/user/settings" class="text-gray-600 hover:text-primary text-sm font-medium transition-colors">Pengaturan</a>

                    <!-- Cart Icon -->
                    <?php
                    $cartCount = 0;
                    if(isset($_SESSION['cart'])) {
                        foreach($_SESSION['cart'] as $qty) {
                            $cartCount += $qty;
                        }
                    }
                    ?>
                    <a href="<?= BASEURL; ?>/order/cart" class="relative text-gray-600 hover:text-primary transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <?php if($cartCount > 0): ?>
                            <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center">
                                <?= $cartCount; ?>
                            </span>
                        <?php endif; ?>
                    </a>

                    <div class="flex items-center gap-4">
                        <div class="relative group">
                            <div class="w-10 h-10 rounded-full overflow-hidden bg-gray-200 border-2 border-white shadow-sm flex items-center justify-center cursor-help">
                                <?php if(isset($_SESSION['user_avatar']) && $_SESSION['user_avatar']): ?>
                                    <img src="<?= BASEURL . '/' . $_SESSION['user_avatar']; ?>" 
                                         alt="<?= $_SESSION['user_name']; ?>" 
                                         class="w-full h-full object-cover"
                                         loading="lazy">
                                <?php else: ?>
                                    <?php 
                                    $initials = '';
                                    $parts = explode(' ', $_SESSION['user_name']);
                                    foreach($parts as $part) {
                                        $initials .= strtoupper(substr($part, 0, 1));
                                    }
                                    $initials = substr($initials, 0, 2);
                                    ?>
                                    <span class="text-sm font-bold text-gray-500"><?= $initials; ?></span>
                                <?php endif; ?>
                            </div>
                            <!-- Tooltip -->
                            <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-3 py-1 bg-gray-900 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
                                <?= $_SESSION['user_name']; ?>
                                <div class="absolute top-full left-1/2 transform -translate-x-1/2 border-4 border-transparent border-t-gray-900"></div>
                            </div>
                        </div>

                        <a href="<?= BASEURL; ?>/auth/logout" class="text-red-500 hover:text-red-600 text-sm font-medium transition-colors">Keluar</a>
                    </div>
                <?php else: ?>
                    <a href="<?= BASEURL; ?>/auth/login" class="text-gray-600 hover:text-primary text-sm font-medium transition-colors">Masuk</a>
                    <a href="<?= BASEURL; ?>/auth/register" class="bg-secondary text-white hover:bg-primary px-6 py-2.5 rounded-full text-sm font-medium transition-all duration-300 shadow-soft hover:shadow-hover transform hover:-translate-y-0.5">
                        Mulai Sekarang
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="flex-grow">
