<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * App\Models\Reservasi
 *
 * @property int $id_reservasi
 * @property int $id_agen
 * @property int $id_unit
 * @property int $id_klien
 * @property \Illuminate\Support\Carbon $tgl_buat
 * @property \Illuminate\Support\Carbon $tgl_reservasi
 * @property string $jam_reservasi
 * @property \Illuminate\Support\Carbon|null $tgl_batal_reservasi
 * @property string $status_reservasi
 * @property string|null $keterangan_r
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Agen $agen
 * @property-read \App\Models\UnitPerum $unit
 * @property-read \App\Models\Klien $klien
 * @property-read \App\Models\Booking|null $booking
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|Reservasi newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Reservasi newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Reservasi query()
 * @method static \Illuminate\Database\Eloquent\Builder|Reservasi whereIdReservasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Reservasi whereIdAgen($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Reservasi whereIdUnit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Reservasi whereIdKlien($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Reservasi whereTglBuat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Reservasi whereTglReservasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Reservasi whereJamReservasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Reservasi whereTglBatalReservasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Reservasi whereStatusReservasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Reservasi whereKeteranganR($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Reservasi whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Reservasi whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Reservasi active()
 * @method static \Database\Factories\ReservasiFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class Reservasi extends Model
{
    use HasFactory;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_reservasi';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id_agen',
        'id_unit',
        'id_klien',
        'tgl_buat',
        'tgl_reservasi',
        'jam_reservasi',
        'tgl_batal_reservasi',
        'status_reservasi',
        'keterangan_r',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tgl_buat' => 'datetime',
        'tgl_reservasi' => 'date',
        'tgl_batal_reservasi' => 'datetime',
    ];

    /**
     * Get the agent that owns the reservation.
     */
    public function agen(): BelongsTo
    {
        return $this->belongsTo(Agen::class, 'id_agen', 'id_agen');
    }

    /**
     * Get the unit that owns the reservation.
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(UnitPerum::class, 'id_unit', 'id_unit');
    }

    /**
     * Get the client that owns the reservation.
     */
    public function klien(): BelongsTo
    {
        return $this->belongsTo(Klien::class, 'id_klien', 'id_klien');
    }

    /**
     * Get the booking associated with the reservation.
     */
    public function booking(): HasOne
    {
        return $this->hasOne(Booking::class, 'id_reservasi', 'id_reservasi');
    }

    /**
     * Scope a query to only include active reservations.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status_reservasi', ['pending', 'confirmed']);
    }
}