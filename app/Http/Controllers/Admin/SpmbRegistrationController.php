<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SpmbRegistration;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SpmbRegistrationController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('search', ''));

        $registrations = $this->filteredQuery($request)
            ->with('major')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'total' => SpmbRegistration::count(),
            'pending' => SpmbRegistration::where('status', SpmbRegistration::STATUS_PENDING)->count(),
            'verified' => SpmbRegistration::where('status', SpmbRegistration::STATUS_VERIFIED)->count(),
            'accepted' => SpmbRegistration::where('status', SpmbRegistration::STATUS_ACCEPTED)->count(),
            'rejected' => SpmbRegistration::where('status', SpmbRegistration::STATUS_REJECTED)->count(),
        ];

        return view('admin.spmb.index', [
            'registrations' => $registrations,
            'counts' => $counts,
            'statusLabels' => SpmbRegistration::statusLabels(),
            'selectedStatus' => in_array($status, SpmbRegistration::STATUSES, true) ? $status : '',
            'search' => $search,
        ]);
    }

    public function update(Request $request, SpmbRegistration $spmb): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(SpmbRegistration::STATUSES)],
        ]);

        $spmb->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.spmb.index')
            ->with('status', "Status pendaftar {$spmb->full_name} ({$spmb->registration_code}) diperbarui menjadi {$spmb->statusLabel()}.");
    }

    public function destroy(SpmbRegistration $spmb): RedirectResponse
    {
        $code = $spmb->registration_code;
        $spmb->delete();

        return redirect()
            ->route('admin.spmb.index')
            ->with('status', "Data pendaftar {$code} berhasil dihapus.");
    }

    public function export(Request $request): StreamedResponse
    {
        $query = $this->filteredQuery($request)->with('major')->latest('id');

        return response()->streamDownload(function () use ($query): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            // UTF-8 BOM so Microsoft Excel detects UTF-8 encoding automatically.
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Kode Pendaftaran',
                'Tanggal Daftar',
                'Nama Lengkap',
                'NISN',
                'Asal Sekolah',
                'Jurusan Pilihan',
                'Gelombang',
                'No. HP Siswa',
                'Nama Orang Tua',
                'No. HP Orang Tua',
                'Alamat',
                'Catatan',
                'Status',
            ], ',', '"', '');

            foreach ($query->cursor() as $registration) {
                fputcsv($handle, [
                    $registration->registration_code,
                    optional($registration->created_at)->format('Y-m-d H:i:s') ?? '',
                    $registration->full_name,
                    $registration->nisn ?? '',
                    $registration->origin_school,
                    $registration->major?->name ?? '-',
                    $registration->wave,
                    $registration->phone,
                    $registration->parent_name,
                    $registration->parent_phone,
                    $registration->address,
                    $registration->notes ?? '',
                    $registration->status,
                ], ',', '"', '');
            }

            fclose($handle);
        }, 'spmb-pendaftar.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function filteredQuery(Request $request): Builder
    {
        $query = SpmbRegistration::query();

        $status = (string) $request->query('status', '');
        if (in_array($status, SpmbRegistration::STATUSES, true)) {
            $query->where('status', $status);
        }

        $search = trim((string) $request->query('search', ''));
        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search): void {
                $like = '%'.$search.'%';
                $builder->where('registration_code', 'like', $like)
                    ->orWhere('full_name', 'like', $like)
                    ->orWhere('nisn', 'like', $like)
                    ->orWhere('origin_school', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('parent_name', 'like', $like)
                    ->orWhere('parent_phone', 'like', $like);
            });
        }

        return $query;
    }
}
