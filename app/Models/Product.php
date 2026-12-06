<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode_barang', 'nama_barang', 'harga', 'stok'])]
class Product extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'stok' => 'integer',
        ];
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Hasilkan kode barang otomatis berikutnya, misal BRG-009.
     */
    public static function generateNextKode(): string
    {
        $maxNumber = static::query()
            ->where('kode_barang', 'like', 'BRG-%')
            ->pluck('kode_barang')
            ->map(function (string $kode): int {
                if (preg_match('/^BRG-(\d+)$/', $kode, $matches)) {
                    return (int) $matches[1];
                }

                return 0;
            })
            ->max() ?? 0;

        $next = $maxNumber + 1;

        do {
            $candidate = 'BRG-'.str_pad((string) $next, 3, '0', STR_PAD_LEFT);
            $next++;
        } while (static::where('kode_barang', $candidate)->exists());

        return $candidate;
    }
}
