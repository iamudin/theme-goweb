<!-- About Section Start-->
            <section id="about">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-5">
                            <div class="about-col-left" style="float:none !important">
                                <img class="img-fluid" src="https://lh3.googleusercontent.com/p/AF1QipP9fL64D9IS4NFtgdu5m-cQ-sTRXijtNVeqXmZ-=s1360-w1360-h1020" />
                            </div>
                        </div>

                        <div class="col-lg-7">
                            <div class="about-col-right">
                                <div class="row">
                                    <div class="col-md-12">
                                        <header class="section-header">
                                            <h3> <i class="fa fa-quote-left"></i> Sambutan</h3>
                                        </header>
                                        <ul class="icon">
                                            <li><a href="#" class="fa fa-twitter"></a></li>
                                            <li><a href="#" class="fa fa-facebook"></a></li>
                                            <li><a href="#" class="fa fa-pinterest"></a></li>
                                            <li><a href="#" class="fa fa-google-plus"></a></li>
                                        </ul>
                                        <p>
                                            Madrasah Al-Huda Kelebuk adalah satu-satunya lembaga pendidikan tingkat SLTP dan SLTA yang ada di Desa Kelebuk, Kecamatan Bengkalis, Kabupaten Bengkalis. Beroperasi sejak tahun 2001 hingga kini Madrasah Al-Huda baik itu tingkat Tsanawiyah maupun Aliyah masih berstatus swasta dibawah Kementerian Agama Kabupaten Bengkalis.
                                        </p>
                                        <p>
                                            Untuk itu kehadiran Website Madrasah Al-Huda ini kiranya memberikan publikasi informasi bagi masyarakat terkait keberadaan Madrasah ini.
                                        </p>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="about-col">
                                            <h4>Tsanawiyah</h4>
                                            <p>
                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam dignissim mi arcu, ut tristique dui eleifend a. Vivamus ac nulla metus. Vestibulum sit amet quam tincidunt.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="about-col">
                                            <h4>Aliyah</h4>
                                            <p>
                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam dignissim mi arcu, ut tristique dui eleifend a. Vivamus ac nulla metus. Vestibulum sit amet quam tincidunt.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- About Section End-->

            <!-- Reservations Section Start -->
            <section id="reservations">
                <div class="container">
                    <header class="section-header">
                        <h3>Lihat Data</h3>
                    </header>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-row">
                                <div class="control-group col-md-3">
                                    <div class="form-group">
                                        <div class="input-group date" id="date" data-target-input="nearest">
                                            <input type="text" class="form-control datetimepicker-input" placeholder="Date" data-target="#date"/>
                                            <div class="input-group-append" data-target="#date" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="control-group col-md-3">
                                    <div class="form-group">
                                        <div class="input-group date" id="time" data-target-input="nearest">
                                            <input type="text" class="form-control datetimepicker-input" placeholder="Time" data-target="#time"/>
                                            <div class="input-group-append" data-target="#time" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="control-group col-md-3">
                                    <select class="custom-select">
                                        <option selected>Party Size</option>
                                        <option value="1">1 Person</option>
                                        <option value="2">2 People</option>
                                        <option value="3">3 People</option>
                                        <option value="4">4 People</option>
                                        <option value="5">5 People</option>
                                        <option value="6">6 People</option>
                                        <option value="7">7 People</option>
                                        <option value="8">8 People</option>
                                        <option value="9">9 People</option>
                                        <option value="10">10 People</option>
                                    </select>
                                </div>
                                <div class="control-group col-md-3">
                                    <button class="btn btn-block btn-book">Book Now</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Reservations Section End -->
            <style>
                .headline img {
                    width: 100%;
                    height: auto;
                    border-radius: 8px;
                }
                .small-news img {
                    height: 70px;
                    border-radius: 8px;
                    object-fit: cover;
                }
                .small-news h6 {
                    margin: 0;
                    font-size: 0.95rem;
                }
            </style>
            <!-- Menu Section Start -->
            <section id="food-menu">
                <div class="container">
                    <header class="section-header" >
                        <h3 style="font-size:2em">Informasi dan Berita</h3>
                    </header>
                    <div class="row g-4">
                        <!-- Kolom 1: Berita utama -->
                        @foreach(query()->index_limit('berita',6) as $row)
                        @if($loop->first)
                        <div class="col-lg-6 border-right" >
                            <div class="headline text-left">
                                <img src="{{ $row->thumbnail }}" alt="Thumbnail besar">
                                <p class="mt-2 m-0" style="color:#8d6f03"><small><i class="fa fa-user-o"></i> Admin <i class="fa fa-clock-o"></i> {{ $row->created_at->translatedFormat('d F Y') }} @if($row->category) <i class="fa fa-tags"></i> <a href="{{ $row->category->url }}">{{ $row->category->name }}</a> @endif</small></p>
                                <h5 class="pb-0 mb-0"><a href="{{ $row->link }}"> {{ $row->title }}</a></h5>
                                <p class="text-muted pt-0 mt-0 ">{{ $row->short_content }} <a href="{{ $row->link }}" >Selengkapnya</a></p>

                            </div>
                        </div>
                        <div class="col-lg-6">

                        @else
                            <div class="small-news d-flex align-items-start mb-2 pb-2 " @if(!$loop->last) style="border-bottom:1px dashed #ccc" @endif>
                                <img src="{{ $row->thumbnail }}" width="100" alt="Thumbnail kecil">
                                <div class="ml-3 text-left">
                                    <p class="m-0" style="color:#8d6f03"><small><i class="fa fa-user-o"></i> Admin <i class="fa fa-clock-o"></i> {{ $row->created_at->translatedFormat('d F Y') }} @if($row->category) <i class="fa fa-tags"></i> <a href="{{ $row->category->url }}">{{ $row->category->name }}</a> @endif</small></p>
                                    <h6> <a href="{{ $row->link }}"> {{ $row->title }}</a></h6>
                                </div>
                            </div>
                            @if($loop->last)
                            </div>
                        @endif
                        @endif
                        @endforeach

                    </div>
                </div>
            </section>
            <!-- Menu Section End-->

            <!-- Team Section Start -->
            <section id="team">
                <div class="container">
                    <div class="section-header">
                        <h3>Perangkat Desa</h3>
                    </div>

                    <div class="row">
                        <div class="col-sm-6 col-md-3 col-6">
                            <div class="single-team">
                                <img src="{{ template_asset() }}/img/team-1.jpg" alt="">
                                <h4>Don Dennis</h4>
                                <p>Kepala Desa</p>
                                <ul class="icon">
                                    <li><a href="#" class="fa fa-twitter"></a></li>
                                    <li><a href="#" class="fa fa-facebook"></a></li>
                                    <li><a href="#" class="fa fa-google-plus"></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-3 col-6">
                            <div class="single-team">
                                <img src="{{ template_asset() }}/img/team-2.jpg" alt="">
                                <h4>Mary Tejeda</h4>
                                <p>Assistant Chef</p>
                                <ul class="icon">
                                    <li><a href="#" class="fa fa-twitter"></a></li>
                                    <li><a href="#" class="fa fa-facebook"></a></li>
                                    <li><a href="#" class="fa fa-google-plus"></a></li>
                                </ul>
                            </div>
                        </div>     <div class="col-sm-6 col-md-3 col-6">
                            <div class="single-team">
                                <img src="{{ template_asset() }}/img/team-2.jpg" alt="">
                                <h4>Mary Tejeda</h4>
                                <p>Assistant Chef</p>
                                <ul class="icon">
                                    <li><a href="#" class="fa fa-twitter"></a></li>
                                    <li><a href="#" class="fa fa-facebook"></a></li>
                                    <li><a href="#" class="fa fa-google-plus"></a></li>
                                </ul>
                            </div>
                        </div>     <div class="col-sm-6 col-md-3 col-6">
                            <div class="single-team">
                                <img src="{{ template_asset() }}/img/team-2.jpg" alt="">
                                <h4>Mary Tejeda</h4>
                                <p>Assistant Chef</p>
                                <ul class="icon">
                                    <li><a href="#" class="fa fa-twitter"></a></li>
                                    <li><a href="#" class="fa fa-facebook"></a></li>
                                    <li><a href="#" class="fa fa-google-plus"></a></li>
                                </ul>
                            </div>
                        </div>     <div class="col-sm-6 col-md-3 col-6">
                            <div class="single-team">
                                <img src="{{ template_asset() }}/img/team-2.jpg" alt="">
                                <h4>Mary Tejeda</h4>
                                <p>Assistant Chef</p>
                                <ul class="icon">
                                    <li><a href="#" class="fa fa-twitter"></a></li>
                                    <li><a href="#" class="fa fa-facebook"></a></li>
                                    <li><a href="#" class="fa fa-google-plus"></a></li>
                                </ul>
                            </div>
                        </div>     <div class="col-sm-6 col-md-3 col-6">
                            <div class="single-team">
                                <img src="{{ template_asset() }}/img/team-2.jpg" alt="">
                                <h4>Mary Tejeda</h4>
                                <p>Assistant Chef</p>
                                <ul class="icon">
                                    <li><a href="#" class="fa fa-twitter"></a></li>
                                    <li><a href="#" class="fa fa-facebook"></a></li>
                                    <li><a href="#" class="fa fa-google-plus"></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-3 col-6">
                            <div class="single-team">
                                <img src="{{ template_asset() }}/img/team-2.jpg" alt="">
                                <h4>Mary Tejeda</h4>
                                <p>Assistant Chef</p>
                                <ul class="icon">
                                    <li><a href="#" class="fa fa-twitter"></a></li>
                                    <li><a href="#" class="fa fa-facebook"></a></li>
                                    <li><a href="#" class="fa fa-google-plus"></a></li>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
            <!-- Team Section End -->

            <!-- Testimonials Section Start -->
            <section id="testimonials" class="section-bg wow fadeInUp">
                <div class="container">
                    <div class="section-header">
                        <h3>Motivasi Guru</h3>
                    </div>

                    <div class="owl-carousel testimonials-carousel">
                        @foreach(query()->index('pegawai')->where('data_field.motivasi','!=','') as $row)
                        <div class="row testimonial-item">
                            <div class="col-sm-4 col-2">
                                <img src="{{ $row->thumbnail }}" class="testimonial-img" alt="">
                            </div>
                            <div class="col-sm-8 col-10">
                                <div class="testimonial-content">
                                    <div class="content">
                                        <h3>{{ $row->title }}</h3>
                                        <h4>{{ $row->field->jabatan }}</h4>
                                        <p>
                                            <i class="fa fa-quote-left"></i>
                                            {{ $row->field->motivasi }}
                                            <i class="fa fa-quote-right"></i>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach



                    </div>
                </div>
            </section>
            <!-- Testimonials Section End -->

