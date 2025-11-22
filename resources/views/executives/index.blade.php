@extends('components.app-layout')

@section('title', 'Alumni Executives')
@section('subtitle', 'Meet the AAMUSTED Alumni Association Leadership 2025-2027')

@section('content')
<div class="relative min-h-screen" style="background: linear-gradient(135deg, rgba(158, 28, 96, 0.03) 0%, rgba(245, 173, 24, 0.03) 100%);">
    <!-- Background Pattern -->
    <div class="absolute inset-0 bg-white/40 backdrop-blur-sm"></div>
    
    <div class="relative z-10 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="text-center mb-16">
                <div class="w-24 h-24 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-2xl" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%);">
                    <i class="fas fa-users-crown text-white text-4xl"></i>
                </div>
                <h1 class="text-5xl font-bold mb-4" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                    Alumni Executives
                </h1>
                <p class="text-gray-600 text-2xl font-semibold mb-2">2025-2027</p>
                <p class="text-gray-500 text-lg max-w-3xl mx-auto">
                    Leadership committed to strengthening our alumni network and fostering excellence
                </p>
            </div>

            <!-- Executives Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                
                <!-- President -->
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-2xl p-8 border-2 hover:shadow-3xl transition-all duration-300 transform hover:scale-105" style="border-color: #9E1C60;">
                    <div class="text-center">
                        <div class="w-32 h-32 rounded-full mx-auto mb-6 shadow-xl" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%); padding: 4px;">
                            <div class="w-full h-full rounded-full bg-white flex items-center justify-center">
                                <i class="fas fa-user text-6xl" style="color: #9E1C60;"></i>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold mb-2" style="color: #9E1C60;">ENGR. PROF. HUMPHREY DANSO</h3>
                        <p class="text-lg font-semibold mb-4" style="color: #F5AD18;">PRESIDENT</p>
                        <div class="flex items-center justify-center text-gray-600 mb-2">
                            <i class="fas fa-phone mr-2" style="color: #9E1C60;"></i>
                            <span>+233 24 459 2831</span>
                        </div>
                    </div>
                </div>

                <!-- Vice President -->
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-2xl p-8 border-2 hover:shadow-3xl transition-all duration-300 transform hover:scale-105" style="border-color: #F5AD18;">
                    <div class="text-center">
                        <div class="w-32 h-32 rounded-full mx-auto mb-6 shadow-xl" style="background: linear-gradient(135deg, #F5AD18 0%, #9E1C60 100%); padding: 4px;">
                            <div class="w-full h-full rounded-full bg-white flex items-center justify-center">
                                <i class="fas fa-user text-6xl" style="color: #F5AD18;"></i>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold mb-2" style="color: #9E1C60;">DR. GEORGE ASANTE</h3>
                        <p class="text-lg font-semibold mb-4" style="color: #F5AD18;">VICE PRESIDENT</p>
                        <div class="flex items-center justify-center text-gray-600 mb-2">
                            <i class="fas fa-phone mr-2" style="color: #F5AD18;"></i>
                            <span>+233 24 292 7029</span>
                        </div>
                    </div>
                </div>

                <!-- General Secretary -->
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-2xl p-8 border-2 hover:shadow-3xl transition-all duration-300 transform hover:scale-105" style="border-color: #9E1C60;">
                    <div class="text-center">
                        <div class="w-32 h-32 rounded-full mx-auto mb-6 shadow-xl" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%); padding: 4px;">
                            <div class="w-full h-full rounded-full bg-white flex items-center justify-center">
                                <i class="fas fa-user text-6xl" style="color: #9E1C60;"></i>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold mb-2" style="color: #9E1C60;">MR. IMMANUEL-BEST DARKO KYEREMEH</h3>
                        <p class="text-lg font-semibold mb-4" style="color: #F5AD18;">GENERAL SECRETARY</p>
                        <div class="flex items-center justify-center text-gray-600 mb-2">
                            <i class="fas fa-phone mr-2" style="color: #9E1C60;"></i>
                            <span>+233 54 918 1874</span>
                        </div>
                    </div>
                </div>

                <!-- Financial Secretary -->
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-2xl p-8 border-2 hover:shadow-3xl transition-all duration-300 transform hover:scale-105" style="border-color: #F5AD18;">
                    <div class="text-center">
                        <div class="w-32 h-32 rounded-full mx-auto mb-6 shadow-xl" style="background: linear-gradient(135deg, #F5AD18 0%, #9E1C60 100%); padding: 4px;">
                            <div class="w-full h-full rounded-full bg-white flex items-center justify-center">
                                <i class="fas fa-user text-6xl" style="color: #F5AD18;"></i>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold mb-2" style="color: #9E1C60;">MR. DERRICK KOFI SARPONG</h3>
                        <p class="text-lg font-semibold mb-4" style="color: #F5AD18;">FINANCIAL SECRETARY</p>
                        <div class="flex items-center justify-center text-gray-600 mb-2">
                            <i class="fas fa-phone mr-2" style="color: #F5AD18;"></i>
                            <span>+233 54 610 8160</span>
                        </div>
                    </div>
                </div>

                <!-- Organizing Secretary -->
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-2xl p-8 border-2 hover:shadow-3xl transition-all duration-300 transform hover:scale-105" style="border-color: #9E1C60;">
                    <div class="text-center">
                        <div class="w-32 h-32 rounded-full mx-auto mb-6 shadow-xl" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%); padding: 4px;">
                            <div class="w-full h-full rounded-full bg-white flex items-center justify-center">
                                <i class="fas fa-user text-6xl" style="color: #9E1C60;"></i>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold mb-2" style="color: #9E1C60;">MR. EBENEZER KOFI DEBRAH</h3>
                        <p class="text-lg font-semibold mb-4" style="color: #F5AD18;">ORGANIZING SECRETARY</p>
                        <div class="flex items-center justify-center text-gray-600 mb-2">
                            <i class="fas fa-phone mr-2" style="color: #9E1C60;"></i>
                            <span>+233 24 581 0804</span>
                        </div>
                    </div>
                </div>

                <!-- Public Relations Officer -->
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-2xl p-8 border-2 hover:shadow-3xl transition-all duration-300 transform hover:scale-105" style="border-color: #F5AD18;">
                    <div class="text-center">
                        <div class="w-32 h-32 rounded-full mx-auto mb-6 shadow-xl" style="background: linear-gradient(135deg, #F5AD18 0%, #9E1C60 100%); padding: 4px;">
                            <div class="w-full h-full rounded-full bg-white flex items-center justify-center">
                                <i class="fas fa-user text-6xl" style="color: #F5AD18;"></i>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold mb-2" style="color: #9E1C60;">MR. DONALD YEBOAH</h3>
                        <p class="text-lg font-semibold mb-4" style="color: #F5AD18;">PUBLIC RELATIONS OFFICER</p>
                        <div class="flex items-center justify-center text-gray-600 mb-2">
                            <i class="fas fa-phone mr-2" style="color: #F5AD18;"></i>
                            <span>+233 24 263 7542</span>
                        </div>
                    </div>
                </div>

                <!-- Legal Advisor -->
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-2xl p-8 border-2 hover:shadow-3xl transition-all duration-300 transform hover:scale-105" style="border-color: #9E1C60;">
                    <div class="text-center">
                        <div class="w-32 h-32 rounded-full mx-auto mb-6 shadow-xl" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%); padding: 4px;">
                            <div class="w-full h-full rounded-full bg-white flex items-center justify-center">
                                <i class="fas fa-user text-6xl" style="color: #9E1C60;"></i>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold mb-2" style="color: #9E1C60;">MR. AKWASI BOAKYE</h3>
                        <p class="text-lg font-semibold mb-4" style="color: #F5AD18;">LEGAL ADVISOR</p>
                        <div class="flex items-center justify-center text-gray-600 mb-2">
                            <i class="fas fa-phone mr-2" style="color: #9E1C60;"></i>
                            <span>+233 24 613 4930</span>
                        </div>
                    </div>
                </div>

                <!-- Co-opted Executive Member (Male) -->
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-2xl p-8 border-2 hover:shadow-3xl transition-all duration-300 transform hover:scale-105" style="border-color: #F5AD18;">
                    <div class="text-center">
                        <div class="w-32 h-32 rounded-full mx-auto mb-6 shadow-xl" style="background: linear-gradient(135deg, #F5AD18 0%, #9E1C60 100%); padding: 4px;">
                            <div class="w-full h-full rounded-full bg-white flex items-center justify-center">
                                <i class="fas fa-user text-6xl" style="color: #F5AD18;"></i>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold mb-2" style="color: #9E1C60;">MR. BENJAMIN YEBOAH</h3>
                        <p class="text-lg font-semibold mb-4" style="color: #F5AD18;">CO-OPTED EXECUTIVE MEMBER</p>
                        <div class="flex items-center justify-center text-gray-600 mb-2">
                            <i class="fas fa-phone mr-2" style="color: #F5AD18;"></i>
                            <span>+233 54 357 3918</span>
                        </div>
                    </div>
                </div>

                <!-- Co-opted Executive Member (Female) -->
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-2xl p-8 border-2 hover:shadow-3xl transition-all duration-300 transform hover:scale-105" style="border-color: #9E1C60;">
                    <div class="text-center">
                        <div class="w-32 h-32 rounded-full mx-auto mb-6 shadow-xl" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%); padding: 4px;">
                            <div class="w-full h-full rounded-full bg-white flex items-center justify-center">
                                <i class="fas fa-user text-6xl" style="color: #9E1C60;"></i>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold mb-2" style="color: #9E1C60;">MISS GLORIA ACHIAA</h3>
                        <p class="text-lg font-semibold mb-4" style="color: #F5AD18;">CO-OPTED EXECUTIVE MEMBER</p>
                        <div class="flex items-center justify-center text-gray-600 mb-2">
                            <i class="fas fa-phone mr-2" style="color: #9E1C60;"></i>
                            <span>+233 20 590 3002</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Social Media Section -->
            <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-2xl p-12 border border-white/50 text-center">
                <h2 class="text-3xl font-bold mb-6" style="color: #9E1C60;">Connect With Us</h2>
                <p class="text-gray-600 mb-8 text-lg">Follow us on social media for updates and alumni news</p>
                <div class="flex items-center justify-center space-x-8">
                    <a href="https://facebook.com/Alumni_AAMUSTED" target="_blank" class="group">
                        <div class="w-16 h-16 rounded-full flex items-center justify-center shadow-lg transition-all duration-300 group-hover:scale-110" style="background: linear-gradient(135deg, #1877F2 0%, #0C63D4 100%);">
                            <i class="fab fa-facebook-f text-white text-2xl"></i>
                        </div>
                        <p class="text-sm mt-2 text-gray-600 font-semibold">Facebook</p>
                    </a>
                    <a href="https://twitter.com/Alumni_AAMUSTED" target="_blank" class="group">
                        <div class="w-16 h-16 rounded-full flex items-center justify-center shadow-lg transition-all duration-300 group-hover:scale-110" style="background: linear-gradient(135deg, #000000 0%, #333333 100%);">
                            <i class="fab fa-x-twitter text-white text-2xl"></i>
                        </div>
                        <p class="text-sm mt-2 text-gray-600 font-semibold">X (Twitter)</p>
                    </a>
                    <a href="https://linkedin.com/company/Alumni_AAMUSTED" target="_blank" class="group">
                        <div class="w-16 h-16 rounded-full flex items-center justify-center shadow-lg transition-all duration-300 group-hover:scale-110" style="background: linear-gradient(135deg, #0A66C2 0%, #004182 100%);">
                            <i class="fab fa-linkedin-in text-white text-2xl"></i>
                        </div>
                        <p class="text-sm mt-2 text-gray-600 font-semibold">LinkedIn</p>
                    </a>
                    <a href="https://instagram.com/Alumni_AAMUSTED" target="_blank" class="group">
                        <div class="w-16 h-16 rounded-full flex items-center justify-center shadow-lg transition-all duration-300 group-hover:scale-110" style="background: linear-gradient(135deg, #E4405F 0%, #C13584 50%, #833AB4 100%);">
                            <i class="fab fa-instagram text-white text-2xl"></i>
                        </div>
                        <p class="text-sm mt-2 text-gray-600 font-semibold">Instagram</p>
                    </a>
                </div>
                <div class="mt-8 text-gray-600">
                    <p class="font-semibold text-lg">@Alumni_AAMUSTED</p>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
