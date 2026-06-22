@extends('admin.layouts.app')
@section('content')

<div class="layout-content">

    <div class="content-card">
        <h2 class=""></h2>
        <div class="content-thead01">
            <div class="row align-items-end">

                <div class="col-md-3">
                    <label class="form-label">Class <span class="text-danger">*</span></label>
                    <select class="form-select">
                        <option>Class 1</option>
                        <option>Class 2</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Section <span class="text-danger">*</span></label>
                    <select class="form-select">
                        <option>A</option>
                        <option>B</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Attendance Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control">
                </div>

                <div class="col-md-3">
                    <button class="btn primary-btn">
                        <i class="fa fa-search me-1"></i> Search
                    </button>
                </div>

            </div>
            
            <div class="head-row1 mt-4">
                <div class="input-box">

                    <label class="mb-0">
                        Set attendance for all students as
                    </label>

                    <div class="form-check">
                        <input class="form-check-input" id="present" type="radio" name="allAttendance">
                        <label for="present" class="form-check-label">Present</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" id="late" type="radio" name="allAttendance">
                        <label for="late" class="form-check-label">Late</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" id="absent" type="radio" name="allAttendance">
                        <label for="absent" class="form-check-label">Absent</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" id="holiday" type="radio" name="allAttendance">
                        <label for="holiday" class="form-check-label">Holiday</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" id="halfDay" type="radio" name="allAttendance">
                        <label for="halfDay" class="form-check-label">Half Day</label>
                    </div>

                </div>
            </div>
        </div>

        <div class="content-tbody01">

            <div class="table-responsive">

                <table class="table align-middle attendance-table mb-0">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Admission No</th>
                            <th>Roll No</th>
                            <th>Student Name</th>
                            <th>Attendance</th>
                            <th>Date</th>
                            <th>Source</th>
                            <th>Entry Time</th>
                            <th>Exit Time</th>
                            <th>Note</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>

                            <td>1</td>
                            <td>002</td>
                            <td>001</td>
                            <td>Sneha Patel</td>

                            <td>
                                <div class="">

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="attendance1" checked>
                                        <label class="form-check-label">Present</label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="attendance1">
                                        <label class="form-check-label">Late</label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="attendance1">
                                        <label class="form-check-label">Absent</label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="attendance1">
                                        <label class="form-check-label">Holiday</label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="attendance1">
                                        <label class="form-check-label">Half Day</label>
                                    </div>

                                </div>
                            </td>

                            <td>20/06/2026</td>

                            <td>
                                <span class="badge bg-light text-dark">
                                    Manual
                                </span>
                            </td>

                            <td>
                                <input type="time" class="form-control" value="08:45">
                            </td>

                            <td>
                                <input type="time" class="form-control" value="09:00">
                            </td>

                            <td>
                                <input type="text" class="form-control" placeholder="Note">
                            </td>

                        </tr>

                        <tr>

                            <td>2</td>
                            <td>003</td>
                            <td>002</td>
                            <td>Hariom Yadav</td>

                            <td>
                                <div class="">

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="attendance2" checked>
                                        <label class="form-check-label">Present</label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="attendance2">
                                        <label class="form-check-label">Late</label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="attendance2">
                                        <label class="form-check-label">Absent</label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="attendance2">
                                        <label class="form-check-label">Holiday</label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="attendance2">
                                        <label class="form-check-label">Half Day</label>
                                    </div>

                                </div>
                            </td>

                            <td>20/06/2026</td>

                            <td>
                                <span class="badge bg-light text-dark">
                                    Manual
                                </span>
                            </td>

                            <td>
                                <input type="time" class="form-control" value="08:45">
                            </td>

                            <td>
                                <input type="time" class="form-control" value="09:00">
                            </td>

                            <td>
                                <input type="text" class="form-control" placeholder="Note">
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>
</div>

@endsection