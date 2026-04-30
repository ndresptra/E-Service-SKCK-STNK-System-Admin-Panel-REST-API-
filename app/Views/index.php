<?= view('header') ?>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const chartDataByYear = <?= json_encode($chartDataByYear) ?>;
    const yearSelect = document.getElementById('yearSelect');
    const bulanLabels = <?= json_encode($bulanLabels) ?>;
    const currentYear = <?= $tahun ?>;

    // Isi dropdown tahun
    const years = Object.keys(chartDataByYear);
    years.forEach(year => {
      const option = document.createElement('option');
      option.value = year;
      option.textContent = year;
      yearSelect.appendChild(option);
    });

    // Set tahun default
    yearSelect.value = currentYear;

    // Fungsi untuk merender chart
    function renderChart(year) {
      const dataForYear = chartDataByYear[year] || {
        skckCounts: [],
        stnkCounts: []
      };
      const skckCounts = dataForYear.skckCounts;
      const stnkCounts = dataForYear.stnkCounts;

      const options = {
        chart: {
          height: 300,
          stacked: true,
          type: 'bar',
          
        },
        series: [{
            name: 'SKCK',
            data: skckCounts
          },
          {
            name: 'STNK',
            data: stnkCounts
          },
        ],
        xaxis: {
          categories: bulanLabels, // Label untuk sumbu X
          labels: {
            style: {
              fontSize: '13px'
            }
          }
        },
        yaxis: {
          labels: {
            style: {
              fontSize: '13px'
            }
          }
        },
        colors: ['#008FFB', '#00E396'],
        dataLabels: {
          enabled: false
        },
        plotOptions: {
          bar: {
            horizontal: false,
            columnWidth: '33%',
            borderRadius: 12,
            startingShape: 'rounded',
            endingShape: 'rounded'
          }
        },
      };

      const chartEl = document.querySelector('#totalRevenueChart');
      chartEl.innerHTML = ''; // Hapus chart lama
      new ApexCharts(chartEl, options).render();
    }

    // Event listener untuk perubahan dropdown
    yearSelect.addEventListener('change', function() {
      renderChart(this.value);
    });

    // Render chart untuk tahun default
    renderChart(currentYear);
  });
</script>



<!-- Content wrapper -->
<div class="content-wrapper">
  <!-- Content -->

  <div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
      <!-- seluruh yang daftar -->
      <div class="col-lg-3 col-md-3 col-12 mb-4">
        <div class="card mx-3">
          <div class="card-body">
            <div class="card-title d-flex align-items-start justify-content-between">
              <div class="avatar flex-shrink-0">
                <img src="<?= base_url() ?>public/tp/assets/img/icons/unicons/wallet.png" alt="chart success" class="rounded" />
              </div>
            </div>
            <span class="fw-semibold d-block mb-1">Daftar</span>
            <h3 class="card-title mb-2">Total <?= $totalPendaftar ?></h3>
          </div>
        </div>
      </div>
      <!-- seluruh yang daftar dengan status menunggu -->
      <div class="col-lg-3 col-md-3 col-12 mb-4">
        <div class="card mx-3">
          <div class="card-body">
            <div class="card-title d-flex align-items-start justify-content-between">
              <div class="avatar flex-shrink-0">
                <img src="<?= base_url() ?>public/tp/assets/img/icons/unicons/cc-warning.png" alt="chart success" class="rounded" />
              </div>
            </div>
            <span class="fw-semibold d-block mb-1">Menunggu</span>
            <h3 class="card-title mb-2">Total <?= $totalMenunggu ?></h3>
          </div>
        </div>
      </div>
      <!-- seluruh yang daftar dengan status diprose -->
      <div class="col-lg-3 col-md-3 col-12 mb-4">
        <div class="card mx-3">
          <div class="card-body">
            <div class="card-title d-flex align-items-start justify-content-between">
              <div class="avatar flex-shrink-0">
                <img src="<?= base_url() ?>public/tp/assets/img/icons/unicons/chart.png" alt="chart success" class="rounded" />
              </div>
            </div>
            <span class="fw-semibold d-block mb-1">Diproses</span>
            <h3 class="card-title mb-2">Total <?= $totalDiproses ?></h3>
          </div>
        </div>
      </div>
      <!-- seluruh yang daftar dengan status selesai -->
      <div class="col-lg-3 col-md-3 col-12 mb-4">
        <div class="card mx-3">
          <div class="card-body">
            <div class="card-title d-flex align-items-start justify-content-between">
              <div class="avatar flex-shrink-0">
                <img src="<?= base_url() ?>public/tp/assets/img/icons/unicons/chart-success.png" alt="chart success" class="rounded" />
              </div>
            </div>
            <span class="fw-semibold d-block mb-1">Selesai</span>
            <h3 class="card-title mb-2">Total <?= $totalSelesai ?></h3>
          </div>
        </div>
      </div>
    </div>
    <!-- Total Revenue -->
    <div class="col-12 order-2 order-md-3 order-lg-2 mb-4">
      <div class="card">
        <div class="row row-bordered g-0">
          <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center card-header m-0 me-2 pb-3">
              <h5 class="m-0">Total Daftar</h5>
              <!-- Dropdown untuk memilih tahun -->
              <select id="yearSelect" class="form-select form-select-sm w-auto">
                <!-- Tahun akan diisi melalui JavaScript -->
              </select>
            </div>
            <!-- Tambahkan elemen untuk chart -->
            <div id="totalRevenueChart" class="px-2"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- / Content -->
  <?= view('footer') ?>