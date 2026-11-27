<footer class="bg-dark text-light mt-5 py-4">
    <div class="container">
        <div class="row">
            {{-- About & Logo --}}
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold d-flex align-items-center gap-2" style="font-family: 'Cinzel', serif; letter-spacing: 1px; font-size: 1.3rem;">
                    @if($setting->logo)
                        <img src="{{ $setting->logo_url }}" alt="Logo" style="height: 35px; width: 35px; object-fit: cover; border-radius: 50%;">
                    @else
                        <i class="bi bi-bicycle"></i>
                    @endif
                    {{ $setting->showroom_name }}
                </h5>
                <p class="text-white-50 small mt-3">
                    {{ Str::limit($setting->about_us, 150) }}
                </p>
            </div>

            {{-- Quick Links --}}
            <div class="col-md-4 mb-3">
                <h6 class="fw-bold">Quick Links</h6>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}" class="footer-link text-white-50"><i class="bi bi-chevron-right"></i> Home</a></li>
                    <li><a href="{{ route('bikes.index') }}" class="footer-link text-white-50"><i class="bi bi-chevron-right"></i> All Bikes</a></li>
                    
                    @guest
                        <li><a href="{{ route('login') }}" class="footer-link text-white-50"><i class="bi bi-chevron-right"></i> Login</a></li>
                        <li><a href="{{ route('register') }}" class="footer-link text-white-50"><i class="bi bi-chevron-right"></i> Register</a></li>
                    @else
                        <li><a href="{{ route('wishlist.index') }}" class="footer-link text-white-50"><i class="bi bi-chevron-right"></i> My Wishlist</a></li>
                        <li><a href="{{ route('enquiries.index') }}" class="footer-link text-white-50"><i class="bi bi-chevron-right"></i> My Enquiries</a></li>
                        <li><a href="{{ route('sell-requests.index') }}" class="footer-link text-white-50"><i class="bi bi-chevron-right"></i> Sell Requests</a></li>
                        @if(auth()->user()->isAdmin())
                            <li><a href="{{ route('admin.dashboard') }}" class="footer-link text-white-50"><i class="bi bi-chevron-right"></i> Admin Panel</a></li>
                        @endif
                    @endguest
                </ul>
            </div>

            {{-- Contact & Social --}}
            <div class="col-md-4 mb-3">
                <h6 class="fw-bold">Contact Us</h6>
                <ul class="list-unstyled small text-white-50">
                    <li class="mb-2"><i class="bi bi-geo-alt-fill text-white"></i> {{ $setting->address }}</li>
                    
                    {{-- Phone Number with Alternate Phone --}}
                    <li class="mb-2">
                        <i class="bi bi-telephone-fill text-white"></i> 
                        {{ $setting->contact_number }}
                        @if($setting->alternate_contact)
                            <span class="mx-1">/</span> {{ $setting->alternate_contact }}
                        @endif
                    </li>
                    
                    <li class="mb-2"><i class="bi bi-envelope-fill text-white"></i> {{ $setting->email }}</li>
                </ul>

                {{-- Social Media Links --}}
                <div class="d-flex gap-3 mt-3">
                    @if($setting->instagram_link)
                        <a href="{{ $setting->instagram_link }}" target="_blank" class="text-white fs-5" title="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                    @endif
                    @if($setting->facebook_link)
                        <a href="{{ $setting->facebook_link }}" target="_blank" class="text-white fs-5" title="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                    @endif
                    @if($setting->whatsapp_number)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->whatsapp_number) }}" target="_blank" class="text-white fs-5" title="WhatsApp">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                    @endif
                    @if($setting->google_maps_link)
                        <a href="{{ $setting->google_maps_link }}" target="_blank" class="text-white fs-5" title="Locate Us on Map">
                            <i class="bi bi-geo-alt-fill"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <hr class="border-secondary">

        <div class="text-center small text-muted">
            &copy; {{ date('Y') }} {{ $setting->showroom_name }}. All rights reserved.
        </div>
    </div>
</footer>