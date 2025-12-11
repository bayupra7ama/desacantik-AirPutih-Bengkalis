@extends('layouts.public')

@section('content')
    <section class="section mt-4">
        <div class="container" data-aos="fade-up">

            <!-- TITLE -->
            <div class="section-title mb-3">
                <h2 class="fw-bold mb-1">Statistik Desa Air Putih</h2>
                <p class="text-muted fs-6">Data Kependudukan — Desa Cantik (Desa Cinta Statistik)</p>
                <p> Desa Cantik adalah program kolaborasi dengan BPS untuk meningkatkan kesadaran dan pemahaman
                    tentang pentingnya data statistik dalam pengambilan keputusan desa. Kami percaya, dengan data
                    yang tepat, desa bisa berkembang lebih cepat.</p>
            </div>

            <!-- SUMMARY -->
            <div class="row gy-3 mb-4">

                <!-- Kotak Logo BPS -->
                <div class="col-6 col-md-3">
                    <div class="stat-box-small p-3 shadow-sm rounded text-center">
                        <img src="{{ asset('assets/img/logo-bps.png') }}" alt="BPS" style="width: 44px; height: 44px;">
                        <p class="mt-1 mb-0 small text-muted">BPS</p>
                        <p class="fw-bold mb-0 fs-5">BPS</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-box-small p-3 shadow-sm rounded text-center">
                        <img src="{{ asset('assets/img/logo-bps.jpg') }}" alt="BPS" style="width: 44px; height: 44px;">
                        <p class="mt-1 mb-0 small text-muted">Desa Cantik</p>
                        <p class="fw-bold mb-0 fs-5">Kolaborasi</p>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="stat-box-small p-3 shadow-sm rounded text-center">
                        <i class="bi bi-people-fill fs-1 text-success"></i>
                        <p class="mt-1 mb-0 small text-muted">Total Penduduk</p>
                        <p id="totalPenduduk" class="fw-bold mb-0 fs-5">-</p>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="stat-box-small p-3 shadow-sm rounded text-center">
                        <i class="bi bi-house-door-fill fs-1 text-success"></i>
                        <p class="mt-1 mb-0 small text-muted">Total KK</p>
                        <p id="totalKK" class="fw-bold mb-0 fs-5">-</p>
                    </div>
                </div>

            </div>


            <!-- DROPDOWN -->
            <div class="card shadow-sm p-2 mb-4">
                <label class="fw-bold mb-2">Pilih Grafik</label>
                <select id="chartSelector" class="form-select form-select-sm">
                    <option value="genderChart">Statistik Jenis Kelamin</option>
                    <option value="jobChart">Pekerjaan Terbanyak</option>
                    <option value="ageChart">Kelompok Usia</option>
                    <option value="agamaChart">Agama</option>
                    <option value="pendidikanChart">Pendidikan</option>
                    <option value="goldarChart">Golongan Darah</option>
                    <option value="nikahChart">Status Pernikahan</option>
                    <option value="dusunChart">Penduduk Per Dusun</option>
                </select>
            </div>

            <!-- CHART AREA -->
            <div class="chart-container">

                <div id="genderChartBox" class="chart-box card shadow-sm p-2 mb-3">
                    <h6 class="fw-bold mb-2">Statistik Jenis Kelamin</h6>
                    <canvas id="genderChart" height="160"></canvas>
                </div>

                <div id="jobChartBox" class="chart-box card shadow-sm p-2 mb-3 d-none">
                    <h6 class="fw-bold mb-2">10 Pekerjaan Terbanyak</h6>
                    <canvas id="jobChart" height="160"></canvas>
                </div>

                <div id="ageChartBox" class="chart-box card shadow-sm p-2 mb-3 d-none">
                    <h6 class="fw-bold mb-2">Kelompok Usia</h6>
                    <canvas id="ageChart" height="160"></canvas>
                </div>

                <div id="agamaChartBox" class="chart-box card shadow-sm p-2 mb-3 d-none">
                    <h6 class="fw-bold mb-2">Statistik Agama</h6>
                    <canvas id="agamaChart" height="160"></canvas>
                </div>

                <div id="pendidikanChartBox" class="chart-box card shadow-sm p-2 mb-3 d-none">
                    <h6 class="fw-bold mb-2">Pendidikan</h6>
                    <canvas id="pendidikanChart" height="160"></canvas>
                </div>

                <div id="goldarChartBox" class="chart-box card shadow-sm p-2 mb-3 d-none">
                    <h6 class="fw-bold mb-2">Golongan Darah</h6>
                    <canvas id="goldarChart" height="160"></canvas>
                </div>

                <div id="nikahChartBox" class="chart-box card shadow-sm p-2 mb-3 d-none">
                    <h6 class="fw-bold mb-2">Status Pernikahan</h6>
                    <canvas id="nikahChart" height="160"></canvas>
                </div>

                <div id="dusunChartBox" class="chart-box card shadow-sm p-2 mb-3 d-none">
                    <h6 class="fw-bold mb-2">Penduduk Per Dusun</h6>
                    <canvas id="dusunChart" height="160"></canvas>
                </div>

            </div>

        </div>
    </section>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {

            /* COLORS */
            const colors = [
                "#00963f", "#36a2eb", "#ff6384", "#ff9f40",
                "#4bc0c0", "#9966ff", "#dc3545", "#198754"
            ];

            /* DROPDOWN SWITCH */
            const selector = document.getElementById("chartSelector");
            selector.addEventListener("change", () => {
                document.querySelectorAll(".chart-box").forEach(box => box.classList.add("d-none"));
                document.getElementById(selector.value + "Box").classList.remove("d-none");
            });



            /* FETCH API DATA */
            /* FETCH API DATA */
            const baseUrl = window.location.origin;
            fetch(`${baseUrl}/api/statistik`)

                .then(res => res.json())
                .then(data => {

                    document.getElementById('totalPenduduk').innerText = data.summary.totalPenduduk;
                    document.getElementById('totalKK').innerText = data.summary.totalKK;

                    /* CHART CREATOR */
                    function createChart(id, type, labels, values, extra = {}) {
                        return new Chart(document.getElementById(id), {
                            type,
                            data: {
                                labels,
                                datasets: [{
                                    data: values,
                                    backgroundColor: colors,
                                    borderColor: "#fff",
                                    borderWidth: 1,
                                    ...extra.dataset
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        display: true
                                    }
                                },
                                ...extra.options
                            }
                        });
                    }

                    /* 1. Gender */
                    createChart("genderChart", "doughnut",
                        Object.keys(data.gender),
                        Object.values(data.gender)
                    );

                    /* 2. Pekerjaan */
                    createChart("jobChart", "bar",
                        Object.keys(data.occupation),
                        Object.values(data.occupation), {
                            options: {
                                indexAxis: "y"
                            }
                        }
                    );

                    /* 3. Usia */
                    createChart("ageChart", "bar",
                        Object.keys(data.ageGroups),
                        Object.values(data.ageGroups)
                    );

                    /* 4. Agama */
                    createChart("agamaChart", "pie",
                        Object.keys(data.agama),
                        Object.values(data.agama)
                    );

                    /* 5. Pendidikan - RADAR */
                    createChart("pendidikanChart", "radar",
                        Object.keys(data.pendidikan),
                        Object.values(data.pendidikan), {
                            dataset: {
                                fill: true
                            }
                        }
                    );

                    /* 6. Golongan Darah */
                    createChart("goldarChart", "doughnut",
                        Object.keys(data.golonganDarah),
                        Object.values(data.golonganDarah)
                    );

                    /* 7. Status Pernikahan */
                    createChart("nikahChart", "pie",
                        Object.keys(data.statusNikah),
                        Object.values(data.statusNikah)
                    );

                    /* 8. Dusun */
                    createChart("dusunChart", "bar",
                        Object.keys(data.pendudukByDusun),
                        Object.values(data.pendudukByDusun)
                    );
                });

        });
    </script>

    <style>
        /* Chart box padding */
        .chart-box {
            padding: 8px !important;
        }

        /* Canvas size – Desktop */
        .chart-box canvas {
            max-height: 350px !important;
            height: 350px !important;
        }

        /* PC */
        @media (min-width: 992px) {
            .chart-container .chart-box {
                max-width: 100%;
                margin-left: auto;
                margin-right: auto;
            }

            #chartSelector {
                max-width: 350px;
            }
        }

        /* Mobile & Tablet */
        @media (max-width: 991px) {
            .chart-box canvas {
                max-height: 260px !important;
                height: 260px !important;
            }
        }

        /* Smooth animation */
        .chart-box {
            animation: fadeIn .25s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* KECILKAN SECTION TITLE */
        .section-title h2 {
            font-size: 1.6rem !important;
            margin-bottom: 4px !important;
        }

        .section-title p {
            font-size: 0.85rem !important;
            margin-bottom: 0 !important;
        }

        /* KECILKAN SUMMARY BOX */
        .stat-box-small {
            padding: 10px 8px !important;
            border-radius: 10px;
        }

        .stat-box-small i {
            font-size: 1.8rem !important;
            /* icon lebih kecil */
        }

        .stat-box-small p.small {
            font-size: 0.75rem !important;
        }

        .stat-box-small .fw-bold {
            font-size: 1.1rem !important;
        }

        /* KECILKAN GAP ANTAR KOLOM */
        .row.gy-3 {
            --bs-gutter-y: 0.8rem !important;
        }

        /* KECILKAN MARGIN BAWAH SECTION SUMMARY */
        .mb-4 {
            margin-bottom: 1rem !important;
        }

        /* KECILKAN MARGIN ATAS SECTION TITLE */
        .section-title {
            margin-top: -10px !important;
        }
    </style>
@endsection
