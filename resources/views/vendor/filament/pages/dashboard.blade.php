<x-filament::page>
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-2">
     <a href="{{ route('filament.resources.dosens.index') }}">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold">Jumlah Dosen</h2>
            <p class="text-3xl">{{ \App\Models\Dosen::count() }}</p>
        </div>

    <a href="{{ route('filament.resources.mahasiswas.index') }}">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold">Jumlah Mahasiswa</h2>
            <p class="text-3xl">{{ \App\Models\Mahasiswa::count() }}</p>
        </div>
        
    <a href="{{ route('filament.resources.mata-kuliahs.index') }}">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold">Mata Kuliah</h2>
            <p class="text-3xl">{{ \App\Models\Jadwal::count() }}</p>
        </div>
    <a href="{{ route('filament.resources.k-r-s.index') }}">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold">Jumlah KRS</h2>
            <p class="text-3xl">{{ \App\Models\KRS::count() }}</p>
        </div>
    </div>
</x-filament::page>
