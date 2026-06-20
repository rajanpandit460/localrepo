@extends('admin.layouts.app')
@section('content')

<div class="breadcrumbs-area">
    <div class="d-md-flex align-items-center justify-content-between">
        <h2>All Students Data</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="#">Students</a></li>
                <li class="breadcrumb-item active" aria-current="page">All Students Data</li>
            </ol>
        </nav>
    </div>
</div>

<div class="layout-content">
    <div class="content-card">
        <div class="content-thead01">
            <div class="row">

                <div class="col-lg-3">
                    <input type="text"
                        class="form-control"
                        placeholder="Search by Roll ...">
                </div>

                <div class="col-lg-3">
                    <input type="text"
                        class="form-control"
                        placeholder="Search by Name ...">
                </div>

                <div class="col-lg-3">
                    <input type="text"
                        class="form-control"
                        placeholder="Search by Class ...">
                </div>

                <div class="col-lg-3">
                    <button type="submit" class="btn primary-btn" aria-label="Search">Search</button>
                </div>

            </div>
        </div>
        <div class="content-tbody01">

            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    <thead>
                        <tr>
                            <th>
                                <input class="form-check-input" type="checkbox">
                            </th>
                            <th>Roll</th>
                            <th>Photo</th>
                            <th>Name</th>
                            <th>Gender</th>
                            <th>Class</th>
                            <th>Section</th>
                            <th>Parents</th>
                            <th>Address</th>
                            <th>DOB</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>
                                <input class="form-check-input" type="checkbox">
                            </td>

                            <td>#0021</td>

                            <td>
                                <img src="https://i.pravatar.cc/40"
                                    class="rounded-circle"
                                    width="40"
                                    height="40"
                                    alt="Student Image">
                            </td>

                            <td>Mark Willy</td>
                            <td>Male</td>
                            <td>2</td>
                            <td>A</td>
                            <td>Jack Sparrow</td>
                            <td>TA-107 New York</td>
                            <td>02/05/2001</td>
                            <td>+123 9988568</td>
                            <td>kazifahim93@gmail.com</td>

                            <td>
                                <button class="btn btn-sm btn-light">
                                    <i class="fa-solid fa-ellipsis"></i>
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <input class="form-check-input" type="checkbox">
                            </td>

                            <td>#0021</td>

                            <td>
                                <img src="https://i.pravatar.cc/40"
                                    class="rounded-circle"
                                    width="40"
                                    height="40"
                                    alt="Student Image">
                            </td>

                            <td>Mark Willy</td>
                            <td>Male</td>
                            <td>2</td>
                            <td>A</td>
                            <td>Jack Sparrow</td>
                            <td>TA-107 New York</td>
                            <td>02/05/2001</td>
                            <td>+123 9988568</td>
                            <td>kazifahim93@gmail.com</td>

                            <td>
                                <button class="btn btn-sm btn-light">
                                    <i class="fa-solid fa-ellipsis"></i>
                                </button>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>
        </div>
    </div>
</div>
@endsection