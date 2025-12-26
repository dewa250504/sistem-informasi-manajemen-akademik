@extends('layouts.app')

@section('content')
    <h2>Dashboard Mahasiswa</h2>
    
    <div class="card p-4 mb-4 text-dark">
        <h5>Biodata Inti</h5>
        
        {{-- PERBAIKAN: Cek apakah variable $data ada isinya --}}
        @if($data)
            <table class="table table-borderless">
                <tr>
                    <td style="width: 150px;">NBI</td>
                    <td>: {{ $data->nbi }}</td>
                </tr>
                <tr>
                    <td>Nama</td>
                    <td>: {{ $data->nama }}</td>
                </tr>
                <tr>
                    <td>Jurusan</td>
                    <td>: {{ $data->jurusan }}</td>
                </tr>
                <tr>
                    <td>Dosen Wali</td>
                    <td>: Bapak Firdaus</td>
                </tr>
            </table>
        @else
            {{-- Tampilkan ini jika Data Kosong (Misal saat Admin login) --}}
            <div class="alert alert-warning mt-2">
                <strong>Data Profil Tidak Ditemukan.</strong><br>
                <small>Jika Anda login sebagai <b>Admin</b>, pesan ini wajar karena NBI Admin tidak ada di tabel mahasiswa.</small>
            </div>
        @endif
    </div>
    
    <div class="card p-4 text-dark">
        <h5>Grafik IPK (Realisasi)</h5>
        <canvas id="ipkRealChart"></canvas>
    </div>

    {{-- Script Grafik --}}
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const ctx = document.getElementById('ipkRealChart');
            
            // Ambil data dari Controller
            var labels = {!! json_encode($labels) !!};   // ["Semester 1", "Semester 2"]
            var dataIPK = {!! json_encode($dataIPK) !!}; // [3.5, 3.8]

            if(ctx) {
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels, // Variabel Dinamis
                        datasets: [{
                            label: 'IPK (Kumulatif)',
                            data: dataIPK, // Variabel Dinamis
                            borderColor: 'blue',
                            backgroundColor: 'rgba(0, 0, 255, 0.1)',
                            fill: true,
                            tension: 0.3,
                            pointRadius: 5,
                            pointHoverRadius: 7
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: false,
                                min: 0,
                                max: 4.0 // IPK Maksimal 4.0
                            }
                        }
                    }
                });
            }
        });
    </script>
@endsection