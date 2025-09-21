<main class="container">
@php
    $detail_provinsi = Cache::remember($detail->id,18000,function()use($detail){
        $l['kabupaten'] = $detail->childs->count();
        $l['kecamatan'] = $detail->childs->sum(function($child) { return $child->childs->count(); });
        $l['kelurahan'] = $detail->childs->sum(function($child) { return $child->childs->sum(function($child){ return $child->childs->count();}); });
        $l['list_kab'] = [];
        foreach($detail->childs as $row){
            $a['title'] =  $row->title;
            $a['url'] =  $row->url;
            $a['field'] =  $row->data_field;
            $a['kecamatan'] =  $row->childs->count();
            $a['kelurahan'] =  $row->childs->sum(function($child) { return $child->childs->count(); });
            $l['list_kab'][] = $a;
        }
    return json_decode(json_encode($l));
    });
    @endphp
  <div class="row g-5">
    <div class="col-md-8">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/"> <i class="bi bi-house"></i> Beranda</a></li>
              <li class="breadcrumb-item active" aria-current="page">{{$detail->title}}</li>
            </ol>
          </nav>

      <article class="blog-post">
        <h2 class="blog-post-title mb-1">{{$detail->title}}</h2>
        <small class="blog-post-meta">Diupdate {{ $detail->updated }}</small>
        <center><img src="{{ $detail->thumbnail }}" alt="" class="mt-4" height="100"></center>

        <table class="table">
            <thead>

            <tbody>
              <tr>
                <td>Nama Provinsi </td>
                <td>:</td>
                <td>{{ $detail->title }}</td>
              </tr>
              <tr>
                <td>Situs Web</td>
                <td>:</td>
                <td> <a href="{{ $detail->field?->site }}">{{ $detail->field?->site }}</a> </td>

              </tr>
              <tr>
                <td>Jumlah Kabupaten </td>
                <td>:</td>
                <td>{{ $detail_provinsi->kabupaten}}</td>

              </tr>
              <tr>
                <td>Jumlah Kecamatan </td>
                <td>:</td>
                <td>{{ $detail_provinsi->kecamatan }}</td>

              </tr>
              <tr>
                <td>Jumlah Desa </td>
                <td>:</td>
                <td>{{ $detail_provinsi->kelurahan }}</td>

              </tr>
            </tbody>

          </table>
          <h6>Wilayah Kabupaten/Kota</h6>
          <table class="table">
        <thead>
            <tr>
                <th style="width:20px">No</th>
                <th>Nama</th>
                <th>Website</th>
                <th  style="width:100px" >Kecamatan</th>
                <th  style="width:100px" >Desa</th>
            </tr>
        </thead>
        <tbody>
            @foreach($detail_provinsi->list_kab as $k=>$row)
            <tr>
                <td>{{ $k+1 }}</td>
                <td><a href="{{ url($row->url) }}" class="">{{ $row->title }}</a></td>
                <td>{{ $row->field?->site ?? '-'}}</td>
                <td align="center">{{ $row->kecamatan }}</td>
                <td align="center">{{ $row->kelurahan}}</td>
            </tr>
            @endforeach
        </tbody>
          </table>
      </article>


    </div>

    <div class="col-md-4">
    {{ get_element('sidebar') }}
    </div>
  </div>

</main>
