@extends('layouts.app')
@section('content')
    <div class="page-wrapper">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h3 class="text-themecolor">{{ trans('lang.booking_plural') }}</h3>
            </div>
            <div class="col-md-7 align-self-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">{{ trans('lang.dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ trans('lang.booking_table') }}</li>
                </ol>
            </div>
            <div>
            </div>
        </div>
        <div class="container-fluid">
            <div id="data-table_processing" class="dataTables_processing panel panel-default" style="display: none;">
                {{ trans('lang.processing') }}
            </div>
            <div class="admin-top-section">
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex top-title-section pb-4 justify-content-between">
                            <div class="d-flex top-title-left align-self-center">
                                <span class="icon mr-3"><img src="{{ asset('images/booking.png') }}"></span>
                                <h3 class="mb-0">{{ trans('lang.booking_plural') }}</h3>
                                <span class="counter ml-3 total_count"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-list">
                <div class="row">
                    <div class="col-12">
                        {{-- The period picker and print button --}}
                        <div class="card border mb-3" id="booking_period_card">
                            <div class="card-body p-3">
                                <div class="d-flex flex-wrap align-items-center">
                                    <label class="mb-0 mr-2 font-weight-bold" for="booking_period">
                                        <i class="mdi mdi-calendar-clock mr-1"></i>{{ trans('lang.booking_history_period') }}
                                    </label>
                                    <select id="booking_period" class="form-control w-auto mr-2 mb-0">
                                        <option value="all">{{ trans('lang.booking_history_period_all') }}</option>
                                    </select>
                                    <div id="booking_period_custom" class="d-flex flex-wrap align-items-center mr-2" style="display:none;">
                                        <input type="date" id="booking_period_from" class="form-control w-auto mr-2 mb-0">
                                        <span class="mr-2">&ndash;</span>
                                        <input type="date" id="booking_period_to" class="form-control w-auto mr-2 mb-0">
                                        <button type="button" id="booking_period_apply" class="btn btn-primary btn-sm mr-2">{{ trans('lang.booking_history_period_apply') }}</button>
                                    </div>
                                    {{-- Point 72: export one status, or all of them --}}
                                    <label class="mb-0 mr-2 font-weight-bold" for="booking_status_filter">{{ trans('lang.booking_history_status') }}</label>
                                    <select id="booking_status_filter" class="form-control w-auto mr-2 mb-0">
                                        <option value="">{{ trans('lang.booking_history_status_all') }}</option>
                                        <option value="Order Placed">Order Placed</option>
                                        <option value="Order Accepted">Order Accepted</option>
                                        <option value="Order Assigned">Order Assigned</option>
                                        <option value="Order Ongoing">Order Ongoing</option>
                                        <option value="Order Completed">Order Completed</option>
                                        <option value="Order Cancelled">Order Cancelled</option>
                                        <option value="Order Rejected">Order Rejected</option>
                                    </select>
                                    <span id="booking_period_summary" class="text-muted small ml-auto mr-2"></span>
                                    <button type="button" id="booking_history_print" class="btn btn-outline-primary btn-sm">
                                        <i class="mdi mdi-printer mr-1"></i>{{ trans('lang.booking_history_print') }}
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Shown only on paper when printed --}}
                        <div class="col-12 order-print-only mb-3" id="booking_history_print_header" style="display:none;">
                            <h3 class="mb-1">{{ trans('lang.booking_history_print_title') }}</h3>
                            <p class="mb-0 small"><strong>{{ trans('lang.service_provider') }}:</strong> <span id="print_provider"></span></p>
                            <p class="mb-0 small"><strong>{{ trans('lang.booking_history_print_period') }}:</strong> <span id="print_period"></span></p>
                            <p class="mb-0 small"><strong>{{ trans('lang.booking_history_print_status') }}:</strong> <span id="print_status"></span></p>
                            <p class="mb-0 small"><strong>{{ trans('lang.total_bookings') }}:</strong> <span id="print_total_bookings"></span> | <strong>{{ trans('lang.total_amount') }}:</strong> <span id="print_total_amount"></span></p>
                            <p class="mb-2 small"><strong>{{ trans('lang.booking_history_print_generated') }}:</strong> <span id="print_generated"></span></p>
                            <hr class="mt-2 mb-2">
                        </div>

                        <ul class="nav nav-pills mb-3 " role="tablist">
                            <li class="nav-item">
                                <a class="nav-link new_booking_list" data-toggle="pill" href="#new_booking_list" role="tab">{{ trans('lang.new_bookings') }}</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link today_booking_list" data-toggle="pill" href="#today_booking_list" role="tab">{{ trans('lang.today') }}</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link upcoming_booking_list" data-toggle="pill" href="#upcoming_booking_list" role="tab">{{ trans('lang.upcoming') }}</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link completed_booking_list" data-toggle="pill" href="#completed_booking_list" role="tab">{{ trans('lang.completed') }}</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link canceled_booking_list" data-toggle="pill" href="#canceled_booking_list" role="tab">{{ trans('lang.canceled') }}</a>
                            </li>
                            {{-- Point 72: every booking, whatever its status - the
                                 only tab where "export one status, or all" can
                                 mean ALL. --}}
                            <li class="nav-item">
                                <a class="nav-link all_booking_list" data-toggle="pill" href="#all_booking_list" role="tab">{{ trans('lang.all_bookings') }}</a>
                            </li>
                        </ul>
                        <div class="card border">
                            <div class="card-header d-flex justify-content-between align-items-center border-0">
                                <div class="card-header-title">
                                    <h3 class="text-dark-2 mb-2 h4">{{ trans('lang.booking_table') }}</h3>
                                    <p class="mb-0 text-dark-2">{{ trans('lang.booking_table_text') }}</p>
                                </div>
                                <div class="card-header-right d-flex align-items-center">
                                    <div class="card-header-btn mr-3">
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="tab-content">
                                    <div class="tab-pane" id="all_booking_list" role="tabpanel">
                                        <div class="table-responsive m-t-10">
                                            <div class="dropdown text-right">
                                                <button class="btn btn-outline-primary dropdown-toggle custom-export-btn" type="button" id="exportDropdownAll" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="mdi mdi-cloud-download"></i> {{ trans('lang.export_as') }}
                                                </button>
                                                <ul class="dropdown-menu " aria-labelledby="exportDropdownAll">
                                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportBookingData('all_bookings','excel')">{{ trans('lang.export_excel') }}</a></li>
                                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportBookingData('all_bookings','pdf')">{{ trans('lang.export_pdf') }}</a></li>
                                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportBookingData('all_bookings','csv')">{{ trans('lang.export_csv') }}</a></li>
                                                </ul>
                                            </div>
                                            <table id="allBookingTable" class="display nowrap table table-hover table-striped table-bordered table table-striped" cellspacing="0" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>{{ trans('lang.booking_id') }}</th>
                                                        <th>{{ trans('lang.order_user_id') }}</th>
                                                        <th>{{ trans('lang.status') }}</th>
                                                        <th>{{ trans('lang.amount') }}</th>
                                                        <th>{{ trans('lang.booking_date') }}</th>
                                                        <th>{{ trans('lang.created_at') }}</th>
                                                        <th>{{ trans('lang.service') }}</th>
                                                        <th>{{ trans('lang.actions') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="all_bookings_row"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="new_booking_list" role="tabpanel">
                                        <div class="table-responsive m-t-10">
                                            <div class="dropdown text-right">
                                                <button class="btn btn-outline-primary dropdown-toggle custom-export-btn" type="button" id="exportDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="mdi mdi-cloud-download"></i> {{ trans('lang.export_as') }}
                                                </button>
                                                <ul class="dropdown-menu " aria-labelledby="exportDropdown">
                                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportBookingData('new_bookings','excel')">{{ trans('lang.export_excel') }}</a></li>
                                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportBookingData('new_bookings','pdf')">{{ trans('lang.export_pdf') }}</a></li>
                                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportBookingData('new_bookings','csv')">{{ trans('lang.export_csv') }}</a></li>
                                                </ul>
                                            </div>
                                            <table id="newBookingTable" class="display nowrap table table-hover table-striped table-bordered table table-striped" cellspacing="0" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>{{ trans('lang.booking_id') }}</th>
                                                        <th>{{ trans('lang.order_user_id') }}</th>
                                                        <th>{{ trans('lang.status') }}</th>
                                                        <th>{{ trans('lang.amount') }}</th>
                                                        <th>{{ trans('lang.booking_date') }}</th>
                                                        <th>{{ trans('lang.created_at') }}</th>
                                                        <th>{{ trans('lang.service') }}</th>
                                                        <th>{{ trans('lang.actions') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="new_bookings_row"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="today_booking_list" role="tabpanel">
                                        <div class="table-responsive m-t-10">
                                            <div class="dropdown text-right">
                                                <button class="btn btn-outline-primary dropdown-toggle custom-export-btn" type="button" id="exportDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="mdi mdi-cloud-download"></i> {{ trans('lang.export_as') }}
                                                </button>
                                                <ul class="dropdown-menu " aria-labelledby="exportDropdown">
                                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportBookingData('today_bookings','excel')">{{ trans('lang.export_excel') }}</a></li>
                                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportBookingData('today_bookings','pdf')">{{ trans('lang.export_pdf') }}</a></li>
                                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportBookingData('today_bookings','csv')">{{ trans('lang.export_csv') }}</a></li>
                                                </ul>
                                            </div>
                                            <table id="todayBookingTable" class="display nowrap table table-hover table-striped table-bordered table table-striped" cellspacing="0" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>{{ trans('lang.booking_id') }}</th>
                                                        <th>{{ trans('lang.order_user_id') }}</th>
                                                        <th>{{ trans('lang.status') }}</th>
                                                        <th>{{ trans('lang.amount') }}</th>
                                                        <th>{{ trans('lang.booking_date') }}</th>
                                                        <th>{{ trans('lang.created_at') }}</th>
                                                        <th>{{ trans('lang.service') }}</th>
                                                        <th>{{ trans('lang.actions') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="today_bookings_row"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="upcoming_booking_list" role="tabpanel">
                                        <div class="table-responsive m-t-10">
                                            <div class="dropdown text-right">
                                                <button class="btn btn-outline-primary dropdown-toggle custom-export-btn" type="button" id="exportDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="mdi mdi-cloud-download"></i> {{ trans('lang.export_as') }}
                                                </button>
                                                <ul class="dropdown-menu " aria-labelledby="exportDropdown">
                                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportBookingData('upcoming_bookings','excel')">{{ trans('lang.export_excel') }}</a></li>
                                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportBookingData('upcoming_bookings','pdf')">{{ trans('lang.export_pdf') }}</a></li>
                                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportBookingData('upcoming_bookings','csv')">{{ trans('lang.export_csv') }}</a></li>
                                                </ul>
                                            </div>
                                            <table id="upcomingBookingTable" class="display nowrap table table-hover table-striped table-bordered table table-striped" cellspacing="0" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>{{ trans('lang.booking_id') }}</th>
                                                        <th>{{ trans('lang.order_user_id') }}</th>
                                                        <th>{{ trans('lang.status') }}</th>
                                                        <th>{{ trans('lang.amount') }}</th>
                                                        <th>{{ trans('lang.booking_date') }}</th>
                                                        <th>{{ trans('lang.created_at') }}</th>
                                                        <th>{{ trans('lang.service') }}</th>
                                                        <th>{{ trans('lang.actions') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="upcoming_bookings_row"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="completed_booking_list" role="tabpanel">
                                        <div class="table-responsive m-t-10">
                                            <div class="dropdown text-right">
                                                <button class="btn btn-outline-primary dropdown-toggle custom-export-btn" type="button" id="exportDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="mdi mdi-cloud-download"></i> {{ trans('lang.export_as') }}
                                                </button>
                                                <ul class="dropdown-menu " aria-labelledby="exportDropdown">
                                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportBookingData('completed_bookings','excel')">{{ trans('lang.export_excel') }}</a></li>
                                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportBookingData('completed_bookings','pdf')">{{ trans('lang.export_pdf') }}</a></li>
                                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportBookingData('completed_bookings','csv')">{{ trans('lang.export_csv') }}</a></li>
                                                </ul>
                                            </div>
                                            <table id="completedBookingTable" class="display nowrap table table-hover table-striped table-bordered table table-striped" cellspacing="0" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>{{ trans('lang.booking_id') }}</th>
                                                        <th>{{ trans('lang.order_user_id') }}</th>
                                                        <th>{{ trans('lang.status') }}</th>
                                                        <th>{{ trans('lang.amount') }}</th>
                                                        <th>{{ trans('lang.booking_date') }}</th>
                                                        <th>{{ trans('lang.created_at') }}</th>
                                                        <th>{{ trans('lang.service') }}</th>
                                                        <th>{{ trans('lang.actions') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="completed_bookings_row"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="canceled_booking_list" role="tabpanel">
                                        <div class="table-responsive m-t-10">
                                            <div class="dropdown text-right">
                                                <button class="btn btn-outline-primary dropdown-toggle custom-export-btn" type="button" id="exportDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="mdi mdi-cloud-download"></i> {{ trans('lang.export_as') }}
                                                </button>
                                                <ul class="dropdown-menu " aria-labelledby="exportDropdown">
                                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportBookingData('cancel_bookings','excel')">{{ trans('lang.export_excel') }}</a></li>
                                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportBookingData('cancel_bookings','pdf')">{{ trans('lang.export_pdf') }}</a></li>
                                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportBookingData('cancel_bookings','csv')">{{ trans('lang.export_csv') }}</a></li>
                                                </ul>
                                            </div>
                                            <table id="cancelBookingTable" class="display nowrap table table-hover table-striped table-bordered table table-striped" cellspacing="0" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>{{ trans('lang.booking_id') }}</th>
                                                        <th>{{ trans('lang.order_user_id') }}</th>
                                                        <th>{{ trans('lang.status') }}</th>
                                                        <th>{{ trans('lang.amount') }}</th>
                                                        <th>{{ trans('lang.booking_date') }}</th>
                                                        <th>{{ trans('lang.created_at') }}</th>
                                                        <th>{{ trans('lang.service') }}</th>
                                                        <th>{{ trans('lang.actions') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="cancel_bookings_row"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.21/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
    <script type="text/javascript">
        var database = firebase.firestore();
        var offest = 1;
        var pagesize = 10;
        var end = null;
        var endarray = [];
        var start = null;
        var provider_id = "<?php echo $id; ?>";
        var append_list = '';
        var user_number = [];
        let filteredRecords=[];
        var currentDateTime = new Date();
        var startOfToday = new Date(currentDateTime);
        startOfToday.setHours(0, 0, 0, 0);
        var endOfToday = new Date(currentDateTime);
        endOfToday.setHours(23, 59, 59, 999);
        var startTimestamp = firebase.firestore.Timestamp.fromDate(startOfToday);
        var endTimestamp = firebase.firestore.Timestamp.fromDate(endOfToday);
        var newBookingRef = database.collection('provider_orders').where('provider.author', "==", provider_id).where('status', '==', 'Order Placed').orderBy('createdAt', 'desc');
        var todayBookingRef = database.collection('provider_orders').where('newScheduleDateTime', '>=', startTimestamp).where('newScheduleDateTime', '<=', endTimestamp).where('provider.author', "==", provider_id).where('status', 'in', ['Order Accepted', 'Order Assigned', 'Order Ongoing']);
        var upcomingBookingRef = database.collection('provider_orders').where('provider.author', "==", provider_id).where('status', 'in', ['Order Accepted', 'Order Assigned']).where('newScheduleDateTime', '>=', endTimestamp);
        var completedBookingRef = database.collection('provider_orders').where('provider.author', "==", provider_id).where('status', '==', 'Order Completed').orderBy('createdAt', 'desc');
        var cancelBookingRef = database.collection('provider_orders').where('provider.author', "==", provider_id).where('status', 'in', ['Order Cancelled', 'Order Rejected']).orderBy('createdAt', 'desc');
        /* Point 72 - every booking. Equality filters only, so no new index;
           the table sorts on the page. */
        var allBookingRef = database.collection('provider_orders').where('provider.author', "==", provider_id);
        var section_id = '<?php if (@$_COOKIE['ondemand_section_id']) {
            echo @$_COOKIE['ondemand_section_id'];
        } else {
            echo '';
        } ?>';
        if (section_id != '') {
            newBookingRef = newBookingRef.where('sectionId', '==', section_id);
            todayBookingRef = todayBookingRef.where('sectionId', '==', section_id);
            upcomingBookingRef = upcomingBookingRef.where('sectionId', '==', section_id);
            completedBookingRef = completedBookingRef.where('sectionId', '==', section_id);
            cancelBookingRef = cancelBookingRef.where('sectionId', '==', section_id);
            allBookingRef = allBookingRef.where('sectionId', '==', section_id);
        }
        var orderStatus = '<?php if (isset($_GET['status'])) {
            echo $_GET['status'];
        } else {
            echo '';
        } ?>';
        var currentCurrency = '';
        var currencyAtRight = false;
        var decimal_degits = 0;
        var refCurrency = database.collection('currencies').where('isActive', '==', true);
        refCurrency.get().then(async function(snapshots) {
            var currencyData = snapshots.docs[0].data();
            currentCurrency = currencyData.symbol;
            currencyAtRight = currencyData.symbolAtRight;
            if (currencyData.decimal_degits) {
                decimal_degits = currencyData.decimal_degits;
            }
        });

        var currentActiveTable = null;
        var currentActiveTableId = '#newBookingTable';
        var bookingPeriodFrom = null;
        var bookingPeriodTo = null;
        var bookingPeriodLabel = '';
        var periodsPopulated = false;
        var totalFilteredBookingAmount = 0;
        var currentProviderTitle = '';

        database.collection('users').doc(provider_id).get().then(function(doc) {
            if (doc.exists) {
                var data = doc.data();
                currentProviderTitle = ((data.firstName || '') + ' ' + (data.lastName || '')).trim();
                if (!currentProviderTitle) {
                    currentProviderTitle = data.phoneNumber || 'Provider';
                }
            }
        });

        function getBookingDate(booking) {
            if (booking.createdAt && typeof booking.createdAt.toDate === 'function') {
                return booking.createdAt.toDate();
            }
            if (booking.newScheduleDateTime && typeof booking.newScheduleDateTime.toDate === 'function') {
                return booking.newScheduleDateTime.toDate();
            }
            if (booking.scheduleDateTime && typeof booking.scheduleDateTime.toDate === 'function') {
                return booking.scheduleDateTime.toDate();
            }
            return null;
        }

        /* ---- Point 72: export by booking status ----------------------------
         * Point 53 exported every booking of the period. The client asked to
         * choose ONE status, or all. The list, the totals, the print and the
         * Excel / PDF / CSV exports all follow this choice, like the period.
         * The other tabs are each a group of statuses, so choosing a status
         * opens All bookings, where every status is present. */
        var bookingStatusFilter = '';

        function withinBookingStatus(booking) {
            return !bookingStatusFilter || booking.status === bookingStatusFilter;
        }

        function populateBookingPeriods(snapshots) {
            if (periodsPopulated) return;
            var seen = {};
            var months = [];
            snapshots.docs.forEach(function (doc) {
                var date = getBookingDate(doc.data());
                if (!date) return;
                var key = date.getFullYear() + '-' + ('0' + (date.getMonth() + 1)).slice(-2);
                if (!seen[key]) {
                    seen[key] = true;
                    months.push({
                        key: key,
                        label: date.toLocaleString('en-US', { month: 'long', year: 'numeric' })
                    });
                }
            });
            if (months.length === 0) return;
            months.sort(function (a, b) { return a.key < b.key ? 1 : -1; });

            var select = $('#booking_period');
            select.find('option:not([value="all"])').remove();
            months.forEach(function (month) {
                select.append($('<option>').val('month:' + month.key).text(month.label));
            });
            select.append($('<option>').val('custom').text("{{ trans('lang.booking_history_period_custom') }}"));
            periodsPopulated = true;
        }

        function withinBookingPeriod(booking) {
            if (!bookingPeriodFrom && !bookingPeriodTo) {
                return true;
            }
            var date = getBookingDate(booking);
            if (!date) {
                return true;
            }
            if (bookingPeriodFrom && date < bookingPeriodFrom) { return false; }
            if (bookingPeriodTo && date > bookingPeriodTo) { return false; }
            return true;
        }

        function setBookingPeriodSummary(label) {
            bookingPeriodLabel = label || '';
            $('#booking_period_summary').text(label
                ? "{{ trans('lang.booking_history_period_showing') }}".replace(':period', label)
                : '');
        }
        $(document).on('click', '.new_booking_list', function() {
            getNewBookings();
        });
        $(document).on('click', '.today_booking_list', function() {
            getTodayBookings();
        });
        $(document).on('click', '.upcoming_booking_list', function() {
            getUpcomingBookings();
        });
        $(document).on('click', '.completed_booking_list', function() {
            getCompletedBookings();
        });
        $(document).on('click', '.canceled_booking_list', function() {
            getCancelBookings();
        });
        $(document).on('click', '.all_booking_list', function() {
            getAllBookings();
        });
        $(document).ready(function() {
            $(document.body).on('click', '.redirecttopage', function() {
                var url = $(this).attr('data-url');
                window.location.href = url;
            });
            if (orderStatus == "order-placed") {
                $('.new_booking_list').addClass('active');
                $('#new_booking_list').addClass('active');
                getNewBookings();
            } else if (orderStatus == "order-today" || orderStatus == "order-ongoing") {
                $('.today_booking_list').addClass('active');
                $('#today_booking_list').addClass('active');
                getTodayBookings();
            } else if (orderStatus == "order-upcoming") {
                $('.upcoming_booking_list').addClass('active');
                $('#upcoming_booking_list').addClass('active');
                getUpcomingBookings();
            } else if (orderStatus == "order-completed") {
                $('.completed_booking_list').addClass('active');
                $('#completed_booking_list').addClass('active');
                getCompletedBookings();
            } else if (orderStatus == "order-canceled") {
                $('.canceled_booking_list').addClass('active');
                $('#canceled_booking_list').addClass('active');
                getCancelBookings();
            } else {
                $('.new_booking_list').addClass('active');
                $('#new_booking_list').addClass('active');
                getNewBookings();
            }
            database.collection('sections').where('serviceTypeFlag', '==', 'ondemand-service').get().then(async function(snapshots) {
                snapshots.docs.forEach((listval) => {
                    var data = listval.data();
                    $('#section_id').append($("<option></option>")
                        .attr("value", data.id)
                        .text(data.name));
                })
                checkSection = "{{ @$_COOKIE['ondemand_section_id'] }}";
                (checkSection != '') ? $('#section_id').val(checkSection): $('#section_id').val('');
            })
        });
        function resetDataTable(tableId, refVar) {
            if ($.fn.DataTable.isDataTable(tableId)) {
                let table = $(tableId).DataTable();
                table.destroy();
            }
            mainDataTable(tableId, refVar);
        }
        function getNewBookings() {
            resetDataTable('#newBookingTable', newBookingRef);
        }
        function getTodayBookings() {
            resetDataTable('#todayBookingTable', todayBookingRef);
        }
        function getUpcomingBookings() {
            resetDataTable('#upcomingBookingTable', upcomingBookingRef);
        }
        function getCompletedBookings() {
            resetDataTable('#completedBookingTable', completedBookingRef);
        }
        function getCancelBookings() {
            resetDataTable('#cancelBookingTable', cancelBookingRef);
        }
        function getAllBookings() {
            resetDataTable('#allBookingTable', allBookingRef);
        }
        function mainDataTable(tableName, refVar) {
            jQuery("#data-table_processing").show();
            const table = $(tableName).DataTable({
                pageLength: 10,
                processing: false,
                serverSide: true,
                responsive: true,
                ajax: async function(data, callback, settings) {
                    const start = data.start;
                    const length = data.length;
                    const searchValue = data.search.value.toLowerCase();
                    const orderColumnIndex = data.order[0].column;
                    const orderDirection = data.order[0].dir;
                    const orderableColumns = ['id', 'authorName', 'status', 'price', 'bookingDateTime', 'createdAt', 'serviceName', ''];
                    const orderByField = orderableColumns[orderColumnIndex];
                    if (searchValue.length >= 3 || searchValue.length === 0) {
                        $('#data-table_processing').show();
                    }
                    try {
                        const querySnapshot = await refVar.get();
                        populateBookingPeriods(querySnapshot);
                        if (querySnapshot.empty) {
                            $('.total_count').text(0);
                            $('#data-table_processing').hide();
                            callback({
                                draw: data.draw,
                                recordsTotal: 0,
                                recordsFiltered: 0,
                                data: []
                            });
                            return;
                        }
                        let records = [];
                        filteredRecords = [];
                        totalFilteredBookingAmount = 0;
                        await Promise.all(querySnapshot.docs.map(async (doc) => {
                            let childData = doc.data();
                            childData.id = doc.id;
                            if (!withinBookingPeriod(childData)) {
                                return;
                            }
                            if (!withinBookingStatus(childData)) {
                                return;
                            }
                            var authorName = (childData.author != undefined) ? (childData.author.firstName + ' ' + childData.author.lastName) : '';
                            childData.authorName = authorName ? authorName : '';
                            var price = buildHTMLProductstotal(childData);
                            if (childData.status != 'Order Completed' && childData.provider.priceUnit == 'Hourly') {
                                var perHourPrice = parseFloat(childData.provider.price);
                                if (childData.provider.disPrice != null && childData.provider.disPrice != undefined && childData.provider.disPrice != '' && childData.provider.disPrice != '0') {
                                    perHourPrice = parseFloat(childData.provider.disPrice)
                                }
                                if (currencyAtRight) {
                                    perHourPrice = perHourPrice.toFixed(decimal_degits) + "" + currentCurrency;
                                } else {
                                    perHourPrice = currentCurrency + "" + perHourPrice.toFixed(decimal_degits);
                                }
                                price = perHourPrice + '/hr';
                            }
                            if (childData.hasOwnProperty("scheduleDateTime")) {
                                childData.bookingDateTime = childData.scheduleDateTime;
                            }
                            if (childData.hasOwnProperty("newScheduleDateTime") && childData.newScheduleDateTime != null && childData.newScheduleDateTime != '') {
                                childData.bookingDateTime = childData.newScheduleDateTime;
                            }
                            childData.price = price ? price : 0.00;
                            var rawPrice = parseFloat(String(price).replace(/[^0-9.]/g, '')) || 0;
                            totalFilteredBookingAmount += rawPrice;
                            childData.serviceName = childData.provider.title;
                            if (searchValue) {
                                var bookingDate = '';
                                var bookingTime = '';
                                if (childData.hasOwnProperty("scheduleDateTime")) {
                                    bookingDate = childData.scheduleDateTime.toDate().toDateString();
                                    bookingTime = childData.scheduleDateTime.toDate().toLocaleTimeString('en-US');
                                }
                                if (childData.hasOwnProperty("newScheduleDateTime") && childData.newScheduleDateTime != null && childData.newScheduleDateTime != '') {
                                    bookingDate = childData.newScheduleDateTime.toDate().toDateString();
                                    bookingTime = childData.newScheduleDateTime.toDate().toLocaleTimeString('en-US');
                                }
                                var bookingDateTime = bookingDate + ' ' + bookingTime;
                                var date = '';
                                var time = '';
                                if (childData.hasOwnProperty("createdAt") && childData.createdAt != '') {
                                    try {
                                        date = childData.createdAt.toDate().toDateString();
                                        time = childData.createdAt.toDate().toLocaleTimeString('en-US');
                                    } catch (err) {
                                    }
                                }
                                var createdAt = date + ' ' + time;
                                if (
                                    (childData.id && childData.id.toLowerCase().includes(searchValue)) ||
                                    (authorName && authorName.toLowerCase().includes(searchValue)) ||
                                    (childData.status && childData.status.toLowerCase().includes(searchValue)) ||
                                    (childData.price && childData.price.toLowerCase().includes(searchValue)) ||
                                    (serviceName && serviceName.toLowerCase().includes(searchValue)) ||
                                    (createdAt && createdAt.toString().toLowerCase().indexOf(searchValue) > -1) ||
                                    (bookingDateTime && bookingDateTime.toString().toLowerCase().indexOf(searchValue) > -1)
                                ) {
                                    filteredRecords.push(childData);
                                }
                            } else {
                                filteredRecords.push(childData);
                            }
                        }));
                        filteredRecords.sort((a, b) => {
                            let aValue = a[orderByField] ? a[orderByField].toString().toLowerCase().trim() : '';
                            let bValue = b[orderByField] ? b[orderByField].toString().toLowerCase().trim() : '';
                            if (orderByField === 'createdAt' && a[orderByField] != '' && b[orderByField] != '') {
                                try {
                                    aValue = a[orderByField] ? new Date(a[orderByField].toDate()).getTime() : 0;
                                    bValue = b[orderByField] ? new Date(b[orderByField].toDate()).getTime() : 0;
                                } catch (err) {}
                            }
                            if (orderByField === 'bookingDateTime' && a[orderByField] != '' && b[orderByField] != '') {
                                try {
                                    aValue = a[orderByField] ? new Date(a[orderByField].toDate()).getTime() : 0;
                                    bValue = b[orderByField] ? new Date(b[orderByField].toDate()).getTime() : 0;
                                } catch (err) {}
                            }
                            if (orderByField === 'price') {
                                const parseAmount = (amountString) => {
                                    return parseFloat(amountString.replace(/[$,]/g, ''));
                                };
                                aValue = a[orderByField] ? parseAmount(a[orderByField]) : 0;
                                bValue = b[orderByField] ? parseAmount(b[orderByField]) : 0;
                            }
                            if (orderDirection === 'asc') {
                                return (aValue > bValue) ? 1 : -1;
                            } else {
                                return (aValue < bValue) ? 1 : -1;
                            }
                        });
                        const totalRecords = filteredRecords.length;
                        $('.total_count').text(totalRecords);
                        const paginatedRecords = (length === -1) ? filteredRecords : filteredRecords.slice(start, start + length);
                        const formattedRecords = await Promise.all(paginatedRecords.map(async (childData) => {
                            return await buildHTML(childData);
                        }));
                        $('#data-table_processing').hide();
                        callback({
                            draw: data.draw,
                            recordsTotal: totalRecords,
                            recordsFiltered: totalRecords,
                            filteredData: filteredRecords,
                            data: formattedRecords
                        });
                    } catch (error) {
                        console.error("Error fetching data from Firestore:", error);
                        $('#data-table_processing').hide();
                        callback({
                            draw: data.draw,
                            recordsTotal: 0,
                            recordsFiltered: 0,
                            data: []
                        });
                    }
                },
                order: [
                    ['5', 'desc']
                ],
                columnDefs: [{
                        targets: [4, 5],
                        type: 'date',
                        render: function(data) {
                            return data;
                        }
                    },
                    {
                        orderable: false,
                        targets: [0, 6, 7]
                    },
                ],
                "language": datatableLang,
                destroy: true,
                initComplete: function() {
                    $('.dataTables_filter input').attr('placeholder', '{{trans('lang.search_here')}}').attr('autocomplete', 'new-password').val('');
                    $('.dataTables_filter label').contents().filter(function() {
                        return this.nodeType === 3;
                    }).remove();
                }
            });
            currentActiveTable = table;
            currentActiveTableId = tableName;
        }
        async function buildHTML(val) {
            var html = [];
            newdate = '';
            var id = val.id;
            var route1 = '{{ route('bookings.edit', ':id') }}';
            route1 = route1.replace(':id', id);
            var printRoute = '{{ route('bookings.print', ':id') }}';
            printRoute = printRoute.replace(':id', id);
            html.push('<td><a href="' + route1 + '">' + val.id + '</a></td>');
            html.push('<td><span data-spideli-account="users/' + (val.authorID || '') + '">' + val.authorName + '</span></td>');
            if (val.status == 'Order Placed') {
                html.push('<td class="order_placed"><span>' + val.status + '</span></td>');
            } else if (val.status == 'Order Assigned') {
                html.push('<td class="order_assigned"><span>' + val.status + '</span></td>');
            } else if (val.status == 'Order Ongoing') {
                html.push('<td class="order_ongoing"><span>' + val.status + '</span></td>');
            } else if (val.status == 'Order Accepted') {
                html.push('<td class="order_accept"><span>' + val.status + '</span></td>');
            } else if (val.status == 'Order Rejected') {
                html.push('<td class="order_rejected"><span>' + val.status + '</span></td>');
            } else if (val.status == 'Order Completed') {
                html.push('<td class="order_completed"><span>' + val.status + '</span></td>');
            } else if (val.status == 'Order Cancelled') {
                html.push('<td class="order_rejected"><span>' + val.status + '</span></td>');
            } else {
                html.push('<td class="order_completed"><span>' + val.status + '</span></td>');
            }
            var price = 0;
            html.push('<td>' + val.price + '</td>');
            var bookingDate = '';
            var bookingTime = '';
            if (val.hasOwnProperty("scheduleDateTime")) {
                bookingDate = val.scheduleDateTime.toDate().toDateString();
                bookingTime = val.scheduleDateTime.toDate().toLocaleTimeString('en-US');
            }
            if (val.hasOwnProperty("newScheduleDateTime") && val.newScheduleDateTime != null && val.newScheduleDateTime != '') {
                bookingDate = val.newScheduleDateTime.toDate().toDateString();
                bookingTime = val.newScheduleDateTime.toDate().toLocaleTimeString('en-US');
            }
            html.push('<td class="dt-time">' + bookingDate + ' ' + bookingTime + '</td>');
            var date = '';
            var time = '';
            if (val.hasOwnProperty("createdAt") && val.createdAt != '') {
                try {
                    date = val.createdAt.toDate().toDateString();
                    time = val.createdAt.toDate().toLocaleTimeString('en-US');
                } catch (err) {
                }
            }
            html.push('<td class="dt-time">' + date + ' ' + time + '</td>');
            html.push('<td>' + val.serviceName + '</td>');
            html.push('<span class="action-btn"><a href="' + printRoute + '"><i class="mdi mdi-printer" style="font-size:20px;"></i></a><a href="' + route1 + '"><i class="mdi mdi-lead-pencil"></i></a><a id="' + val.id + '" class="delete-btn" name="order-delete" href="javascript:void(0)"><i class="mdi mdi-delete"></i></a></span>');
            return html;
        }
        $(document).on("click", "a[name='order-delete']", function(e) {
            var id = this.id;
            database.collection('provider_orders').doc(id).delete().then(function(result) {
                window.location.href = '{{ url()->current() }}';
            });
        });
        function buildHTMLProductstotal(snapshotsProducts) {
            var adminCommission = snapshotsProducts.adminCommission;
            var discount = snapshotsProducts.discount;
            var couponCode = snapshotsProducts.couponCode;
            var extras = snapshotsProducts.extras;
            var extras_price = snapshotsProducts.extraCharges;
            var status = snapshotsProducts.status;
            var products = snapshotsProducts;
            var totalProductPrice = 0;
            var total_price = 0;
            var intRegex = /^\d+$/;
            var floatRegex = /^((\d+(\.\d *)?)|((\d*\.)?\d+))$/;
            var val = products;
            var sub_total = parseFloat(val.provider.price);
            if (val.provider.disPrice != null && val.provider.disPrice != undefined && val.provider.disPrice != '' && val.provider.disPrice != '0') {
                sub_total = parseFloat(val.provider.disPrice)
            }
            var price = sub_total;
            sub_total = parseFloat(val.quantity) * sub_total;
            total_price += parseFloat(sub_total);
            if (intRegex.test(discount) || floatRegex.test(discount)) {
                discount = parseFloat(discount).toFixed(decimal_degits);
                total_price -= parseFloat(discount);
                if (currencyAtRight) {
                    discount_val = discount + "" + currentCurrency;
                } else {
                    discount_val = currentCurrency + "" + discount;
                }
            }
            var tax = 0;
            taxlabel = '';
            taxlabeltype = '';
            if (snapshotsProducts.hasOwnProperty('taxSetting')) {
                var total_tax_amount = 0;
                for (var i = 0; i < snapshotsProducts.taxSetting.length; i++) {
                    var data = snapshotsProducts.taxSetting[i];
                    if (data.type && data.tax) {
                        if (data.type == "percentage") {
                            tax = (data.tax * total_price) / 100;
                            taxlabeltype = "%";
                        } else {
                            tax = data.tax;
                            taxlabeltype = "fix";
                        }
                        taxlabel = data.title;
                    }
                    total_tax_amount += parseFloat(tax);
                }
                total_price = parseFloat(total_price) + parseFloat(total_tax_amount);
            }
            if (currencyAtRight) {
                var total_price_val = parseFloat(total_price).toFixed(decimal_degits) + "" + currentCurrency;
            } else {
                var total_price_val = currentCurrency + "" + parseFloat(total_price).toFixed(decimal_degits);
            }
            return total_price_val;
        }
        function clickLink(value) {
            setCookie('ondemand_section_id', value, 30);
            location.reload();
        }
          function exportBookingData(fileName,format) {
                    var columns = [];
                    columns = [{
                            key: 'id',
                            header: "{{ trans('lang.booking_id') }}"
                        },
                        {
                            key: 'authorName',
                            header: "{{ trans('lang.order_user_id') }}"
                        },
                        {
                            key: 'status',
                            header: "{{ trans('lang.status') }}"
                        },
                        {
                            key: 'price',
                            header: "{{ trans('lang.amount') }}"
                        },
                        {
                            key: 'bookingDateTime',
                            header: "{{ trans('lang.booking_date') }}"
                        },
                        {
                            key: 'createdAt',
                            header: "{{ trans('lang.created_at') }}"
                        },
                        {
                            key: 'sectionName',
                            header: "{{ trans('lang.section') }}"
                        },
                    ];
                    const filteredData = filteredRecords;
                    const fieldTypes = {};
                    const dataMapper = (record) => {
                        return columns.map((col) => {
                            const value = record[col.key];
                            if (!fieldTypes[col.key]) {
                                if (value === true || value === false) {
                                    fieldTypes[col.key] = 'boolean';
                                } else if (value && typeof value === 'object' && value.seconds) {
                                    fieldTypes[col.key] = 'date';
                                } else if (typeof value === 'number') {
                                    fieldTypes[col.key] = 'number';
                                } else if (typeof value === 'string') {
                                    fieldTypes[col.key] = 'string';
                                } else {
                                    fieldTypes[col.key] = 'string';
                                }
                            }
                            switch (fieldTypes[col.key]) {
                                case 'boolean':
                                    return value ? 'Yes' : 'No';
                                case 'date':
                                    return value ? new Date(value.seconds * 1000).toLocaleString() : '-';
                                case 'number':
                                    return typeof value === 'number' ? value : 0;
                                case 'string':
                                default:
                                    return value || '-';
                            }
                        });
                    };
                    const tableData = filteredData.map(dataMapper);
                    const data = [columns.map(col => col.header), ...tableData];
                    const columnWidths = columns.map((_, colIndex) =>
                        Math.max(...data.map(row => row[colIndex]?.toString().length || 0))
                    );
                    if (format === 'csv') {
                        const csv = data.map(row => row.map(cell => {
                            if (typeof cell === 'string' && (cell.includes(',') || cell.includes('\n') || cell.includes('"'))) {
                                return `"${cell.replace(/"/g, '""')}"`;
                            }
                            return cell;
                        }).join(',')).join('\n');
                        const blob = new Blob([csv], {
                            type: 'text/csv;charset=utf-8;'
                        });
                        saveAs(blob, `${fileName}.csv`);
                    } else if (format === 'excel') {
                        const ws = XLSX.utils.aoa_to_sheet(data, {
                            cellDates: true
                        });
                        ws['!cols'] = columnWidths.map(width => ({
                            wch: Math.min(width + 5, 30)
                        }));
                        const wb = XLSX.utils.book_new();
                        XLSX.utils.book_append_sheet(wb, ws, 'Data');
                        XLSX.writeFile(wb, `${fileName}.xlsx`);
                    } else if (format === 'pdf') {
                        const {
                            jsPDF
                        } = window.jspdf;
                        const doc = new jsPDF('l', 'mm', 'a4'); // Landscape for more width
                        doc.setFontSize(12);
                        doc.text(fileName, 14, 16);
                        doc.autoTable({
                            head: [columns.map(col => col.header)],
                            body: tableData,
                            startY: 20,
                            theme: 'striped',
                            styles: {
                                cellPadding: 1,
                                fontSize: 8,
                                overflow: 'linebreak',
                            },
                            columnStyles: {
                                0: {
                                    cellWidth: 'auto'
                                }, // Adjust first column automatically
                            },
                            margin: {
                                top: 30,
                                bottom: 30
                            },
                            pageBreak: 'auto', // Ensures page break for long content
                        });
                        doc.save(`${fileName}.pdf`);
                    } else {
                        console.error('Unsupported format');
                    }
                }

        $(document).on('change', '#booking_status_filter', function () {
            bookingStatusFilter = $(this).val() || '';
            if (bookingStatusFilter && currentActiveTableId !== '#allBookingTable') {
                $('.all_booking_list').trigger('click');
            } else if (currentActiveTable) {
                currentActiveTable.draw();
            }
        });

        $(document).on('change', '#booking_period', function () {
            var value = $(this).val();
            $('#booking_period_custom').toggle(value === 'custom');

            if (value === 'custom') {
                return;
            }

            if (value === 'all') {
                bookingPeriodFrom = null;
                bookingPeriodTo = null;
                setBookingPeriodSummary('');
            } else {
                var parts = value.replace('month:', '').split('-');
                var year = parseInt(parts[0], 10);
                var month = parseInt(parts[1], 10) - 1;
                bookingPeriodFrom = new Date(year, month, 1, 0, 0, 0, 0);
                bookingPeriodTo = new Date(year, month + 1, 0, 23, 59, 59, 999);
                setBookingPeriodSummary($(this).find('option:selected').text());
            }
            if (currentActiveTable) {
                currentActiveTable.draw();
            }
        });

        $(document).on('click', '#booking_period_apply', function () {
            var from = $('#booking_period_from').val();
            var to = $('#booking_period_to').val();
            if (!from && !to) {
                alert("{{ trans('lang.booking_history_period_pick_dates') }}");
                return;
            }
            bookingPeriodFrom = from ? new Date(from + 'T00:00:00') : null;
            bookingPeriodTo = to ? new Date(to + 'T23:59:59') : null;
            if (bookingPeriodFrom && bookingPeriodTo && bookingPeriodFrom > bookingPeriodTo) {
                alert("{{ trans('lang.booking_history_period_bad_range') }}");
                return;
            }
            setBookingPeriodSummary([from, to].filter(Boolean).join(' - '));
            if (currentActiveTable) {
                currentActiveTable.draw();
            }
        });

        $(document).on('click', '#booking_history_print', function () {
            if (!currentActiveTable) {
                return;
            }
            $('#print_provider').text(currentProviderTitle || 'Provider');
            $('#print_status').text(bookingStatusFilter || "{{ trans('lang.booking_history_status_all') }}");
            $('#print_period').text(bookingPeriodLabel !== ''
                ? bookingPeriodLabel
                : "{{ trans('lang.booking_history_period_all') }}");

            var now = new Date();
            $('#print_generated').text(now.toDateString() + ' ' + now.toLocaleTimeString());
            $('#print_total_bookings').text($('.total_count').text() || '0');

            var formattedTotal = currencyAtRight 
                ? totalFilteredBookingAmount.toFixed(decimal_degits) + '' + currentCurrency 
                : currentCurrency + '' + totalFilteredBookingAmount.toFixed(decimal_degits);
            $('#print_total_amount').text(formattedTotal);

            var currentLen = currentActiveTable.page.len();
            currentActiveTable.page.len(-1).draw();
            setTimeout(function () {
                window.print();
                currentActiveTable.page.len(currentLen).draw();
            }, 500);
        });
    </script>
@endsection

<style>
    .order-print-only { display: none; }

    @media print {
        header, nav, footer, .left-sidebar, .topbar, .navbar, .page-titles,
        .breadcrumb, #booking_period_card, .admin-top-section, .nav-pills,
        .dataTables_length, .dataTables_filter, .dropdown, .custom-export-btn,
        .dataTables_info, .dataTables_paginate, #data-table_processing,
        .card-header, .action-btn, th:last-child, td:last-child,
        .sidebar-footer { display: none !important; }

        .tab-pane:not(.active) { display: none !important; }
        .tab-pane.active { display: block !important; }

        .order-print-only { display: block !important; }

        .page-wrapper { margin-left: 0 !important; padding: 0 !important; }
        .container-fluid { padding: 0 !important; }
        .card, .card-body, .table-list, .table-responsive {
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            margin: 0 !important;
            overflow: visible !important;
        }

        body {
            background: #fff !important;
            font-size: 10pt;
            color: #000 !important;
        }

        table.dataTable {
            width: 100% !important;
            border-collapse: collapse !important;
        }

        table.dataTable th, table.dataTable td {
            border: 1px solid #ccc !important;
            padding: 6px 8px !important;
        }

        table.dataTable tr {
            page-break-inside: avoid;
        }

        .order_placed, .order_assigned, .order_ongoing, .order_accept, .order_rejected, .order_completed {
            color: #000 !important;
        }

        a {
            text-decoration: none !important;
            color: #000 !important;
        }
    }
</style>
