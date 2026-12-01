<?php

namespace App\Http\Controllers;

use App\Models\Pdk;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class DataPendudukController extends Controller
{
    private function formOptions(): array
    {
        return [
            'kelamin' => ['Laki-laki', 'Perempuan'],
            'agama' => ['islam', 'keristen', 'hindu', 'budha'],
            'SHDK' => ['kk', 'istri', 'anak', 'orang tua', 'mertua', 'cucu', 'anggota kel lainya'],
            'pekerjaan' => [
                'Belum Bekerja',
                'Tidak Bekerja',
                'Belum Sekolah',
                'Pelajar',
                'Ibu Rumah Tangga',
                'Petani/Pekebun',
                'Buruh Tani/Kebun',
                'Pedagang',
                'Wiraswasta',
                'PNS',
                'POLRI',
                'Lainnya',
            ],
            'pendidikan' => [
                'Belum Sekolah',
                'Tidak Tamat SD',
                'SD',
                'SMP',
                'SLTA',
                'SMA',
                'D1',
                'D3',
                'S1',
            ],
            'status' => ['1', '2'],
        ];
    }

    private function validatedData(Request $request): array
    {
        $options = $this->formOptions();

        return $request->validate([
            'nik' => ['required', 'string', 'max:50'],
            'kk' => ['required', 'string', 'max:50'],
            'nama' => ['required', 'string', 'max:255'],
            'kelamin' => ['required', 'string', Rule::in($options['kelamin'])],
            'tempat_lahir' => ['required', 'string', 'max:255'],
            'tgl_lahir' => ['required', 'date'],
            'alamat' => ['required', 'string', 'max:255'],
            'pekerjaan' => ['required', 'string', Rule::in($options['pekerjaan'])],
            'agama' => ['required', 'string', Rule::in($options['agama'])],
            'pendidikan' => ['required', 'string', Rule::in($options['pendidikan'])],
            'SHDK' => ['required', 'string', Rule::in($options['SHDK'])],
            'status' => ['required', 'string', Rule::in($options['status'])],
        ]);
    }

    public function index(Request $request): Response
    {
        $search = trim((string) $request->input('search', ''));

        $items = Pdk::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nik', 'like', "%{$search}%")
                        ->orWhere('kk', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(5)
            ->withQueryString();

        return Inertia::render('Data_Penduduk/index', [
            'items' => $items,
            'filters' => [
                'search' => $search,
            ],
            'options' => $this->formOptions(),
        ]);
    }


    public function create(): Response
    {
        return Inertia::render('Data_Penduduk/create', [
            'options' => $this->formOptions(),
        ]);
    }

    public function edit(Pdk $pdk): Response
    {
        return Inertia::render('Data_Penduduk/edit', [
            'item' => $pdk,
            'options' => $this->formOptions(),
        ]);
    }


    public function store(Request $request)
    {
        $validated = $this->validatedData($request);

        Pdk::create($validated);

        return redirect()
            ->route('data-penduduk.index')
            ->with('success', 'Data penduduk baru berhasil ditambahkan.');
    }

    public function update(Request $request, Pdk $pdk)
    {
        $validated = $this->validatedData($request);

        $pdk->update($validated);

        return redirect()
            ->route('data-penduduk.index')
            ->with('success', 'Data penduduk berhasil diperbarui.');
    }

    public function destroy(Pdk $pdk)
    {
        $pdk->delete();

        return redirect()->back()->with('success', 'Data penduduk berhasil dihapus.');
    }

/// buat chart ke dasboard

    private function categoryStats(string $column): array
    {
        $allowedColumns = ['pekerjaan', 'pendidikan', 'SHDK', 'kelamin', 'agama'];

        if (! in_array($column, $allowedColumns, true)) {
            return [];
        }

        $statsRows = Pdk::query()
            ->selectRaw("`{$column}` as label, COUNT(*) as total")
            ->groupBy($column)
            ->orderByDesc('total')
            ->get();

        $grandTotal = max(1, (int) $statsRows->sum('total'));

        return $statsRows->map(function ($row) use ($grandTotal) {
            return [
                'label' => $row->label ?: 'Tidak Diisi',
                'total' => (int) $row->total,
                'percent' => round(((int) $row->total / $grandTotal) * 100),
            ];
        })->values()->all();
    }

    public function dashboard(): Response
    {
        $criteriaMap = [
            'pekerjaan' => 'Sebaran Penduduk per Pekerjaan',
            'pendidikan' => 'Sebaran Penduduk per Pendidikan',
            'SHDK' => 'Sebaran Penduduk per SHDK',
            'kelamin' => 'Sebaran Penduduk per Jenis Kelamin',
            'agama' => 'Sebaran Penduduk per Agama',
        ];

        $charts = [];
        foreach (array_keys($criteriaMap) as $column) {
            $charts[$column] = $this->categoryStats($column);
        }

        return Inertia::render('Dashboard', [
            'charts' => $charts,
            'criteriaOptions' => [
                ['value' => 'pekerjaan', 'label' => 'Pekerjaan'],
                ['value' => 'pendidikan', 'label' => 'Pendidikan'],
                ['value' => 'SHDK', 'label' => 'SHDK'],
                ['value' => 'kelamin', 'label' => 'Jenis Kelamin'],
                ['value' => 'agama', 'label' => 'Agama'],
            ],
            'criteriaTitles' => $criteriaMap,
            'summary' => [
                'totalPenduduk' => Pdk::count(),
                'totalKk' => Pdk::whereNotNull('kk')->where('kk', '!=', '')->distinct('kk')->count('kk'),
                'totalAktif' => Pdk::where('status', '1')->count(),
            ],
        ]);
    }

}
