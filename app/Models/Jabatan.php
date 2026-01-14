<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'jabatan';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_jabatan',
        'gapok_jabatan',
        'tunjangan_jabatan',
        'uang_makan_perhari',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'gapok_jabatan' => 'double',
        'tunjangan_jabatan' => 'double',
        'uang_makan_perhari' => 'double',
    ];

    /**
     * Get the jabatan karyawan records associated with the jabatan.
     */
    public function jabatanKaryawans()
    {
        return $this->hasMany(JabatanKaryawan::class, 'jabatan_id');
    }
}
