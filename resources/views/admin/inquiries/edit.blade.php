@extends('layouts.admin')

@section('title', 'Edit Inquiry - Naina Camila')

@section('content')
<style>
    .form-wrap { max-width: 800px; margin: 0 auto; padding: 32px 24px 80px; }
    .card { background: var(--white); border: 1px solid var(--border); border-radius: 16px; padding: 32px 40px; }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; font-size: .75rem; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: .06em; margin-bottom: 6px; }
    .form-group input, .form-group select, .form-group textarea {
        width: 100%; padding: 10px 14px; border: 1px solid var(--border);
        border-radius: 8px; background: var(--white); color: var(--ink);
        font-size: .9rem; font-family: var(--font-body); box-sizing: border-box;
    }
    .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
        outline: none; border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(201,169,110,.15);
    }
    .form-group textarea { resize: vertical; min-height: 120px; line-height: 1.6; }
    .form-error { font-size: .75rem; color: #ef4444; margin-top: 4px; }
    .btn-group { display: flex; gap: 12px; margin-top: 28px; }
    .btn { padding: 10px 24px; border-radius: 8px; font-size: .85rem; font-weight: 500; text-decoration: none; border: none; cursor: pointer; transition: all 0.2s; }
    .btn-primary { background: var(--ink); color: white; }
    .btn-primary:hover { opacity: .82; }
    .btn-secondary { background: var(--sand); color: var(--ink); border: 1px solid var(--border); }
    .btn-secondary:hover { border-color: var(--ink); }
    .back-link { display: inline-flex; align-items: center; gap: 4px; margin-bottom: 20px; color: var(--muted); font-size: .82rem; text-decoration: none; transition: color .2s; }
    .back-link:hover { color: var(--ink); }
    .row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    @media (max-width: 600px) { .row { grid-template-columns: 1fr; } .card { padding: 24px; } }
</style>

<div class="form-wrap">
    <a href="{{ route('admin.dashboard') }}" class="back-link">← Kembali ke dashboard</a>

    <div class="card">
        <h1 style="font-family: var(--font-display); font-size: 1.8rem; font-weight: 300; margin: 0 0 8px;">
            Edit <em style="font-style: italic;">Inquiry</em>
        </h1>
        <p style="color: var(--muted); font-size: .85rem; margin-bottom: 28px;">
            Edit data inquiry dari {{ $inquiry->first_name }} {{ $inquiry->last_name }}
        </p>

        <form action="{{ route('admin.inquiries.update', $inquiry->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Nama --}}
            <div class="row">
                <div class="form-group">
                    <label>First Name *</label>
                    <input type="text" name="first_name"
                        value="{{ old('first_name', $inquiry->first_name) }}" required>
                    @error('first_name')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" name="last_name"
                        value="{{ old('last_name', $inquiry->last_name) }}">
                </div>
            </div>

            {{-- Email & Company --}}
            <div class="row">
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email"
                        value="{{ old('email', $inquiry->email) }}" required>
                    @error('email')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Company / Brand</label>
                    <input type="text" name="company"
                        value="{{ old('company', $inquiry->company) }}"
                        placeholder="Opsional">
                </div>
            </div>

            {{-- Jenis & Sumber --}}
            <div class="row">
                <div class="form-group">
                    <label>Jenis Inquiry *</label>
                    <select name="inquiry_type" required>
                        <option value="">— Pilih Jenis —</option>
                        <option value="hire"          {{ old('inquiry_type', $inquiry->inquiry_type) == 'hire'          ? 'selected' : '' }}>💼 Hire</option>
                        <option value="collaboration" {{ old('inquiry_type', $inquiry->inquiry_type) == 'collaboration' ? 'selected' : '' }}>🤝 Collaboration</option>
                        <option value="freelance"     {{ old('inquiry_type', $inquiry->inquiry_type) == 'freelance'     ? 'selected' : '' }}>🎨 Freelance</option>
                        <option value="other"         {{ old('inquiry_type', $inquiry->inquiry_type) == 'other'         ? 'selected' : '' }}>💬 Other</option>
                    </select>
                    @error('inquiry_type')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Sumber</label>
                    <select name="source">
                        <option value="">— Pilih Sumber —</option>
                        <option value="instagram" {{ old('source', $inquiry->source) == 'instagram' ? 'selected' : '' }}>Instagram</option>
                        <option value="linkedin"  {{ old('source', $inquiry->source) == 'linkedin'  ? 'selected' : '' }}>LinkedIn</option>
                        <option value="referral"  {{ old('source', $inquiry->source) == 'referral'  ? 'selected' : '' }}>Referral</option>
                        <option value="website"   {{ old('source', $inquiry->source) == 'website'   ? 'selected' : '' }}>Website</option>
                        <option value="other"     {{ old('source', $inquiry->source) == 'other'     ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>
            </div>

            {{-- Budget & Timeline --}}
            <div class="row">
                <div class="form-group">
                    <label>Budget</label>
                    <input type="text" name="budget"
                        value="{{ old('budget', $inquiry->budget) }}"
                        placeholder="e.g. Rp 5.000.000">
                </div>
                <div class="form-group">
                    <label>Timeline</label>
                    <input type="text" name="timeline"
                        value="{{ old('timeline', $inquiry->timeline) }}"
                        placeholder="e.g. 2 minggu, ASAP">
                </div>
            </div>

            {{-- Pesan --}}
            <div class="form-group">
                <label>Pesan *</label>
                <textarea name="message" required>{{ old('message', $inquiry->message) }}</textarea>
                @error('message')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            {{-- Status --}}
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="new"     {{ old('status', $inquiry->status) == 'new'     ? 'selected' : '' }}>🟢 New</option>
                    <option value="read"    {{ old('status', $inquiry->status) == 'read'    ? 'selected' : '' }}>🔵 Read</option>
                    <option value="replied" {{ old('status', $inquiry->status) == 'replied' ? 'selected' : '' }}>🟣 Replied</option>
                </select>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection