@extends('layouts.app')

@section('title', 'Portfolio ' . ($profile->name ?? 'Saya'))

@section('content')

    <div class="min-h-screen flex flex-col justify-center items-center relative overflow-hidden bg-slate-900">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-blue-950 to-slate-900"></div>
        <div id="tsparticles" class="absolute inset-0 z-0"></div>

        <div class="container mx-auto text-center px-4 z-10 relative pointer-events-none" data-aos="zoom-in" data-aos-duration="1000">
            @if($profile)
                <div class="relative inline-block mb-8 pointer-events-auto">
                    @if($profile->photo_profile)
                        <div class="p-1 rounded-full bg-gradient-to-tr from-cyan-400 to-blue-600 animate-pulse">
                            <img src="{{ asset('storage/' . $profile->photo_profile) }}" alt="Foto Profil" 
                                 class="w-40 h-40 md:w-56 md:h-56 rounded-full mx-auto object-cover border-4 border-slate-900 shadow-2xl">
                        </div>
                    @endif
                </div>

                <h1 class="text-5xl md:text-7xl font-bold mb-4 text-white tracking-tight drop-shadow-lg pointer-events-auto">
                    Halo, Saya <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-500">{{ explode(' ', $profile->name)[0] }}</span>.
                </h1>
                
                <h2 class="text-xl md:text-2xl font-light text-blue-200 mb-8 max-w-2xl mx-auto pointer-events-auto">
                    {{ $profile->name }}
                </h2>

                <p class="text-lg text-slate-300 mb-10 max-w-3xl mx-auto leading-relaxed font-light pointer-events-auto">
                    {{ $profile->about_me }}
                </p>
                
                <div class="flex flex-wrap justify-center gap-4 pointer-events-auto">
                    
                    @if($profile->cv_file)
                        <a href="{{ asset('storage/' . $profile->cv_file) }}" target="_blank" class="px-8 py-3 bg-red-600 text-white font-semibold rounded-full shadow-lg hover:bg-red-700 transition transform hover:-translate-y-1 z-20 cursor-pointer flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Download CV
                        </a>
                    @endif

                    @if($profile->linkedin_link)
                        <a href="{{ $profile->linkedin_link }}" target="_blank" class="px-8 py-3 bg-blue-600 text-white font-semibold rounded-full shadow-lg shadow-blue-500/50 hover:bg-blue-500 transition transform hover:-translate-y-1 z-20 cursor-pointer flex items-center gap-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                            LinkedIn
                        </a>
                    @endif
                    
                    @if($profile->github_link)
                        <a href="{{ $profile->github_link }}" target="_blank" class="px-8 py-3 bg-gray-800 text-white border border-gray-600 font-semibold rounded-full shadow-lg hover:bg-gray-700 hover:border-gray-500 transition transform hover:-translate-y-1 z-20 cursor-pointer flex items-center gap-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"></path></svg>
                            GitHub
                        </a>
                    @endif

                    @if($profile->email)
                        <a href="mailto:{{ $profile->email }}" class="px-8 py-3 bg-transparent border border-white text-white font-semibold rounded-full hover:bg-white hover:text-slate-900 transition transform hover:-translate-y-1 backdrop-blur-sm z-20 cursor-pointer flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            Email Saya
                        </a>
                    @endif
                </div>
            @else
                <p class="text-red-400 bg-red-900/50 px-4 py-2 rounded border border-red-500 pointer-events-auto">Data Profile belum diisi di Admin Panel!</p>
            @endif
        </div>

        <div class="absolute bottom-10 animate-bounce cursor-pointer text-cyan-300 hover:text-white transition z-10 pointer-events-auto">
            <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
        </div>
    </div>

    <div class="py-24 bg-white dark:bg-slate-800 transition-colors duration-300 relative z-10">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-sm font-bold text-blue-600 dark:text-blue-400 uppercase tracking-widest mb-2">Professional Journey</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-slate-900 dark:text-white">Pengalaman Kerja</h3>
                <div class="w-24 h-1 bg-gradient-to-r from-cyan-500 to-blue-500 mx-auto mt-4 rounded"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($experiences as $index => $work)
                <div class="bg-white dark:bg-slate-700 p-8 rounded-2xl shadow-lg border border-gray-100 dark:border-slate-600 hover:border-blue-300 dark:hover:border-blue-400 hover:shadow-xl transition duration-300 group relative overflow-hidden" 
                     data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    
                    <div class="absolute top-0 left-0 w-2 h-full bg-blue-500 transform -translate-x-2 group-hover:translate-x-0 transition duration-300"></div>

                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 bg-blue-50 dark:bg-slate-800 text-blue-600 dark:text-blue-400 rounded-lg flex items-center justify-center font-bold text-xl">
                            {{ substr($work->company_name, 0, 1) }}
                        </div>
                        <span class="bg-slate-100 dark:bg-slate-600 text-slate-600 dark:text-slate-300 text-xs font-bold px-3 py-1 rounded-full border border-slate-200 dark:border-slate-500">
                            {{ $work->duration }}
                        </span>
                    </div>

                    <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-1 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition">{{ $work->role }}</h3>
                    <h4 class="text-sm font-semibold text-slate-500 dark:text-slate-400 mb-4">{{ $work->company_name }}</h4>
                    <p class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed">{{ $work->description }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="py-24 bg-slate-900 dark:bg-slate-950 text-white relative z-10 border-t border-slate-800">
        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-sm font-bold text-cyan-400 uppercase tracking-widest mb-2">Portfolio Showcase</h2>
                <h3 class="text-3xl md:text-4xl font-bold">Project Terbaru</h3>
                <div class="w-24 h-1 bg-gradient-to-r from-cyan-500 to-blue-500 mx-auto mt-4 rounded"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                @foreach($portfolios as $index => $item)
                <div class="group bg-slate-800 dark:bg-slate-900 rounded-2xl overflow-hidden shadow-2xl border border-slate-700 hover:border-cyan-500/50 transition duration-300 flex flex-col h-full"
                     data-aos="fade-left" data-aos-delay="{{ $index * 100 }}">
                    
                    <div class="overflow-hidden h-64 relative">
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" 
                             class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 to-transparent opacity-60"></div>
                        
                        @if($item->link)
                        <div class="absolute bottom-4 right-4 translate-y-10 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition duration-300">
                            <a href="{{ $item->link }}" target="_blank" class="flex items-center gap-2 bg-cyan-600 text-white px-5 py-2 rounded-full font-bold shadow-lg hover:bg-cyan-500 text-sm">
                                Live Demo 
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                            </a>
                        </div>
                        @endif
                    </div>

                    <div class="p-8 flex flex-col flex-grow">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-2xl font-bold group-hover:text-cyan-400 transition">{{ $item->title }}</h3>
                            <span class="text-xs font-bold bg-slate-700 text-cyan-300 px-3 py-1 rounded-full border border-slate-600">
                                {{ $item->client ?? 'Personal' }}
                            </span>
                        </div>
                        <p class="text-slate-400 mb-6 text-sm flex-grow leading-relaxed">{{ $item->description }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="py-24 bg-gray-50 dark:bg-slate-800 transition-colors duration-300 relative z-10">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-sm font-bold text-blue-600 dark:text-blue-400 uppercase tracking-widest mb-2">Leadership & Active</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-slate-900 dark:text-white">Pengalaman Organisasi</h3>
                <div class="w-24 h-1 bg-gradient-to-r from-cyan-500 to-blue-500 mx-auto mt-4 rounded"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($organizations as $index => $org)
                <div class="bg-white dark:bg-slate-700 p-8 rounded-2xl shadow-sm border border-gray-200 dark:border-slate-600 hover:shadow-xl hover:-translate-y-2 transition duration-300 flex flex-col h-full"
                     data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-1">{{ $org->organization }}</h3>
                    <p class="text-sm text-cyan-600 dark:text-cyan-400 font-bold mb-4">{{ $org->role }} <span class="text-gray-400 font-normal">| {{ $org->duration }}</span></p>
                    <p class="text-gray-600 dark:text-slate-300 mb-6 flex-grow text-sm leading-relaxed">{{ $org->description }}</p>

                    @if($org->certificate)
                        <div class="mt-auto pt-4 border-t border-gray-100 dark:border-slate-600">
                            <a href="{{ asset('storage/' . $org->certificate) }}" target="_blank" class="w-full block text-center bg-gray-50 dark:bg-slate-800 text-gray-700 dark:text-slate-300 hover:bg-cyan-50 dark:hover:bg-cyan-900 hover:text-cyan-600 dark:hover:text-cyan-400 px-4 py-2 rounded-lg text-sm font-bold transition border border-gray-200 dark:border-slate-600 hover:border-cyan-200">
                                Lihat Sertifikat
                            </a>
                        </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="py-24 bg-white dark:bg-slate-900 transition-colors duration-300 relative z-10 border-t border-gray-200 dark:border-slate-800">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-sm font-bold text-blue-600 dark:text-blue-400 uppercase tracking-widest mb-2">Beyond The Code</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-slate-900 dark:text-white">Life & Activities</h3>
                <div class="w-24 h-1 bg-gradient-to-r from-cyan-500 to-blue-500 mx-auto mt-4 rounded"></div>
            </div>

            <div class="flex overflow-x-auto gap-6 pb-8 snap-x snap-mandatory scrollbar-hide" style="-ms-overflow-style: none; scrollbar-width: none;">
                
                <style>
                    .scrollbar-hide::-webkit-scrollbar {
                        display: none;
                    }
                </style>

                @foreach($galleries as $index => $gallery)
                    <div class="flex-shrink-0 w-72 md:w-80 relative group rounded-2xl overflow-hidden shadow-lg cursor-pointer snap-center border border-gray-100 dark:border-slate-700" 
                         data-aos="fade-left" data-aos-delay="{{ $index * 100 }}">
                        
                        <div class="aspect-[3/4] overflow-hidden">
                            <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->caption }}" 
                                 class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
                        </div>
                        
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-6">
                            <p class="text-white font-medium translate-y-4 group-hover:translate-y-0 transition duration-300 text-sm">
                                {{ $gallery->caption }}
                            </p>
                        </div>
                    </div>
                @endforeach

                <div class="w-4 flex-shrink-0"></div>
            </div>
            
            <div class="flex justify-center items-center gap-2 mt-4 text-gray-400 text-sm md:hidden animate-pulse">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"></path></svg>
                <span>Geser</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </div>

        </div>
    </div>
    <footer class="bg-slate-950 text-slate-400 py-12 border-t border-slate-900 relative z-10">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-2xl font-bold text-white mb-6">{{ $profile->name ?? 'Portfolio' }}</h2>
            <div class="flex justify-center gap-8 mb-8">
                <a href="#" class="hover:text-cyan-400 transition transform hover:scale-110">Instagram</a>
                <a href="#" class="hover:text-cyan-400 transition transform hover:scale-110">GitHub</a>
                <a href="#" class="hover:text-cyan-400 transition transform hover:scale-110">LinkedIn</a>
            </div>
            <p class="text-sm text-slate-500">&copy; {{ date('Y') }} Crafted with Laravel 10 & Tailwind CSS.</p>
        </div>
    </footer>
@endsection