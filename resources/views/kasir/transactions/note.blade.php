<script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.1/qz-tray.js"></script>

<script>

async function printNota() {

    try {

        await qz.websocket.connect();

        const printer = await qz.printers.find("Printer01"); 
        const config = qz.configs.create(printer);

        let data = [];

        data.push('\x1B\x40'); // init printer

        data.push("{{ strtoupper($konfigurasi->nama_toko) }}\n");
        data.push("{{ $konfigurasi->alamat }}\n");
        data.push("Telp {{ $konfigurasi->telp }}\n");

        data.push("--------------------------------\n");

        data.push("No : #{{ $note }}\n");
        data.push("{{ substr($tanggal,0,10) }} / {{ $nama_kasir }}\n");

        data.push("--------------------------------\n");

        @foreach ($produk as $prd)

        data.push(
            formatItem(
                "{{ $prd->product->nama_produk }}",
                "{{ $prd->jumlah }}",
                "{{ $prd->product->harga }}",
                "{{ $prd->jumlah * $prd->product->harga }}"
            )
        );

        @endforeach

        data.push("--------------------------------\n");

        data.push(formatTotal("TOTAL", "{{ $total }}"));
        data.push(formatTotal("TUNAI", "{{ $dibayar }}"));
        data.push(formatTotal("KEMBALI", "{{ $dibayar - $total }}"));

        data.push("--------------------------------\n");
        data.push("      TERIMA KASIH\n\n\n");

        await qz.print(config, data);

        qz.websocket.disconnect();

    } catch (err) {
        alert(err);
    }

}


function formatItem(nama, qty, harga, subtotal){

    let line1 = nama + "\n";

    let left = qty + " x " + harga;

    let right = subtotal;

    let space = 32 - left.length - right.length;

    let line2 = left + " ".repeat(space) + right + "\n";

    return line1 + line2;
}


function formatTotal(label, value){

    let space = 32 - label.length - value.length;

    return label + " ".repeat(space) + value + "\n";
}


window.onload = printNota;

</script>