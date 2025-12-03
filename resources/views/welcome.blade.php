<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Messenger - Connect with Friends</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            body { font-family: 'Inter', sans-serif; }
        </style>
    </head>
    <body class="bg-gradient-to-br from-purple-50 via-white to-blue-50 min-h-screen">
        <!-- Navigation -->
        <nav class="bg-white/80 backdrop-blur-md shadow-sm fixed w-full z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center space-x-2">
                        <svg class="w-8 h-8 text-purple-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12c0 1.54.36 3 .97 4.29L2 22l5.71-.97C9 21.64 10.46 22 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2zm0 18c-1.38 0-2.68-.31-3.86-.85l-.28-.14-2.9.49.49-2.9-.14-.28C4.31 14.68 4 13.38 4 12c0-4.41 3.59-8 8-8s8 3.59 8 8-3.59 8-8 8z"/>
                        </svg>
                        <span class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">Messenger</span>
                    </div>
                    
                    @if (Route::has('login'))
                        <div class="flex items-center space-x-4">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="px-6 py-2 text-gray-700 hover:text-purple-600 font-medium transition">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="px-6 py-2 text-gray-700 hover:text-purple-600 font-medium transition">Log in</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-6 py-2 bg-gradient-to-r from-purple-600 to-blue-600 text-white rounded-lg hover:shadow-lg transform hover:-translate-y-0.5 transition font-medium">Get Started</a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <div class="pt-32 pb-20 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="text-center">
                    <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold text-gray-900 mb-6">
                        Connect with
                        <span class="bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">Everyone</span>
                    </h1>
                    <p class="text-xl md:text-2xl text-gray-600 mb-12 max-w-3xl mx-auto">
                        Fast, simple, and secure messaging. Stay connected with friends and family anywhere in the world.
                    </p>
                    
                    @if (Route::has('register'))
                        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                            <a href="{{ route('register') }}" class="px-8 py-4 bg-gradient-to-r from-purple-600 to-blue-600 text-white rounded-xl hover:shadow-2xl transform hover:-translate-y-1 transition font-semibold text-lg">
                                Start Messaging
                            </a>
                            <a href="#features" class="px-8 py-4 bg-white text-gray-700 rounded-xl hover:shadow-lg transform hover:-translate-y-1 transition font-semibold text-lg border-2 border-gray-200">
                                Learn More
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Hero Image/Illustration -->
                <div class="mt-20 relative">
                    <div class="bg-gradient-to-r from-purple-600 to-blue-600 rounded-3xl shadow-2xl p-8 max-w-4xl mx-auto">
                        <div class="bg-white rounded-2xl p-6 space-y-4">
                            <!-- Mock Chat Interface -->
                            <div class="flex items-start space-x-3">
                                <div class="w-10 h-10 bg-purple-500 rounded-full flex-shrink-0"></div>
                                <div class="bg-gray-100 rounded-2xl rounded-tl-none px-4 py-3 max-w-xs">
                                    <p class="text-gray-800">Hey! How are you doing? 👋</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3 justify-end">
                                <div class="bg-gradient-to-r from-purple-600 to-blue-600 rounded-2xl rounded-tr-none px-4 py-3 max-w-xs">
                                    <p class="text-white">I'm great! Just checking out this new messenger app 🚀</p>
                                </div>
                                <div class="w-10 h-10 bg-blue-500 rounded-full flex-shrink-0"></div>
                            </div>
                            <div class="flex items-start space-x-3">
                                <div class="w-10 h-10 bg-purple-500 rounded-full flex-shrink-0"></div>
                                <div class="bg-gray-100 rounded-2xl rounded-tl-none px-4 py-3 max-w-xs">
                                    <p class="text-gray-800">It looks amazing! Love the design ✨</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div id="features" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Why Choose Our Messenger?</h2>
                    <p class="text-xl text-gray-600">Everything you need for seamless communication</p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div class="bg-gradient-to-br from-purple-50 to-white p-8 rounded-2xl hover:shadow-xl transition">
                        <div class="w-14 h-14 bg-purple-600 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">Lightning Fast</h3>
                        <p class="text-gray-600">Send and receive messages instantly with our optimized real-time infrastructure.</p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="bg-gradient-to-br from-blue-50 to-white p-8 rounded-2xl hover:shadow-xl transition">
                        <div class="w-14 h-14 bg-blue-600 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">Secure & Private</h3>
                        <p class="text-gray-600">Your conversations are protected with end-to-end encryption technology.</p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="bg-gradient-to-br from-purple-50 to-white p-8 rounded-2xl hover:shadow-xl transition">
                        <div class="w-14 h-14 bg-purple-600 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">Group Chats</h3>
                        <p class="text-gray-600">Create groups and stay connected with multiple friends at once.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="py-20 bg-gradient-to-r from-purple-600 to-blue-600">
            <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Ready to Get Started?</h2>
                <p class="text-xl text-purple-100 mb-8">Join thousands of users already messaging on our platform</p>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="inline-block px-8 py-4 bg-white text-purple-600 rounded-xl hover:shadow-2xl transform hover:-translate-y-1 transition font-semibold text-lg">
                        Create Free Account
                    </a>
                @endif
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-gray-900 text-gray-400 py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <div class="flex items-center justify-center space-x-2 mb-4">
                        <svg class="w-6 h-6 text-purple-500" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12c0 1.54.36 3 .97 4.29L2 22l5.71-.97C9 21.64 10.46 22 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2zm0 18c-1.38 0-2.68-.31-3.86-.85l-.28-.14-2.9.49.49-2.9-.14-.28C4.31 14.68 4 13.38 4 12c0-4.41 3.59-8 8-8s8 3.59 8 8-3.59 8-8 8z"/>
                        </svg>
                        <span class="text-xl font-bold text-white">Messenger</span>
                    </div>
                    <p class="text-sm">&copy; {{ date('Y') }} Messenger. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </body>
</html>
