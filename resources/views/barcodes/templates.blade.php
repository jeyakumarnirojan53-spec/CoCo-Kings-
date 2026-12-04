@extends('layouts.app')
@section('title', 'Barcode Templates')

@section('content')
<div class="page-header">
    <div>
        <h1>Barcode Templates</h1>
        <p style="color:var(--text-muted); font-size:12.5px;">Manage your label templates.</p>
    </div>
    <div class="row">
        <a href="{{ route('barcodes.index') }}" class="btn btn-ghost">&larr; Back to Barcode Hub</a>
        <a href="{{ route('barcodes.templates.create') }}" class="btn btn-gold">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            + Create Template
        </a>
    </div>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Size (mm)</th>
                <th>Type</th>
                <th>Default</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($templates as $t)
                <tr>
                    <td><b>{{ $t->name }}</b></td>
                    <td>{{ $t->width_mm }} &times; {{ $t->height_mm }}</td>
                    <td>{{ $t->barcode_type }}</td>
                    <td>
                        @if($t->is_default)
                            <span class="tag ok">Yes</span>
                        @else
                            <span class="tag inactive" style="background:#F1F5F9; color:#64748B;">No</span>
                        @endif
                    </td>
                    <td style="text-align:right; white-space:nowrap;">
                        <a href="{{ route('barcodes.templates.edit', $t) }}" class="btn btn-ghost btn-sm" title="Edit Template">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                            Edit
                        </a>
                        @if(!$t->is_default)
                            <form method="post" action="{{ route('barcodes.templates.destroy', $t) }}" style="display:inline" onsubmit="return confirm('Delete template {{ $t->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-ghost btn-sm" style="color:var(--danger);" title="Delete Template">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                    Delete
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center; padding:35px; color:var(--text-muted);">
                        No templates found. Click <b>+ Create Template</b> to design your first template.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pager">
    {{ $templates->links('pagination') }}
</div>
@endsection
