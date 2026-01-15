<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Deligate Portal</title>
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link href="{{ asset('css/plugins/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.9.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
    <link href="{{ asset('css/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/adminlte.min.css') }}" rel="stylesheet">
    <!-- <link rel="icon" href="https://www.iaamonline.org/image/setting/1586513802logoBlue.svg?v=2" /> -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/favicon-32x32.png')}}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
    .table-responsive {
        height: 500px;
        overflow-y: auto;
    }

    thead th {
        position: sticky;
        top: 0;
        background-color: #fff;
        z-index: 1;
    }

    tbody tr:nth-child(odd) {
        background-color: #f9f9f9;
    }

    tbody tr:nth-child(even) {
        background-color: #fff;
    }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="hold-transition sidebar-mini layout-fixed sidebar-collapse">
    <div class="wrapper">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
                <!-- <li class="nav-item d-none d-sm-inline-block">
        <a href="../../index3.html" class="nav-link">Home</a>
      </li> -->
                <!-- <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Contact</a>
      </li> -->
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">
                <!-- Navbar Search -->


                <!-- Messages Dropdown Menu -->

                <!-- Notifications Dropdown Menu -->

                <li class="nav-item">
                    <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                        <i class="fas fa-expand-arrows-alt"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                        {{ __('Logout') }}
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                <li>
            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->


        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="/dashboard" class="brand-link">
                <img src="{{ asset('img/iaamonline.png') }}" alt="AdminLTE Logo"
                    class="brand-image img-circle elevation-3" style="opacity: .8">
                
                @role('admin')
                    <span class="brand-text font-weight-light">IAAM Panel</span>
                @endrole

                @role('user')
                    <span class="brand-text font-weight-light">IAAM Portal</span>
                @endrole
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar user (optional) -->
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    @php
                        $avatar = auth()->user()->avatar 
                            ? asset('storage/' . auth()->user()->avatar) 
                            : asset('images/dummy-user.png');
                    @endphp

                    <!-- <div class="image">
                        <img src="{{ $avatar }}"
                            onerror="this.onerror=null;this.src='{{ asset('images/dummy-user.png') }}';"
                            class="img-circle elevation-2"
                            alt="User Image"
                            width="100"
                            height="100">
                    </div> -->
                    <div class="image">
                        @if(auth()->user()->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
                                onerror="this.onerror=null;this.style.display='none'; this.nextElementSibling.style.display='inline-block';"
                                class="rounded-circle img-thumbnail"
                                alt="User Image"
                                width="100"
                                height="100">
                            <i class="bi bi-person-circle fs-1 d-none text-white" style="font-size: 22px;"></i>
                        @else
                            <i class="bi bi-person-circle text-white" style="font-size: 22px;"></i>
                        @endif
                    </div>
                    <div class="info">
                        <a href="#" class="d-block">{{ auth()->user()->title . auth()->user()->first_name . " " . auth()->user()->last_name}}</a>
                    </div>

                </div>
                

                <!-- SidebarSearch Form -->
                @role('admin')
                <div class="form-inline">
                    <div class="input-group" data-widget="sidebar-search">
                        <input class="form-control form-control-sidebar" type="search" placeholder="Search"
                            aria-label="Search">
                        <div class="input-group-append">
                            <button class="btn btn-sidebar">
                                <i class="fas fa-search fa-fw"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @endrole

                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">
                        <!-- Dashboard Menu -->
                        <li class="nav-item">

                            @role('user')
                            <a href="{{ route('dashboard')}}" class="nav-link">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>
                                    Dashboard
                                    {{-- <i class="right fas fa-angle-left"></i> --}}
                                </p>
                            </a>
                            @endrole
                            {{-- <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="/dashboard" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Dashboard</p>
                                    </a>
                                </li>
                            </ul> --}}
                        </li>

                        @role('user')
                        <!-- Submission Menu -->
                         <li class="nav-item">
                            <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-file-alt"></i>
                                <p>
                                    Submission
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('user.abstract.index') }}" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Abstract Submission</p>
                                    </a>
                                </li>
                                 <li class="nav-item">
                                    <a href="{{ route('user.abstract.submission') }}" class="nav-link">
                                     <i class="nav-icon fas fa-file-alt"></i>   
                                    <p>Submit Abstract Submission</p>
                                   </a>
                               </li>
                            </ul>
                        </li>

                        
                      
                        @endrole

                        
                        @role('user')
                         <!-- Submission Menu -->
                         <li class="nav-item">
                            <a href="{{ route('user.congress.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-pencil-alt"></i>
                                <p>
                                   Congress Registration
                                    {{-- <i class="right fas fa-angle-left"></i> --}}
                                </p>
                            </a>
                            {{-- <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="/registrations" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Congress Registrations</p>
                                    </a>
                                </li>
                            </ul> --}}
                        </li>
                        @endrole


                        @role('user')
                         <!-- Submission Menu -->
                         <li class="nav-item">
                            <a href="{{ route('stripe.invoices') }}" class="nav-link">
                            <i class="nav-icon fas fa-file-invoice"></i>
                                <p>
                                   Manage Invoices
                                    {{-- <i class="right fas fa-angle-left"></i> --}}
                                </p>
                            </a>
                            {{-- <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Manage Invoices</p>
                                    </a>
                                </li>
                            </ul> --}}
                        </li>
                        @endrole


                        @role('user')
                         <!-- Submission Menu -->
                         <li class="nav-item">
                            <a href="{{ route('nomination.form') }}" class="nav-link">
                            <i class="nav-icon fas fa-id-badge"></i>
                                <p>
                                   Submit your Nominations
                                    {{-- <i class="right fas fa-angle-left"></i> --}}
                                </p>
                            </a>
                            {{-- <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Submit your Nominations</p>
                                    </a>
                                </li>
                            </ul> --}}
                        </li>
                        @endrole

                        @role('user')
                         <!-- Submission Menu -->
                         <li class="nav-item">
                            <a href="{{ route('membership.form') }}" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                                <p>
                                   Become an IAAM Member
                                    {{-- <i class="right fas fa-angle-left"></i> --}}
                                </p>
                            </a>
                            {{-- <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Become an IAAM Member</p>
                                    </a>
                                </li>
                            </ul> --}}
                        </li>
                        @endrole

                        @role('user')
                         <!-- Submission Menu -->
                         <li class="nav-item">
                            <a href="{{ route('certificate.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-file-invoice"></i>
                                <p>
                                   Manage Certificates
                                    {{-- <i class="right fas fa-angle-left"></i> --}}
                                </p>
                            </a>
                            {{-- <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Manage Invoices</p>
                                    </a>
                                </li>
                            </ul> --}}
                        </li>
                        @endrole

                        @role('user')
                         <li class="nav-item">
                            <a href="{{ route('profile.edit') }}" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                                <p>
                                   Your Profile
                                    {{-- <i class="right fas fa-angle-left"></i> --}}
                                </p>
                            </a>
                            {{-- <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Become an IAAM Member</p>
                                    </a>
                                </li>
                            </ul> --}}
                        </li>
                        @endrole


                        @role('admin')
                            <!-- Submission Menu -->
                            <li class="nav-item">
                            <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                                <p>
                                    Users
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="/users" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Manage Users</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endrole

                        @role('admin')
                        <!-- Submission Menu -->
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-file-alt"></i>
                                <p>
                                    Submission
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="/abstracts" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Abstract Submission</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endrole

                        @role('admin')
                         <!-- Submission Menu -->
                         <li class="nav-item">
                            <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-pencil-alt"></i>
                                <p>
                                   Congress Registrations
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="/registrations" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Congress Registrations</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endrole

                        @role('admin')
                        <!-- Events Menu -->
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-calendar-alt"></i>
                                <p>
                                    Events
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="/events" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Manage Events</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endrole

                        @role('admin')
                        <!-- Topic Congress Menu -->
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-flag"></i>
                                <p>
                                    Topic Congress
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="/topic_congress" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Manage Topic Congress</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endrole

                        @role('admin')
                        <!-- Manage Themes Menu -->
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-calendar-check"></i>
                                <p>
                                    Session
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('themes.index') }}" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Manage Session</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endrole

                        @role('admin')
                         <!-- Manage Themes Menu -->
                         <li class="nav-item">
                            <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-file-powerpoint"></i>
                                <p>
                                 Mode of Presentation 
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('modes.index') }}" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Manage Presentation </p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endrole

                        @role('admin')
                         <!-- Submission Menu -->
                         <li class="nav-item">
                            <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-id-badge"></i>
                                <p>
                                    Membership
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="/membership" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Manager Membership</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endrole

                        @role('admin')
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-id-badge"></i>
                                <p>
                                    Nomination
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="/nomination" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Manager Nomination</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endrole

                        @role('admin')
                         <!-- Submission Menu -->
                         <li class="nav-item">
                            <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-envelope"></i>
                                <p>
                                    Email Template
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="/email-templates" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Manager Email Template</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endrole

                        @role('admin')
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-user-times"></i>
                                <p>
                                    Unsubscribed
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="/unsubscribed" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Unsubscribed</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endrole

                        @role('admin')
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-file-alt"></i>
                                <p>
                                    Yes No Form
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="/yes-no-form" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Yes No Form</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endrole

                        @role('admin')
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-file-powerpoint"></i>
                                <p>
                                    Proposals
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="/proposals" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Proposals</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endrole

                        @role('admin')
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-database"></i>
                                <p>
                                    Internal Data
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="/internal-data" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Internal Data</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endrole

                    </ul>
                    
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>
        @yield('content')
        <footer class="main-footer">
            <!-- <div class="float-right d-none d-sm-block">
                <b>Version</b> 3.2.0
            </div> -->
            <strong>Copyright &copy; 2010 - 2025 IAAM. All Rights Reserved.</strong>
        </footer>
    </div>
    <script src="{{ asset('js/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('js/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/adminlte.min.js') }}"></script>
    <!-- Include jQuery (if not already included) -->




    <script>
             let currentRegistrationId;

            function openDueDateModal(id, currentDueDate) {
                  // Get today's date
                const today = new Date().toISOString().split('T')[0];
                
                // Set the min attribute to today's date
                document.getElementById('newDueDate').setAttribute('min', today);
                currentRegistrationId = id; // Store the current registration ID
                $('#newDueDate').val(currentDueDate); // Set the current due date in the input
                $('#dueDateModal').modal('show'); // Show the modal
            }

        function submitDueDateUpdate() {
            const newDueDate = $('#newDueDate').val();

            if (!newDueDate) {
                showModalAlert('Please enter a new due date.', 'warning');
                return;
            }

            $.ajax({
                url: '{{ route('updateDueDate') }}', // Route to handle the due date update
                type: 'POST',
                data: {
                    id: currentRegistrationId,
                    due_date: newDueDate,
                    _token: '{{ csrf_token() }}'  // CSRF token for security
                },
                success: function(response) {
                    showAlert('Due date updated successfully', 'success');
                    $('#dueDateModal').modal('hide'); // Hide the modal
                    location.reload(); // Reload the page to see the changes
                },
                error: function(xhr) {
                    showAlert('Error updating due date', 'danger');
                }
            });
        }

    </script>
    <script>
    $(document).ready(function() {
        $('.user-details').on('click', function(e) {
            e.preventDefault();

            const userId = $(this).data('id');

            $.ajax({
                url: `/user/${userId}`,
                method: 'GET',
                success: function(user) {
                    $('#userName').text(user.title + ' ' + user.first_name + ' ' + user.last_name);
                    $('#userEmail').text(user.email);
                    $('#userAffiliation').text(user.affiliation ?? 'N/A');
                    $('#userPhone').text(user.work_phone ?? 'N/A');
                    $('#gender').text(user.gender ?? 'N/A');
                    $('#date_of_birth').text(user.date_of_birth ?? 'N/A');   
                    $('#userCountry').text(user.country?.name ?? 'N/A'); // Display country name
                    $('#userDetailsModal').modal('show');
                },
                error: function() {
                    alert('User details could not be retrieved. Please try again later.');
                }
            });
        });
    });

    $(document).ready(function() {
        $('.member-details').on('click', function(e) {
            e.preventDefault();

            const userId = $(this).data('id');

            $.ajax({
                url: `/member/${userId}`,
                method: 'GET',
                success: function(user) {
                    $('#userName').text(user.title + ' ' + user.first_name + ' ' + user.last_name);
                    $('#userEmail').text(user.email);
                    $('#userAffiliation').text(user.affiliation ?? 'N/A');
                    $('#userPhone').text(user.work_phone ?? 'N/A');
                    $('#gender').text(user.gender ?? 'N/A');
                    $('#date_of_birth').text(user.date_of_birth ?? 'N/A');   
                    $('#userCountry').text(user.country?.name ?? 'N/A'); // Display country name
                    $('#userDetailsModal').modal('show');
                },
                error: function() {
                    alert('Membership details could not be retrieved. Please try again later.');
                }
            });
        });
    });
</script>

<!-- Smooth Toggle Script -->
<script>
    $(document).ready(function() {
        // Handle filter toggle on button click
        $('#filter-toggle').click(function() {
            $('#filter-form').slideToggle(); // Slide the filter form up/down
            var icon = $('#filter-icon');
            
            // Toggle the "+" and "-" icons
            if (icon.hasClass('fa-plus')) {
                icon.removeClass('fa-plus').addClass('fa-minus'); // Show "-" icon
            } else {
                icon.removeClass('fa-minus').addClass('fa-plus'); // Show "+" icon
            }
        });
    });
</script>


</body>

</html>