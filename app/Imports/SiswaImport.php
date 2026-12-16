<?php
namespace App\Imports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;

class SiswaImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    public function model(array $row): \Illuminate\Database\Eloquent\Model|array|null
    {
        return new Siswa([
            'nis' => $row['nis'],
            'nama' => $row['nama'],
            'jurusan' => $row['jurusan'],
        ]);
    }

    public function rules(): array
    {
        return [
            'nis' => 'required|max:18|distinct|unique:siswa,nis',
            'nama' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
        ];
    }
}
?>