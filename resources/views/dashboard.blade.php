@extends('layouts.afterlogin')
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Dashboard</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Small boxes (Stat box) -->
            <div class="row">
                <!-- Add your small boxes here -->
            </div>

            @role('user')
            <style>
                /* User Dashboard Styles */
                .header {
                background-color: #2b5978;
                color: white;
                padding: 20px;
                margin-bottom: 30px;
                border-radius: 4px;
                }

                .header h1 {
                margin-bottom: 10px;
                font-size: 24px;
                }

                .header p {
                font-size: 16px;
                line-height: 1.5;
                }

                .main-content {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 20px;
                margin-bottom: 30px;
                padding: 0 15px;
                }

                .action-button {
                background-color: #2b5978;
                color: white;
                padding: 30px;
                text-align: center;
                border-radius: 4px;
                text-decoration: none;
                font-size: 18px;
                transition: background-color 0.3s;
                display: flex;
                align-items: center;
                justify-content: center;
                }

                .action-button:hover {
                background-color: #1d3d52;
                text-decoration: none;
                color: white;
                }

                .conferences {
                background-color: white;
                padding: 20px;
                border-radius: 4px;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                margin: 0 15px;
                }

                .conferences h2 {
                margin-bottom: 20px;
                color: #333;
                font-size: 22px;
                }

                .conference-item {
                display: grid;
                grid-template-columns: 1fr auto;
                gap: 20px;
                padding: 15px 0;
                border-bottom: 1px solid #eee;
                }

                .conference-item:last-child {
                border-bottom: none;
                }

                .conference-info h3 {
                color: #2b5978;
                margin-bottom: 5px;
                font-size: 18px;
                }

                .conference-info p {
                color: #666;
                font-size: 14px;
                margin-bottom: 5px;
                }

                .visit-button {
                background-color: #2b5978;
                color: white;
                padding: 8px 16px;
                border-radius: 4px;
                text-decoration: none;
                font-size: 14px;
                align-self: center;
                transition: background-color 0.3s;
                }

                .visit-button:hover {
                background-color: #1d3d52;
                text-decoration: none;
                color: white;
                }

                /* Admin Dashboard Styles */
                .card {
                box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
                margin-bottom: 1rem;
                }

                .card-header {
                background-color: transparent;
                border-bottom: 1px solid rgba(0,0,0,.125);
                padding: .75rem 1.25rem;
                position: relative;
                border-top-left-radius: .25rem;
                border-top-right-radius: .25rem;
                }

                .card-title {
                float: left;
                font-size: 1.1rem;
                font-weight: 400;
                margin: 0;
                }

                .card-tools {
                float: right;
                margin-right: -.625rem;
                }

                .nav-pills .nav-link {
                color: #6c757d;
                padding: .2rem 1rem;
                font-size: 14px;
                }

                .nav-pills .nav-link.active {
                background-color: #2b5978;
                color: white;
                }

                .tab-content {
                padding: 20px 0;
                }

                .chart {
                min-height: 300px;
                height: 300px;
                max-height: 300px;
                max-width: 100%;
                }

                /* Responsive Adjustments */
                @media (max-width: 768px) {
                .main-content {
                    grid-template-columns: 1fr;
                }
                
                .conference-item {
                    grid-template-columns: 1fr;
                    text-align: center;
                }
                
                .visit-button {
                    margin-top: 10px;
                }
                
                .card-tools {
                    float: none;
                    margin: 10px 0;
                    display: flex;
                    overflow-x: auto;
                }
                
                .nav-pills {
                    flex-wrap: nowrap;
                    white-space: nowrap;
                }
                }
            </style>
            <div class="header">
                <h1>Welcome to the IAAM Portal</h1>
                <p>Your gateway to engaging with the International Association of Advanced Materials (IAAM). Whether you are a researcher, academic, industry professional, or student, this portal provides seamless access to a wide range of IAAM programs and services.</p>
              </div>
            
              <div class="main-content">
                <a href="{{ route('user.abstract.index') }}" class="action-button">Abstract Submission</a>
                <a href="{{ route('user.congress.index') }}" class="action-button">Conference Registration</a>
                <a href="{{ route('stripe.invoices') }}" class="action-button">Manage Invoices</a>
                <a href="https://www.iaamonline.org/awards-nomination" target="_blank" class="action-button">Submit your Nomination</a>
                <a href="https://www.iaamonline.org/membership" target="_blank" class="action-button">Become an IAAM Member</a>
              </div>
            
              <div class="conferences">
                <h2>Upcoming Advanced Materials Congresses</h2>
            
                <div class="conference-item">
                  <div class="conference-info">
                    <h3>Advanced Materials World Congress</h3>
                    <p>Stockholm, Sweden</p>
                    <p>26 - 28 May 2025</p>
                  </div>
                  <a href="https://advancedmater.org/find-a-conference/advanced-materials-world-congress/" target="_blank" class="visit-button">Visit Website</a>
                </div>
            
                <div class="conference-item">
                  <div class="conference-info">
                    <h3>European Advanced Materials Congress</h3>
                    <p>Stockholm, Sweden</p>
                    <p>18 - 20 August 2025</p>
                  </div>
                  <a href="https://advancedmater.org/find-a-conference/european-advanced-materials-congress/" target="_blank" class="visit-button">Visit Website</a>
                </div>
            
                <div class="conference-item">
                  <div class="conference-info">
                    <h3>Baltic Assembly of Advanced Materials</h3>
                    <p>Stockholm, Sweden</p>
                    <p>11-13 October 2025</p>
                  </div>
                  <a href="https://advancedmater.org/find-a-conference/baltic-conference-series/" target="_blank" class="visit-button">Visit Website</a>
                </div>
              </div>
            @endrole
            <!-- /.row -->
            @role('admin')
            <!-- Main row -->
            <div class="row">
                <!-- Left col -->
                <section class="col-lg-7 connectedSortable">
                    <!-- Custom tabs (Charts with tabs)-->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-chart-pie mr-1"></i>
                                Abstract Submissions
                            </h3>
                            <div class="card-tools">
                                <ul class="nav nav-pills ml-auto">
                                    <li class="nav-item">
                                        <a class="nav-link active" href="#status-chart" data-toggle="tab">Status</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="#topic-chart" data-toggle="tab">Topic</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="#event-chart" data-toggle="tab">Event</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="#theme-chart" data-toggle="tab">Session</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="#registration-status-chart" data-toggle="tab">Registration Status</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="#send-invoice-chart" data-toggle="tab">Send Invoice</a>
                                    </li>
                                </ul>
                            </div>
                        </div><!-- /.card-header -->
                        <div class="card-body">
                            <div class="tab-content p-0">
                                <!-- Status Chart -->
                                <div class="chart tab-pane active" id="status-chart" style="position: relative; height: 300px;">
                                    <canvas id="status-chart-canvas" height="300"></canvas>
                                </div>
                                <!-- Topic Chart -->
                                <div class="chart tab-pane" id="topic-chart" style="position: relative; height: 300px;">
                                    <canvas id="topic-chart-canvas" height="300"></canvas>
                                </div>
                                <!-- Event Chart -->
                                <div class="chart tab-pane" id="event-chart" style="position: relative; height: 300px;">
                                    <canvas id="event-chart-canvas" height="300"></canvas>
                                </div>
                                <!-- Theme Chart -->
                                <div class="chart tab-pane" id="theme-chart" style="position: relative; height: 300px;">
                                    <canvas id="theme-chart-canvas" height="300"></canvas>
                                </div>
                                <!-- Registration Status Chart -->
                                <div class="chart tab-pane" id="registration-status-chart" style="position: relative; height: 300px;">
                                    <canvas id="registration-status-chart-canvas" height="300"></canvas>
                                </div>
                                <!-- Send Invoice Chart -->
                                <div class="chart tab-pane" id="send-invoice-chart" style="position: relative; height: 300px;">
                                    <canvas id="send-invoice-chart-canvas" height="300"></canvas>
                                </div>
                            </div>
                        </div><!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </section>
                <!-- /.Left col -->

                <!-- right col -->
                <section class="col-lg-5 connectedSortable">
                    <!-- Add additional widgets here -->
                </section>
                <!-- /.right col -->
            </div>
            <!-- /.row -->
            @endrole
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Status Chart
        const statusCtx = document.getElementById('status-chart-canvas').getContext('2d');
        new Chart(statusCtx, {
            type: 'bar',
            data: {
                labels: @json(array_keys($statusData)),
                datasets: [{
                    label: 'Submissions by Status',
                    data: @json(array_values($statusData)),
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Topic Chart
        const topicCtx = document.getElementById('topic-chart-canvas').getContext('2d');
        new Chart(topicCtx, {
            type: 'pie',
            data: {
                labels: @json(array_keys($topicData)),
                datasets: [{
                    label: 'Submissions by Topic',
                    data: @json(array_values($topicData)),
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.2)',
                        'rgba(75, 192, 192, 0.2)',
                        'rgba(255, 206, 86, 0.2)',
                        'rgba(153, 102, 255, 0.2)',
                        'rgba(255, 159, 64, 0.2)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(153, 102, 255, 1)',
                        'rgba(255, 159, 64, 1)'
                    ],
                    borderWidth: 1
                }]
            }
        });

        // Event Chart
        const eventCtx = document.getElementById('event-chart-canvas').getContext('2d');
        new Chart(eventCtx, {
            type: 'bar',
            data: {
                labels: @json(array_keys($eventData)),
                datasets: [{
                    label: 'Submissions by Event',
                    data: @json(array_values($eventData)),
                    backgroundColor: 'rgba(255, 159, 64, 0.2)',
                    borderColor: 'rgba(255, 159, 64, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Theme Chart
        const themeCtx = document.getElementById('theme-chart-canvas').getContext('2d');
        new Chart(themeCtx, {
            type: 'bar',
            data: {
                labels: @json(array_keys($themeData)),
                datasets: [{
                    label: 'Submissions by Session',
                    data: @json(array_values($themeData)),
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Registration Status Chart
        const registrationStatusCtx = document.getElementById('registration-status-chart-canvas').getContext('2d');
        new Chart(registrationStatusCtx, {
            type: 'bar',
            data: {
                labels: @json(array_keys($registrationStatusData)),
                datasets: [{
                    label: 'Registrations by Status',
                    data: @json(array_values($registrationStatusData)),
                    backgroundColor: 'rgba(153, 102, 255, 0.2)',
                    borderColor: 'rgba(153, 102, 255, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Send Invoice Chart
        const sendInvoiceCtx = document.getElementById('send-invoice-chart-canvas').getContext('2d');
        new Chart(sendInvoiceCtx, {
            type: 'pie',
            data: {
                labels: @json(array_keys($sendInvoiceData)),
                datasets: [{
                    label: 'Send Invoice Reminders',
                    data: @json(array_values($sendInvoiceData)),
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.2)',
                        'rgba(75, 192, 192, 0.2)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(75, 192, 192, 1)'
                    ],
                    borderWidth: 1
                }]
            }
        });
    });
</script>
@endsection