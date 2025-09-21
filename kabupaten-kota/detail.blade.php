<main class="container">
    @php
    $detail_kab = Cache::remember($detail->id,18000,function()use($detail){
        $l['kecamatan'] = $detail->childs->count();
        $l['kelurahan'] = $detail->childs->sum(function($child) { return $child->childs->count(); });
        $l['list_kecamatan'] = [];
        foreach($detail->childs as $row){
            $a['title'] =  $row->title;
            $a['url'] =  $row->url;
            $a['field'] =  $row->data_field;
            $a['kelurahan'] =  $row->childs->count();
            $l['list_kecamatan'][] = $a;
        }
    return json_decode(json_encode($l));
    });
    @endphp
  <div class="row g-5">
    <div class="col-md-8">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/"> <i class="bi bi-house"></i> Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ url($detail->parent->url )}}">{{ $detail->parent->title }}</a></li>
              <li class="breadcrumb-item active" aria-current="page">{{$detail->title}}</li>
            </ol>
          </nav>

      <article class="blog-post">
        <h2 class="blog-post-title mb-1">{{$detail->title}}</h2>
        <small class="blog-post-meta">Diupdate {{ $detail->updated }}</small>
        <center><img src="{{ $detail->thumbnail }}" alt="" class="mt-4" height="100"></center>


        <p class="blog-post-content">{{$detail->content}}</p>
        <table class="table">
            <thead>

            <tbody>
              <tr>
                <td>Nama Kabupaten/Kota </td>
                <td>:</td>
                <td>{{ $detail->title }}</td>
              </tr>
              <tr>
                <td>Provinsi </td>
                <td>:</td>
                <td>{{ $detail->parent->title }}</td>
              </tr>
              <tr>
                <td>Situs Web</td>
                <td>:</td>
                <td> <a href="{{ $detail->field?->site }}">{{ $detail->field?->site }}</a> </td>
              </tr>
              <tr>
                <td>Jumlah Kecamatan </td>
                <td>:</td>
                <td>{{ $detail_kab->kecamatan }}</td>
              </tr>
              <tr>
                <td>Jumlah Desa </td>
                <td>:</td>
                <td>{{ $detail_kab->kelurahan }}</td>

              </tr>
            </tbody>

          </table>
          <h6>Wilayah Kecamatan</h6>
          <table class="table ">
        <thead>
            <tr>
                <th style="width:20px">No</th>
                <th>Nama</th>
                <th >Website</th>
                <th  style="width:100px" >Desa</th>
            </tr>
        </thead>
        <tbody>
            @foreach($detail_kab->list_kecamatan as $k=>$row)

            <tr>
                <td>{{ $k+1 }}</td>
                <td><a href="{{ url($row->url) }}" class="">{{ $row->title }}</a></td>
                <td>{{ $row->field?->site ?? '-'}}</td>
                <td align="center">{{ $row->kelurahan }}</td>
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
