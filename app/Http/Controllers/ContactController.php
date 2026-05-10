<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }
    
    public function send(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'nullable|string|max:100',
            'email' => 'required|email',
            'company' => 'nullable|string',
            'inquiry_type' => 'required|string',
            'budget' => 'nullable|string',
            'timeline' => 'nullable|string',
            'message' => 'required|string|min:10',
            'source' => 'nullable|string',
            'agree' => 'required',
        ]);
        
        $inquiry = Inquiry::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'] ?? '',
            'email' => $validated['email'],
            'inquiry_type' => $validated['inquiry_type'],
            'company' => $validated['company'] ?? null,
            'budget' => $validated['budget'] ?? null,
            'timeline' => $validated['timeline'] ?? null,
            'message' => $validated['message'],
            'source' => $validated['source'] ?? null,
            'status' => 'new',
            'is_read' => false,
        ]);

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

        return view('contact.sent', compact(
            'inquiry',
            'inquiryLabels',
            'budgetLabels',
            'timelineLabels',
            'sourceLabels'
        ));
    }
}