<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\Perum
 *
 * @property int $id_perum
 * @property string $nama_perum
 * @property string|null $foto_perum
 * @property string $legalitas
 * @property string $alamat
 * @property string|null $maps
 * @property string|null $selling_point
 * @property string|null $pembayaran
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UnitPerum> $units
 * @property-read int|null $units_count
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|Perum newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Perum newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Perum query()
 * @method static \Illuminate\Database\Eloquent\Builder|Perum whereIdPerum($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Perum whereNamaPerum($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Perum whereFotoPerum($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Perum whereLegalitas($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Perum whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Perum whereMaps($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Perum whereSellingPoint($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Perum wherePembayaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Perum whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Perum whereUpdatedAt($value)
 * @method static \Database\Factories\PerumFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class Perum extends Model
{
    use HasFactory;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_perum';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama_perum',
        'foto_perum',
        'legalitas',
        'alamat',
        'maps',
        'selling_point',
        'pembayaran',
    ];

    /**
     * Get the units for the housing complex.
     */
    public function units(): HasMany
    {
        return $this->hasMany(UnitPerum::class, 'id_perum', 'id_perum');
    }
}