<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Siswa;
use App\Models\Rekening;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Gate;

class TransaksiController extends Controller
{
    // Printer struk USB yang tercolok di komputer server
    private const PRINTER = '/dev/usb/lp0';

    private function efekSaldo(string $jenis, $nominal)
    {
        return $jenis === 'setor' ? $nominal : -$nominal;
    }

    public function transaksi()
    {
        $admin = Auth::guard('admin')->user();
        $petugas = Auth::guard('petugas')->user();
        $transaksi = Transaksi::with('rekening.siswa', 'petugas', 'admin')->latest()->get();

        return view('data.data_transaksi', compact('transaksi', 'petugas', 'admin'));
    }

    public function Sl()
    {
        foreach (['admin', 'petugas', 'nasabah'] as $guard) {
            if (Auth::guard($guard)->check()) {
                return Auth::guard($guard)->user();
            }
        }
        return null;
    }


    public function sistras()
    {
        $nasabah = Auth::guard('nasabah')->user();
        $transaksi = Transaksi::with('rekening.siswa')
            ->where('id_rekening', $nasabah->id_rekening)
            ->latest()
            ->get();

        return view('nasabah.transaksi', compact('transaksi', 'nasabah'));
    }

    public function input()
    {
        $admin = Auth::guard('admin')->user();
        $petugas = Auth::guard('petugas')->user();
        $rekening = Rekening::with('siswa')->orderBy('id_rekening')->get();

        return view('input.input_transaksi', compact('admin', 'petugas', 'rekening'));
    }

    public function cariNis(Request $request)
    {
        $keyword = addcslashes((string) $request->query('q'), '%_\\');

        $siswa = Siswa::whereHas('rekening')
            ->with('rekening')
            ->where('nis', 'like', $keyword . '%')
            ->select('id_siswa', 'nis', 'nama')
            ->limit(10)
            ->get()
            ->map(function ($s) {
                return [
                    'id_rekening' => $s->rekening->id_rekening,
                    'nis'         => $s->nis,
                    'nama'        => $s->nama,
                    'saldo'       => $s->rekening->saldo,
                ];
            });

        return response()->json($siswa);
    }

    public function push(Request $request)
    {
        $request->validate([
            'id_rekening'     => 'required|exists:rekening,id_rekening',
            'jenis_transaksi' => 'required|in:setor,tarik',
            'nominal'         => 'required|numeric|min:1',
        ]);

        $transaksi = DB::transaction(function () use ($request) {
            $rekening = Rekening::lockForUpdate()->findOrFail($request->id_rekening);

            $saldoBaru = $rekening->saldo + $this->efekSaldo($request->jenis_transaksi, $request->nominal);

            if ($saldoBaru < 0) {
                throw ValidationException::withMessages([
                    'nominal' => 'Saldo tidak cukup untuk penarikan',
                ]);
            }

            $rekening->saldo = $saldoBaru;
            $rekening->save();

            return Transaksi::create($request->only('id_rekening', 'jenis_transaksi', 'nominal') + [
                'id_admin' => Auth::guard('admin')->id(),
                'id_user_petugas'   => Auth::guard('petugas')->id(),
                'tanggal_transaksi' => now()->toDateString(),
            ]);
        });

        return redirect()->route('riwayat.print', $transaksi->kode_transaksi)
            ->with('success', 'Transaksi berhasil ditambahkan');
    }
    
    public function print($kode_transaksi)
    {
        $admin = Auth::guard('admin')->user();
        $petugas = Auth::guard('petugas')->user();
        $transaksi = Transaksi::with('rekening.siswa')
            ->where('kode_transaksi', $kode_transaksi)
            ->firstOrFail();
        Gate::forUser($this->Sl())->authorize('view', $transaksi);
        $struk = $this->dataStruk($transaksi);
        return view('riwayat.print_riwayat', compact('transaksi', 'admin', 'petugas', 'struk'));
    }

    public function edit($id_transaksi)
    {
        $transaksi = Transaksi::with('rekening')->findOrFail($id_transaksi);

        return view('edit.edit_trasaksi', compact('transaksi'));
    }

    public function update(Request $request, $id_transaksi)
    {
        $request->validate([
            'tanggal_transaksi' => 'required|string|max:255',
            'jenis_transaksi'   => 'required|in:setor,tarik',
            'nominal'           => 'required|numeric|min:1',
        ]);

        DB::transaction(function () use ($request, $id_transaksi) {
            $transaksi = Transaksi::lockForUpdate()->findOrFail($id_transaksi);
            $rekening  = Rekening::lockForUpdate()->findOrFail($transaksi->id_rekening);

            $saldoBaru = $rekening->saldo
                - $this->efekSaldo($transaksi->jenis_transaksi, $transaksi->nominal)
                + $this->efekSaldo($request->jenis_transaksi, $request->nominal);

            if ($saldoBaru < 0) {
                throw ValidationException::withMessages([
                    'nominal' => 'Perubahan ini membuat saldo rekening menjadi minus',
                ]);
            }

            $rekening->saldo = $saldoBaru;
            $rekening->save();

            $transaksi->update($request->only('tanggal_transaksi', 'jenis_transaksi', 'nominal') + [
                'id_admin' => Auth::guard('admin')->id(),
            ]);
        });

        return redirect()->route('data.data_transaksi')->with('success', 'Transaksi berhasil diperbarui');
    }

    public function remove($id_transaksi)
    {
        DB::transaction(function () use ($id_transaksi) {
            $transaksi = Transaksi::lockForUpdate()->findOrFail($id_transaksi);
            $rekening  = Rekening::lockForUpdate()->findOrFail($transaksi->id_rekening);

            $saldoBaru = $rekening->saldo - $this->efekSaldo($transaksi->jenis_transaksi, $transaksi->nominal);

            if ($saldoBaru < 0) {
                throw ValidationException::withMessages([
                    'nominal' => 'Transaksi tidak bisa dihapus karena saldo rekening akan menjadi minus',
                ]);
            }

            $rekening->saldo = $saldoBaru;
            $rekening->save();

            $transaksi->delete();
        });

        return redirect()->route('data.data_transaksi')->with('success', 'Transaksi berhasil dihapus');
    }
    public function cetak(Request $request, $kode_transaksi)
    {
        $transaksi = Transaksi::with('rekening.siswa')
            ->where('kode_transaksi', $kode_transaksi)
            ->firstOrFail();

        Gate::forUser($this->Sl())->authorize('view', $transaksi);

        $cols = (int) $request->input('cols', 32);
        $cols = in_array($cols, [24, 32, 42, 48], true) ? $cols : 32;

        $printer = file_exists(self::PRINTER) ? @fopen(self::PRINTER, 'wb') : false;
        if (!$printer) {
            return response()->json(['message' => 'Printer tidak bisa dibuka. Cek daya, kabel USB, dan izin grup lp.'], 500);
        }

        $struk = $this->susunEscPos($this->dataStruk($transaksi), $cols);
        $terkirim = fwrite($printer, $struk);
        fclose($printer);

        if ($terkirim !== strlen($struk)) {
            return response()->json(['message' => 'Struk gagal terkirim ke printer.'], 500);
        }

        return response()->json(['message' => 'Struk sudah dikirim ke printer.']);
    }

    private function susunEscPos(array $d, int $cols): string
    {
        $bersih = fn ($s) => \Illuminate\Support\Str::ascii((string) $s);
        $bungkus = fn ($s) => explode("\n", wordwrap($bersih($s), $cols, "\n", true));
        $rupiah = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
        // ESC a = rata (0 kiri, 1 tengah), ESC E = tebal
        $tulis = fn (array $teks, int $rata = 0, int $tebal = 0) =>
            "\x1ba" . chr($rata) . "\x1bE" . chr($tebal) . implode("\n", $teks) . "\n";
        $baris = function (string $label, $nilai, int $tebal = 0) use ($cols, $bersih, $bungkus, $tulis) {
            $nilai = $bersih($nilai);
            $teks = strlen($label) + strlen($nilai) < $cols
                ? [$label . str_pad($nilai, $cols - strlen($label), ' ', STR_PAD_LEFT)]
                : [$label, ...array_map(fn ($x) => str_pad($x, $cols, ' ', STR_PAD_LEFT), $bungkus($nilai))];

            return $tulis($teks, 0, $tebal);
        };
        $garis = $tulis([str_repeat('-', $cols)]);

        return "\x1b@"
            . $tulis($bungkus($d['instansi']), 1, 1)
            . $tulis(['BUKTI TRANSAKSI'], 1)
            . $garis
            . $baris('Tanggal', $d['tanggal']) . $baris('Kode', $d['kode'])
            . $baris('Nama', $d['nama']) . $baris('NIS', $d['nis']) . $baris('Jenis', $d['jenis'])
            . $garis
            . $baris('Nominal', $rupiah($d['nominal']), 1) . $baris('Saldo', $rupiah($d['saldo']))
            . $garis
            . $tulis(['Terima kasih'], 1)
            . "\x1bd\x04";
    }

    private function dataStruk(Transaksi $transaksi): array
    {
        return [
            'instansi'  => config('app.name'),
            'kode'      => $transaksi->kode_transaksi,
            'tanggal'   => $transaksi->created_at->format('d-m-Y'),
            'nama'      => $transaksi->rekening->siswa->nama ?? '-',
            'nis'       => $transaksi->rekening->siswa->nis ?? '-',
            'jenis'     => ucfirst($transaksi->jenis_transaksi),
            'nominal'   => (int) $transaksi->nominal,
            'saldo'     => (int) $transaksi->rekening->saldo,
        ];
    }
}