<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProdiController extends Controller
{
    public function index()
    {
        $sortable = ['kode_prodi', 'nama_prodi', 'jenjang', 'fakultas', 'kepala_prodi', 'created_at'];
        $sort = in_array(request('sort'), $sortable, true) ? request('sort') : 'created_at';
        $direction = request('direction') === 'asc' ? 'asc' : 'desc';
        $search = request('search');

        $prodis = Prodi::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('kode_prodi', 'like', "%{$search}%")
                        ->orWhere('nama_prodi', 'like', "%{$search}%")
                        ->orWhere('jenjang', 'like', "%{$search}%")
                        ->orWhere('fakultas', 'like', "%{$search}%")
                        ->orWhere('kepala_prodi', 'like', "%{$search}%");
                });
            })
            ->orderBy($sort, $direction)
            ->paginate(15)
            ->withQueryString();

        return view('prodi.index', compact('prodis', 'sort', 'direction', 'search'));
    }

    public function create()
    {
        return view('prodi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        Prodi::create($validated);

        return redirect()
            ->route('prodi.index')
            ->with('success', 'Data prodi berhasil disimpan.');
    }

    public function show(Prodi $prodi)
    {
        return view('prodi.show', compact('prodi'));
    }

    public function edit(Prodi $prodi)
    {
        return view('prodi.edit', compact('prodi'));
    }

    public function update(Request $request, Prodi $prodi)
    {
        $validated = $request->validate($this->rules($prodi));

        $prodi->update($validated);

        return redirect()
            ->route('prodi.index')
            ->with('success', 'Data prodi berhasil diperbarui.');
    }

    public function destroy(Prodi $prodi)
    {
        $prodi->delete();

        return redirect()
            ->route('prodi.index')
            ->with('success', 'Data prodi berhasil dihapus.');
    }

    private function rules(?Prodi $prodi = null): array
    {
        $kodeRule = Rule::unique('prodis', 'kode_prodi');

        if ($prodi) {
            $kodeRule->ignore($prodi->id);
        }

        return [
            'kode_prodi' => ['required', 'string', 'max:20', $kodeRule],
            'nama_prodi' => ['required', 'string', 'max:100'],
            'jenjang' => ['required', 'string', 'max:20'],
            'fakultas' => ['required', 'string', 'max:100'],
            'kepala_prodi' => ['nullable', 'string', 'max:100'],
        ];
    }
}
