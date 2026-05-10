@extends('layouts.app')

@section('title', 'Naina Camila — Contact')

@section('content')
<style>
    @keyframes pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(1.3); }
    }
    .inquiry-card:hover {
        border-color: var(--accent) !important;
        background: rgba(140, 32, 32, 0.03);
        transform: translateX(4px);
    }
    input:focus, textarea:focus, select:focus {
        outline: none;
        border-color: var(--accent) !important;
        box-shadow: 0 0 0 3px rgba(140, 32, 32, 0.08);
    }
    button[type="submit"]:hover {
        background: var(--accent) !important;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(140, 32, 32, 0.25);
    }
</style>

<!-- Hero Section -->
<section class="section" style="text-align: center; padding-top: 100px; padding-bottom: 60px;">
    <div style="max-width: 800px; margin: 0 auto;">
        <span class="label">Open for Opportunities</span>
        <h1 style="font-family: var(--font-display); font-size: clamp(2.6rem, 4vw, 4rem); font-weight: 300; line-height: 1.1; margin-bottom: 24px;">
            Let's <em style="font-style: italic;">work together</em>
        </h1>
        <p style="color: var(--muted); font-size: 1rem; line-height: 1.7; max-width: 600px; margin: 0 auto 40px;">
            Whether you're looking to hire a designer, start a collaboration, or just want to say hello — I'd love to hear from you.
        </p>

        <div style="display: inline-flex; align-items: center; gap: 10px; padding: 10px 20px; border: 1px solid var(--border); border-radius: 40px; font-size: 0.82rem; color: var(--muted);">
            <span style="width: 8px; height: 8px; background: var(--green); border-radius: 50%; display: inline-block;"></span>
            Available for freelance & full-time roles
        </div>
    </div>
</section>

<!-- Form Contact -->
<section class="section" style="padding-top: 0;">
    <div style="max-width: 1100px; margin: 0 auto;">
        <div style="display: grid; grid-template-columns: 1fr 1.4fr; gap: 80px; align-items: start;">

            <!-- Kiri: Info -->
            <div>
                <h2 style="font-family: var(--font-display); font-size: 1.6rem; font-weight: 300; margin-bottom: 24px;">
                    What can I <em style="font-style: italic;">help with?</em>
                </h2>

                <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 48px;">
                    <div class="inquiry-card" style="padding: 16px 20px; border: 1px solid var(--border); border-radius: 10px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <span style="font-size: 1.4rem;">💼</span>
                            <div>
                                <div style="font-weight: 600; font-size: 0.9rem; color: var(--ink);">Hire Me</div>
                                <div style="font-size: 0.8rem; color: var(--muted);">Full-time or part-time position</div>
                            </div>
                        </div>
                    </div>
                    <div class="inquiry-card" style="padding: 16px 20px; border: 1px solid var(--border); border-radius: 10px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <span style="font-size: 1.4rem;">🤝</span>
                            <div>
                                <div style="font-weight: 600; font-size: 0.9rem; color: var(--ink);">Collaboration</div>
                                <div style="font-size: 0.8rem; color: var(--muted);">Work on a project together</div>
                            </div>
                        </div>
                    </div>
                    <div class="inquiry-card" style="padding: 16px 20px; border: 1px solid var(--border); border-radius: 10px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <span style="font-size: 1.4rem;">🎨</span>
                            <div>
                                <div style="font-weight: 600; font-size: 0.9rem; color: var(--ink);">Freelance Project</div>
                                <div style="font-size: 0.8rem; color: var(--muted);">UI/UX design or frontend dev</div>
                            </div>
                        </div>
                    </div>
                    <div class="inquiry-card" style="padding: 16px 20px; border: 1px solid var(--border); border-radius: 10px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <span style="font-size: 1.4rem;">💬</span>
                            <div>
                                <div style="font-weight: 600; font-size: 0.9rem; color: var(--ink);">Just Saying Hi</div>
                                <div style="font-size: 0.8rem; color: var(--muted);">Networking or casual chat</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 16px; padding-top: 32px; border-top: 1px solid var(--border);">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <span style="color: var(--accent); font-size: 0.85rem; min-width: 60px;">Email</span>
                        <a href="mailto:nainacamila.mp12@gmail.com" style="color: var(--muted);">nainacamila.mp12@gmail.com</a>
                    </div>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <span style="color: var(--accent); font-size: 0.85rem; min-width: 60px;">Phone</span>
                        <a href="tel:+6281514444521" style="color: var(--muted);">+62 8151 4444 521</a>
                    </div>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <span style="color: var(--accent); font-size: 0.85rem; min-width: 60px;">Based</span>
                        <span style="color: var(--muted);">Jakarta, Indonesia</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <span style="color: var(--accent); font-size: 0.85rem; min-width: 60px;">Links</span>
                        <div style="display: flex; gap: 12px;">
                            <a href="https://github.com/nainacamilaaa" target="_blank" style="color: var(--muted);">GitHub</a>
                            <a href="https://www.linkedin.com/in/naina-camila-934b8a161/" target="_blank" style="color: var(--muted);">LinkedIn</a>
                            <a href="https://www.instagram.com/nainacamilaa/" target="_blank" style="color: var(--muted);">Instagram</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kanan: Form dengan route Laravel -->
            <div>
                <form action="{{ route('contact.send') }}" method="POST" style="display: flex; flex-direction: column; gap: 20px;">
                    @csrf

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 6px;">First Name <span style="color: var(--accent);">*</span></label>
                            <input type="text" name="first_name" required style="width: 100%; padding: 11px 14px; border: 1px solid var(--border); border-radius: 6px; background: var(--white); color: var(--ink);">
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 6px;">Last Name <span style="color: var(--accent);">*</span></label>
                            <input type="text" name="last_name" required style="width: 100%; padding: 11px 14px; border: 1px solid var(--border); border-radius: 6px; background: var(--white); color: var(--ink);">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 6px;">Email Address <span style="color: var(--accent);">*</span></label>
                            <input type="email" name="email" required style="width: 100%; padding: 11px 14px; border: 1px solid var(--border); border-radius: 6px; background: var(--white); color: var(--ink);">
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 6px;">Company / Organization</label>
                            <input type="text" name="company" style="width: 100%; padding: 11px 14px; border: 1px solid var(--border); border-radius: 6px; background: var(--white); color: var(--ink);">
                        </div>
                    </div>

                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 6px;">Inquiry Type <span style="color: var(--accent);">*</span></label>
                        <select name="inquiry_type" required style="width: 100%; padding: 11px 14px; border: 1px solid var(--border); border-radius: 6px; background: var(--white); color: var(--ink);">
                            <option value="">Select type of inquiry...</option>
                            <option value="hire">💼 Hire Me — Full-time / Part-time</option>
                            <option value="collaboration">🤝 Collaboration — Work on a project</option>
                            <option value="freelance">🎨 Freelance — UI/UX or Frontend</option>
                            <option value="other">💬 Just Saying Hi</option>
                        </select>
                    </div>

                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 6px;">Budget Range</label>
                        <select name="budget" style="width: 100%; padding: 11px 14px; border: 1px solid var(--border); border-radius: 6px; background: var(--white); color: var(--ink);">
                            <option value="">Prefer not to say</option>
                            <option value="under_1m">Under Rp 1.000.000</option>
                            <option value="1m_5m">Rp 1.000.000 – Rp 5.000.000</option>
                            <option value="5m_15m">Rp 5.000.000 – Rp 15.000.000</option>
                            <option value="above_15m">Above Rp 15.000.000</option>
                        </select>
                    </div>

                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 6px;">Project Timeline</label>
                        <select name="timeline" style="width: 100%; padding: 11px 14px; border: 1px solid var(--border); border-radius: 6px; background: var(--white); color: var(--ink);">
                            <option value="">When do you need this?</option>
                            <option value="asap">ASAP</option>
                            <option value="1_month">Within 1 month</option>
                            <option value="1_3_months">1 – 3 months</option>
                            <option value="flexible">Flexible / Not sure yet</option>
                        </select>
                    </div>

                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 6px;">Tell me about your project <span style="color: var(--accent);">*</span></label>
                        <textarea name="message" rows="5" required style="width: 100%; padding: 11px 14px; border: 1px solid var(--border); border-radius: 6px; background: var(--white); color: var(--ink); resize: vertical;"></textarea>
                    </div>

                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 6px;">How did you find me?</label>
                        <select name="source" style="width: 100%; padding: 11px 14px; border: 1px solid var(--border); border-radius: 6px; background: var(--white); color: var(--ink);">
                            <option value="">Select one...</option>
                            <option value="linkedin">LinkedIn</option>
                            <option value="github">GitHub</option>
                            <option value="instagram">Instagram</option>
                            <option value="referral">Referral / Word of mouth</option>
                            <option value="google">Google Search</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div style="display: flex; align-items: flex-start; gap: 10px; padding: 14px; background: var(--sand); border-radius: 8px;">
                        <input type="checkbox" name="agree" id="agree" required style="width: 16px; height: 16px; margin-top: 2px; accent-color: var(--accent);">
                        <label for="agree" style="color: var(--muted); font-size: 0.82rem; cursor: pointer;">I agree that my submitted data is collected and stored.</label>
                    </div>

                    <button type="submit" style="padding: 14px 32px; background: var(--ink); color: var(--white); border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">
                        Send Inquiry →
                    </button>

                    <p style="font-size: 0.78rem; color: var(--muted); text-align: center;">
                        I typically respond within <strong>24–48 hours</strong>. Looking forward to connecting! ✦
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection