<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\UnitPerum
 *
 * @property int $id_unit
 * @property int $id_perum
 * @property int $id_blok
 * @property string|null $foto_unit
 * @property string $nomor
 * @property string $type
 * @property int $luas_bangun
 * @property int $luas_tanah
 * @property int $kamar_mandi
 * @property int $kamar_tidur
 * @property float $harga
 * @property string $status_unit
 * @property string|null $deskripsi
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Perum $perum
 * @property-read \App\Models\BlokPerum $blok
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Reservasi> $reservasis
 * @property-read int|null $reservasis_count
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|UnitPerum newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UnitPerum newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UnitPerum query()
 * @method static \Illuminate\Database\Eloquent\Builder|UnitPerum whereIdUnit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UnitPerum whereIdPerum($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UnitPerum whereIdBlok($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UnitPerum whereFotoUnit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UnitPerum whereNomor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UnitPerum whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UnitPerum whereLuasBangun($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UnitPerum whereLuasTanah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UnitPerum whereKamarMandi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UnitPerum whereKamarTidur($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UnitPerum whereHarga($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UnitPerum whereStatusUnit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UnitPerum whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UnitPerum whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UnitPerum whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UnitPerum available()
 * @method static \Database\Factories\UnitPerumFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class UnitPerum extends Model
{
    use HasFactory;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_unit';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id_perum',
        'id_blok',
        'foto_unit',
        'nomor',
        'type',
        'luas_bangun',
        'luas_tanah',
        'kamar_mandi',
        'kamar_tidur',
        'harga',
        'status_unit',
        'deskripsi',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'harga' => 'decimal:2',
        'luas_bangun' => 'integer',
        'luas_tanah' => 'integer',
        'kamar_mandi' => 'integer',
        'kamar_tidur' => 'integer',
    ];

    /**
     * Get the housing complex that owns the unit.
     */
    public function perum(): BelongsTo
    {
        return $this->belongsTo(Perum::class, 'id_perum', 'id_perum');
    }

    /**
     * Get the block that owns the unit.
     */
    public function blok(): BelongsTo
    {
        return $this->belongsTo(BlokPerum::class, 'id_blok', 'id_blok');
    }

    /**
     * Get the reservations for the unit.
     */
    public function reservasis(): HasMany
    {
        return $this->hasMany(Reservasi::class, 'id_unit', 'id_unit');
    }

    /**
     * Scope a query to only include available units.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAvailable($query)
    {
        return $query->where('status_unit', 'tersedia');
    }
}