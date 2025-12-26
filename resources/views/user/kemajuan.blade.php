@extends('layouts.app')
@section('content')
    <h2>Laporan Kemajuan Belajar</h2>
    <div class="row">
        <div class="col-md-6">
            <div class="card p-3">
                <h5>Histogram IPK & SKS</h5>
                <canvas id="histogramChart"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3">
                <h5>Perbandingan Nilai (A-E)</h5>
                <canvas id="pieChart"></canvas>
            </div>
        </div>
    </div>

   <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // 1. Histogram Chart (IPS Per Semester)
        var ipsLabels = {!! json_encode($ipsLabels) !!};
        var ipsData = {!! json_encode($ipsData) !!};

        new Chart(document.getElementById('histogramChart'), {
            type: 'bar',
            data: {
                labels: ipsLabels,
                datasets: [{
                    label: 'IPS (Indeks Prestasi Semester)',
                    data: ipsData,
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 4.0
                    }
                }
            }
        });

        // 2. Pie Chart (Sebaran Nilai A, B, C...)
        var nilaiData = {!! json_encode($nilaiCounts) !!}; // Contoh: [5, 3, 2, 0, 0]

        new Chart(document.getElementById('pieChart'), {
            type: 'pie',
            data: {
                labels: ['A', 'B', 'C', 'D', 'E'],
                datasets: [{
                    data: nilaiData,
                    backgroundColor: [
                        '#1cc88a', // Hijau (A)
                        '#4e73df', // Biru (B)
                        '#f6c23e', // Kuning (C)
                        '#e74a3b', // Merah (D)
                        '#858796'  // Abu-abu (E)
                    ],
                    hoverOffset: 4
                }]
            }
        });
    </script>
@endsection