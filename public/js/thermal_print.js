(function () {
  const clean = (s) =>
    String(s ?? '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^\x20-\x7E\n]/g, '?');

  const rupiah = (n) => 'Rp ' + String(n).replace(/\B(?=(\d{3})+(?!\d))/g, '.');

  // Pecah teks panjang agar tidak melewati lebar kertas
  function potong(s, cols) {
    const hasil = [];
    while (s.length > cols) {
      let i = s.lastIndexOf(' ', cols);
      if (i <= 0) i = cols;
      hasil.push(s.slice(0, i));
      s = s.slice(i).trim();
    }
    return hasil.concat(s);
  }

  /* ---------- Susun struk: dipakai pratinjau dan printer ---------- */
  function susunStruk(d, cols) {
    const garis = { t: '-'.repeat(cols) };
    const tengah = (s, tebal) => potong(clean(s), cols).map((t) => ({ t, tengah: true, tebal }));
    const baris = (l, r, tebal) => {
      r = clean(r);
      const teks = l.length + r.length < cols
        ? [l + r.padStart(cols - l.length)]
        : [l, ...potong(r, cols).map((x) => x.padStart(cols))];
      return teks.map((t) => ({ t, tebal }));
    };
    return [
      ...tengah(d.instansi, true), ...tengah('BUKTI TRANSAKSI'), garis,
      ...baris('Tanggal', d.tanggal), ...baris('Kode', d.kode), ...baris('Nama', d.nama),
      ...baris('NIS', d.nis), ...baris('Jenis', d.jenis), garis,
      ...baris('Nominal', rupiah(d.nominal), true), ...baris('Saldo', rupiah(d.saldo)), garis,
      ...tengah('Terima kasih'),
    ];
  }

  window.ThermalPrint = {
    init({ data, cetakUrl, token }) {
      const $ = (id) => document.getElementById(id);
      const struk = $('struk'), pilih = $('selCols'), status = $('printerStatus'), tombol = $('btnCetak');
      const cols = () => Number(pilih ? pilih.value : 32);
      const say = (m, ok) => {
        status.textContent = m;
        status.classList.toggle('is-on', Boolean(ok));
      };

      const tampilkan = () => struk.replaceChildren(...susunStruk(data, cols()).map((l) => {
        const el = document.createElement('div');
        el.textContent = l.t;
        el.className = [l.tengah && 'tengah', l.tebal && 'tebal'].filter(Boolean).join(' ');
        return el;
      }));

      if (pilih) {
        const simpan = localStorage.getItem('thermal_cols');
        if (simpan) pilih.value = simpan;
        pilih.addEventListener('change', () => { localStorage.setItem('thermal_cols', pilih.value); tampilkan(); });
      }
      tampilkan();

      tombol.addEventListener('click', async () => {
        if (!cetakUrl) return window.print(); // siswa: cetak lewat browser
        tombol.disabled = true;
        say('Mencetak...');
        try {
          const res = await fetch(cetakUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': token },
            body: JSON.stringify({ cols: cols() }),
          });
          const hasil = await res.json().catch(() => ({}));
          if (!res.ok) throw new Error(res.status === 419 ? 'Sesi habis, muat ulang halaman.' : hasil.message || 'Kesalahan ' + res.status);
          say(hasil.message, true);
        } catch (e) {
          say('Gagal: ' + e.message);
        }
        tombol.disabled = false;
      });
    },
  };
})();
