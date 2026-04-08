@extends('layout.main')

@section ('name')
<h3>Edit Nilai {{ $siswa->nama_siswa }}</h3>
@endsection

@section('content')
@if (session('error'))
<p class="text-danger">{{ session('error') }}</p>
@endif

<form action="/nilai-raport/update/{{ $nilai->id }}" class="form" method="post">
    @method('put')
    @csrf

    <table>
        <tr class="position">
            <td>
                <label for="siswa_id">Nama Siswa:</label>
            </td>
            <td>
                <input value="{{ $siswa->id }}" type="hidden" name="siswa_id" id="siswa_id" step="0.01" required>
                <input value="{{ $siswa->nama_siswa }}" type="text" step="0.01" readonly>
            </td>
        </tr>

        <tr class="position">
            <td>
                <label for="matematika">Matematika:</label>
            </td>
            <td>
                <input type="number" name="matematika" value="{{ $nilai->matematika }}" id="matematika" step="0.01" min="0" max="100" required>
            </td>
        </tr>

        <tr class="position">
            <td>
                <label for="indonesia">Indonesia:</label>
            </td>
            <td>
                <input type="number" name="indonesia" value="{{ $nilai->indonesia }}" id="matematika" step="0.01" min="0" max="100" required>
            </td>
        </tr>

        <tr class="position">
            <td>
                <label for="inggris">Inggris:</label>
            </td>
            <td>
                <input type="number" name="inggris" value="{{ $nilai->inggris }}" id="inggris" step="0.01" min="0" max="100" required>
            </td>
        </tr>

        <tr class="position">
            <td>
                <label for="kejuruan">Kejuruan:</label>
            </td>
            <td>
                <input type="number" name="kejuruan" value="{{ $nilai->kejuruan }}" id="kejuruan" step="0.01" min="0" max="100" required>
            </td>
        </tr>

        <tr class="position">
            <td>
                <label for="pilihan">Pilihan:</label>
            </td>
            <td>
                <input type="number" name="pilihan" value="{{ $nilai->pilihan }}" id="pilihan" step="0.01" min="0" max="100" required>
            </td>
        </tr>
    </table>
    <button class="button-submit" type="submit">Simpan</button>
</form>
@endsection