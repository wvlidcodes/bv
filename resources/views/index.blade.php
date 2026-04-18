<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Bar Vault — We Don't Just Help You Read, We Help You Pass</title>
    <meta name="description" content="Premium law school exam preparation platform with practice questions, timed exams, and performance analytics">
    
    <!-- Tailwind CSS v4 CDN -->
    <link rel="stylesheet" href="assets/css/tailwind.css">
    <!-- Google Fonts -->
    <link rel="stylesheet" href="assets/css/fonts.css">
    
    <style type="text/css">
        /* theme vars loaded from tailwind.css */
        
        * {
            font-family: var(--font-body);
        }
        
        h1, h2, h3, h4, h5, h6, .font-display {
            font-family: var(--font-display);
        }
        
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        
        .transition-all-300 {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .glass {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #1e3a5f 0%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.15);
        }
        
        html.dark {
            color-scheme: dark;
        }
        html.dark body {
            background-color: #0f172a;
            color: #f8fafc;
        }
        html.dark .glass {
            background: rgba(15, 23, 42, 0.8);
        }
        html.dark .bg-white {
            background-color: #1e293b;
        }
        html.dark .bg-slate-50 {
            background-color: #0f172a;
        }
        html.dark .bg-slate-100 {
            background-color: #1e293b;
        }
        html.dark .text-slate-600 {
            color: #94a3b8;
        }
        html.dark .text-slate-700 {
            color: #cbd5e1;
        }
        html.dark .text-slate-800 {
            color: #f1f5f9;
        }
        html.dark .text-slate-900 {
            color: #f8fafc;
        }
        html.dark .border-slate-200 {
            border-color: #334155;
        }
        html.dark .border-slate-300 {
            border-color: #475569;
        }
    </style>
</head>
<body class="antialiased text-slate-800 bg-slate-50 overflow-x-hidden">

    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 glass border-b border-slate-200/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="index.html" class="flex items-center gap-2">
                    <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center">
                        <i data-lucide="scale" class="w-6 h-6 text-white"></i>
                    </div>
                    <span class="font-display text-xl font-bold text-primary">The Bar Vault</span>
                </a>
                
                <div class="hidden md:flex items-center gap-8">
                    <a href="features.html" class="text-sm font-medium text-slate-600 hover:text-primary transition-colors">Features</a>
                    <a href="mentors.html" class="text-sm font-medium text-slate-600 hover:text-primary transition-colors">Mentors</a>
                    <a href="pricing.html" class="text-sm font-medium text-slate-600 hover:text-primary transition-colors">Pricing</a>
                    <a href="testimonials.html" class="text-sm font-medium text-slate-600 hover:text-primary transition-colors">Testimonials</a>
                </div>
                
                <div class="flex items-center gap-4">
                    <button id="dark-mode-toggle" class="p-2 rounded-lg hover:bg-slate-100 transition-colors" aria-label="Toggle dark mode">
                        <i data-lucide="sun" class="w-5 h-5 text-slate-600 dark:hidden"></i>
                        <i data-lucide="moon" class="w-5 h-5 text-slate-400 hidden dark:block"></i>
                    </button>
                    
                    <div class="flex items-center gap-3">
                        <a href="login.html" class="hidden sm:block text-sm font-medium text-slate-600 hover:text-primary transition-colors">Sign In</a>
                        <a href="register.html" class="px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-dark transition-colors shadow-lg shadow-primary/25">
                            Get Started
                        </a>
                    </div>
                    
                    <button id="mobile-menu-btn" class="md:hidden p-2 rounded-lg hover:bg-slate-100 transition-colors">
                        <i data-lucide="menu" class="w-6 h-6 text-slate-600"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden glass border-t border-slate-200/50">
            <div class="px-4 py-3 space-y-2">
                <a href="features.html" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-100">Features</a>
                <a href="mentors.html" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-100">Mentors</a>
                <a href="pricing.html" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-100">Pricing</a>
                <a href="testimonials.html" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-100">Testimonials</a>
                <div class="pt-2 border-t border-slate-200">
                    <a href="login.html" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-100">Sign In</a>
                    <a href="register.html" class="block px-3 py-2 mt-1 rounded-lg text-sm font-medium bg-primary text-white text-center">Get Started</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center overflow-hidden pt-16">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-50 via-white to-blue-50 dark:from-slate-900 dark:via-slate-900 dark:to-primary/20"></div>
        <div class="absolute top-0 right-0 w-1/2 h-full bg-gradient-to-l from-blue-100/50 to-transparent dark:from-primary/10 dark:to-transparent"></div>
        
        <div class="absolute top-20 left-10 w-72 h-72 bg-accent/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-primary/10 rounded-full blur-3xl"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-accent/10 rounded-full border border-accent/20">
                        <span class="w-2 h-2 bg-accent rounded-full animate-pulse"></span>
                        <span class="text-sm font-medium text-accent">Trusted by 10,000+ Law Students</span>
                    </div>
                    
                    <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold text-slate-900 leading-tight">
                        We Don't Just Help You <span class="gradient-text">Read</span>, We Help You <span class="gradient-text">Pass</span>
                    </h1>
                    
                    <p class="text-lg sm:text-xl text-slate-600 max-w-xl leading-relaxed">
                        Master the bar exam with AI-powered practice questions, expert mentors, timed simulations, and personalized analytics. Your all-in-one platform for legal excellence.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="register.html" class="px-8 py-4 bg-primary text-white font-semibold rounded-xl hover:bg-primary-dark transition-all-300 shadow-xl shadow-primary/25 flex items-center justify-center gap-2 group">
                            Start Free Trial
                            <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                        </a>
                        <a href="features.html" class="px-8 py-4 bg-white text-slate-700 font-semibold rounded-xl border border-slate-200 hover:border-primary hover:text-primary transition-all-300 flex items-center justify-center gap-2">
                            <i data-lucide="play-circle" class="w-5 h-5"></i>
                            Explore Features
                        </a>
                    </div>
                    
                    <div class="flex items-center gap-6 pt-4">
                        <div class="flex -space-x-2">
                            <div class="w-10 h-10 rounded-full bg-slate-300 border-2 border-white flex items-center justify-center text-xs font-medium">JD</div>
                            <div class="w-10 h-10 rounded-full bg-slate-400 border-2 border-white flex items-center justify-center text-xs font-medium">AS</div>
                            <div class="w-10 h-10 rounded-full bg-slate-500 border-2 border-white flex items-center justify-center text-xs font-medium">MK</div>
                            <div class="w-10 h-10 rounded-full bg-accent border-2 border-white flex items-center justify-center text-xs font-medium text-white">+9k</div>
                        </div>
                        <div class="text-sm text-slate-600">
                            <span class="font-semibold text-slate-900">4.9/5</span> from 2,000+ reviews
                        </div>
                    </div>
                </div>
                
                <div class="relative lg:pl-8">
                    <div class="relative bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 p-6">
                        <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100 dark:border-slate-700">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center">
                                    <i data-lucide="layout-dashboard" class="w-5 h-5 text-primary"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-900 dark:text-white">Your Progress</p>
                                    <p class="text-xs text-slate-500">This week</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-xs font-medium rounded-full">+24% vs last week</span>
                        </div>
                        
                        <div class="grid grid-cols-3 gap-4 mb-6">
                            <div class="p-4 bg-slate-50 dark:bg-slate-700/50 rounded-xl text-center">
                                <p class="text-2xl font-bold text-slate-900 dark:text-white">87%</p>
                                <p class="text-xs text-slate-500 mt-1">Avg Score</p>
                            </div>
                            <div class="p-4 bg-slate-50 dark:bg-slate-700/50 rounded-xl text-center">
                                <p class="text-2xl font-bold text-slate-900 dark:text-white">42</p>
                                <p class="text-xs text-slate-500 mt-1">Exams</p>
                            </div>
                            <div class="p-4 bg-slate-50 dark:bg-slate-700/50 rounded-xl text-center">
                                <p class="text-2xl font-bold text-slate-900 dark:text-white">156</p>
                                <p class="text-xs text-slate-500 mt-1">Questions</p>
                            </div>
                        </div>
                        
                        <div class="space-y-4">
                            <div>
                                <div class="flex justify-between text-sm mb-2">
                                    <span class="text-slate-600 dark:text-slate-300">Constitutional Law</span>
                                    <span class="font-medium text-slate-900 dark:text-white">92%</span>
                                </div>
                                <div class="h-2 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                                    <div class="h-full w-[92%] bg-gradient-to-r from-primary to-blue-500 rounded-full"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm mb-2">
                                    <span class="text-slate-600 dark:text-slate-300">Contracts</span>
                                    <span class="font-medium text-slate-900 dark:text-white">78%</span>
                                </div>
                                <div class="h-2 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                                    <div class="h-full w-[78%] bg-gradient-to-r from-accent to-orange-500 rounded-full"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="absolute -top-4 -right-4 bg-white dark:bg-slate-800 p-4 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 animate-bounce" style="animation-duration: 3s;">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center">
                                <i data-lucide="check-circle" class="w-5 h-5 text-green-600"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">Exam Completed!</p>
                                <p class="text-xs text-slate-500">Score: 94%</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Preview -->
    <section class="py-24 bg-white dark:bg-slate-800/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="inline-block px-4 py-1 bg-primary/10 text-primary text-sm font-semibold rounded-full mb-4">Features</span>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white mb-4">Everything You Need to Excel</h2>
                <p class="text-lg text-slate-600 dark:text-slate-300">Comprehensive tools designed by legal educators and top-performing law students.</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <a href="features.html" class="group p-8 bg-slate-50 dark:bg-slate-800 rounded-2xl card-hover border border-slate-100 dark:border-slate-700 block">
                    <div class="w-14 h-14 bg-primary/10 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-primary group-hover:scale-110 transition-all-300">
                        <i data-lucide="book-open" class="w-7 h-7 text-primary group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="font-display text-xl font-semibold text-slate-900 dark:text-white mb-3">Practice Questions</h3>
                    <p class="text-slate-600 dark:text-slate-300 leading-relaxed">Access 5,000+ curated questions across all MBE subjects with detailed explanations.</p>
                </a>
                
                <a href="mentors.html" class="group p-8 bg-slate-50 dark:bg-slate-800 rounded-2xl card-hover border border-slate-100 dark:border-slate-700 block">
                    <div class="w-14 h-14 bg-accent/10 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-accent group-hover:scale-110 transition-all-300">
                        <i data-lucide="users" class="w-7 h-7 text-accent group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="font-display text-xl font-semibold text-slate-900 dark:text-white mb-3">Expert Mentors</h3>
                    <p class="text-slate-600 dark:text-slate-300 leading-relaxed">Book 1-on-1 sessions with experienced attorneys and bar exam tutors.</p>
                </a>
                
                <a href="features.html" class="group p-8 bg-slate-50 dark:bg-slate-800 rounded-2xl card-hover border border-slate-100 dark:border-slate-700 block">
                    <div class="w-14 h-14 bg-blue-500/10 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-500 group-hover:scale-110 transition-all-300">
                        <i data-lucide="bar-chart-3" class="w-7 h-7 text-blue-500 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="font-display text-xl font-semibold text-slate-900 dark:text-white mb-3">Performance Analytics</h3>
                    <p class="text-slate-600 dark:text-slate-300 leading-relaxed">Track your progress with detailed analytics and personalized recommendations.</p>
                </a>
            </div>
            
            <div class="text-center mt-12">
                <a href="features.html" class="inline-flex items-center gap-2 text-primary font-semibold hover:underline">
                    View All Features
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Mentors Preview -->
    <section class="py-24 bg-slate-50 dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="inline-block px-4 py-1 bg-accent/10 text-accent text-sm font-semibold rounded-full mb-4">Expert Mentors</span>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white mb-4">Learn from the Best</h2>
                <p class="text-lg text-slate-600 dark:text-slate-300">Our mentors are top-performing attorneys and bar exam tutors ready to guide you.</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white dark:bg-slate-800 rounded-2xl overflow-hidden shadow-sm border border-slate-200 dark:border-slate-700 card-hover">
                    <div class="h-48 bg-gradient-to-br from-primary to-blue-600 flex items-center justify-center">
                        <div class="w-24 h-24 rounded-full bg-white/20 flex items-center justify-center text-white font-display text-3xl font-bold">RJ</div>
                    </div>
                    <div class="p-6">
                        <h3 class="font-display text-xl font-semibold text-slate-900 dark:text-white">Robert Johnson</h3>
                        <p class="text-sm text-accent font-medium mb-2">Constitutional Law Expert</p>
                        <p class="text-slate-600 dark:text-slate-300 text-sm mb-4">15+ years teaching at Harvard Law. Specializes in First Amendment and Commerce Clause.</p>
                        <div class="flex items-center gap-4 text-sm text-slate-500 mb-4">
                            <span class="flex items-center gap-1">
                                <i data-lucide="star" class="w-4 h-4 text-accent fill-accent"></i>
                                4.9 (127 reviews)
                            </span>
                            <span>500+ students</span>
                        </div>
                        <a href="mentor-detail.html?id=1" class="w-full py-2.5 bg-primary text-white font-medium rounded-xl hover:bg-primary-dark transition-colors text-center block">
                            View Profile
                        </a>
                    </div>
                </div>
                
                <div class="bg-white dark:bg-slate-800 rounded-2xl overflow-hidden shadow-sm border border-slate-200 dark:border-slate-700 card-hover">
                    <div class="h-48 bg-gradient-to-br from-accent to-orange-600 flex items-center justify-center">
                        <div class="w-24 h-24 rounded-full bg-white/20 flex items-center justify-center text-white font-display text-3xl font-bold">SM</div>
                    </div>
                    <div class="p-6">
                        <h3 class="font-display text-xl font-semibold text-slate-900 dark:text-white">Sarah Mitchell</h3>
                        <p class="text-sm text-accent font-medium mb-2">Contracts & Torts Specialist</p>
                        <p class="text-slate-600 dark:text-slate-300 text-sm mb-4">Former BigLaw partner turned educator. Known for making complex concepts simple.</p>
                        <div class="flex items-center gap-4 text-sm text-slate-500 mb-4">
                            <span class="flex items-center gap-1">
                                <i data-lucide="star" class="w-4 h-4 text-accent fill-accent"></i>
                                4.8 (98 reviews)
                            </span>
                            <span>350+ students</span>
                        </div>
                        <a href="mentor-detail.html?id=2" class="w-full py-2.5 bg-primary text-white font-medium rounded-xl hover:bg-primary-dark transition-colors text-center block">
                            View Profile
                        </a>
                    </div>
                </div>
                
                <div class="bg-white dark:bg-slate-800 rounded-2xl overflow-hidden shadow-sm border border-slate-200 dark:border-slate-700 card-hover">
                    <div class="h-48 bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center">
                        <div class="w-24 h-24 rounded-full bg-white/20 flex items-center justify-center text-white font-display text-3xl font-bold">DC</div>
                    </div>
                    <div class="p-6">
                        <h3 class="font-display text-xl font-semibold text-slate-900 dark:text-white">David Chen</h3>
                        <p class="text-sm text-accent font-medium mb-2">Criminal Law Expert</p>
                        <p class="text-slate-600 dark:text-slate-300 text-sm mb-4">Former prosecutor with 20+ years experience. Helps students master criminal procedure.</p>
                        <div class="flex items-center gap-4 text-sm text-slate-500 mb-4">
                            <span class="flex items-center gap-1">
                                <i data-lucide="star" class="w-4 h-4 text-accent fill-accent"></i>
                                5.0 (156 reviews)
                            </span>
                            <span>600+ students</span>
                        </div>
                        <a href="mentor-detail.html?id=3" class="w-full py-2.5 bg-primary text-white font-medium rounded-xl hover:bg-primary-dark transition-colors text-center block">
                            View Profile
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-12">
                <a href="mentors.html" class="inline-flex items-center gap-2 px-6 py-3 bg-accent text-white font-semibold rounded-xl hover:bg-accent-hover transition-colors shadow-lg shadow-accent/25">
                    View All Mentors
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Pricing Preview -->
    <section class="py-24 bg-white dark:bg-slate-800/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="inline-block px-4 py-1 bg-primary/10 text-primary text-sm font-semibold rounded-full mb-4">Pricing</span>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white mb-4">Simple, Transparent Pricing</h2>
                <p class="text-lg text-slate-600 dark:text-slate-300">Choose the plan that fits your study schedule.</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                <div class="bg-slate-50 dark:bg-slate-800 p-8 rounded-2xl border border-slate-200 dark:border-slate-700 card-hover">
                    <h3 class="font-display text-xl font-semibold text-slate-900 dark:text-white mb-2">Monthly</h3>
                    <p class="text-slate-500 mb-6">Perfect for short-term prep</p>
                    <div class="mb-6">
                        <span class="text-4xl font-bold text-slate-900 dark:text-white">$49</span>
                        <span class="text-slate-500">/month</span>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center gap-3 text-slate-600 dark:text-slate-300">
                            <i data-lucide="check" class="w-5 h-5 text-green-500"></i>
                            Unlimited practice questions
                        </li>
                        <li class="flex items-center gap-3 text-slate-600 dark:text-slate-300">
                            <i data-lucide="check" class="w-5 h-5 text-green-500"></i>
                            10 timed exams/month
                        </li>
                        <li class="flex items-center gap-3 text-slate-600 dark:text-slate-300">
                            <i data-lucide="check" class="w-5 h-5 text-green-500"></i>
                            1 mentor session/month
                        </li>
                    </ul>
                    <a href="register.html" class="w-full py-3 border-2 border-primary text-primary font-semibold rounded-xl hover:bg-primary hover:text-white transition-all-300 text-center block">
                        Start Free Trial
                    </a>
                </div>
                
                <div class="relative bg-primary p-8 rounded-2xl shadow-xl transform md:-translate-y-4">
                    <div class="absolute -top-4 left-1/2 -translate-x-1/2">
                        <span class="px-4 py-1 bg-accent text-white text-sm font-semibold rounded-full">Most Popular</span>
                    </div>
                    <h3 class="font-display text-xl font-semibold text-white mb-2">Quarterly</h3>
                    <p class="text-blue-200 mb-6">Best value for bar prep</p>
                    <div class="mb-6">
                        <span class="text-4xl font-bold text-white">$99</span>
                        <span class="text-blue-200">/quarter</span>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center gap-3 text-blue-100">
                            <i data-lucide="check" class="w-5 h-5 text-accent"></i>
                            Unlimited everything
                        </li>
                        <li class="flex items-center gap-3 text-blue-100">
                            <i data-lucide="check" class="w-5 h-5 text-accent"></i>
                            4 mentor sessions/month
                        </li>
                        <li class="flex items-center gap-3 text-blue-100">
                            <i data-lucide="check" class="w-5 h-5 text-accent"></i>
                            AI-powered insights
                        </li>
                    </ul>
                    <a href="register.html" class="w-full py-3 bg-accent text-white font-semibold rounded-xl hover:bg-accent-hover transition-all-300 text-center block shadow-lg shadow-accent/25">
                        Start Free Trial
                    </a>
                </div>
                
                <div class="bg-slate-50 dark:bg-slate-800 p-8 rounded-2xl border border-slate-200 dark:border-slate-700 card-hover">
                    <h3 class="font-display text-xl font-semibold text-slate-900 dark:text-white mb-2">Annual</h3>
                    <p class="text-slate-500 mb-6">For comprehensive prep</p>
                    <div class="mb-6">
                        <span class="text-4xl font-bold text-slate-900 dark:text-white">$299</span>
                        <span class="text-slate-500">/year</span>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center gap-3 text-slate-600 dark:text-slate-300">
                            <i data-lucide="check" class="w-5 h-5 text-green-500"></i>
                            Everything in Quarterly
                        </li>
                        <li class="flex items-center gap-3 text-slate-600 dark:text-slate-300">
                            <i data-lucide="check" class="w-5 h-5 text-green-500"></i>
                            Unlimited mentor sessions
                        </li>
                        <li class="flex items-center gap-3 text-slate-600 dark:text-slate-300">
                            <i data-lucide="check" class="w-5 h-5 text-green-500"></i>
                            Essay grading service
                        </li>
                    </ul>
                    <a href="register.html" class="w-full py-3 border-2 border-primary text-primary font-semibold rounded-xl hover:bg-primary hover:text-white transition-all-300 text-center block">
                        Start Free Trial
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 bg-primary relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-primary to-blue-900"></div>
        <div class="absolute top-0 left-0 w-full h-full opacity-20" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.05\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        
        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-6">Ready to Pass the Bar?</h2>
            <p class="text-xl text-blue-100 mb-10 max-w-2xl mx-auto">Join 10,000+ law students who are studying smarter. Start your free trial today — no credit card required.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="register.html" class="px-8 py-4 bg-accent text-white font-semibold rounded-xl hover:bg-accent-hover transition-all-300 shadow-xl shadow-accent/25 flex items-center justify-center gap-2">
                    Get Started Free
                    <i data-lucide="arrow-right" class="w-5 h-5"></i>
                </a>
                <a href="mentors.html" class="px-8 py-4 bg-white/10 text-white font-semibold rounded-xl border border-white/20 hover:bg-white/20 transition-all-300 backdrop-blur-sm flex items-center justify-center gap-2">
                    <i data-lucide="users" class="w-5 h-5"></i>
                    Meet Our Mentors
                </a>
            </div>
            <p class="mt-6 text-sm text-blue-200">7-day free trial • Cancel anytime • Full access during trial</p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-300 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-12 mb-12">
                <div class="space-y-4">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-accent rounded-lg flex items-center justify-center">
                            <i data-lucide="scale" class="w-5 h-5 text-white"></i>
                        </div>
                        <span class="font-display text-lg font-bold text-white">The Bar Vault</span>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed">We don't just help you read, we help you pass. Empowering law students to succeed through intelligent practice and expert mentorship.</p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 rounded-lg bg-slate-800 flex items-center justify-center hover:bg-accent transition-colors group">
                            <i data-lucide="twitter" class="w-5 h-5 text-slate-400 group-hover:text-white"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-lg bg-slate-800 flex items-center justify-center hover:bg-accent transition-colors group">
                            <i data-lucide="linkedin" class="w-5 h-5 text-slate-400 group-hover:text-white"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-lg bg-slate-800 flex items-center justify-center hover:bg-accent transition-colors group">
                            <i data-lucide="instagram" class="w-5 h-5 text-slate-400 group-hover:text-white"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h4 class="font-semibold text-white mb-4">Product</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="features.html" class="hover:text-accent transition-colors">Features</a></li>
                        <li><a href="mentors.html" class="hover:text-accent transition-colors">Mentors</a></li>
                        <li><a href="pricing.html" class="hover:text-accent transition-colors">Pricing</a></li>
                        <li><a href="#" class="hover:text-accent transition-colors">Study Groups</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-semibold text-white mb-4">Company</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="#" class="hover:text-accent transition-colors">About Us</a></li>
                        <li><a href="#" class="hover:text-accent transition-colors">Careers</a></li>
                        <li><a href="#" class="hover:text-accent transition-colors">Blog</a></li>
                        <li><a href="#" class="hover:text-accent transition-colors">Contact</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-semibold text-white mb-4">Legal</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="#" class="hover:text-accent transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-accent transition-colors">Terms of Service</a></li>
                        <li><a href="#" class="hover:text-accent transition-colors">Cookie Policy</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="pt-8 border-t border-slate-800 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-sm text-slate-500">&copy; 2026 The Bar Vault. All rights reserved.</p>
                <p class="text-sm text-slate-500">Made with care for future lawyers.</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
            
            // Dark mode toggle
            const darkToggle = document.getElementById('dark-mode-toggle');
            darkToggle.addEventListener('click', () => {
                document.documentElement.classList.toggle('dark');
            });
            
            // Mobile menu
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
            
            // Check system dark mode preference
            if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                document.documentElement.classList.add('dark');
            }
        });
    </script>
     <!-- Lucide Icons -->
    <script src="assets/js/lucide.js"></script>
    
</body>
</html>