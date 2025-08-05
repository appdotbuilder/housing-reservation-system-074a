<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\Booking
 *
 * @property int $id_booking
 * @property int $id_reservasi
 * @property \Illuminate\Support\Carbon $tgl_buat
 * @property \Illuminate\Support\Carbon $tgl_booking
 * @property string $metode_pembayaran
 * @property string $status_booking
 * @property string|null $keterangan_b
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Reservasi $reservasi
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|Booking newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Booking newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Booking query()
 * @method static \Illuminate\Database\Eloquent\Builder|Booking whereIdBooking($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Booking whereIdReservasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Booking whereTglBuat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Booking whereTglBooking($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Booking whereMetodePembayaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Booking whereStatusBooking($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Booking whereKeteranganB($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Booking whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Booking whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Booking pending()
 * @method static \Database\Factories\BookingFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class Booking extends Model
{
    use HasFactory;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_booking';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id_reservasi',
        'tgl_buat',
        'tgl_booking',
        'metode_pembayaran',
        'status_booking',
        'keterangan_b',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tgl_buat' => 'datetime',
        'tgl_booking' => 'date',
    ];

    /**
     * Get the reservation that owns the booking.
     */
    public function reservasi(): BelongsTo
    {
        return $this->belongsTo(Reservasi::class, 'id_reservasi', 'id_reservasi');
    }

    /**
     * Scope a query to only include pending bookings.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePending($query)
    {
        return $query->where('status_booking', 'pending');
    }
}