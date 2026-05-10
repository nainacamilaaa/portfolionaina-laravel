@extends('layouts.admin')

@section('title', 'Tambah Inquiry - Admin')

@section('content')
<style>
    .form-wrap {
        max-width: 780px;
        margin: 0 auto;
        padding: 36px 40px 80px;
    }

    .form-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: .8rem;
        color: var(--muted);
        text-decoration: none;
        margin-bottom: 24px;
        letter-spacing: .04em;
        transition: color .2s;
    }
    .form-back:hover { color: var(--ink); }

    .form-heading {
        font-family: var(--font-display);
        font-size: 2rem;
        font-weight: 300;
        margin: 0 0 4px;
    }
    .form-sub {
        font-size: .82rem;
        color: var(--muted);
        margin-bottom: 32px;
    }

    .form-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
    }
    .form-section {
        padding: 24px 28px;
        border-bottom: 1px solid var(--border);
    }
    .form-section:last-child { border-bottom: none; }
    .form-section-title {
        font-size: .7rem;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--muted);
        margin-bottom: 18px;
    }

    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-row.single { grid-template-columns: 1fr; }

    .form-group { display: flex; flex-direction: column; gap: 6px; }
    .form-label {
        font-size: .78rem;
        font-weight: 500;
        color: var(--ink);
        letter-spacing: .02em;
    }
    .form-label span { color: #ef4444; margin-left: 2px; }

    .form-control {
        padding: 9px 12px;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-family: var(--font-body);
        font-size: .85rem;
        color: var(--ink);
        background: var(--white);
        transition: border-color .2s, box-shadow .2s;
        width: 100%;
        box-sizing: border-box;
    }
    .form-control:focus {
        outline: none;
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(201,169,110,.15);
    }
    .form-control.is-invalid { border-color: #ef4444; }

    textarea.form-control { resize: vertical; min-height: 120px; line-height: 1.6; }

    .form-error {
        font-size: .75rem;
        color: #ef4444;
        margin-top: 2px;
    }

    .form-hint {
        font-size: .74rem;
        color: var(--muted);
    }

    .form-footer {
        padding: 20px 28px;
        background: var(--sand, #faf8f5);
        border-top: 1px solid var(--border);
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        align-items: center;
    }

    .btn-cancel {
        padding: 9px 20px;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-family: var(--font-body);
        font-size: .84rem;
        color: var(--muted);
        background: var(--white);
        text-decoration: none;
        cursor: pointer;
        transition: border-color .2s, color .2s;
    }
    .btn-cancel:hover { border-color: var(--ink); color: var(--ink); }

    .btn-submit {
        padding: 9px 24px;
        background: var(--ink);
        color: var(--white);
        border: none;
        border-radius: 8px;
        font-family: var(--font-body);
        font-size: .84rem;
        font-weight: 500;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: opacity .2s;
    }
    .btn-submit:hover { opacity: .82; }

    @media (max-width: 600px) {
        .form-wrap { padding: 24px 16px 60px; }
        .form-row { grid-template-columns: 1fr; }
        .form-section { padding: 20px 18px; }
        .form-footer { padding: 16px 18px; }
    }
</style>

<div class="form-wrap">
    <a href="{{ route('admin.dashboard') }}" class="form-back">← Kembali ke Dashboard</a>

    <h1 class="form-heading">Tambah <em style="font-style:italic;">Inquiry</em></h1>
    <p class="form-sub">Isi data inquiry baru secara manual.</p>

    <form action="{{ route('admin.inquiries.store') }}" method="POST">
        @csrf

        <div class="form-card">

            {{-- IDENTITAS --}}
            <div class="form-section">
                <div class="form-section-title">Identitas Pengirim</div>
                <div class="form-row" style="margin-bottom:16px;">
                    <div class="form-group">
                        <label class="form-label">First Name <span>*</span></label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}"
                            class="form-control {{ $errors->has('first_name') ? 'is-invalid' : '' }}"
                            placeholder="e.g. Naina">
                        @error('first_name')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}"
                            class="form-control"
                            placeholder="e.g. Camila">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Email <span>*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                            placeholder="hello@example.com">
                        @error('email')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Company / Brand</label>
                        <input type="text" name="company" value="{{ old('company') }}"
                            class="form-control"
                            placeholder="Nama perusahaan (opsional)">
                    </div>
                </div>
            </div>

            {{-- DETAIL PROYEK --}}
            <div class="form-section">
                <div class="form-section-title">Detail Proyek</div>
                <div class="form-row" style="margin-bottom:16px;">
                    <div class="form-group">
                        <label class="form-label">Jenis Inquiry <span>*</span></label>
                        <select name="inquiry_type" class="form-control {{ $errors->has('inquiry_type') ? 'is-invalid' : '' }}">
                            <option value="">— Pilih Jenis —</option>
                            <option value="hire"          {{ old('inquiry_type') == 'hire'          ? 'selected' : '' }}>💼 Hire</option>
                            <option value="collaboration" {{ old('inquiry_type') == 'collaboration' ? 'selected' : '' }}>🤝 Collaboration</option>
                            <option value="freelance"     {{ old('inquiry_type') == 'freelance'     ? 'selected' : '' }}>🎨 Freelance</option>
                            <option value="other"         {{ old('inquiry_type') == 'other'         ? 'selected' : '' }}>💬 Other</option>
                        </select>
                        @error('inquiry_type')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Sumber</label>
                        <select name="source" class="form-control">
                            <option value="">— Pilih Sumber —</option>
                            <option value="instagram"  {{ old('source') == 'instagram'  ? 'selected' : '' }}>Instagram</option>
                            <option value="linkedin"   {{ old('source') == 'linkedin'   ? 'selected' : '' }}>LinkedIn</option>
                            <option value="referral"   {{ old('source') == 'referral'   ? 'selected' : '' }}>Referral</option>
                            <option value="website"    {{ old('source') == 'website'    ? 'selected' : '' }}>Website</option>
                            <option value="other"      {{ old('source') == 'other'      ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Budget</label>
                        <input type="text" name="budget" value="{{ old('budget') }}"
                            class="form-control"
                            placeholder="e.g. Rp 5.000.000">
                        <div class="form-hint">Opsional — estimasi anggaran klien</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Timeline</label>
                        <input type="text" name="timeline" value="{{ old('timeline') }}"
                            class="form-control"
                            placeholder="e.g. 2 minggu, Desember 2025">
                    </div>
                </div>
            </div>

            {{-- PESAN --}}
            <div class="form-section">
                <div class="form-section-title">Pesan</div>
                <div class="form-row single">
                    <div class="form-group">
                        <label class="form-label">Isi Pesan <span>*</span></label>
                        <textarea name="message"
                            class="form-control {{ $errors->has('message') ? 'is-invalid' : '' }}"
                            placeholder="Tuliskan detail permintaan atau pesan dari klien…">{{ old('message') }}</textarea>
                        @error('message')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

        </div>

        <div class="form-footer">
            <a href="{{ route('admin.dashboard') }}" class="btn-cancel">Batal</a>
            <button type="submit" class="btn-submit">➕ Simpan Inquiry</button>
        </div>
    </form>
</div>
@endsection