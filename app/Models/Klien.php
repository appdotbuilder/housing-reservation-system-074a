<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * App\Models\Klien
 *
 * @property int $id_klien
 * @property string $nama_klien
 * @property string $username
 * @property string $password
 * @property string $no_hp
 * @property string $email
 * @property string $alamat
 * @property string|null $foto_klien
 * @property string|null $foto_ktp
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Reservasi> $reservasis
 * @property-read int|null $reservasis_count
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|Klien newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Klien newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Klien query()
 * @method static \Illuminate\Database\Eloquent\Builder|Klien whereIdKlien($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Klien whereNamaKlien($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Klien whereUsername($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Klien wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Klien whereNoHp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Klien whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Klien whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Klien whereFotoKlien($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Klien whereFotoKtp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Klien whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Klien whereUpdatedAt($value)
 * @method static \Database\Factories\KlienFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class Klien extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_klien';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama_klien',
        'username',
        'password',
        'no_hp',
        'email',
        'alamat',
        'foto_klien',
        'foto_ktp',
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
     * Get the reservations for the client.
     */
    public function reservasis(): HasMany
    {
        return $this->hasMany(Reservasi::class, 'id_klien', 'id_klien');
    }
}