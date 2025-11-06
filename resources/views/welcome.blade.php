<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام الحضور والغياب - مدرسة وادي السيرالثانوية</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap');
        
        * {
            font-family: 'Cairo', sans-serif;
        }

        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .wave {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
        }

        .wave svg {
            position: relative;
            display: block;
            width: calc(100% + 1.3px);
            height: 80px;
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-20px);
            }
        }

        .feature-icon {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
</head>
<body class="bg-gray-50 overflow-x-hidden">

    <!-- Header -->
    <nav class="bg-white shadow-md fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center space-x-3 space-x-reverse">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-600 to-indigo-600 rounded-lg flex items-center justify-center">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">مدرسة وادي السيرالثانوية</h1>
                        <p class="text-xs text-gray-600">نظام الحضور والغياب الإلكتروني</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4">
                    <a href="/admin/login" class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-8 py-3 rounded-lg font-semibold hover:shadow-lg transform hover:scale-105 transition duration-300">
                        تسجيل الدخول
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative hero-gradient text-white pt-32 pb-20 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="text-center md:text-right space-y-6">
                    <h2 class="text-5xl md:text-6xl font-black leading-tight">
                        نظام متكامل لإدارة
                        <span class="block text-yellow-300">الحضور والغياب</span>
                    </h2>
                    <p class="text-xl text-purple-100 leading-relaxed">
                        منصة إلكترونية حديثة لمتابعة حضور الطلاب وتوفير تقارير دقيقة لأولياء الأمور والإدارة المدرسية
                    </p>
                    <div class="flex gap-4 justify-center md:justify-start">
                        <a href="/admin/login" class="bg-white text-purple-600 px-8 py-4 rounded-lg font-bold hover:bg-gray-100 transform hover:scale-105 transition duration-300 shadow-xl">
                            ابدأ الآن
                        </a>
                    </div>
                </div>

                <div class="animate-float hidden md:block">
                    <div class="relative">
                        <div class="absolute inset-0 bg-white opacity-10 rounded-3xl transform rotate-6"></div>
                        <div class="relative bg-white p-8 rounded-3xl shadow-2xl">
                            <svg class="w-full h-64" viewBox="0 0 400 300" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <!-- رسمة بسيطة لمدرسة -->
                                <rect x="50" y="100" width="300" height="150" fill="#667eea" rx="10"/>
                                <rect x="80" y="130" width="60" height="60" fill="#fff" opacity="0.3" rx="5"/>
                                <rect x="170" y="130" width="60" height="60" fill="#fff" opacity="0.3" rx="5"/>
                                <rect x="260" y="130" width="60" height="60" fill="#fff" opacity="0.3" rx="5"/>
                                <rect x="180" y="200" width="40" height="50" fill="#764ba2" rx="5"/>
                                <path d="M200 70 L350 120 L350 100 L200 50 L50 100 L50 120 Z" fill="#764ba2"/>
                                <circle cx="200" cy="60" r="8" fill="#fbbf24"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Wave Shape -->
        <div class="wave">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="#f9fafb"></path>
            </svg>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h3 class="text-4xl font-bold text-gray-900 mb-4">مميزات النظام</h3>
                <p class="text-xl text-gray-600">نوفر لكم أفضل الأدوات لإدارة الحضور والغياب بكل سهولة</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-white p-8 rounded-2xl shadow-lg card-hover text-center">
                    <div class="w-20 h-20 mx-auto mb-6 bg-purple-100 rounded-full flex items-center justify-center">
                        <svg class="w-10 h-10 feature-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold text-gray-900 mb-4">تسجيل سريع</h4>
                    <p class="text-gray-600 leading-relaxed">
                        تسجيل حضور وغياب الطلاب بضغطة زر واحدة مع إمكانية التعديل في أي وقت
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-white p-8 rounded-2xl shadow-lg card-hover text-center">
                    <div class="w-20 h-20 mx-auto mb-6 bg-indigo-100 rounded-full flex items-center justify-center">
                        <svg class="w-10 h-10 feature-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold text-gray-900 mb-4">تقارير تفصيلية</h4>
                    <p class="text-gray-600 leading-relaxed">
                        تقارير شاملة عن حضور الطلاب بشكل يومي وشهري وسنوي مع إحصائيات دقيقة
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-white p-8 rounded-2xl shadow-lg card-hover text-center">
                    <div class="w-20 h-20 mx-auto mb-6 bg-purple-100 rounded-full flex items-center justify-center">
                        <svg class="w-10 h-10 feature-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold text-gray-900 mb-4">إشعارات فورية</h4>
                    <p class="text-gray-600 leading-relaxed">
                        إشعارات تلقائية لأولياء الأمور عند غياب أبنائهم للمتابعة المباشرة
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Users Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h3 class="text-4xl font-bold text-gray-900 mb-4">من يستخدم النظام؟</h3>
                <p class="text-xl text-gray-600">النظام مصمم لخدمة جميع أطراف العملية التعليمية</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Admin -->
                <div class="text-center">
                    <div class="w-32 h-32 mx-auto mb-6 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-full flex items-center justify-center shadow-xl">
                        <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold text-gray-900 mb-3">الإدارة المدرسية</h4>
                    <p class="text-gray-600">
                        إدارة كاملة للنظام، إضافة المعلمين والطلاب، ومتابعة التقارير الشاملة
                    </p>
                </div>

                <!-- Teacher -->
                <div class="text-center">
                    <div class="w-32 h-32 mx-auto mb-6 bg-gradient-to-br from-blue-500 to-cyan-600 rounded-full flex items-center justify-center shadow-xl">
                        <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold text-gray-900 mb-3">المعلمون</h4>
                    <p class="text-gray-600">
                        تسجيل حضور وغياب الطلاب في صفوفهم ومتابعة تقارير الحضور اليومية
                    </p>
                </div>

                <!-- Parent -->
                <div class="text-center">
                    <div class="w-32 h-32 mx-auto mb-6 bg-gradient-to-br from-green-500 to-teal-600 rounded-full flex items-center justify-center shadow-xl">
                        <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold text-gray-900 mb-3">أولياء الأمور</h4>
                    <p class="text-gray-600">
                        متابعة حضور وغياب الأبناء والحصول على تقارير تفصيلية عن أدائهم
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 hero-gradient text-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center">
                <h3 class="text-4xl md:text-5xl font-bold mb-6">
                    جاهز للبدء؟
                </h3>
                <p class="text-xl text-purple-100 mb-8 max-w-2xl mx-auto">
                    انضم إلينا الآن وابدأ في إدارة حضور وغياب الطلاب بكل سهولة واحترافية
                </p>
                <a href="/admin/login" class="inline-block bg-white text-purple-600 px-10 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transform hover:scale-105 transition duration-300 shadow-2xl">
                    تسجيل الدخول الآن
                </a>
            </div>
        </div>

        <!-- Decorative Elements -->
        <div class="absolute top-0 left-0 w-64 h-64 bg-white opacity-5 rounded-full -translate-x-32 -translate-y-32"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-white opacity-5 rounded-full translate-x-48 translate-y-48"></div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-8 mb-8">
                <div>
                    <h5 class="text-xl font-bold mb-4">مدرسة وادي السيرالثانوية</h5>
                    <p class="text-gray-400 leading-relaxed">
                        نظام متكامل لإدارة الحضور والغياب يوفر حلولاً عصرية للمدارس الأردنية
                    </p>
                </div>
                
                <div>
                    <h5 class="text-xl font-bold mb-4">روابط سريعة</h5>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition">الرئيسية</a></li>
                        <li><a href="/admin/login" class="hover:text-white transition">تسجيل الدخول</a></li>
                        <li><a href="#" class="hover:text-white transition">المميزات</a></li>
                    </ul>
                </div>
                
                <div>
                    <h5 class="text-xl font-bold mb-4">تواصل معنا</h5>
                    <ul class="space-y-2 text-gray-400">
                        <li>📍 عمان، الأردن</li>
                        <li>📧 info@school.jo</li>
                        <li>📱 +962 79834 1990</li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
                <p>&copy; 2025 مدرسة وادي السيرالثانوية. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </footer>

</body>
</html>