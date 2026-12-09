    <!-- Footer -->
    <footer class="bg-[#002a52] text-white pt-6 pb-4 relative">
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-[#F5B800] via-[#F5B800] to-[#F5B800]"></div>
        <div class="max-w-[1500px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="border-b border-white/15 pb-4 mb-5">
                <div class="flex items-center justify-center gap-4">
                    <div class="h-px w-20 bg-[#F5B800]"></div>
                    <img src="/storage/bcc_logo.png" alt="BCC Logo" class="h-10 w-10 object-contain">
                    <div class="h-px w-20 bg-[#F5B800]"></div>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center md:text-left">
                <div>
                    <div class="flex items-center justify-center md:justify-start gap-3 mb-4">
                        <img src="/storage/bcc_logo.png" alt="BCC Logo" class="h-11 w-11 object-contain">
                        <div>
                            <span class="font-bold text-base text-white block leading-tight">{{ $collegeConfig['name'] ?? 'Bago City College' }}</span>
                        </div>
                    </div>
                    <p class="text-blue-100/80 text-sm leading-relaxed">Empowering minds, shaping futures. Quality education for the next generation of leaders.</p>
                    <div class="flex justify-center md:justify-start gap-3 mt-3">
                        <a href="#" class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#F5B800] hover:text-[#002a52] flex items-center justify-center transition-all duration-300"><i class="fab fa-facebook-f text-sm"></i></a>
                        <a href="#" class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#F5B800] hover:text-[#002a52] flex items-center justify-center transition-all duration-300"><i class="fab fa-twitter text-sm"></i></a>
                        <a href="#" class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#F5B800] hover:text-[#002a52] flex items-center justify-center transition-all duration-300"><i class="fab fa-youtube text-sm"></i></a>
                    </div>
                </div>
                <div>
                    <h4 class="font-bold mb-3 flex items-center justify-center md:justify-start gap-2"><span class="w-1.5 h-1.5 bg-[#F5B800] rounded-full"></span> Quick Links</h4>
                    <ul class="space-y-2 text-blue-100/80 text-sm">
                        <li><a href="#" class="hover:text-[#F5B800] transition-colors duration-200 inline-flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-[#F5B800]"></i> About Us</a></li>
                        <li><a href="#" class="hover:text-[#F5B800] transition-colors duration-200 inline-flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-[#F5B800]"></i> Academics</a></li>
                        <li><a href="#" class="hover:text-[#F5B800] transition-colors duration-200 inline-flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-[#F5B800]"></i> Admissions</a></li>
                        <li><a href="#" class="hover:text-[#F5B800] transition-colors duration-200 inline-flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-[#F5B800]"></i> Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-3 flex items-center justify-center md:justify-start gap-2"><span class="w-1.5 h-1.5 bg-[#F5B800] rounded-full"></span> Contact Info</h4>
                    <ul class="space-y-2 text-blue-100/80 text-sm">
                        <li class="flex items-start justify-center md:justify-start gap-3"><i class="fas fa-map-marker-alt text-[#F5B800] mt-1"></i> <span>{{ $collegeConfig['contact']['address'] ?? 'Bago City, Negros Occidental' }}</span></li>
                        <li class="flex items-center justify-center md:justify-start gap-3"><i class="fas fa-phone text-[#F5B800]"></i> <span>{{ $collegeConfig['contact']['phone'] ?? '(034) 123-4567' }}</span></li>
                        <li class="flex items-center justify-center md:justify-start gap-3"><i class="fas fa-envelope text-[#F5B800]"></i> <span>{{ $collegeConfig['contact']['email'] ?? 'info@bagocitycollege.edu.ph' }}</span></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-white/10 mt-5 pt-4 text-center text-blue-200/70 text-sm">
                <p>&copy; {{ date('Y') }} {{ $collegeConfig['name'] ?? 'Bago City College' }}. All rights reserved.</p>
            </div>
        </div>
    </footer>
