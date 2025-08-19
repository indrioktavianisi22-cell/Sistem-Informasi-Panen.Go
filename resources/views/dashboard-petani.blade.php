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
                    <div class="card info-card sales-card shadow-lg rounded-3 plant-card cursor-pointer">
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

                      <div class="d-flex flex-wrap text-center w-100">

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
                        <div class="small text-success mb-0">Jumlah Lahan</div>   {{-- ← year dihilangkan --}}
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

                <h5 class="fw-bold text-success">Rekap Aktivitas per Tanaman</h5>
                <div class="row g-3 mb-4">
                  @foreach ($rekapTanaman as $r)
                   <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card info-card sales-card shadow-lg rounded-3 plant-card cursor-pointer" data-plant="{{ $r->jenis_tanaman }}">
                      <div class="card-body">
                        <h5 class="card-title fw-bold" style="color: rgb(15, 125, 15); font-family: Nunito, sans-serif;">
                          {{ ucfirst($r->jenis_tanaman) }}
                        </h5>
                        <div class="d-flex align-items-center" style="color: rgb(125, 15, 31);">
                          <div class="card-icon rounded-circle d-flex align-items-center justify-content-center" 
                              style="background-color: #f8d7da; color: #dc3545; width: 50px; height: 50px;">
                            <i class="bi-graph-up" style="font-size: 28px;"></i>
                          </div>
                          <div class="ps-3">
                            <h5 style="color: rgb(15, 125, 15);">{{ $r->total }} kegiatan</h5>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  @endforeach
                </div>

                <div id="chart-wrapper" class="card shadow-sm mb-5 d-none">
                  <div class="card-header bg-success text-white fw-semibold" id="chart-title"></div>
                  <div id="avg-values" class="mt-4 mb-3 text-muted"></div>
                  <div class="card-body">
                    <div id="chartApex"></div>
                  </div>
                </div>

                <h5 class="fw-bold text-success">Informasi Penyuluhan Pertanian</h5>
                <div class="row g-4 mb-4">
                    @forelse($informasi as $item)
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 border-0 shadow-lg rounded-3 hover-shadow position-relative">
                                <div class="card-body d-flex flex-column p-4">
                                    <h5 class="card-title text-success text-center fw-bold mb-2" style="font-family: 'Nunito', sans-serif;">
                                        {{ $item->judul }}
                                    </h5>

                                     <p class="card-text text-muted small mb-3 text-justify">
                                        <span class="short-description">{{ Str::limit($item->deskripsi, 120) }}</span>
                                        <span class="full-description d-none">{{ $item->deskripsi }}</span>
                                        <a href="javascript:void(0);" class="text-primary toggle-description">Lihat Selengkapnya</a>
                                     </p>

                                    @php
                                        $videoId = null;
                                        if (Str::contains($item->link_video, 'youtu.be/')) {
                                            $videoId = Str::after($item->link_video, 'youtu.be/');
                                        } elseif (Str::contains($item->link_video, 'watch?v=')) {
                                            $videoId = Str::between($item->link_video, 'v=', '&') ?: Str::after($item->link_video, 'v=');
                                        }
                                    @endphp

                                    @if($videoId)
                                        <div class="ratio ratio-16x9 mb-3 rounded overflow-hidden">
                                            <iframe src="https://www.youtube.com/embed/{{ $videoId }}"
                                                    class="rounded"
                                                    title="Video Penyuluhan"
                                                    allowfullscreen></iframe>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center mt-4">
                            <div class="alert alert-secondary rounded-pill py-3">
                                Belum ada konten penyuluhan yang ditambahkan.
                            </div>
                        </div>
                    @endforelse
                </div>

                <div class="d-flex justify-content-center mt-4">
                    {{ $informasi->links() }}
                </div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {

  const avgByPlant = @json($avgDataPerTanaman);
  const labelsByPlant  = @json($tanggalPerTanaman);     
  const seriesByPlant  = @json($dataSeriesPerTanaman);   

  const wrapper  = document.getElementById('chart-wrapper');
  const titleEl  = document.getElementById('chart-title');
  let   chartObj = null;
  let   currentPlant = null;

  function hideChart() {
      if (chartObj) { chartObj.destroy(); chartObj = null; }
      wrapper.classList.add('d-none');
      currentPlant = null;
  }

  function renderChart(plant) {

    const avg = avgByPlant[plant];

    if (avg) {
        document.getElementById('avg-values').innerHTML = `
          <strong>Rata-rata:</strong>
          Suhu: ${avg.suhu}°C, 
          Kelembapan: ${avg.kelembapan}%, 
          pH: ${avg.ph}
        `;
    } else {
        document.getElementById('avg-values').innerHTML = '';
    }

     if (currentPlant === plant) {
          hideChart();
          return;
      }

    currentPlant = plant;  
    titleEl.textContent = 'Grafik ' + plant.charAt(0).toUpperCase() + plant.slice(1);

    const options = {
      series:   seriesByPlant[plant] || [],
      chart:    { height: 350, type: 'bar', toolbar: { show: true }, fontFamily: "'Nunito', sans-serif" },
      plotOptions: { bar: { horizontal: false, columnWidth: '40%', endingShape: 'rounded' } },
      dataLabels:  { enabled: false },
      stroke:      { show: true, width: 2, colors: ['transparent'] },
      xaxis:       { categories: labelsByPlant[plant] || [], title: { text: 'Tanggal' } },
      yaxis:       { title: { text: 'Nilai Pengukuran' } },
      fill:        { opacity: 1 },
      tooltip:     { y: { formatter: val => val } }
    };

    if (chartObj) chartObj.destroy();          
    chartObj = new ApexCharts(document.querySelector('#chartApex'), options);
    chartObj.render();

    wrapper.classList.remove('d-none');       
    wrapper.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  document.querySelectorAll('.plant-card')
          .forEach(card => card.addEventListener('click',
            () => renderChart(card.dataset.plant)));
});

 document.addEventListener('DOMContentLoaded', function () {
        const toggleLinks = document.querySelectorAll('.toggle-description');
        toggleLinks.forEach(link => {
            link.addEventListener('click', function () {
                const shortText = this.previousElementSibling.previousElementSibling;
                const fullText = this.previousElementSibling;

                shortText.classList.toggle('d-none');
                fullText.classList.toggle('d-none');
                this.textContent = fullText.classList.contains('d-none') ? 'Lihat Selengkapnya' : 'Sembunyikan';
            });
        });
    });
    
</script>
@endpush


