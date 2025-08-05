<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * App\Models\Agen
 *
 * @property int $id_agen
 * @property string $nama_agen
 * @property string $username
 * @property string $password
 * @property string $no_hp
 * @property string $email
 * @property string $alamat
 * @property string|null $foto_agen
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Reservasi> $reservasis
 * @property-read int|null $reservasis_count
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|Agen newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Agen newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Agen query()
 * @method static \Illuminate\Database\Eloquent\Builder|Agen whereIdAgen($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Agen whereNamaAgen($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Agen whereUsername($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Agen wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Agen whereNoHp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Agen whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Agen whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Agen whereFotoAgen($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Agen whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Agen whereUpdatedAt($value)
 * @method static \Database\Factories\AgenFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class Agen extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_agen';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama_agen',
        'username',
        'password',
        'no_hp',
        'email',
        'alamat',
        'foto_agen',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'password' => 'hashed',
    ];

    /**
     * Get the reservations for the agent.
     */
    public function reservasis(): HasMany
    {
        return $this->hasMany(Reservasi::class, 'id_agen', 'id_agen');
    }
}