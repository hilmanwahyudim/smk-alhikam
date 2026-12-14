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
        'hero_image_path',
        'cbt_url',
        'elearning_url',
        'spmb_title',
        'spmb_wave_1',
        'spmb_wave_2',
        'spmb_wave_3',
        'spmb_requirements',
        'spmb_form_url',
        'spmb_service_hours',
        'spmb_wa_1_name',
        'spmb_wa_1_number',
        'spmb_wa_2_name',
        'spmb_wa_2_number',
        'spmb_brochure_path',
    ];

    protected function casts(): array
    {
        return [
            'founded_year' => 'integer',
        ];
    }

    /**
     * Default SPMB brochure values used when columns are null or empty.
     *
     * @return array<string, string>
     */
    public static function spmbDefaults(): array
    {
        return [
            'spmb_title' => 'SPMB Tahun Ajaran 2027-2028 • Sistem Penerimaan Murid Baru',
            'spmb_wave_1' => "01 Nov 2026 – 31 Jan 2027\nTes Seleksi: 01 Feb 2027 (08.00 WIB)",
            'spmb_wave_2' => "02 Feb – 28 Apr 2027\nTes Seleksi: 28 Apr 2027 (08.00 WIB)",
            'spmb_wave_3' => "29 Apr – 01 Jun 2027\nTes Seleksi: 01 Jun 2027 (08.00 WIB)",
            'spmb_requirements' => 'Formulir Pendaftaran • Fc. Akta Kelahiran • Fc. Kartu Keluarga • Fc. KTP Orang Tua • Fc. Ijazah dilegalisir • Fc. NISN • Fc. Rapor Semester Akhir dilegalisir.',
            'spmb_form_url' => 'https://bit.ly/pendaftaran-smkalhikam',
            'spmb_service_hours' => 'Setiap Hari 08.00 – 16.00 WIB',
            'spmb_wa_1_name' => 'M Taufik H, S.Pd',
            'spmb_wa_1_number' => '0821-1787-2516',
            'spmb_wa_2_name' => 'Amelisa',
            'spmb_wa_2_number' => '0813-1862-7177',
        ];
    }

    /**
     * Return an SPMB field value with clean fallback to brochure defaults when null or blank.
     */
    public function spmbValue(string $key): string
    {
        $value = $this->getAttribute($key);

        if (is_string($value) && trim($value) !== '') {
            return trim($value);
        }

        return static::spmbDefaults()[$key] ?? '';
    }

    /**
     * Return the effective SPMB title with default fallback.
     */
    public function effectiveSpmbTitle(): string
    {
        return $this->spmbValue('spmb_title');
    }

    /**
     * Return the 3 effective SPMB waves with parsed schedule lines.
     *
     * @return array<int, array{label: string, value: string, lines: array<int, string>}>
     */
    public function effectiveSpmbWaves(): array
    {
        return array_map(function (array $wave): array {
            $value = $this->spmbValue($wave['key']);
            $lines = array_values(array_filter(
                array_map('trim', preg_split('/\r\n|\r|\n/', $value) ?: []),
                fn (string $line): bool => $line !== ''
            ));

            return [
                'label' => $wave['label'],
                'value' => $value,
                'lines' => $lines,
            ];
        }, [
            ['key' => 'spmb_wave_1', 'label' => 'Gelombang 1'],
            ['key' => 'spmb_wave_2', 'label' => 'Gelombang 2'],
            ['key' => 'spmb_wave_3', 'label' => 'Gelombang 3'],
        ]);
    }

    /**
     * Return the effective SPMB requirements summary with default fallback.
     */
    public function effectiveSpmbRequirements(): string
    {
        return $this->spmbValue('spmb_requirements');
    }

    /**
     * Return the effective SPMB service hours with default fallback.
     */
    public function effectiveSpmbServiceHours(): string
    {
        return $this->spmbValue('spmb_service_hours');
    }

    /**
     * Return effective SPMB WhatsApp contacts with normalized wa.me links.
     *
     * @return array<int, array{name: string, number: string, digits: string, url: string}>
     */
    public function effectiveSpmbWaContacts(): array
    {
        $message = rawurlencode('Assalamualaikum, saya ingin bertanya informasi '.$this->effectiveSpmbTitle().' '.$this->name.'.');
        $contacts = [
            [
                'name' => $this->spmbValue('spmb_wa_1_name'),
                'number' => $this->spmbValue('spmb_wa_1_number'),
            ],
            [
                'name' => $this->spmbValue('spmb_wa_2_name'),
                'number' => $this->spmbValue('spmb_wa_2_number'),
            ],
        ];

        $resolved = [];
        foreach ($contacts as $contact) {
            $digits = static::normalizeWhatsAppNumber($contact['number']);
            if (! $digits) {
                continue;
            }

            $resolved[] = [
                'name' => $contact['name'],
                'number' => $contact['number'],
                'digits' => $digits,
                'url' => 'https://wa.me/'.$digits.'?text='.$message,
            ];
        }

        return $resolved;
    }

    /**
     * Normalize Indonesian phone/WA numbers to international digits (62...) for wa.me links.
     */
    public static function normalizeWhatsAppNumber(?string $number): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $number);

        if (! is_string($digits) || $digits === '' || ltrim($digits, '0') === '') {
            return null;
        }

        if (str_starts_with($digits, '0062')) {
            $digits = substr($digits, 2);
        } elseif (str_starts_with($digits, '0')) {
            $digits = '62'.ltrim($digits, '0');
        } elseif (! str_starts_with($digits, '62')) {
            $digits = '62'.$digits;
        }

        return $digits;
    }

    /**
     * Return the singleton school settings record or an unsaved default instance.
     */
    public static function current(): self
    {
        return static::query()->first() ?? new static(array_merge([
            'name' => 'SMK AL HIKAM',
            'tagline' => 'Unggul dalam Teknologi, Berakhlak Mulia',
            'founded_year' => 2012,
            'history' => 'SMK AL HIKAM berdiri sebagai lembaga pendidikan kejuruan yang memadukan penguasaan teknologi modern dan nilai-nilai karakter.',
            'vision' => 'Menjadi SMK unggul yang melahirkan lulusan kompeten, adaptif, dan berakhlak mulia.',
            'mission' => "1. Menyelenggarakan pembelajaran berbasis proyek dan industri.\n2. Membentuk karakter disiplin, jujur, dan kolaboratif.\n3. Mengembangkan ekosistem digital untuk pembelajaran dan evaluasi.",
            'cbt_url' => 'https://ujiancbt.smk-alhikam.me',
            'elearning_url' => 'https://elarning.smk-alhikam.me',
        ], static::spmbDefaults()));
    }
}
