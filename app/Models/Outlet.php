<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Outlet extends Model
{
    use HasFactory;

    protected $table = 'outlets';

    protected $primaryKey = 'id_outlet';

    protected $keyType = 'int';

    public $incrementing = true;

    public $timestamps = true;

    protected $fillable = [
        'id_user',
        'nama_outlet',
        'deskripsi',
        'status',
    ];

    protected $casts = [
        'id_outlet' => 'integer',
        'id_user' => 'integer',
    ];

    public function kasir(): BelongsTo
    {
        return $this->belongsTo(
            Admin::class,
            'id_user',
            'id_user'
        );
    }

    public function tiketWahanas(): HasMany
    {
        return $this->hasMany(
            TiketWahana::class,
            'id_outlet',
            'id_outlet'
        );
    }

    public function isAktif(): bool
    {
        return $this->status === 'Aktif';
    }
}