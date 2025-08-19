  <div class="pagetitle">
        <h1 class="fw-bold" style="color: rgb(15, 125, 15);">Dashboard</h1>
        <nav>
          <ol class="breadcrumb">
            <li class="breadcrumb-item" style="color: rgb(15, 125, 15);"><a href='/dashboard'>Home</a></li>
            <li class="breadcrumb-item active" style="color: rgb(15, 125, 15);">Dashboard</li>
          </ol>
        </nav>
      </div>

      <section class="section dashboard">
        <div class="row">
  
         <!-- Full Width Column -->
              <div class="col-12">
                <div class="row">

                  <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card info-card sales-card shadow-lg rounded-3 cursor-pointer">
                      <div class="card-body">
                        <h5 class="card-title fw-bold" style="color: rgb(15, 125, 15); font-family: Nunito, sans-serif;">Data Petani <span>| 2025</span></h5>
                        <div class="d-flex align-items-center">
                          <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bi-person-lines-fill"></i>
                          </div>
                         <div class="ps-3">
                          <h6 style="color: rgb(15, 125, 15);">{{ $jumlahPetani }}</h6>
                        </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card info-card customers-card shadow-lg rounded-3 cursor-pointer">
                      <div class="card-body">
                        <h5 class="card-title fw-bold" style="color: rgb(15, 125, 15); font-family: Nunito, sans-serif;">Data Hasil Panen <span>| 2025</span></h5>
                        <div class="d-flex align-items-center">
                          <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bi-basket-fill"></i>
                          </div>
                        <div class="ps-3">
                          <h6 style="color: rgb(15, 125, 15);">{{ $jumlahHasilpanen }}</h6>
                        </div>
                        </div>
                      </div>
                    </div>
                  </div>

                   <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card info-card revenue-card shadow-lg rounded-3 cursor-pointer">
                      <div class="card-body">
                        <h5 class="card-title fw-bold" style="color: rgb(15, 125, 15); font-family: Nunito, sans-serif;">Data Pengaduan <span>| 2025</span></h5>
                        <div class="d-flex align-items-center" style="color: rgb(125, 15, 31);">
                          <div class="card-icon rounded-circle d-flex align-items-center justify-content-center" 
                              style="background-color: #f8d7da; color: #dc3545; ">
                            <i class="bi bi-flag"></i>
                          </div>
                         <div class="ps-3">
                          <h6 style="color: rgb(15, 125, 15);">{{ $jumlahPengaduan }}</h6>
                        </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="container-fluid">
                     <div class="row mb-4">
                      <div class="col-12">
                        <div class="card info-card revenue-card border-0 shadow-lg rounded-3 cursor-pointer">
                          <div class="card-body">

                            <h5 class="card-title fw-bold" style="color: rgb(15, 125, 15); font-family: Nunito, sans-serif;">
                              Data Lahan <span> | {{ $summaryLahan['year'] }}</span>
                            </h5>

                      <div class="d-flex flex-wrap text-center w-100 ">

                        <div class="flex-fill px-2 mb-3 mb-lg-0 border-end">
                          <i class="bi bi-bar-chart-fill fs-4 text-success"></i>
                          <div class="small text-success mb-0">Total</div>
                          <span class="fw-bold text-success mb-0">{{ number_format($summaryLahan['totalHa'],0) }} ha</span>
                        </div>

                        <div class="flex-fill px-2 mb-3 mb-lg-0 border-start border-end">
                          <i class="bi bi-calculator-fill fs-4 text-success"></i>
                          <div class="small text-success mb-0">Rata‑rata / Lokasi</div>
                          <span class="fw-bold text-success mb-0">{{ number_format($summaryLahan['avgHa'],2) }} ha</span>
                        </div>

                       <div class="flex-fill px-2 mb-3 mb-lg-0 border-start border-end">
                        <i class="bi bi-collection fs-4 text-success"></i>
                        <div class="small text-success mb-0">Jumlah Lahan</div>   
                        <span class="fw-bold text-success mb-0">
                            {{ number_format($summaryLahan['count'], 0) }}
                        </span>
                        </div>

                        <div class="flex-fill px-2 mb-3 mb-lg-0 border-start">
                          <i class="bi bi-geo-alt-fill fs-4 text-success"></i>
                          <div class="small text-success mb-0">Lokasi Terbesar</div>
                          <span class="fw-bold text-success mb-0">
                            {{ $summaryLahan['largest'] }} – {{ number_format($summaryLahan['largestHa'],0) }} ha
                          </span>
                        </div>

                      </div>
                    </div>
                  </div>
                </div>
              </div>
              </div>

                </div> 
              </div> 

              <div class="col-12">
                <div class="card shadow-lg rounded-2 cursor-pointer">
                  <div class="card-body">
                    <h5 class="card-title fw-bold" style="color: rgb(15, 125, 15); font-family: Nunito, sans-serif;">
                      Grafik Monitoring Kondisi Pertanian <span>/ Per Bulan Tahun 2025</span>
                    </h5>

                  @foreach ($dataSeriesPerTanaman as $jenis => $series)
                    <div class="card mb-4">
                      <div class="card-body">
                        <h5 class="card-title" style="color: rgb(95, 96, 41); font-family: Nunito, sans-serif;">Grafik Monitoring: {{ $jenis }}</h5>
                        <div id="chart-{{ Str::slug($jenis) }}"></div>
                      </div>
                    </div>

                    @php
                        $avg = collect($series)->map(function ($s) {
                            return round(collect($s['data'])->avg(), 2);
                        });
                    @endphp

      <script>
        document.addEventListener("DOMContentLoaded", () => {

          const averages = {!! $avg->toJson() !!};   

          new ApexCharts(
            document.querySelector("#chart-{{ Str::slug($jenis) }}"),
            {
              series: {!! json_encode($series) !!},

              chart: {
                height: 350,
                type: 'bar',
                toolbar: { show: true },
                fontFamily: "'Nunito', sans-serif"        
              },

              subtitle: {                              
                text: `Rata² Suhu: ${averages[0]}°C  |  Kelembapan: ${averages[1]}%  |  pH: ${averages[2]}`,
                style: { fontSize: '12px', color: '#198754' },
                    align:  'left',   
                    offsetX: 0,       
                    offsetY: 10    
              },

              plotOptions: {
                bar: { horizontal: false, columnWidth: '40%', endingShape: 'rounded' }
              },
              dataLabels: { enabled: false },
              stroke:     { show: true, width: 2, colors: ['transparent'] },

              xaxis: {
                categories: {!! json_encode($tanggalPerTanaman[$jenis]) !!},
                title: { text: 'Tanggal' }
              },
              yaxis: { title: { text: 'Nilai Pengukuran' } },

              fill: { opacity: 1 },
              tooltip: {
                y: { formatter: val => val }
              }
            }
          ).render();
        });
        </script>

                  @endforeach
        </div>
      </section>
    </div>
