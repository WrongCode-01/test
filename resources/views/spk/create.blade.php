<html>
    <head>
        <title>Buat SPK</title>
        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    </head>
    <body class="px-5 py-5">
    <form action="{{ route("spk.store") }}" method="post">
        <div class="form-group">
            <label for="">No SPK</label>
            <input type="text" name="no_spk" class="form-control" readonly value="{{ $noSPK }}">
        </div>
        <div class="form-group">
            <label for="">Nama Pelanggan</label>
            <input type="text" placeholder="Nama Pelanggan" name="nama_pelanggan" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="">Nama Kain</label>
            <select name="nama_kain" id="" class="form-control" required>
                <option value="" disabled selected>-- Pilih Nama Kain --</option>
                @foreach($kain as $k)
                    <option value="{{ $k->kode }}">{{ $k->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="">Status</label>
            <select name="status" id="" class="form-control" required>
                <option value="" disabled selected>-- Pilih Status --</option>
                @foreach($status as $s)
                    <option value="{{ $s->kode }}">{{ $s->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="">Jumlah</label>
            <input type="number" placeholder="Jumlah" name="jumlah" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route("spk.index") }}" class="btn btn-warning">Kembali</a>
    </form>
    </body>
</html>
