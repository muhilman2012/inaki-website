<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Member extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::creating(function (self $member): void {
            if (blank($member->uuid) && Schema::hasColumn($member->getTable(), 'uuid')) {
                $member->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function getRouteKey(): mixed
    {
        $uuid = $this->getAttribute('uuid');
        if (filled($uuid)) {
            return $uuid;
        }

        if ($this->exists && array_key_exists('uuid', $this->attributes)) {
            $generated = (string) Str::uuid();
            static::whereKey($this->getKey())->update(['uuid' => $generated]);
            $this->setAttribute('uuid', $generated);

            return $generated;
        }

        if ($this->exists && $this->getKey()) {
            return self::fallbackUuidForId((int) $this->getKey());
        }

        return null;
    }

    public function resolveRouteBinding($value, $field = null): ?self
    {
        $column = $field ?? $this->getRouteKeyName();

        if ($column !== 'uuid' || Schema::hasColumn($this->getTable(), 'uuid')) {
            return $this->where($column, $value)->first();
        }

        foreach (static::query()->select('id')->cursor() as $row) {
            if (hash_equals(self::fallbackUuidForId((int) $row->id), (string) $value)) {
                return static::find($row->id);
            }
        }

        return null;
    }

    public static function fallbackUuidForId(int $id): string
    {
        $hex = substr(hash_hmac('sha256', 'inaki-member:'.$id, (string) config('app.key')), 0, 32);

        return sprintf(
            '%s-%s-4%s-a%s-%s',
            substr($hex, 0, 8),
            substr($hex, 8, 4),
            substr($hex, 13, 3),
            substr($hex, 17, 3),
            substr($hex, 20, 12)
        );
    }

    protected $fillable = [
        'registration_code',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'tipe_profesi',
        'jenis_jfak',
        'jenis_jfak_custom',
        'nip',
        'pangkat_gol',
        'pendidikan_terakhir',
        'nama_organisasi',
        'unit_organisasi',
        'kepakaran',
        'kepakaran_custom',
        'hp',
        'email',
        'file_sk',
        'file_tf',
        'file_foto',
        'nomor_kta',
        'status',
        'catatan_verifikasi',
        'verified_at',
        'verified_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'kepakaran' => 'array',
            'verified_at' => 'datetime',
        ];
    }

    /**
     * Relasi ke administrator yang memverifikasi.
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Cek status pendaftaran.
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isVerified(): bool
    {
        return $this->status === 'verified';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    /**
     * URL Akses Berkas
     */
    public function getFotoUrlAttribute(): string
    {
        return $this->file_foto ? route('admin.anggota.dokumen', [$this, 'foto']) : asset('images/icons/avatar-placeholder.png');
    }

    public function getSkUrlAttribute(): string
    {
        return $this->file_sk ? route('admin.anggota.dokumen', [$this, 'sk']) : '#';
    }

    public function getTfUrlAttribute(): string
    {
        return $this->file_tf ? route('admin.anggota.dokumen', [$this, 'tf']) : '#';
    }

    /**
     * Generate Kode Registrasi Unik
     */
    public static function generateRegistrationCode(): string
    {
        $prefix = 'REG-'.date('Ym').'-';
        $latest = self::where('registration_code', 'like', $prefix.'%')->latest('id')->first();
        $nextNumber = 1;

        if ($latest && preg_match('/-(\d+)$/', $latest->registration_code, $matches)) {
            $nextNumber = (int) $matches[1] + 1;
        }

        return $prefix.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Generate Nomor KTA Resmi INAKI
     */
    public static function generateKtaNumber(): string
    {
        $year = date('Y');
        $prefix = 'KTA-INAKI-'.$year.'-';
        $count = self::whereNotNull('nomor_kta')->where('nomor_kta', 'like', $prefix.'%')->count() + 1;

        return $prefix.str_pad((string) $count, 4, '0', STR_PAD_LEFT);
    }
}
