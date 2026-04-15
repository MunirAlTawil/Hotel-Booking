<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id',
        'name',
        'description',
        'image',
        'max_guests',
        'price_per_night',
        'features',
        'status',
        'room_number',
        'amenities',
    ];

    protected $casts = [
        'features' => 'array',
        'amenities' => 'array',
    ];

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * التحقق من توفر الغرفة في فترة معينة
     * يتحقق من عدم وجود حجوزات مؤكدة تتعارض مع الفترة المطلوبة
     * 
     * @param string $checkIn تاريخ الوصول
     * @param string $checkOut تاريخ المغادرة
     * @return bool true إذا كانت الغرفة متاحة، false إذا كانت محجوزة
     */
    public function isAvailable($checkIn, $checkOut): bool
    {
        // إذا كانت حالة الغرفة ليست "متاحة"، إرجاع false
        if ($this->status !== 'available') {
            return false;
        }

        // البحث عن حجوزات مؤكدة فقط (الحجوزات المعلقة لا تمنع الحجز)
        $conflictingBookings = $this->bookings()
            ->where('status', 'confirmed') // فقط الحجوزات المؤكدة تمنع الحجز
            ->where(function ($query) use ($checkIn, $checkOut) {
                // التحقق من تعارض التواريخ بثلاث حالات:
                $query->whereBetween('check_in', [$checkIn, $checkOut]) // الحالة 1: تاريخ الوصول داخل الفترة
                    ->orWhereBetween('check_out', [$checkIn, $checkOut]) // الحالة 2: تاريخ المغادرة داخل الفترة
                    ->orWhere(function ($q) use ($checkIn, $checkOut) {
                        // الحالة 3: الحجز يغطي الفترة بالكامل
                        $q->where('check_in', '<=', $checkIn)
                          ->where('check_out', '>=', $checkOut);
                    });
            })
            ->exists(); // التحقق من وجود حجوزات متعارضة

        // إرجاع true إذا لم توجد حجوزات متعارضة
        return !$conflictingBookings;
    }
}

