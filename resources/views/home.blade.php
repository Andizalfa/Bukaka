@extends('layouts.public')

@section('title', 'PT Bukaka Teknik Utama Tbk')

@section('content')
<div class="relative min-h-screen flex items-center justify-center" style="background: linear-gradient(135deg, #004B87 0%, #0066B3 50%, #3399CC 100%);">
    <div class="absolute inset-0 opacity-10">
        <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
            <path fill="#3399CC" fill-opacity="0.3" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,138.7C960,139,1056,117,1152,106.7C1248,96,1344,96,1392,96L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
        </svg>
    </div>

    <div class="relative z-10 text-center px-8 py-16 max-w-6xl mx-auto">
        <h1 class="text-5xl md:text-7xl font-bold text-white mb-8 tracking-tight">
            PT. Bukaka Teknik Utama
        </h1>

        <div class="w-32 h-1 bg-gradient-to-r from-transparent via-white to-transparent mx-auto mb-8"></div>

        <h2 class="text-2xl md:text-3xl text-white mb-12 font-light" style="opacity: 0.9;">
            Engineering, Procurement, Construction, Energy, and Investment for the Nation
        </h2>

        <p class="text-lg md:text-xl text-white/90 leading-relaxed max-w-4xl mx-auto mb-12">
            A leading Indonesian infrastructure and metal construction company, building the future through innovation, excellence, and commitment to national development since 1978.
        </p>

        <div class="flex flex-wrap justify-center gap-4 mt-16">
            <a href="{{ url('/steel-tower') }}" class="px-8 py-3 bg-white font-semibold rounded-lg transition transform hover:scale-105 shadow-lg" style="color: #0066B3; hover:background-color: #F5F9FC;" onmouseover="this.style.backgroundColor='#F5F9FC'" onmouseout="this.style.backgroundColor='#FFFFFF'">
                Explore Our Products
            </a>
        </div>

        <div class="mt-20 grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="text-4xl md:text-5xl font-bold text-white mb-2">45+</div>
                <div class="text-sm md:text-base text-white" style="opacity: 0.8;">Years of Excellence</div>
            </div>
            <div class="text-center">
                <div class="text-4xl md:text-5xl font-bold text-white mb-2">500+</div>
                <div class="text-sm md:text-base text-white" style="opacity: 0.8;">Projects Completed</div>
            </div>
            <div class="text-center">
                <div class="text-4xl md:text-5xl font-bold text-white mb-2">8</div>
                <div class="text-sm md:text-base text-white" style="opacity: 0.8;">Business Lines</div>
            </div>
            <div class="text-center">
                <div class="text-4xl md:text-5xl font-bold text-white mb-2">1000+</div>
                <div class="text-sm md:text-base text-white" style="opacity: 0.8;">Employees</div>
            </div>
        </div>
    </div>

    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <svg class="w-6 h-6 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
        </svg>
    </div>
</div>

<!-- Company Profile Section -->
<div class="py-20 bg-gradient-to-br from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-8">
        <h2 class="text-5xl font-bold text-center mb-16" style="color: #004B87;">
            Company Profile
            <div class="w-24 h-1 bg-gradient-to-r from-transparent via-blue-600 to-transparent mx-auto mt-4"></div>
        </h2>

        <div class="grid md:grid-cols-2 gap-12 items-start">
            <!-- Left Content -->
            <div class="flex flex-col justify-between h-full">
                <div class="space-y-6 text-gray-700 leading-relaxed text-justify">
                    <p class="text-lg">
                        <span class="font-bold" style="color: #004B87;">Established October 25, 1978,</span> founded as a small motor vehicle workshop, PT Bukaka Teknik Utama Tbk has evolved into a leading force in Indonesia's infrastructure and metal construction industry.
                    </p>

                    <p class="text-lg">
                        As a <span class="font-bold" style="color: #004B87;">National Development Contributor,</span> our comprehensive services span energy infrastructure, transportation systems, and communication networks, driving Indonesia's progress and modernization across key sectors.
                    </p>

                    <p class="text-lg">
                        Through our <span class="font-bold" style="color: #004B87;">Strategic Subsidiaries,</span> PT Bukaka Mandiri Sejahtera (BMS) and PT Bukaka Energi (BE), we are expanding our capabilities and reach across diverse industrial sectors.
                    </p>

                    <p class="text-lg">
                        With <span class="font-bold" style="color: #004B87;">International Certifications</span> including ISO 9001 for quality management systems and API certification, we ensure world-class standards in all our operations and deliverables.
                    </p>
                </div>
            </div>

            <!-- Right Image -->
            <div class="relative h-full flex items-center">
                <div class="w-full aspect-square">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-600 to-blue-400 rounded-2xl transform rotate-3"></div>
                    <div class="absolute inset-0 bg-gradient-to-tr from-blue-500 to-cyan-400 rounded-2xl transform -rotate-3 opacity-50"></div>
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl h-full">
                        <img src="{{ asset('images/bukaka.jpg') }}" alt="PT Bukaka Teknik Utama Building" class="w-full h-full object-cover">
                    </div>
                    <!-- Decorative Circle -->
                    <div class="absolute -top-6 -right-6 w-32 h-32 bg-blue-200 rounded-full opacity-50 blur-2xl"></div>
                    <div class="absolute -bottom-6 -left-6 w-40 h-40 bg-cyan-200 rounded-full opacity-50 blur-2xl"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Vision & Mission Section -->
<div class="py-20" style="background: linear-gradient(135deg, #004B87 0%, #0066B3 50%, #3399CC 100%);">
    <div class="max-w-7xl mx-auto px-8">
        <div class="grid md:grid-cols-2 gap-12">
            <!-- VISI -->
            <div class="bg-white/10 backdrop-blur-sm rounded-3xl p-10 shadow-2xl border border-white/20">
                <div class="text-center mb-8">
                    <h2 class="text-5xl font-bold text-white mb-4">VISI</h2>
                    <div class="w-20 h-1 bg-white mx-auto"></div>
                </div>
                <p class="text-white text-lg leading-relaxed text-center">
                    Menjadi perusahaan Indonesia terkemuka di bidang Engineering, Procurement, Construction, Energy, dan Investment di dunia.
                </p>
            </div>

            <!-- MISI -->
            <div class="bg-white/10 backdrop-blur-sm rounded-3xl p-10 shadow-2xl border border-white/20">
                <div class="text-center mb-8">
                    <h2 class="text-5xl font-bold text-white mb-4">MISI</h2>
                    <div class="w-20 h-1 bg-white mx-auto"></div>
                </div>
                <div class="space-y-4 text-white text-lg">
                    <p class="leading-relaxed">
                        Merekrut sumber daya manusia yang kompeten dan professional.
                    </p>
                    <p class="leading-relaxed">
                        Menjadi Perusahaan yang mempunyai daya saing tinggi, modern, inovatif, dan peduli terhadap lingkungan.
                    </p>
                    <p class="leading-relaxed">
                        Menjalankan prinsip-prinsip Tata Kelola Perusahaan yang baik dalam segala aspek.
                    </p>
                    <p class="leading-relaxed">
                        Memberikan kepuasan dan nilai tambah kepada para pemangku kepentingan.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Core Values Section -->
<div class="py-20" style="background-color: #F5F7FA;">
    <div class="max-w-7xl mx-auto px-8">
        <div class="text-center mb-16">
            <h2 class="text-5xl font-bold mb-4" style="color: #004B87;">
                Core Values
            </h2>
            <div class="w-24 h-1 bg-gradient-to-r from-transparent via-blue-600 to-transparent mx-auto mt-4"></div>
            <p class="text-gray-600 text-lg">The fundamental principles that guide our culture, decisions, and actions</p>
        </div>

        <!-- First Row: 3 Cards -->
        <div class="grid md:grid-cols-3 gap-8 mb-8">
            <!-- Integrity -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden transform transition-all duration-300 hover:shadow-2xl">
                <div class="p-8" style="background: linear-gradient(135deg, #0B5394 0%, #004B87 100%);">
                    <div class="mb-6">
                        <svg class="w-12 h-12 text-white mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                        <h3 class="text-3xl font-bold text-white mb-2">Integrity</h3>
                        <p class="text-white/90 italic">Building Trust Through Honesty</p>
                    </div>
                </div>
                <div class="bg-white p-8">
                    <ul class="space-y-3 text-gray-700">
                        <li class="flex items-start">
                            <span class="mr-2" style="color: #0066B3;">•</span>
                            <span>Upholding ethical standards in every decision</span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-2" style="color: #0066B3;">•</span>
                            <span>Transparent communication with all stakeholders</span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-2" style="color: #0066B3;">•</span>
                            <span>Accountability in all our actions and commitments</span>
                        </li>
                    </ul>
                    <div class="w-full h-1 bg-blue-600 mt-6"></div>
                </div>
            </div>

            <!-- Teamwork -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden transform transition-all duration-300 hover:shadow-2xl">
                <div class="p-8" style="background: linear-gradient(135deg, #4FC3F7 0%, #29B6F6 100%);">
                    <div class="mb-6">
                        <svg class="w-12 h-12 text-white mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <h3 class="text-3xl font-bold text-white mb-2">Teamwork</h3>
                        <p class="text-white/90 italic">Together We Achieve More</p>
                    </div>
                </div>
                <div class="bg-white p-8">
                    <ul class="space-y-3 text-gray-700">
                        <li class="flex items-start">
                            <span class="mr-2" style="color: #0066B3;">•</span>
                            <span>Fostering collaborative work environment</span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-2" style="color: #0066B3;">•</span>
                            <span>Valuing diverse perspectives and expertise</span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-2" style="color: #0066B3;">•</span>
                            <span>Supporting each other towards common goals</span>
                        </li>
                    </ul>
                    <div class="w-full h-1 bg-cyan-500 mt-6"></div>
                </div>
            </div>

            <!-- Professionalism -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden transform transition-all duration-300 hover:shadow-2xl">
                <div class="p-8" style="background: linear-gradient(135deg, #0B5394 0%, #004B87 100%);">
                    <div class="mb-6">
                        <svg class="w-12 h-12 text-white mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                        </svg>
                        <h3 class="text-3xl font-bold text-white mb-2">Professionalism</h3>
                        <p class="text-white/90 italic">Excellence in Every Endeavor</p>
                    </div>
                </div>
                <div class="bg-white p-8">
                    <ul class="space-y-3 text-gray-700">
                        <li class="flex items-start">
                            <span class="mr-2" style="color: #0066B3;">•</span>
                            <span>Delivering high-quality work consistently</span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-2" style="color: #0066B3;">•</span>
                            <span>Maintaining industry-leading standards</span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-2" style="color: #0066B3;">•</span>
                            <span>Continuous skill development and expertise</span>
                        </li>
                    </ul>
                    <div class="w-full h-1 bg-blue-600 mt-6"></div>
                </div>
            </div>
        </div>

        <!-- Second Row: 2 Cards Centered -->
        <div class="grid md:grid-cols-2 gap-8 max-w-5xl mx-auto">
            <!-- Innovation -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden transform transition-all duration-300 hover:shadow-2xl">
                <div class="p-8" style="background: linear-gradient(135deg, #0B5394 0%, #004B87 100%);">
                    <div class="mb-6">
                        <svg class="w-12 h-12 text-white mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                        <h3 class="text-3xl font-bold text-white mb-2">Innovation</h3>
                        <p class="text-white/90 italic">Pioneering Tomorrow's Solutions</p>
                    </div>
                </div>
                <div class="bg-white p-8">
                    <ul class="space-y-3 text-gray-700">
                        <li class="flex items-start">
                            <span class="mr-2" style="color: #0066B3;">•</span>
                            <span>Embracing new technologies and methodologies</span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-2" style="color: #0066B3;">•</span>
                            <span>Creative problem-solving approaches</span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-2" style="color: #0066B3;">•</span>
                            <span>Adapting to changing market demands</span>
                        </li>
                    </ul>
                    <div class="w-full h-1 bg-blue-600 mt-6"></div>
                </div>
            </div>

            <!-- Excellence -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden transform transition-all duration-300 hover:shadow-2xl">
                <div class="p-8" style="background: linear-gradient(135deg, #4FC3F7 0%, #29B6F6 100%);">
                    <div class="mb-6">
                        <svg class="w-12 h-12 text-white mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                        <h3 class="text-3xl font-bold text-white mb-2">Excellence</h3>
                        <p class="text-white/90 italic">Striving for Perfection</p>
                    </div>
                </div>
                <div class="bg-white p-8">
                    <ul class="space-y-3 text-gray-700">
                        <li class="flex items-start">
                            <span class="mr-2" style="color: #0066B3;">•</span>
                            <span>Exceeding expectations in project delivery</span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-2" style="color: #0066B3;">•</span>
                            <span>Commitment to continuous improvement</span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-2" style="color: #0066B3;">•</span>
                            <span>Setting new benchmarks in the industry</span>
                        </li>
                    </ul>
                    <div class="w-full h-1 bg-cyan-500 mt-6"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
