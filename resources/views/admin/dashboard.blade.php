@extends('layouts.app')
@section('title', 'GPS WALA Dashboard')


@section('content')
    <!-- Main content -->
    <main class="col-md-10 ms-sm-auto main-main">
        <!-- dashboard -->
        <div class="container-fluid main-dash">
            <!-- dashoard Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-center my-3">
                <h2 class="main-heding">Dashboard</h2>
                <select class="form-select select-drop w-auto" aria-label="Firm Selector">
                    <option selected>Firm Selector</option>
                    <option value="1">Firm A</option>
                    <option value="2">Firm B</option>
                    <option value="3">Firm C</option>
                </select>
            </div>
            <!-- Summary Cards -->
            <div class="row g-3 my-3">
                <div class="col-sm-6 col-md-3">
                    <div class="card-box p-4 h-100">
                        <div class="d-flex align-items-center">
                            <img src="{{ asset('public/front/assets/images/subscription-business.png') }}"
                                class="das-icn me-3">
                            <div>
                                <h6>Active Subscriptions</h6>
                                <p class="badge-count mb-0">434</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <div class="card-box p-4 h-100">
                        <div class="d-flex align-items-center">
                            <img src="{{ url('public/front/assets/images/todaystask.png') }}" class="das-icn me-3">
                            <div>
                                <h6>Todays Task</h6>
                                <p class="badge-count mb-0">34</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <div class="card-box p-4 h-100">
                        <div class="d-flex align-items-center">
                            <img src="{{ asset('public/front/assets/images/tickets.png') }}" class="das-icn me-3">
                            <div>
                                <h6>Tickets</h6>
                                <p class="badge-count mb-0">434</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <div class="card-box p-4 h-100">
                        <div class="d-flex align-items-center">
                            <img src="{{ asset('public/front/assets/images/leads.png') }}" class="das-icn me-3">
                            <div>
                                <h6>Leads</h6>
                                <p class="badge-count mb-0">44</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts and Notifications -->
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <h6 class="graph-hedding mt-3">Revenue</h6>
                            <div class="chart-box p-2">
                                <canvas id="revenueChart" class="chart w-100"></canvas>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="graph-hedding mt-3">Renewal Vs Expiry</h6>
                            <div class="chart-box p-2">
                                <canvas id="renewalChart" class="chart w-100"></canvas>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <h6 class="graph-hedding mt-3">Renewal Vs Expiry</h6>
                            <div class="chart-box p-2">
                                <canvas width="823" height="823" id="aaaa"></canvas>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="graph-hedding mt-3">Renewal Vs Expiry</h6>
                            <div class="chart-box p-2">
                                {{--  <canvas width="823" id="charttt" height="411"></canvas>  --}}
                                <canvas width="2000" height="2000" id="bbb"></canvas>
                            </div>
                        </div>


                    </div>
                </div>
                <div class="col-lg-4">
                    <h6 class="graph-hedding mt-3">Notifications</h6>
                    <div class="notifications p-3 border rounded">
                        <h6><i class="fa fa-bell" aria-hidden="true"></i> Alerts (Auto Expiry Alerts)</h6>
                        <ul>
                            <li>Subscription Expiring Soon: 5 licenses for Firm A will expire in 3 days.</li>
                            <li>Trial Ending: "Trial for Client X ends tomorrow."</li>
                            <li>Overdue Tasks: 2 overdue tasks need immediate action.</li>
                            <li>License Limit Reached: Firm B has reached the maximum user count.</li>
                        </ul>
                        <hr>
                        <h6><i class="fa fa-clock-o" aria-hidden="true"></i> Reminders</h6>
                        <ul>
                            <li>Follow-up with Client V at 3 PM.</li>
                            <li>Renewal check-in: Check renewal status for Firm C.</li>
                            <li>Internal team sync at 10 AM.</li>
                        </ul>
                    </div>
                </div>
            </div>


        @endsection

        @push('styles')
            {{-- nothig here --}}
        @endpush

        @push('scripts')
            <script>
                const ctx1 = document.getElementById('revenueChart').getContext('2d');
                const revenueChart = new Chart(ctx1, {
                    type: 'bar',
                    data: {
                        labels: ['Client A', 'Client B', 'Client C', 'Client D'],
                        datasets: [{
                            label: 'Revenue',
                            data: [1200, 900, 700, 500],
                            backgroundColor: '#ffcd56'
                        }]
                    },
                    options: {
                        responsive: true
                    }
                });





                const ctx2 = document.getElementById('renewalChart').getContext('2d');
                const renewalChart = new Chart(ctx2, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May','Jun'],
                        datasets: [{
                            label: 'Renewals vs Expiry',
                            data: [10, 14, 8, 15, 11,16],
                            borderColor: 'rgb(255, 99, 132)',
                            fill: false
                        }]
                    },
                    options: {
                        responsive: true
                    }
                });
            </script>

            <script>
                const ctx3 = document.getElementById('aaaa').getContext('2d');
                const datass = {
                    labels: ['Red', 'Green', 'Yellow'],
                    datasets: [{
                        label: 'My First Dataset',
                        data: [300, 50, 100],
                        backgroundColor: [
                            'rgb(255, 99, 132)',
                          'rgb(75, 192, 192)',
                            'rgb(255, 205, 86)',

                        ],
                        hoverOffset: 4
                    }]
                };

                const configss = {
                    type: 'pie',
                    data: datass,
                };

                new Chart(ctx3, configss);
            </script>


            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

            <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
            <script>
                AOS.init({
                    duration: 800, // animation duration in ms
                    once: true // animate only once
                });
            </script>


            <script>
                const ctx5 = document.getElementById('bbb').getContext('2d');

                const data = {
                    labels: ['Red', 'Orange', 'Yellow', 'Green', 'Blue'],
                    datasets: [{
                        label: 'Dataset 1',
                        data: [12, 19, 3, 5, 2],
                        backgroundColor: [
                            'rgb(255, 99, 132)',
                            'rgb(255, 159, 64)',
                            'rgb(255, 205, 86)',
                            'rgb(75, 192, 192)',
                            'rgb(54, 162, 235)'
                        ],
                        hoverOffset: 4
                    }]
                };

                const configsss = {
                    type: 'doughnut',
                    data: data,
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top',
                            },
                        }
                    },
                };

                new Chart(ctx5, configsss);
            </script>
        @endpush
