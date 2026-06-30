<html>
    <head>
        <title>Daftar SPK</title>
        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    </head>
    <body>
        @if (session('status_success'))
            <div class="alert alert-success">
                {{ session('status_success') }}
            </div>
        @endif
        @if (session('status_error'))
            <div class="alert alert-danger">
                {{ session('status_error') }}
            </div>
        @endif

        <h4>Jumlah SPK Per Status</h4>
        @foreach($dashboardSpk as $d)
            <table class="table text-center table-striped">
                <tr>
                    <td>{{ $d->status }}</td>
                    <td>{{ $d->jumlah }}</td>
                </tr>
            </table>
        @endforeach

        <a href="{{ route('spk.create') }}" class="btn btn-success mb-3">Tambah SPK</a>
        <h4>Daftar SPK</h4>
        <table width="100%" border="1" class="table table-bordered">
            <tr>
                <td>No</td>
                <td>Nomor SPK</td>
                <td>Nama Pelanggan</td>
                <td>Nama Kain</td>
                <td>Jumlah</td>
                <td>Status</td>
                <td>Aksi</td>
            </tr>
            @php $no = 1 @endphp
            @foreach($list as $l)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $l->no_spk }}</td>
                    <td>{{ $l->nama_pelanggan }}</td>
                    <td>{{ $l->nama_kain }}</td>
                    <td>{{ $l->jumlah }}</td>
                    <td>{{ $l->status }}</td>
                    <td>
                        @if($l->status != 'SELESAI')
                            <button class="btn btn-xs btn-warning" type="button" onclick="ubahStatus({{$l->id}})">Ubah Status</button>
                        @endif
                        <button class="btn btn-xs btn-danger" type="button" onclick="deleteData({{$l->id}})">Hapus</button>
                    </td>
                </tr>
            @endforeach
        </table>
        <form action="{{ route("spk.delete") }}" id="form-delete" method="post">
            @csrf
            @method('DELETE')
            <input type="hidden" name="id" id="delete-id">
        </form>
        <form action="{{ route("spk.ubahStatus") }}" id="form-ubahStatus" method="post">
            @csrf
            <input type="hidden" name="id" id="ubahStatus-id">
        </form>
        <script type="text/javascript">
            function deleteData(id)
            {
                if (confirm("apakah anda yakin akan menghapus data")) {
                    document.getElementById("delete-id").value = id;
                    document.querySelector('#form-delete').submit()
                }
            }
            function ubahStatus(id)
            {
                if (confirm("apakah anda yakin mengubah status")) {
                    document.getElementById("ubahStatus-id").value = id;
                    document.querySelector('#form-ubahStatus').submit()
                }
            }
        </script>
    </body>
</html>
