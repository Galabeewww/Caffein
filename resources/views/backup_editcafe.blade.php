<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
  </head>
  <body>

    {{-- Edit Data --}}

    <div class="container-md mt-5 p-sm-5">
        <div class="row">
            <div class="card mb-5">
                <div class="card-body">
                    <h1 class="mb-5">Edit Data Cafe</h1>
                    <form action="/updatecafe/{{ $data->id }}" method="POST" enctype="multipart/form-data">
                        @csrf
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Nama Cafe</label>
                        <input type="text" name="nama" value="{{ $data->nama }}" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Foto Cafe</label>
                        <input type="file" name="foto_cafe" value="{{ $data->foto_cafe }}" accept="image/*" class="form-control" id="exampleInputEmail1" aria-describedby="emailHel">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="desc" id="exampleFormControlTextarea1" rows="3">{{ $data->desc }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Alamat</label>
                        <input type="text" name="alamat" value="{{ $data->alamat }}" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Kontak</label>
                        <input type="text" name="kontak" value="{{ $data->kontak }}" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Jam Operasional</label>
                        <input type="text" name="jam" value="{{ $data->jam }}" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Foto Menu</label>
                        <input type="file" name="foto_menu" value="{{ $data->foto_menu }}" accept="image/*" class="form-control" id="exampleInputEmail1" aria-describedby="emailHel">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Ulasan</label>
                        <input type="text" name="ulasan" value="{{ $data->ulasan }}" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                    </div>
                        <button type="submit" class="btn btn-success">Ubah</button>
                        <button href="/datacafe" type="submit" class="btn btn-primary">Batalkan</button>
                      </form>
                </div>
              </div>
        </div>
    </div>

    {{-- Edit Data End --}}


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
  </body>
</html>
