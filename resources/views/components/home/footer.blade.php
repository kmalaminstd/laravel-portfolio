<footer class="site-footer">
    <div class="container-site">
        <div class="footer-top">
            <div>
                <div class="footer-brand">K.M.<span>ALAMIN</span></div>
                <p>PHP & Laravel developer building practical web applications and robust backend systems.</p>
                <div class="footer-socials">
                    @php
                        $socialLinks = \App\Models\SocialLink::where('is_active', true)->get();
                    @endphp
                    @foreach($socialLinks as $link)
                        <a href="{{ $link->url }}" target="_blank" rel="noopener" aria-label="{{ $link->label }}"><i class="{{ $link->icon }}"></i></a>
                    @endforeach
                    @if ($myinfo?->email)
                        <a href="mailto:{{ $myinfo?->email }}" aria-label="Email"><i class="ph-fill ph-envelope"></i></a>
                    @endif
                </div>
            </div>
            <div class="footer-col">
                <h5>Navigate</h5>
                <ul>
                    <li><a href="/">Home</a></li>
                    <li><a href="{{ url('/#about') }}">About</a></li>
                    <li><a href="/projects">Work</a></li>
                    <li><a href="/services">Services</a></li>
                    <li><a href="/article">Blog</a></li>
                    <li><a href="/contact">Contact</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h5>Focus</h5>
                <ul>
                    <li><a href="/projects">Web Applications</a></li>
                    <li><a href="/projects">Laravel Backend</a></li>
                    <li><a href="/projects">API Design</a></li>
                    <li><a href="/projects">Admin Systems</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h5>Newsletter</h5>
                <p style="font-size: 0.85rem; color: rgba(255,255,255,0.5); margin-bottom: 1rem;">Get notified about new articles and projects.</p>
                <form action="{{ url('/subscribe') }}" method="POST" class="newsletter-form">
                    @csrf
                    <div style="display: flex; gap: 0.5rem;">
                        <input type="email" name="email" placeholder="Email address" required
                               style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 4px; padding: 0.5rem; color: #fff; font-size: 0.85rem; flex: 1; outline: none;">
                        <button type="submit" aria-label="Subscribe"
                                style="background: var(--accent); border: none; border-radius: 4px; padding: 0.5rem; color: #000; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                            <i class="ph ph-paper-plane-right"></i>
                        </button>
                    </div>
                </form>
            </div>
            <div class="footer-col">
                <h5>Contact</h5>
                <ul>
                    <li>
                        @if($myinfo?->location)
                            <span style="color:rgba(255,255,255,0.55);font-size:0.9rem;">{{ $myinfo->location }}</span>
                        @else
                            <span style="color:rgba(255,255,255,0.55);font-size:0.9rem;">Dhaka, Bangladesh</span>
                        @endif
                    </li>
                    <li>
                        @if($myinfo?->email)
                            <a href="mailto:{{ $myinfo->email }}">{{ $myinfo->email }}</a>
                        @endif
                    </li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; {{ now()->year }} K.M. AL-AMIN. All rights reserved.</p>
            <p>Built with care — Laravel & craft.</p>
        </div>
    </div>
</footer>
