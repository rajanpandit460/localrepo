@extends('admin.layouts.app')
@section('content')

<div class="breadcrumbs-area">
    <div class="d-md-flex align-items-center justify-content-between">
        <h2>Student Details</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="#">Students</a></li>
                <li class="breadcrumb-item active" aria-current="page">Student Details</li>
            </ol>
        </nav>
    </div>
</div>

<div class="layout-content">

    <form action="#">
        <div class="content-card">
            <div class="content-thead01">
                <div class="row">
                    <div class="col-md-3">
                        <label for="">Class</label>
                        <select class="form-select">
                            <option value="">Select</option>
                            <option value="1">Class 1</option>
                            <option value="2">Class 2</option>
                            <option value="3">Class 3</option>
                            <option value="4">Class 4</option>
                            <option value="5">Class 5</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="">Section</label>
                        <select class="form-select">
                            <option value="">Select</option>
                            <option value="1">Class 1</option>
                            <option value="2">Class 2</option>
                            <option value="3">Class 3</option>
                            <option value="4">Class 4</option>
                            <option value="5">Class 5</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="search_text">Search By Keyword</label>
                        <input type="text" name="search_text" id="search_text" class="form-control" value="" placeholder="Search By Student Name, Roll Number, Enroll Number, National Id, Local Id Etc.">
                    </div>
                </div>
            </div>

            <div class="content-tbody01">
                <ul class="nav nav-tabs s-lv-nav-tabs custom-tabs mb-3">
                    <li class="nav-item">
                        <button class="nav-link active"
                            data-bs-toggle="tab"
                            data-bs-target="#listView">
                            <i class="bi bi-list"></i>
                            List View
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link"
                            data-bs-toggle="tab"
                            data-bs-target="#detailView">
                            <i class="bi bi-grid"></i>
                            Details View
                        </button>
                    </li>
                </ul>

                <div class="tab-content">

                    <!-- List View -->
                    <div class="tab-pane fade show active" id="listView">

                        <div class="table-responsive">

                            <table class="table table-bordered align-middle">

                                <thead>
                                    <tr>
                                        <th>Admission No</th>
                                        <th>Student Name</th>
                                        <th>Roll No.</th>
                                        <th>Class</th>
                                        <th>Father Name</th>
                                        <th>Date Of Birth</th>
                                        <th>Gender</th>
                                        <th>Category</th>
                                        <th>Mobile Number</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <tr>
                                    
                                        <td>20011</td>
                                        <td><a href="{{ route('admin.student-view-details')}}">Mark Willy</a></td>
                                        <td>0021</td>
                                        <td>1800011</td>
                                        <td>Jack Sparrow</td>
                                        <td>Mail</td>
                                        <td>12/01/2000</td>
                                        <td>General</td>
                                        <td>+123 9988568</td>


                                        <td>
                                            <button class="btn btn-sm btn-light">
                                                <i class="fa-solid fa-ellipsis"></i>
                                            </button>
                                        </td>
                                    </tr>

                                    

                                </tbody>

                                <tbody>

                                    <tr>
                                        <td colspan="10">

                                            <div class="empty-state text-center">
                                                <div class="text-danger mt-2">No Data Available</div>
                                                <img src="{{asset('assets/img/no-data-available.png')}}"
                                                    alt="No Data"
                                                    width="240" height="auto">

                                                <div class="text-success"><i class="fa-solid fa-arrow-left text-success me-2"></i>Add new record or search with different criteria.</div>

                                            </div>

                                        </td>
                                    </tr>
                                </tbody>
                                
                            </table>
                        </div>
                    </div>

                    <!-- Details View -->
                    <div class="tab-pane fade" id="detailView">

                        <div class="empty-state text-center">

                            <img src="{{asset('assets/img/no-data-available.png')}}"
                                alt="No Data"
                                width="240" height="auto">

                            <h6 class="m-0">No Record Found</h6>

                        </div>

                    </div>

                </div>
            </div>
        </div>
    </form>

</div>
@endsection