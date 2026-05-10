@extends('layouts.admin')

@section('title', 'Admin Dashboard - Naina Camila')

@section('content')
<style>
    .admin-wrap { max-width: 1400px; margin: 0 auto; padding: 32px 24px 80px; }
    
    /* Header Admin */
    .admin-header { display: flex; justify-content: flex-end; align-items: center; gap: 16px; margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid var(--border); }
    .admin-user { font-size: 0.85rem; color: var(--muted); }
    .btn-logout { background: var(--accent); color: white; padding: 6px 16px; border-radius: 20px; font-size: 0.75rem; text-decoration: none; border: none; cursor: pointer; transition: opacity 0.2s; }
    .btn-logout:hover { opacity: 0.8; }
    
    /* Stats */
    .stat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin: 28px 0; }
    .stat-card { background: var(--white); border: 1px solid var(--border); border-radius: 12px; padding: 20px 24px; }
    .stat-num { font-family: var(--font-display); font-size: 2.4rem; font-weight: 300; line-height: 1; }
    .stat-label { font-size: .78rem; color: var(--muted); margin-top: 4px; text-transform: uppercase; letter-spacing: .05em; }
    
    /* Toolbar */
    .toolbar { display: flex; gap: 12px; align-items: center; flex-wrap: wrap; margin: 24px 0 16px; }
    .toolbar input[type=text], .toolbar select {
        padding: 8px 12px; border: 1px solid var(--border); border-radius: 8px;
        font-family: var(--font-body); font-size: .84rem; background: var(--white); color: var(--ink);
    }
    .toolbar input[type=text] { width: 220px; }
    .toolbar input:focus, .toolbar select:focus { outline: none; border-color: var(--accent); }
    
    /* Table */
    .table-wrap { background: var(--white); border: 1px solid var(--border); border-radius: 12px; overflow-x: auto; margin-top: 16px; }
    table { width: 100%; border-collapse: collapse; font-size: .84rem; }
    thead th { padding: 12px 16px; text-align: left; font-size: .72rem; font-weight: 600; color: var(--muted); letter-spacing: .06em; text-transform: uppercase; background: var(--sand); border-bottom: 1px solid var(--border); }
    tbody td { padding: 13px 16px; border-bottom: 1px solid var(--border); vertical-align: top; }
    tbody tr:last-child td { border-bottom: none; }
    tbody tr:hover { background: rgba(0,0,0,.018); }
    
    .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: .72rem; font-weight: 600; }
    .badge-new { background: #dcfce7; color: #16a34a; }
    .badge-read { background: #dbeafe; color: #2563eb; }
    .badge-replied { background: #ede9fe; color: #7c3aed; }
    
    .msg-preview { color: var(--muted); font-size: .79rem; line-height: 1.5; max-width: 260px; }
    
    .btn-group { display: flex; gap: 6px; flex-wrap: wrap; }
    .btn-sm { padding: 5px 10px; border-radius: 6px; font-size: .75rem; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; transition: opacity .18s; white-space: nowrap; }
    .btn-view { background: #e0f2fe; color: #0369a1; }
    .btn-edit { background: #fef3c7; color: #92400e; }
    .btn-delete { background: #fee2e2; color: #991b1b; }
    .btn-sm:hover { opacity: .75; }
    
    .btn-add { background: var(--ink); color: var(--white); padding: 9px 18px; border-radius: 8px; font-size: .85rem; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: opacity .2s; }
    .btn-add:hover { opacity: .82; }
    
    .flash { padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-size: .85rem; border: 1px solid; }
    
    .section-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 8px; }
    
    @media (max-width: 900px) { .stat-grid { grid-template-columns: 1fr 1fr; } }
    @media (max-width: 600px) { .toolbar { flex-direction: column; align-items: stretch; } .toolbar input[type=text] { width: 100%; } }
</style>

<div class="admin-wrap">
    <!-- Header Admin dengan Logout -->
    <div class="admin-header">
        <span class="admin-user">👤 {{ auth()->user()->name ?? 'Admin' }}</span>
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>

    <div class="section-header">
        <h1 style="font-family:var(--font-display);font-size:2.2rem;font-weight:300;margin:0;">
            Contact <em style="font-style:italic;">Inquiries</em>
        </h1>
        <a href="{{ route('admin.inquiries.create') }}" class="btn-add">➕ Tambah Inquiry</a>
    </div>

    @if(session('success'))
    <div class="flash" style="background:#dcfce7;border-color:#16a34a;color:#16a34a;">
        ✅ {{ session('success') }}
    </div>
    @endif

    <!-- Stats -->
    <div class="stat-grid">
        <div class="stat-card"><div class="stat-num">{{ $total }}</div><div class="stat-label">Total Inquiry</div></div>
        <div class="stat-card" style="border-left:3px solid #16a34a;"><div class="stat-num" style="color:#16a34a;">{{ $new }}</div><div class="stat-label">New</div></div>
        <div class="stat-card" style="border-left:3px solid #2563eb;"><div class="stat-num" style="color:#2563eb;">{{ $read }}</div><div class="stat-label">Read</div></div>
        <div class="stat-card" style="border-left:3px solid #7c3aed;"><div class="stat-num" style="color:#7c3aed;">{{ $replied }}</div><div class="stat-label">Replied</div></div>
    </div>

    <!-- Filter -->
    <form method="GET" class="toolbar">
        <input type="text" name="search" placeholder="🔍 Cari nama, email, pesan…" value="{{ request('search') }}">
        <select name="type">
            <option value="">Semua Jenis</option>
            <option value="hire" {{ request('type') == 'hire' ? 'selected' : '' }}>💼 Hire</option>
            <option value="collaboration" {{ request('type') == 'collaboration' ? 'selected' : '' }}>🤝 Collaboration</option>
            <option value="freelance" {{ request('type') == 'freelance' ? 'selected' : '' }}>🎨 Freelance</option>
            <option value="other" {{ request('type') == 'other' ? 'selected' : '' }}>💬 Other</option>
        </select>
        <select name="status">
            <option value="">Semua Status</option>
            <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>🟢 New</option>
            <option value="read" {{ request('status') == 'read' ? 'selected' : '' }}>🔵 Read</option>
            <option value="replied" {{ request('status') == 'replied' ? 'selected' : '' }}>🟣 Replied</option>
        </select>
        <button type="submit" style="padding:8px 16px;background:var(--ink);color:white;border:none;border-radius:8px;cursor:pointer;">Filter</button>
        @if(request('search') || request('type') || request('status'))
        <a href="{{ route('admin.dashboard') }}" style="color:var(--muted);text-decoration:none;">✕ Reset</a>
        @endif
    </form>

    <!-- Table -->
    @if($inquiries->isEmpty())
    <div style="text-align:center;padding:60px;color:var(--muted);background:var(--white);border:1px solid var(--border);border-radius:12px;">
        {{ request('search') || request('type') || request('status') ? 'Tidak ada hasil yang cocok dengan filter.' : 'Belum ada inquiry yang masuk.' }}
    </div>
    @else
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th><th>Tanggal</th><th>Nama</th><th>Email</th><th>Jenis</th><th>Budget</th><th>Pesan</th><th>Status</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($inquiries as $index => $doc)
                <tr>
                    <td style="color:var(--muted);">{{ $inquiries->firstItem() + $index }}</td>
                    <td style="white-space:nowrap;font-size:.78rem;color:var(--muted);">{{ $doc->created_at->format('d M Y, H:i') }}</td>
                    <td><strong>{{ $doc->first_name }} {{ $doc->last_name }}</strong>@if($doc->company)<br><span style="font-size:.75rem;color:var(--muted);">{{ $doc->company }}</span>@endif</td>
                    <td><a href="mailto:{{ $doc->email }}" style="color:var(--accent);">{{ $doc->email }}</a></td>
                    <td>{{ $doc->inquiry_type == 'hire' ? '💼' : ($doc->inquiry_type == 'collaboration' ? '🤝' : ($doc->inquiry_type == 'freelance' ? '🎨' : '💬')) }} {{ ucfirst($doc->inquiry_type) }}</td>
                    <td style="font-size:.78rem;">{{ $doc->budget ?? '—' }}</td>
                    <td><div class="msg-preview">{{ Str::limit($doc->message ?? '', 90) }}</div></td>
                    <td>
                        <span class="badge 
                            @if($doc->status == 'new') badge-new
                            @elseif($doc->status == 'read') badge-read
                            @else badge-replied @endif">
                            {{ $doc->status == 'new' ? '🟢' : ($doc->status == 'read' ? '🔵' : '🟣') }} {{ ucfirst($doc->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="btn-group">
                            <a href="{{ route('admin.inquiries.show', $doc->id) }}" class="btn-sm btn-view">👁 View</a>
                            <a href="{{ route('admin.inquiries.edit', $doc->id) }}" class="btn-sm btn-edit">✏️ Edit</a>
                            <a href="{{ route('admin.inquiries.confirmDelete', $doc->id) }}" class="btn-sm btn-delete">🗑️ Hapus</a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <p style="font-size:.78rem;color:var(--muted);margin-top:10px;text-align:right;">
        Menampilkan {{ $inquiries->count() }} dari {{ $inquiries->total() }} inquiry
    </p>
    <div style="margin-top:20px;">
        {{ $inquiries->appends(request()->query())->links() }}
    </div>
    @endif
</div>
@endsection