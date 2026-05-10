@extends('layouts.app')

@section('title', 'Inquiry Sent! — Naina Camila')

@section('content')
<section class="section" style="padding: 80px 20px 120px; text-align: center;">
    <div style="max-width: 840px; margin: 0 auto;">
        <div style="border: 1px solid var(--border); border-radius: 24px; overflow: hidden; box-shadow: 0 20px 80px rgba(0,0,0,0.05);">
            <div style="padding: 56px 40px 36px; background: linear-gradient(135deg, #f9f5f0 0%, #f2ebe3 100%);">
                <div style="width: 84px; height: 84px; margin: 0 auto 24px; border-radius: 50%; background: var(--ink); display: flex; align-items: center; justify-content: center;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width: 38px; height: 38px;">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                </div>
                <span style="display:inline-flex; align-items:center; gap:8px; padding:10px 18px; border-radius:999px; background:#fff; color:var(--muted); font-size:0.82rem; letter-spacing:.02em;">Inquiry Received</span>
                <h1 style="font-family: var(--font-display); font-size: clamp(2rem, 4vw, 3rem); font-weight: 300; margin: 24px 0 12px; color: var(--ink);">
                    Terima kasih, <em style="font-style: italic;">{{ $inquiry->first_name }}</em>!
                </h1>
                <p style="color: var(--muted); font-size: 1rem; line-height: 1.75; max-width: 620px; margin: 0 auto;">
                    Pesanmu sudah berhasil dikirim dan disimpan. Saya akan merespon dalam <strong>24–48 jam</strong>.
                </p>
            </div>

            <div style="padding: 36px 40px 40px; background: var(--white); text-align: left;">
                <h2 style="font-family: var(--font-display); font-size: 1.4rem; font-weight: 300; margin-bottom: 20px; color: var(--ink);">
                    Ringkasan inquiry
                </h2>

                <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-bottom: 24px;">
                    <div style="padding: 16px; border: 1px solid var(--border); border-radius: 12px; background: var(--sand);">
                        <div style="font-size:0.75rem; color: var(--muted); text-transform: uppercase; letter-spacing: .08em; margin-bottom: 6px;">ID Inquiry</div>
                        <div style="font-weight: 600; color: var(--ink);">{{ $inquiry->id }}</div>
                    </div>
                    <div style="padding: 16px; border: 1px solid var(--border); border-radius: 12px; background: var(--sand);">
                        <div style="font-size:0.75rem; color: var(--muted); text-transform: uppercase; letter-spacing: .08em; margin-bottom: 6px;">Email</div>
                        <div style="font-weight: 600; color: var(--ink);">{{ $inquiry->email }}</div>
                    </div>
                    <div style="padding: 16px; border: 1px solid var(--border); border-radius: 12px; background: var(--sand);">
                        <div style="font-size:0.75rem; color: var(--muted); text-transform: uppercase; letter-spacing: .08em; margin-bottom: 6px;">Nama Lengkap</div>
                        <div style="font-weight: 600; color: var(--ink);">{{ $inquiry->first_name }} {{ $inquiry->last_name }}</div>
                    </div>
                    <div style="padding: 16px; border: 1px solid var(--border); border-radius: 12px; background: var(--sand);">
                        <div style="font-size:0.75rem; color: var(--muted); text-transform: uppercase; letter-spacing: .08em; margin-bottom: 6px;">Inquiry Type</div>
                        <div style="font-weight: 600; color: var(--ink);">{{ $inquiryLabels[$inquiry->inquiry_type] ?? $inquiry->inquiry_type }}</div>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-bottom:24px;">
                    @if($inquiry->company)
                    <div style="padding: 16px; border: 1px solid var(--border); border-radius: 12px; background: var(--sand);">
                        <div style="font-size:.75rem; color: var(--muted); text-transform: uppercase; letter-spacing: .08em; margin-bottom: 6px;">Perusahaan</div>
                        <div style="font-weight:600;color:var(--ink);">{{ $inquiry->company }}</div>
                    </div>
                    @endif
                    @if($inquiry->budget)
                    <div style="padding: 16px; border: 1px solid var(--border); border-radius: 12px; background: var(--sand);">
                        <div style="font-size:.75rem; color: var(--muted); text-transform: uppercase; letter-spacing: .08em; margin-bottom: 6px;">Budget</div>
                        <div style="font-weight:600;color:var(--ink);">{{ $budgetLabels[$inquiry->budget] ?? $inquiry->budget }}</div>
                    </div>
                    @endif
                    @if($inquiry->timeline)
                    <div style="padding: 16px; border: 1px solid var(--border); border-radius: 12px; background: var(--sand);">
                        <div style="font-size:.75rem; color: var(--muted); text-transform: uppercase; letter-spacing: .08em; margin-bottom: 6px;">Timeline</div>
                        <div style="font-weight:600;color:var(--ink);">{{ $timelineLabels[$inquiry->timeline] ?? $inquiry->timeline }}</div>
                    </div>
                    @endif
                    @if($inquiry->source)
                    <div style="padding: 16px; border: 1px solid var(--border); border-radius: 12px; background: var(--sand);">
                        <div style="font-size:.75rem; color: var(--muted); text-transform: uppercase; letter-spacing: .08em; margin-bottom: 6px;">Dari Mana</div>
                        <div style="font-weight:600;color:var(--ink);">{{ $sourceLabels[$inquiry->source] ?? $inquiry->source }}</div>
                    </div>
                    @endif
                </div>

                <div style="padding: 24px; border: 1px solid var(--border); border-radius: 18px; background: var(--sand); margin-bottom: 24px;">
                    <div style="font-size:.76rem; font-weight:700; letter-spacing:.08em; text-transform: uppercase; color: var(--muted); margin-bottom: 12px;">Pesan</div>
                    <p style="margin:0; color: var(--ink); line-height:1.8; white-space: pre-line;">{{ $inquiry->message }}</p>
                </div>

                <div style="display:flex; flex-wrap:wrap; justify-content:center; gap:14px;">
                    <a href="{{ route('home') }}" style="padding: 14px 28px; border-radius: 8px; background: var(--ink); color: white; text-decoration:none; font-weight:600;">Kembali ke Home</a>
                    <a href="{{ route('contact') }}" style="padding: 14px 28px; border-radius: 8px; border:1px solid var(--border); color: var(--ink); text-decoration:none; font-weight:600;">Kirim Inquiry Lain</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
