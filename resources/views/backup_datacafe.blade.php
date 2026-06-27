<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Cafe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
  <body>

    {{-- Admin --}}

    <div class="container-md mt-5">
        <h1>Data Cafe</h1>
        <a href="/tambahcafe" class="btn btn-success mt-5 mb-3">Tambah Data</a>
        <table class="table mb-5">
            <thead>
              <tr>
                <th scope="col">#</th>
                <th scope="col">Nama</th>
                <th scope="col">Gambar</th>
                <th scope="col">Deskripsi</th>
                <th scope="col">Alamat</th>
                <th scope="col">Kontak</th>
                <th scope="col">Operasional</th>
                <th scope="col">Menu</th>
                <th scope="col">Ulasan</th>
                <th scope="col"></th>
              </tr>
            </thead>
            <tbody class="table-group-divider">
                @php
                    $no =1;
                @endphp
                @foreach ($data as $index => $datacafe)
                <tr>
                    <th scope="row">{{ $index + $data->firstItem() }}</th>
                    <td>{{ $datacafe->nama }}</td>
                    <td> <img src="{{ asset('foto_cafe/'.$datacafe->foto_cafe) }}" alt="" width="50px" height="50px" style="object-fit: cover;"></td>
                    <td>{{ $datacafe->desc }}</td>
                    <td>{{ $datacafe->alamat }}</td>
                    <td>{{ $datacafe->kontak }}</td>
                    <td>{{ $datacafe->jam }}</td>
                    <td><img src="{{ asset('foto_menu/'.$datacafe->foto_menu) }}" alt="" width="50px" height="50px" style="object-fit: cover;"></td>
                    <td>{{ $datacafe->ulasan }}</td>
                    <td>
                        <a href="/tampilcafe/{{ $datacafe->id }}" class="btn btn-success"><i class="bi bi-pen"></i></a>
                        <a href="#" type="button" class="btn btn-danger delete " data-id="{{ $datacafe->id }}" data-name="{{ $datacafe->nama }}"><i class="bi bi-trash3"></i></a>
                    </td>
                </tr>
                @endforeach
            </tbody>
          </table>
          <div class="d-flex justify-content-center mt-5">
            {{  $data->links() }}
        </div>
    </div>

    {{-- Admin End --}}

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  </body>
  <script>
    $('.delete').click(function(){
        var cafeid = $(this).attr('data-id');
        var cafenama = $(this).attr('data-name');
        Swal.fire({
            title: 'Kamu Yakin?',
            text: "Akan menghapus data "+cafenama+" ",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Delete'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location = "/hapuscafe/"+cafeid+""
                Swal.fire(
                'Terhapus',
                'Data anda telah dihapus.',
                'success'
                )
            } else {
                Swal.fire('Data tidak jadi dihapus')
            }
        });
    });
  </script>

  <script>
    @if (Session::has('success'))
    toastr.success("{{ Session::get('success') }}")
    @endif
  </script>


</html>
