<section id="contact" class="mt-0 pt-4">
    <div class="container">

        <div class="row">
            <!-- Konten Utama Berita -->
            <div class="col-md-8 text-left">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-light p-3 rounded">
                        <li class="breadcrumb-item">
                            <a href="#" class="text-decoration-none text-primary">
                                <i class="fa fa-home me-1"></i> Beranda
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="#" class="text-decoration-none text-primary">
                                Berita
                            </a>
                        </li>
                        @if($category = $detail->category)
                        <li class="breadcrumb-item active" aria-current="page">
                           {{ $category->name }}
                        </li>
                        @endif
                    </ol>
                </nav>
                <div style="display: flex; align-items: top; margin-bottom: auto;">
                    <div style="border:3px dotted #F2CD01;background: #31318C; border-radius: 10px; text-align: center; margin-right: 10px; min-width: 65px; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 10px 5px;">
                      <div style="font-size: 1.2em; font-weight: bold; color: #F2CD01;">01</div>
                      <div style="font-size: 0.6em; text-transform: uppercase; color: #F2CD01;">JAN 2025</div>
                    </div>
                    <h1  style="font-size: 1.3em; color: #31318C;"> {{ $detail->title }}<br>
                    <small style="font-size:small" class="text-muted">Oleh : {{ $detail->user->name }}</small>
                </h1>
                  </div>

                <div class="card mb-4 mt-3">
                    @if($detail->media) <img src="{{ $detail->thumbnail }}" class="card-img-top" > @endif
                    <div class="card-body">
                       {!! $detail->content !!}
                       {{ share_button() }}

                    </div>
                </div>
            </div>

            <!-- Sidebar Berita Populer -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Berita Populer</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <a href="#" class="text-decoration-none">Berita Populer 1</a>
                        </li>
                        <li class="list-group-item">
                            <a href="#" class="text-decoration-none">Berita Populer 2</a>
                        </li>
                        <li class="list-group-item">
                            <a href="#" class="text-decoration-none">Berita Populer 3</a>
                        </li>
                        <li class="list-group-item">
                            <a href="#" class="text-decoration-none">Berita Populer 4</a>
                        </li>
                        <li class="list-group-item">
                            <a href="#" class="text-decoration-none">Berita Populer 5</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>