<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    // Dashboard GABUNGAN dengan statistik + tabel inquiries
    public function dashboard(Request $request)
    {
        $query = Inquiry::query();
        
        // Search filter
        if ($search = $request->search) {
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }
        
        // Filter by inquiry type
        if ($type = $request->type) {
            $query->where('inquiry_type', $type);
        }
        
        // Filter by status
        if ($status = $request->status) {
            $query->where('status', $status);
        }
        
        $inquiries = $query->latest()->paginate(10);
        
        // Stats
        $total = Inquiry::count();
        $new = Inquiry::where('status', 'new')->count();
        $read = Inquiry::where('status', 'read')->count();
        $replied = Inquiry::where('status', 'replied')->count();
        
        return view('admin.dashboard', compact('inquiries', 'total', 'new', 'read', 'replied'));
    }
    
    // Form create inquiry (Tambah)
    public function create()
    {
        return view('admin.inquiries.create');
    }
    
    // Store inquiry (simpan tambah)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'nullable|string|max:100',
            'email' => 'required|email',
            'company' => 'nullable|string',
            'inquiry_type' => 'required|string',
            'budget' => 'nullable|string',
            'timeline' => 'nullable|string',
            'message' => 'required|string',
            'source' => 'nullable|string',
        ]);
        
        $validated['status'] = 'new';
        $validated['is_read'] = false;
        
        Inquiry::create($validated);
        
        return redirect()->route('admin.dashboard')
            ->with('success', '✅ Inquiry berhasil ditambahkan.');
    }
    
    // Detail inquiry
    public function show($id)
    {
        $inquiry = Inquiry::findOrFail($id);
        
        // Auto mark as read jika masih new
        if ($inquiry->status === 'new') {
            $inquiry->update(['status' => 'read']);
        }
        
        return view('admin.inquiries.show', compact('inquiry'));
    }
    
    // Form edit inquiry
    public function edit($id)
    {
        $inquiry = Inquiry::findOrFail($id);
        return view('admin.inquiries.edit', compact('inquiry'));
    }
    
    // Update inquiry
    public function update(Request $request, $id)
    {
        $inquiry = Inquiry::findOrFail($id);
        
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'nullable|string|max:100',
            'email' => 'required|email',
            'company' => 'nullable|string',
            'inquiry_type' => 'required|string',
            'budget' => 'nullable|string',
            'timeline' => 'nullable|string',
            'message' => 'required|string',
            'source' => 'nullable|string',
            'status' => 'required|in:new,read,replied',
        ]);
        
        $inquiry->update($validated);
        
        return redirect()->route('admin.dashboard')
            ->with('success', '✏️ Inquiry berhasil diperbarui.');
    }
    
    // Update status saja (untuk dropdown di tabel)
    public function updateStatus(Request $request, $id)
    {
        $inquiry = Inquiry::findOrFail($id);
        $inquiry->update(['status' => $request->status]);
        
        return redirect()->back()->with('success', 'Status berhasil diperbarui!');
    }
    
    // Confirm delete inquiry
    public function confirmDelete($id)
    {
        $inquiry = Inquiry::findOrFail($id);
        return view('admin.inquiries.delete', compact('inquiry'));
    }
    
    // Delete inquiry
    public function destroy($id)
    {
        $inquiry = Inquiry::findOrFail($id);
        $inquiry->delete();
        
        return redirect()->route('admin.dashboard')
            ->with('success', '🗑️ Inquiry berhasil dihapus.');
    }
}