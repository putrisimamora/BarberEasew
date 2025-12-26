@extends('layouts.backend')
@section('content')

<style>

/* container */
.container-fluid {
    padding-left: 1.5rem;
    padding-right: 1.5rem;
}

/* heading */
h1, h2, h3, h4, h5, h6 {
    margin-bottom: 0.75rem;
}

/* card */
.card {
    position: relative;
    display: flex;
    flex-direction: column;
    background-color: #fff;
}

/* card header */
.card-header {
    background-color: #ffffff;
    border-bottom: 1px solid #e3e6f0;
}

/* table */
.table {
    width: 100%;
    margin-bottom: 1rem;
}

/* navbar */
.navbar {
    display: flex;
    align-items: center;
}

/* footer */
footer {
    padding: 1rem 0;
}

/* icon */
i.fas {
    line-height: 1;
}
</style>

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">
        <!-- Main Content -->
        <div id="content">
            <!-- Topbar -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <!-- Sidebar Toggle (Topbar) -->
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>
                <!-- Topbar Navbar -->
                <ul class="navbar-nav ml-auto">

                    <div class="topbar-divider d-none d-sm-block"></div>

                    <!-- Nav Item - User Information -->
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span
                                class="mr-2 d-none d-lg-inline text-gray-600 small">{{ auth()->user()->nama ?? 'Admin' }}</span>
                            <img class="img-profile rounded-circle" src="{{ asset('uploads/profile-picture.jpg') }}">
                        </a>
                        <!-- Dropdown - User Information -->
                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                            aria-labelledby="userDropdown">
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                Profile
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                Logout
                            </a>
                        </div>
                    </li>

                </ul>

            </nav>
            <!-- End of Topbar -->

            <!-- Begin Page Content -->
            <div class="container-fluid">

                <!-- Page Heading -->
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0 text-gray-800">Selamat datang di pusat komando Barberease! 💈 Atur, pantau, dan kelola semuanya di sini. {{ auth()->user()->nama ?? 'Admin' }}</h1>
                </div>

                <!-- Content Row -->
                <div class="row">

                    <!-- Earnings (Monthly) Card Example -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total User</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ \App\Models\User::count() }}
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-user fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Earnings (Monthly) Card Example -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Pelanggan</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            {{ \App\Models\Pelanggan::count() }}</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-users fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Earnings (Monthly) Card Example -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Layanan
                                        </div>
                                        <div class="row no-gutters align-items-center">
                                            <div class="col-auto">
                                                <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
                                                    {{ \App\Models\Layanan::count() }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-table fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Requests Card Example -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Booking</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            {{ \App\Models\Booking::count() }}</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-bookmark fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Pembayaran Card -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-dark shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">
                                            Pembayaran</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            {{ \App\Models\Pembayaran::count() }}</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-money-bill fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-6 col-lg-6 mb-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Grafik Pelanggan (7 Hari)</h6>
                    </div>
                    <div class="card-body">
                        <div style="height:260px">
                            <canvas id="chartPelanggan"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6 mb-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-success">Grafik Layanan (7 Hari)</h6>
                    </div>
                    <div class="card-body">
                        <div style="height:260px">
                            <canvas id="chartLayanan"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6 mb-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-warning">Grafik Booking (7 Hari)</h6>
                    </div>
                    <div class="card-body">
                        <div style="height:260px">
                            <canvas id="chartBooking"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6 mb-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-dark">Grafik Pembayaran (7 Hari)</h6>
                    </div>
                    <div class="card-body">
                        <div style="height:260px">
                            <canvas id="chartPembayaran"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
        window.addEventListener('load', function () {
            var labels = @json($chart['labels']);
            var pelanggan = @json($chart['pelanggan']);
            var layanan = @json($chart['layanan']);
            var booking = @json($chart['booking']);
            var pembayaran = @json($chart['pembayaran']);

            function buildLineChart(canvasId, label, data, borderColor, backgroundColor) {
                var ctx = document.getElementById(canvasId).getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: label,
                            data: data,
                            borderColor: borderColor,
                            backgroundColor: backgroundColor,
                            borderWidth: 2,
                            fill: true,
                            tension: 0.3,
                            pointRadius: 3
                        }]
                    },
                    options: {
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: true }
                        },
                        scales: {
                            x: { grid: { display: false } },
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 }
                            }
                        }
                    }
                });
            }

            buildLineChart('chartPelanggan', 'Pelanggan', pelanggan, 'rgba(78, 115, 223, 1)', 'rgba(78, 115, 223, 0.05)');
            buildLineChart('chartLayanan', 'Layanan', layanan, 'rgba(28, 200, 138, 1)', 'rgba(28, 200, 138, 0.05)');
            buildLineChart('chartBooking', 'Booking', booking, 'rgba(255, 193, 7, 1)', 'rgba(255, 193, 7, 0.08)');
            buildLineChart('chartPembayaran', 'Pembayaran', pembayaran, 'rgba(33, 37, 41, 1)', 'rgba(33, 37, 41, 0.08)');
        });
        </script>

         <div class="row">
    <div class="col-xl-4 col-lg-5 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    Distribusi Data Sistem
                </h6>
            </div>
            <div class="card-body">
                <div class="chart-pie pt-4">
                    <canvas id="chartLingkaranData"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
window.addEventListener('load', function () {
    var labels = @json($chart['labels']);
var donutCtx = document.getElementById("chartLingkaranData");

if (donutCtx) {
    new Chart(donutCtx, {
        type: 'doughnut',
        data: {
            labels: [
                "Pelanggan",
                "Layanan",
                "Booking",
                "Pembayaran"
            ],
            datasets: [{
                data: [
                    {{ \App\Models\Pelanggan::count() }},
                    {{ \App\Models\Layanan::count() }},
                    {{ \App\Models\Booking::count() }},
                    {{ \App\Models\Pembayaran::count() }}
                ],
                backgroundColor: [
                    "#4e73df",
                    "#1cc88a",
                    "#f6c23e",
                    "#343a40"
                ],
                hoverBackgroundColor: [
                    "#2e59d9",
                    "#17a673",
                    "#dda20a",
                    "#1d2124"
                ],
                borderWidth: 1
            }]
        },
        options: {
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}

});
</script>

                <!-- Content Row -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Total User</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>No Handphone</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>No Handphone</th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                    @foreach (\App\Models\User::all() as $i => $row)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ $row->nama }}</td>
                                            <td>{{ $row->email }}</td>
                                            <td>{{ $row->hp }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- Content Row -->

            </div>
            <!-- /.container-fluid -->

        </div>
        <!-- End of Main Content -->

        <!-- Footer -->
        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span>Copyright &copy; Your Website 2025</span>
                </div>
            </div>
        </footer>
        <!-- End of Footer -->

    </div>
    <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->
@endsection
