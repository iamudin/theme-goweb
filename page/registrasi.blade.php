{{web_header()}}
<section class="py-5">
  <div class="container">
    <div class="row ">
      <div class="col-md-4">
        <div class="card shadow-sm">
          <div class="card-body">
            <h3 class="text-center mb-4">Registrasi Akun</h3>
            <form>
              <div class="mb-3">
                <label for="namaInstansi" class="form-label">Nama Instansi / Desa</label>
                <input type="text" class="form-control" id="namaInstansi" required placeholder="Desa / Dinas Kab. Bengkalis">
              </div>
              <div class="mb-3">
                <label for="domain" class="form-label">Nama Domain yang Diajukan</label>
                <input type="text" class="form-control" id="domain" placeholder="contohdesa.desa.id /  dinas.bengkaliskab.go.id" required>
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">No Whatsapp Bisa Dihubungi</label>
                <input type="email" class="form-control" id="email" required>
              </div>


              <button type="submit" class="btn btn-success w-100">Kirim Permohonan</button>
            </form>
            <p class="text-center mt-3"><a href="login.html">Sudah punya akun? Login di sini</a></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
 {{web_footer()}}