<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolSetting extends Model
{
    protected $fillable = [
        'name',
        'tagline',
        'founded_year',
        'history',
        'vision',
        'mission',
        'address',
        'phone',
        'email',
        'logo_path',
        'cbt_url',
        'elearning_url',
    ];

    protected function casts(): array
    {
        return [
            'founded_year' => 'integer',
        ];
    }

    /**
     * Return the singleton school settings record or an unsaved default instance.
     */
    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'name' => 'SMK AL HIKAM',
            'tagline' => 'Unggul dalam Teknologi, Berakhlak Mulia',
            'founded_year' => 2012,
            'history' => 'SMK AL HIKAM berdiri sebagai lembaga pendidikan kejuruan yang memadukan penguasaan teknologi modern dan nilai-nilai karakter.',
            'vision' => 'Menjadi SMK unggul yang melahirkan lulusan kompeten, adaptif, dan berakhlak mulia.',
            'mission' => "1. Menyelenggarakan pembelajaran berbasis proyek dan industri.\n2. Membentuk karakter disiplin, jujur, dan kolaboratif.\n3. Mengembangkan ekosistem digital untuk pembelajaran dan evaluasi.",
            'cbt_url' => 'https://ujiancbt.smk-alhikam.me',
            'elearning_url' => 'https://elarning.smk-alhikam.me',
        ]);
    }
}
