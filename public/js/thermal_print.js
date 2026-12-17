(function () {
  const ESC = 0x1b;
  const enc = new TextEncoder();
  const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

  // Service umum pada printer termal BLE
  const BLE_SERVICES = [
    '000018f0-0000-1000-8000-00805f9b34fb',
    '0000ff00-0000-1000-8000-00805f9b34fb',
    '0000ffe0-0000-1000-8000-00805f9b34fb',
    'e7810a71-73ae-499d-8c15-faa9aef0c3f2',
    '49535343-fe7d-4ae5-8fa9-9fafd205e455',
  ];

  const conn = { type: null, characteristic: null, port: null };
  let status = null;

  /* ---------- Helper teks ---------- */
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

  function keEscPos(lines) {
    const out = [ESC, 0x40];
    lines.forEach(({ t, tengah, tebal }) => {
      out.push(ESC, 0x61, tengah ? 1 : 0, ESC, 0x45, tebal ? 1 : 0, ...enc.encode(t + '\n'));
    });
    out.push(ESC, 0x64, 4);
    return Uint8Array.from(out);
  }

  /* ---------- Koneksi ---------- */
  async function connectBluetooth() {
    const device = await navigator.bluetooth.requestDevice({
      acceptAllDevices: true,
      optionalServices: BLE_SERVICES,
    });
    device.addEventListener('gattserverdisconnected', () => {
      conn.type = null;
      say('Printer terputus. Hubungkan lagi.');
    });
    const server = await device.gatt.connect();
    for (const s of await server.getPrimaryServices()) {
      const c = (await s.getCharacteristics())
        .find((x) => x.properties.write || x.properties.writeWithoutResponse);
      if (c) {
        conn.type = 'ble'; conn.characteristic = c;
        return device.name || 'Printer Bluetooth';
      }
    }
    throw new Error('Printer ini tidak bisa dipakai lewat Bluetooth browser.');
  }

  async function openPort(port) {
    try { await port.open({ baudRate: 9600 }); } catch (e) { if (!port.writable) throw e; }
    conn.type = 'serial'; conn.port = port;
  }

  async function connectSerial() {
    await openPort(await navigator.serial.requestPort());
    return 'Printer USB/Serial';
  }

  /* ---------- Kirim ke printer ---------- */
  async function send(bytes) {
    if (conn.type === 'ble') {
      const c = conn.characteristic;
      for (let i = 0; i < bytes.length; i += 20) {
        const part = bytes.slice(i, i + 20);
        if (c.properties.writeWithoutResponse) await c.writeValueWithoutResponse(part);
        else await c.writeValue(part);
        await sleep(15);
      }
    } else {
      const writer = conn.port.writable.getWriter();
      try { await writer.write(bytes); } finally { writer.releaseLock(); }
    }
  }

  /* ---------- UI ---------- */
  const say = (m) => {
    if (!status) return;
    status.textContent = m;
    status.classList.toggle('is-on', Boolean(conn.type));
  };

  window.ThermalPrint = {
    init({ data, dataUrl }) {
      const $ = (id) => document.getElementById(id);
      const struk = $('struk'), pilih = $('selCols'), ble = $('btnBle'), usb = $('btnSerial');
      status = $('printerStatus');
      const cols = () => Number(pilih ? pilih.value : 32);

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

      $('btnCetak').addEventListener('click', async () => {
          if (!conn.type) {
            const bisaPrinter = pilih && ('serial' in navigator || 'bluetooth' in navigator);
            return bisaPrinter ? say('Hubungkan printer dulu.') : window.print();
          }        try {
          say('Mencetak...');
          const res = await fetch(dataUrl, { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
          if (!res.ok) throw new Error('Gagal mengambil data nota (' + res.status + ')');
          await send(keEscPos(susunStruk(await res.json(), cols())));
          say('Selesai dicetak.');
        } catch (e) {
          say('Gagal: ' + e.message);
        }
      });

      const pasang = (btn, didukung, sambung, pesan) => {
        if (!btn) return;
        if (!didukung) { btn.disabled = true; btn.textContent = pesan; return; }
        btn.addEventListener('click', async () => {
          try { const nama = await sambung(); say('Terhubung: ' + nama); } catch (e) { say('Gagal: ' + e.message); }
        });
      };
      pasang(ble, 'bluetooth' in navigator, connectBluetooth, 'Bluetooth: pakai Chrome/Edge');
      pasang(usb, 'serial' in navigator, connectSerial, 'USB: browser tidak mendukung');

      // Sambung otomatis ke printer USB/Serial yang pernah diizinkan
      if (usb && 'serial' in navigator) {
        navigator.serial.getPorts().then(async (ports) => {
          if (ports.length) { await openPort(ports[0]); say('Terhubung: Printer USB/Serial'); }
        }).catch(() => {});
      }
    },
  };
})();
