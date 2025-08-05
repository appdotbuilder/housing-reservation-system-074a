<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\BlokPerum
 *
 * @property int $id_blok
 * @property string $nama_blok
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UnitPerum> $units
 * @property-read int|null $units_count
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|BlokPerum newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BlokPerum newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BlokPerum query()
 * @method static \Illuminate\Database\Eloquent\Builder|BlokPerum whereIdBlok($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BlokPerum whereNamaBlok($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BlokPerum whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BlokPerum whereUpdatedAt($value)
 * @method static \Database\Factories\BlokPerumFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class BlokPerum extends Model
{
    use HasFactory;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_blok';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama_blok',
    ];

    /**
     * Get the units for the block.
     */
    public function units(): HasMany
    {
        return $this->hasMany(UnitPerum::class, 'id_blok', 'id_blok');
    }
}