@php
    use App\Models\Setting;

    $phone = Setting::get('phone');
    $email = Setting::get('email');
    $website = Setting::get('website');
    $socials = Setting::socials();
    $socialIcons = ['facebook' => 'facebook', 'instagram' => 'instagram', 'linkedin' => 'linkedin', 'twitter' => 'twitter', 'youtube' => 'youtube', 'tiktok' => 'music-2'];
@endphp

<footer class="bg-[#141414] text-white">
    <div class="mx-auto grid max-w-7xl gap-10 px-6 py-14 sm:grid-cols-2 lg:grid-cols-4 lg:px-8">
        <div>
            <a href="{{ url('/') }}" class="flex items-center gap-2.5" aria-label="Ultra Solutions home">
                <img src="{{ asset('images/main-logo-white.svg') }}" alt="Ultra Solutions logo" class="w-40">
            </a>
            <p class="mt-5 text-md text-white/75 leading-relaxed">Creating Safer Workplaces.<br>Supporting Better Businesses.</p>
            <p class="mt-4 max-w-xs text-sm leading-relaxed text-white/60">Tanzanian-owned. Supporting organisations and their people across Tanzania.</p>
            @if ($socials)
                <ul class="mt-6 flex flex-wrap gap-3" aria-label="Social media">
                    @foreach ($socials as $key => $social)
                        <li>
                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener" class="flex transition hover:border-primary hover:text-primary" aria-label="{{ $social['label'] }}">
                                <i class="bi bi-{{ $socialIcons[$key] }} h-4 w-4"></i>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
        <div>
            <h2 class="text-xs font-semibold tracking-[0.16em] text-white/45 uppercase">Our solutions</h2>
            <ul class="mt-4 space-y-2 text-sm text-white/75">
                @foreach (\App\Models\Solution::ordered()->get() as $solution)
                    <li><a href="{{ $solution->url() }}" class="hover:text-white flex items-center gap-2 py-1 border-b border-white/0 hover:border-b hover:border-white w-fit transition-all duration-300">{{ $solution->title }} <i data-lucide="arrow-up-right" class="h-4 w-4"></i></a></li>
                @endforeach
                {{-- <li><a href="{{ route('products') }}" class="hover:text-white">Products</a></li> --}}
                {{-- <li><a href="{{ route('contact') }}" class="hover:text-white">Request a quotation</a></li> --}}
            </ul>
        </div>
        <div>
            <h2 class="text-xs font-semibold tracking-[0.16em] text-white/45 uppercase">Ultra Solutions</h2>
            <ul class="mt-4 space-y-2 text-sm text-white/75">
                <li><a href="{{ route('about') }}" class="hover:text-white flex items-center gap-2 py-1 border-b border-white/0 hover:border-b hover:border-white w-fit transition-all duration-300">About us <i data-lucide="arrow-up-right" class="h-4 w-4"></i></a></li>
                <li><a href="{{ url('/#industries') }}" class="hover:text-white flex items-center gap-2 py-1 border-b border-white/0 hover:border-b hover:border-white w-fit transition-all duration-300">Industries we serve <i data-lucide="arrow-up-right" class="h-4 w-4"></i></a></li>
                <li><a href="{{ route('news') }}" class="hover:text-white flex items-center gap-2 py-1 border-b border-white/0 hover:border-b hover:border-white w-fit transition-all duration-300">News and articles <i data-lucide="arrow-up-right" class="h-4 w-4"></i></a></li>
                <li><a href="{{ route('about') }}#growth" class="hover:text-white flex items-center gap-2 py-1 border-b border-white/0 hover:border-b hover:border-white w-fit transition-all duration-300">Responsible growth <i data-lucide="arrow-up-right" class="h-4 w-4"></i></a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-white flex items-center gap-2 py-1 border-b border-white/0 hover:border-b hover:border-white w-fit transition-all duration-300">Contact us <i data-lucide="arrow-up-right" class="h-4 w-4"></i></a></li>
            </ul>
        </div>
        <div>
            <h2 class="text-xs font-semibold tracking-[0.16em] text-white/45 uppercase">Get in touch</h2>
            <ul class="mt-4 space-y-2 text-sm text-white/75">
                <li><a href="{{ Setting::telHref($phone) }}" class="text-base font-semibold text-white hover:text-primary">{{ $phone }}</a></li>
                <li><a href="mailto:{{ $email }}" class="hover:text-white">{{ $email }}</a></li>
                @if (Setting::get('address'))
                    <li>{{ Setting::get('address') }}</li>
                @endif
                <li>{{ trim(Setting::get('po_box').', '.Setting::get('city'), ', ') }}</li>
                @if (Setting::get('country'))
                    <li>{{ Setting::get('country') }}</li>
                @endif
                @if ($website)
                    <li><a href="{{ str_starts_with($website, 'http') ? $website : 'https://'.$website }}" class="hover:text-white">{{ $website }}</a></li>
                @endif
            </ul>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-6 py-5 text-xs text-white/45 sm:flex-row sm:items-center sm:justify-between lg:px-8">
            <p>&copy;{{ date('Y') }} Ultra Solutions Limited. All rights reserved.</p>
            <a href="#top" class="inline-flex items-center gap-1 hover:text-white">Back to top <i data-lucide="arrow-up" class="h-3.5 w-3.5"></i></a>
        </div>
    </div>
</footer>
