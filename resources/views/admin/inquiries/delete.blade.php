@extends('layouts.admin')

@section('title', 'Hapus Inquiry — Naina Camila')

@section('content')
<style>
    .delete-wrap {
        min-height: calc(100vh - 58px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }

    .confirm-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 16px;
        max-width: 460px;
        width: 100%;
        overflow: hidden;
    }

    .card-top {
        background: #fef2f2;
        border-bottom: 1px solid #fecaca;
        padding: 32px 36px 24px;
        text-align: center;
    }

    .danger-ring {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #fee2e2;
        border: 1.5px solid #fecaca;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px;
        font-size: 1.4rem;
    }

    .card-top h2 {
        font-family: var(--font-display);
        font-size: 1.55rem;
        font-weight: 400;
        color: var(--ink);
        margin: 0 0 6px;
        line-height: 1.2;
    }

    .card-top p {
        font-size: .83rem;
        color: var(--muted);
        margin: 0;
        line-height: 1.6;
    }

    .card-body {
        padding: 22px 36px;
        border-bottom: 1px solid var(--border);
    }

    .inquiry-meta {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: var(--sand);
        border: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: var(--font-display);
        font-size: 1.05rem;
        font-weight: 600;
        color: var(--ink);
        flex-shrink: 0;
    }

    .meta-info { flex: 1; min-width: 0; }

    .meta-name {
        font-size: .92rem;
        font-weight: 600;
        color: var(--ink);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .meta-email {
        font-size: .78rem;
        color: var(--muted);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .meta-badge {
        font-size: .68rem;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 20px;
        letter-spacing: .04em;
        background: #dcfce7;
        color: #15803d;
        flex-shrink: 0;
    }
    .meta-badge.read { background: #dbeafe; color: #1d4ed8; }
    .meta-badge.replied { background: #ede9fe; color: #6d28d9; }

    .warning-note {
        margin-top: 16px;
        padding: 10px 14px;
        background: #fff7ed;
        border: 1px solid #fed7aa;
        border-radius: 8px;
        font-size: .78rem;
        color: #9a3412;
        display: flex;
        align-items: flex-start;
        gap: 8px;
        line-height: 1.5;
    }

    .card-footer {
        padding: 20px 36px;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        align-items: center;
    }

    .btn {
        padding: 9px 22px;
        border-radius: 8px;
        font-family: var(--font-body);
        font-size: .83rem;
        font-weight: 500;
        cursor: pointer;
        border: none;
        text-decoration: none;
        transition: opacity .18s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-cancel {
        background: var(--white);
        color: var(--muted);
        border: 1px solid var(--border);
    }
    .btn-cancel:hover { border-color: var(--ink); color: var(--ink); }

    .btn-danger {
        background: #dc2626;
        color: #fff;
    }
    .btn-danger:hover { opacity: .85; }
</style>

<div class="delete-wrap">
    <div class="confirm-card">

        <div class="card-top">
            <div class="danger-ring">🗑️</div>
            <h2>Hapus <em style="font-style:italic;">Inquiry?</em></h2>
            <p>Data yang dihapus tidak dapat dikembalikan.</p>
        </div>

        <div class="card-body">
            <div class="inquiry-meta">
                <div class="avatar">
                    {{ strtoupper(substr($inquiry->first_name, 0, 1)) }}{{ strtoupper(substr($inquiry->last_name ?? '', 0, 1)) }}
                </div>
                <div class="meta-info">
                    <div class="meta-name">
                        {{ trim($inquiry->first_name . ' ' . ($inquiry->last_name ?? '')) ?: '—' }}
                        @if($inquiry->company)
                            <span style="font-weight:400;color:var(--muted);font-size:.8rem;">· {{ $inquiry->company }}</span>
                        @endif
                    </div>
                    <div class="meta-email">{{ $inquiry->email }}</div>
                </div>
                <span class="meta-badge {{ $inquiry->status !== 'new' ? $inquiry->status : '' }}">
                    {{ ucfirst($inquiry->status) }}
                </span>
            </div>

            <div class="warning-note">
                ⚠️ Inquiry dari <strong>{{ $inquiry->first_name }}</strong> beserta seluruh datanya akan dihapus permanen dari sistem.
            </div>
        </div>

        <div class="card-footer">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-cancel">Batal</a>
            <form method="POST" action="{{ route('admin.inquiries.destroy', $inquiry->id) }}" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">🗑️ Ya, Hapus Sekarang</button>
            </form>
        </div>

    </div>
</div>
@endsection