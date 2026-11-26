<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StaffMember extends Model
{
    protected $fillable = [
        'employee_code',
        'name',
        'email',
        'phone',
        'department',
        'designation',
        'joining_date',
        'status',
        'photo_path',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'joining_date' => 'date',
        ];
    }

    /**
     * Login account associated with this staff member.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Attendance records belonging to this staff member.
     */
    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class);
    }

    /**
     * Leave applications submitted by this staff member.
     */
    public function attendanceLeaves(): HasMany
    {
        return $this->hasMany(AttendanceLeave::class);
    }
}
