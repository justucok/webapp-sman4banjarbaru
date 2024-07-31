<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'angkatan',
        'kelas',
        'phone',
        'id_pengalaman_keseluruhan',
        'id_kegiatan_eksrakulikuler',
        'id_prestasi_akademik',
        'id_kesejahteraan_siswa',
        'id_keterlibatan_orangtua',
        'id_komunikasi',
        'id_dukungan_administrasi',
        'id_lingkungan_sekolah',
        'id_fasilitas_sekolah',
        'id_kualitas_pengajaran',
    ];

    /**
     * Enumeration for 'Survey'.
     *
     * @var array
     */
    // public static $enumValue = ['sangat_buruk', 'buruk', 'cukup', 'baik', 'sangat_baik'];

    public function pengalaman() {
        return $this-> belongsTo(Value::class,'id_pengalaman_keseluruhan');
    }
    public function kegiatan() {
        return $this-> belongsTo(Value::class,'id_kegiatan_ekstrakulikuler');
    }

    public function prestasi() {
        return $this-> belongsTo(Value::class,'id_prestasi_akademik');
    }

    public function kesejahteraan() {
        return $this-> belongsTo(Value::class,'id_kesejahteraan_siswa');
    }

    public function keterlibatan() {
        return $this-> belongsTo(Value::class,'id_keterlibatan_orangtua');
    }

    public function komunikasi() {
        return $this-> belongsTo(Value::class,'id_komunikasi');
    }

    public function dukungan() {
        return $this-> belongsTo(Value::class,'id_dukungan_administrasi');
    }

    public function lingkungan() {
        return $this-> belongsTo(Value::class,'id_lingkungan_sekolah');
    }

    public function fasilitas() {
        return $this-> belongsTo(Value::class,'id_fasilitas_sekolah');
    }

    public function kualitas() {
        return $this-> belongsTo(Value::class,'id_kualitas_pengajaran');
    }
    // public function setEnumValue($value)
    // {
    //     if (!in_array($value, self::$enumValue)) {
    //         throw new \InvalidArgumentException("Value tidak valid");
    //     }
    //     $this-> attributes['value'] = $value;
    // }


};
