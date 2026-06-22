@extends('admin.layouts.app')
@section('content')
<div class="container-fluid">

    <div class="row">

        <!-- Left Sidebar -->
        <div class="col-lg-3">

            <div class="card shadow-sm border-0 h-100">

                <!-- Student Info -->
                <div class="card-body">

                    <div class="d-flex align-items-start gap-3">

                        <img src="https://i.pravatar.cc/40"
                            class="rounded-circle shadow-sm"
                            width="70"
                            alt="Student">

                        <div>
                            <h4 class="mb-1">Edward Thomas</h4>

                            <div>
                                Admission No
                                <a href="#" class="text-decoration-none">
                                    1800011
                                </a>
                            </div>

                            <div>
                                Roll Number
                                <a href="#" class="text-decoration-none">
                                    001
                                </a>
                            </div>
                        </div>

                    </div>

                </div>

                <!-- Actions -->
                <div class="border-top border-bottom py-3">

                    <div class="d-flex justify-content-around">

                        <a href="#"><i class="fa fa-print"></i></a>
                        <a href="#"><i class="fa fa-pencil"></i></a>
                        <a href="#"><i class="fa fa-inr"></i></a>
                        <a href="#"><i class="fa fa-key"></i></a>
                        <a href="#"><i class="fa fa-thumbs-down text-danger"></i></a>
                        <a href="#"><i class="fa fa-ellipsis-v"></i></a>

                    </div>

                </div>

                <!-- Details -->
                <div class="card-body p-0">

                    <table class="table mb-0">

                        <tbody>

                            <tr>
                                <th>Class</th>
                                <td class="text-end text-primary">
                                    Class 1 (2026-27)
                                </td>
                            </tr>

                            <tr>
                                <th>Section</th>
                                <td class="text-end text-primary">A</td>
                            </tr>

                            <tr>
                                <th>Gender</th>
                                <td class="text-end text-primary">Male</td>
                            </tr>

                            <tr>
                                <th>RTE</th>
                                <td class="text-end text-primary">No</td>
                            </tr>
                            
                            <tr>
                                <th>Behaviour Score</th>
                                <td class="text-end text-info">
                                    55
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <!-- Right Content -->
        <div class="col-lg-9">

            <div class="card shadow-sm border-0">

                <!-- Tabs -->
                <div class="card-header bg-white p-0">

                    <ul class="nav nav-tabs border-0">

                        <li class="nav-item">
                            <button class="nav-link active">
                                Profile
                            </button>
                        </li>

                        <li class="nav-item">
                            <button class="nav-link">
                                Fees
                            </button>
                        </li>

                        <li class="nav-item">
                            <button class="nav-link">
                                Exam
                            </button>
                        </li>

                        <li class="nav-item">
                            <button class="nav-link">
                                CBSE Examination
                            </button>
                        </li>

                        <li class="nav-item">
                            <button class="nav-link">
                                Attendance
                            </button>
                        </li>

                        <li class="nav-item">
                            <button class="nav-link">
                                Documents
                            </button>
                        </li>

                        <li class="nav-item">
                            <button class="nav-link">
                                Timeline
                            </button>
                        </li>

                        <li class="nav-item">
                            <button class="nav-link">
                                Student Behaviour
                            </button>
                        </li>

                    </ul>

                </div>

                <div class="card-body">

                    <!-- Profile Info -->
                    <div class="border p-3 mb-4">

                        <div class="row gy-3">

                            <div class="col-md-6">
                                <label>Admission Date</label>
                            </div>
                            <div class="col-md-6">04/01/2026</div>

                            <div class="col-md-6">
                                <label>Date Of Birth</label>
                            </div>
                            <div class="col-md-6">04/08/2020</div>

                            <div class="col-md-6">
                                <label>Category</label>
                            </div>
                            <div class="col-md-6">OBC</div>

                            <div class="col-md-6">
                                <label>Mobile Number</label>
                            </div>
                            <div class="col-md-6">98262573272</div>

                            <div class="col-md-6">
                                <label>Religion</label>
                            </div>
                            <div class="col-md-6">Indian</div>

                            <div class="col-md-6">
                                <label>Email</label>
                            </div>
                            <div class="col-md-6">edward@gmail.com</div>

                        </div>

                    </div>

                    <!-- Address -->
                    <div class="card mb-4">

                        <div class="card-header">
                            <h5 class="mb-0">Address</h5>
                        </div>

                        <div class="card-body">

                            <div class="row mb-2">
                                <div class="col-md-4">
                                    Current Address
                                </div>
                                <div class="col-md-8">
                                    56 Main Street, Suite 3, Brooklyn, NY
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    Permanent Address
                                </div>
                                <div class="col-md-8">
                                    56 Main Street, Suite 3, Brooklyn, NY
                                </div>
                            </div>

                        </div>

                    </div>

                    <!-- Parent Details -->
                    <div class="card">

                        <div class="card-header">
                            <h5 class="mb-0">
                                Parent Guardian Detail
                            </h5>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-md-8">

                                    <table class="table">

                                        <tbody>

                                            <tr>
                                                <td>Father Name</td>
                                                <td>Olivier Thomas</td>
                                            </tr>

                                            <tr>
                                                <td>Father Phone</td>
                                                <td>98654646</td>
                                            </tr>

                                            <tr>
                                                <td>Father Occupation</td>
                                                <td>Lawyer</td>
                                            </tr>

                                            <tr>
                                                <td>Mother Name</td>
                                                <td>Caroline Thomas</td>
                                            </tr>

                                            <tr>
                                                <td>Mother Phone</td>
                                                <td>6598656</td>
                                            </tr>

                                            <tr>
                                                <td>Mother Occupation</td>
                                                <td>Teacher</td>
                                            </tr>

                                            <tr>
                                                <td>Guardian Name</td>
                                                <td>Olivier Thomas</td>
                                            </tr>

                                            <tr>
                                                <td>Guardian Relation</td>
                                                <td>Father</td>
                                            </tr>

                                        </tbody>

                                    </table>

                                </div>

                                <div class="col-md-4">

                                    <div class="text-center mb-4">
                                        <img src="https://via.placeholder.com/80"
                                            class="border rounded"
                                            alt="">
                                        <div class="small mt-2">
                                            Father Photo
                                        </div>
                                    </div>

                                    <div class="text-center mb-4">
                                        <img src="https://via.placeholder.com/80"
                                            class="border rounded"
                                            alt="">
                                        <div class="small mt-2">
                                            Mother Photo
                                        </div>
                                    </div>

                                    <div class="text-center">
                                        <img src="https://via.placeholder.com/80"
                                            class="border rounded"
                                            alt="">
                                        <div class="small mt-2">
                                            Guardian Photo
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

</div>

@endsection