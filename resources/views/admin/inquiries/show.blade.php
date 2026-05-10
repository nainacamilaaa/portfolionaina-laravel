@extends('layouts.admin')

@section('title', 'Detail Inquiry — Naina Camila')

@section('content')
@php
    $typeIcons = ['hire' => '💼', 'collaboration' => '🤝', 'freelance' => '🎨', 'other' => '💬'];
    $statusColors = ['new' => '#16a34a', 'read' => '#2563eb', 'replied' => '#7c3aed'];
    $statusBg = ['new' => '#dcfce7', 'read' => '#dbeafe', 'replied' => '#ede9fe'];
    $inquiryLabels = [
        'hire' => '💼 Hire Me — Full-time / Part-time',
        'collaboration' => '🤝 Collaboration — Work on a project',
        'freelance' => '🎨 Freelance — UI/UX or Frontend',
        'other' => '💬 Just Saying Hi',
    ];
    $budgetLabels = [
        'under_1m' => 'Under Rp 1.000.000',
        '1m_5m' => 'Rp 1.000.000 – Rp 5.000.000',
        '5m_15m' => 'Rp 5.000.000 – Rp 15.000.000',
        'above_15m' => 'Above Rp 15.000.000',
    ];
    $timelineLabels = [
        'asap' => 'ASAP',
        '1_month' => 'Within 1 month',
        '1_3_months' => '1 – 3 months',
        'flexible' => 'Flexible / Not sure yet',
    ];
    $sourceLabels = [
        'linkedin' => 'LinkedIn',
        'github' => 'GitHub',
        'instagram' => 'Instagram',
        'referral' => 'Referral / Word of mouth',
        'google' => 'Google Search',
        'other' => 'Other',
    ];
@endphp

<style>
    .view-wrap { max-width: 760px; margin: 0 auto; padding: 32px 24px 80px; }
    .card { background: var(--white); border: 1px solid var(--border); border-radius: 16px; overflow: hidden; }
    .card-header { padding: 40px 36px 32px; border-bottom: 1px solid var(--border); background: var(--sand); }
    .card-body { padding: 32px 36px 40px; }
    .header-meta { display: flex; flex-wrap: wrap; gap: 16px; align-items: center; justify-content: space-between; }
    .header-title { margin: 0; font-family: var(--font-display); font-size: clamp(2rem, 3vw, 2.8rem); font-weight: 300; line-height: 1.05; }
    .header-copy { margin: 10px 0 0; color: var(--muted); font-size: .95rem; max-width: 580px; }
    .status-chip { display: inline-flex; align-items: center; gap: 8px; padding: 10px 16px; border-radius: 999px; font-weight: 700; font-size: .88rem; }
    .summary-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0; border: 1px solid var(--border); border-radius: 14px; overflow: hidden; }
    .summary-row { display: contents; }
    .summary-cell { padding: 16px 18px; border-bottom: 1px solid var(--border); }
    .summary-cell:last-child { border-bottom: none; }
    .summary-label { font-size: .78rem; color: var(--muted); background: var(--sand); font-weight: 600; }
    .summary-value { font-size: .95rem; color: var(--ink); }
    .summary-row:nth-child(odd) .summary-cell { background: var(--sand); }
    .message-box { background: var(--sand); border-radius: 16px; padding: 24px; margin-top: 24px; line-height: 1.8; color: var(--ink); white-space: pre-line; font-size: .95rem; }
    .actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 30px; }
    .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 24px; border-radius: 12px; font-size: .88rem; font-weight: 700; text-decoration: none; transition: transform .2s ease, opacity .2s ease; }
    .btn:hover { transform: translateY(-1px); opacity: .95; }
    .btn-primary { background: var(--ink); color: #fff; }
    .btn-warning { background: #facc15; color: #1f2937; }
    .btn-danger { background: #ef4444; color: #fff; }
    .btn-secondary { background: var(--sand); color: var(--ink); border: 1px solid var(--border); }
    .status-form { margin-top: 28px; padding-top: 28px; border-top: 1px solid var(--border); }
    .status-label { font-size: .82rem; font-weight: 700; color: var(--muted); margin-bottom: 10px; }
    .status-select { display: block; width: 100%; max-width: 280px; padding: 12px 14px; border-radius: 12px; border: 1px solid var(--border); background: var(--white); font-size: .95rem; }
    .back-link { display: inline-block; margin-bottom: 18px; color: var(--muted); text-decoration: none; }
    .back-link:hover { color: var(--accent); }
    .email-link { color: var(--accent); text-decoration: none; }
    .email-link:hover { text-decoration: underline; }
    @media (max-width: 640px) {
        .summary-grid { grid-template-columns: 1fr; }
        .card-body { padding: 28px 24px 32px; }
        .actions { flex-direction: column; }
        .btn { width: 100%; }
    }
</style>

<div class="view-wrap">
    <a href="{{ route('admin.dashboard') }}" class="back-link">← Kembali ke daftar inquiry</a>

    <div class="card">
        <div class="card-header">
            <div class="header-meta">
                <div>
                    <span class="label">Detail Inquiry</span>
                    <h1 class="header-title">{{ trim($inquiry->first_name . ' ' . ($inquiry->last_name ?? '')) ?: '—' }}</h1>
                    <p class="header-copy">Halaman ini menampilkan detail inquiry lengkap, termasuk status, tipe inquiry, budget, dan pesan.</p>
                </div>
                <span class="status-chip" style="background: {{ $statusBg[$inquiry->status] ?? '#f3f4f6' }}; color: {{ $statusColors[$inquiry->status] ?? '#374151' }};">
                    {{ $inquiry->status == 'new' ? '🟢' : ($inquiry->status == 'read' ? '🔵' : '🟣') }} {{ ucfirst($inquiry->status) }}
                </span>
            </div>
        </div>

        <div class="card-body">
            <div class="summary-grid">
                <div class="summary-cell summary-label">📋 ID Inquiry</div>
                <div class="summary-cell summary-value">#{{ $inquiry->id }}</div>
                <div class="summary-cell summary-label">📧 Email</div>
                <div class="summary-cell summary-value"><a href="mailto:{{ $inquiry->email }}" class="email-link">{{ $inquiry->email }}</a></div>
                <div class="summary-cell summary-label">👤 Nama Lengkap</div>
                <div class="summary-cell summary-value">{{ trim($inquiry->first_name . ' ' . ($inquiry->last_name ?? '')) }}</div>
                <div class="summary-cell summary-label">🎯 Jenis Inquiry</div>
                <div class="summary-cell summary-value">{{ $inquiryLabels[$inquiry->inquiry_type] ?? ucfirst($inquiry->inquiry_type) }}</div>
                <div class="summary-cell summary-label">🏢 Perusahaan</div>
                <div class="summary-cell summary-value">{{ $inquiry->company ?? '—' }}</div>
                <div class="summary-cell summary-label">💰 Budget</div>
                <div class="summary-cell summary-value">{{ $inquiry->budget ? ($budgetLabels[$inquiry->budget] ?? $inquiry->budget) : '—' }}</div>
                <div class="summary-cell summary-label">🗓 Timeline</div>
                <div class="summary-cell summary-value">{{ $inquiry->timeline ? ($timelineLabels[$inquiry->timeline] ?? $inquiry->timeline) : '—' }}</div>
                <div class="summary-cell summary-label">🔍 Sumber</div>
                <div class="summary-cell summary-value">{{ $inquiry->source ? ($sourceLabels[$inquiry->source] ?? $inquiry->source) : '—' }}</div>
                <div class="summary-cell summary-label">📅 Dikirim</div>
                <div class="summary-cell summary-value">{{ $inquiry->created_at->format('d M Y, H:i') }} WIB</div>
            </div>

            <div class="message-box">
                <div style="font-size:.82rem; font-weight:700; color:var(--muted); margin-bottom:12px; letter-spacing:.08em; text-transform:uppercase;">Pesan</div>
                {{ $inquiry->message ?? '—' }}
            </div>

            <div class="actions">
                <a href="mailto:{{ $inquiry->email }}?subject=Re: Inquiry dari {{ trim($inquiry->first_name . ' ' . ($inquiry->last_name ?? '')) }}" class="btn btn-primary">✉️ Balas via Email</a>
                <a href="{{ route('admin.inquiries.edit', $inquiry->id) }}" class="btn btn-warning">✏️ Edit Inquiry</a>
                <a href="{{ route('admin.inquiries.confirmDelete', $inquiry->id) }}" class="btn btn-danger">🗑️ Hapus Inquiry</a>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">← Kembali</a>
            </div>

            <div class="status-form">
                <div class="status-label">⚡ Update Status</div>
                <form action="{{ route('admin.inquiries.status', $inquiry->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="status-select" onchange="this.form.submit()">
                        <option value="new" {{ $inquiry->status === 'new' ? 'selected' : '' }}>🟢 New</option>
                        <option value="read" {{ $inquiry->status === 'read' ? 'selected' : '' }}>🔵 Read</option>
                        <option value="replied" {{ $inquiry->status === 'replied' ? 'selected' : '' }}>🟣 Replied</option>
                    </select>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection