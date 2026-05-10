<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    use HasFactory;
    
    protected $table = 'inquiries';
    
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'company',
        'inquiry_type',
        'budget',
        'timeline',
        'message',
        'source',
        'status',
        'is_read',
    ];
    
    protected $casts = [
        'is_read' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    // Status constants
    const STATUS_NEW = 'new';
    const STATUS_READ = 'read';
    const STATUS_REPLIED = 'replied';
    
    // Get status badge color
    public function getStatusBadgeAttribute()
    {
        $colors = [
            'new' => 'bg-green-100 text-green-800',
            'read' => 'bg-blue-100 text-blue-800',
            'replied' => 'bg-purple-100 text-purple-800',
        ];
        
        return $colors[$this->status] ?? 'bg-gray-100 text-gray-800';
    }
    
    // Get status icon
    public function getStatusIconAttribute()
    {
        $icons = [
            'new' => '🟢',
            'read' => '🔵',
            'replied' => '🟣',
        ];
        
        return $icons[$this->status] ?? '⚪';
    }
}