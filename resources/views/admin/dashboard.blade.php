@extends('admin.layouts.app')
@section('content')

<div class="breadcrumbs-area">
    <h2>Dashboard</h2>    
</div>
    
<div class="row dashboard-layout-one">
    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="info-box">
            <div class="d-flex align-items-center gap-3">
                <div class="info-icon">
                    <i class="fa-solid fa-user-check"></i>
                </div>

                <div class="info-content">
                    <h5 class="title">Active Students</h5>
                    <span class="count">200</span>
                </div>       
            </div> 
        </div> 
    </div>

    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="info-box">
            <div class="d-flex align-items-center gap-3">
                <div class="info-icon">
                    <i class="fa-solid fa-user-xmark"></i>
                </div>

                <div class="info-content">
                    <h5 class="title">InActive Students</h5>
                    <span class="count">10</span>
                </div>       
            </div> 
        </div> 
    </div>

    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="info-box">
            <div class="d-flex align-items-center gap-3">
                <div class="info-icon">
                    <i class="fa-solid fa-chalkboard-user"></i>
                </div>

                <div class="info-content">
                    <h5 class="title">Active Classes</h5>
                    <span class="count">04</span>
                </div>       
            </div> 
        </div> 
    </div>

    <!-- <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="info-box">
            <div class="d-flex align-items-center gap-3">
                <div class="info-icon">
                    <i class="fas fa-users"></i>
                </div>

                <div class="info-content">
                    <h5 class="title">Birthdays</h5>
                    <span class="count">(0)</span>
                </div>       
            </div> 
        </div> 
    </div> -->

    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="info-box">
            <div class="d-flex align-items-center gap-3">
                <div class="info-icon">
                    <i class="fa-solid fa-user-minus"></i>
                </div>

                <div class="info-content">
                    <h5 class="title">Absent Students</h5>
                    <span class="count">(0)</span>
                </div>       
            </div> 
        </div> 
    </div>
</div>

<div class="row dashboard-layout-one mt-4">
    <div class="col-lg-8">
        <div class="dashboard-box">
            <div class="dashboard-header">
                <div class="d-flex gap-3 justify-content-between mb-3">
                    <h4 class="mb-0">Fees Collection</h4>
                    <div class="dropdown">
                        <button
                            class="dropdown-toggle-btn"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                            ...
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#">Close</a></li>
                            <li><a class="dropdown-item" href="#">Edit</a></li>
                            <li><a class="dropdown-item" href="#">Refresh</a></li>
                        </ul>
                    </div>
                </div>
                <div class="earning-report d-flex gap-3 justify-content-between">

                    <div class="fees-summary">
                        <div class="fees-summary-item">
                            <span class="dot blue"></span>This Month Fees <h3>₹75,000</h3>
                        </div>

                        <div class="fees-summary-item">
                            <span class="dot green"></span> Received Fees <h3>₹60,000</h3>
                        </div>

                        <div class="fees-summary-item">
                            <span class="dot red"></span>Pending Fees <h3>₹15,000</h3>
                        </div>
                    </div>
                    
                    <div class="">

                    </div>
                </div>
            </div>

            <div id="feesChart"></div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="dashboard-box expense-card">
            <div class="dashboard-header">
                <div class="d-flex gap-3 justify-content-between mb-3">
                    <h4 class="mb-0">Expenses</h4>
                    <div class="dropdown">
                        <button
                            class="dropdown-toggle-btn"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                            ...
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#">Close</a></li>
                            <li><a class="dropdown-item" href="#">Edit</a></li>
                            <li><a class="dropdown-item" href="#">Refresh</a></li>
                        </ul>
                    </div>
                </div>

                <div class="expense-summary mb-3">

                    <div class="expense-item">
                        <span class="month">Jan 2019</span>
                        <h4>₹ 15,000</h4>
                        <div class="line mint"></div>
                    </div>

                    <div class="expense-item">
                        <span class="month">Feb 2019</span>
                        <h4>₹ 10,000</h4>
                        <div class="line blue"></div>
                    </div>

                    <div class="expense-item">
                        <span class="month">Mar 2019</span>
                        <h4>₹ 8,000</h4>
                        <div class="line orange"></div>
                    </div>

                </div>
            </div>
            <div id="expenseChart"></div>

        </div>
    </div>
</div>

<div class="row dashboard-layout-one mt-4">
    <div class="col-xl-4">
        <div class="dashboard-box">
            <div class="dashboard-header d-flex gap-3 justify-content-between">
                <h4 class="mb-0">Notice Board</h4>
                <div class="dropdown">
                    <button
                        class="dropdown-toggle-btn"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                        ...
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">Close</a></li>
                        <li><a class="dropdown-item" href="#">Edit</a></li>
                        <li><a class="dropdown-item" href="#">Refresh</a></li>
                    </ul>
                </div>
            </div>

            <div class="notice-list">

                <div class="notice-item">
                    <span class="post-date bg-one">16 June, 2019</span>
                    <h4 class="notice-title">Great School manag mene esom text of the printing.</h4>
                    <p class="entry-meta">Jennyfar Lopez / <span>5 min ago</span></p>
                </div>

                <div class="notice-item">
                    <span class="post-date bg-two">16 June, 2019</span>
                    <h4 class="notice-title">Great School manag mene esom text of the printing.</h4>
                    <p class="entry-meta">Jennyfar Lopez / <span>5 min ago</span></p>
                </div>

                <div class="notice-item">
                    <span class="post-date bg-three">16 June, 2019</span>
                    <h4 class="notice-title">Great School manag mene esom text of the printing.</h4>
                    <p class="entry-meta">Jennyfar Lopez / <span>5 min ago</span></p>
                </div>

                <div class="notice-item">
                    <span class="post-date bg-one">16 June, 2019</span>
                    <h4 class="notice-title">Great School manag mene esom text of the printing.</h4>
                    <p class="entry-meta">Jennyfar Lopez / <span>5 min ago</span></p>
                </div>

            </div>
        </div>
    </div>
    
    <div class="col-xl-4">
        <div class="dashboard-box">
            <div class="dashboard-header d-flex gap-3 justify-content-between">
                <h4 class="mb-0">Leave Requests</h4>
                <div class="dropdown">
                    <button
                        class="dropdown-toggle-btn"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                        ...
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">Close</a></li>
                        <li><a class="dropdown-item" href="#">Edit</a></li>
                        <li><a class="dropdown-item" href="#">Refresh</a></li>
                    </ul>
                </div>
            </div>

            <div class="leave-requests-list">

                <div class="request-item">
                    <h4 class="name">Leslie Alexander</h4>
                    <p class="passion">English Teacher</p>
                    <div class="d-flex gap-4 justify-content-between">
                    <div class="holiday">3 Days</div>
                        <span class="holiday-date">Apply on: 10 April</span>
                    </div>
                </div>

                <div class="request-item">
                    <h4 class="name">Leslie Alexander</h4>
                    <p class="passion">English Teacher</p>
                    <div class="d-flex gap-4 justify-content-between">
                        <div class="holiday">3 Days</div>
                        <span class="holiday-date">Apply on: 10 April</span>
                    </div>
                </div>

                <div class="request-item">
                    <h4 class="name">Leslie Alexander</h4>
                    <p class="passion">English Teacher</p>
                    <div class="d-flex gap-4 justify-content-between">
                        <div class="holiday">3 Days</div>
                        <span class="holiday-date">Apply on: 10 April</span>
                    </div>
                </div>

                <div class="request-item">
                    <h4 class="name">Leslie Alexander</h4>
                    <p class="passion">English Teacher</p>
                    <div class="d-flex gap-4 justify-content-between">
                        <div class="holiday">3 Days</div>
                        <span class="holiday-date">Apply on: 10 April</span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="dashboard-box event-calender-box">
            <div class="dashboard-header">
                <h4 class="mb-0">Calendar</h4>
            </div>
            <img src="{{asset('assets/img/calendar-img.png')}}" width="100%" alt="img">
            <div class="event-calender"></div>
        </div>

        <div class="dashboard-box upcoming-events-box">
            <div class="dashboard-header">
                <h4 class="mb-0">Upcoming Events</h4>
            </div>

            <div class="events-list">

                <div class="event-item">
                    <span class="event-date bg-one">16 June, 2019</span>
                    <h4 class="event-name">Marketing Strategy Kick</h4>
                    <p class="entry-meta">Lead by <span>Dnish</span></p>
                </div>

                <div class="event-item">
                    <span class="event-date bg-two">16 June, 2019</span>
                    <h4 class="event-name">Product Design Brainstorm</h4>
                    <p class="entry-meta">Lead by <span>Dnish</span></p>
                </div>

                <div class="event-item">
                    <span class="event-date bg-three">16 June, 2019</span>
                    <h4 class="event-name">Client Feedback Review</h4>
                    <p class="entry-meta">Lead by <span>Dnish</span></p>
                </div>

            </div>
        </div>
    </div>
</div>



@endsection
 