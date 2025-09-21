<h3><i class="bi bi-globe"></i> Aplikasi Pusat</h3>
        <p>Berikut adalah SPBE yang ada di pusat</p>
<div class="row">
    @foreach(query()->index_by_category('link','aplikasi-pusat') as $row)
    <div class="col-3 text-center">
        <figure>
            <img src="{{ $row->thumbnail }}" alt="" height="100">
            <figcaption class="text-primary"><a href="{{ url($row->url) }}" class="">{{ $row->title }}</a></figcaption>
        </figure>
    </div>
    @endforeach
</div>
