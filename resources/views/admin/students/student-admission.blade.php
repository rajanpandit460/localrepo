@extends('admin.layouts.app')
@section('content')

    <div class="breadcrumbs-area">
        <div class="d-md-flex align-items-center justify-content-between">
            <h2>Student Admission</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="#">Students</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Student Admission</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="layout-content">

        <form>
            <div class="content-card">
                <div class="content-body">
                    <div class="row">

                        <div class="col-md-3 col-sm-6">
                            <label for="admissionNo">Admission No <span>*</span></label>
                            <input type="text" class="form-control" id="admissionNo">
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="rollNo">Roll Number</label>
                            <input type="text" class="form-control" id="rollNo">
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="classId">Class <span>*</span></label>
                            <select class="form-select" id="classId">
                                <option value="">Select</option>
                            </select>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="sectionId">Section <span>*</span></label>
                            <select class="form-select" id="sectionId">
                                <option value="">Select</option>
                            </select>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="firstName">First Name <span>*</span></label>
                            <input type="text" class="form-control" id="firstName">
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="lastName">Last Name</label>
                            <input type="text" class="form-control" id="lastName">
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="gender">Gender <span>*</span></label>
                            <select class="form-select" id="gender">
                                <option value="">Select</option>
                            </select>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="dob">Date Of Birth <span>*</span></label>
                            <input type="date" class="form-control" id="dob">
                        </div>

                        <div class="col-md-2 col-sm-6">
                            <label for="category">Category</label>
                            <select class="form-select" id="category">
                                <option value="">Select</option>
                            </select>
                        </div>

                        <div class="col-md-2 col-sm-6">
                            <label for="religion">Religion</label>
                            <input type="text" class="form-control" id="religion">
                        </div>

                        <div class="col-md-2 col-sm-6">
                            <label for="caste">Caste</label>
                            <input type="text" class="form-control" id="caste">
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="mobile">Mobile Number</label>
                            <input type="text" class="form-control" id="mobile">
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email">
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="admissionDate">Admission Date</label>
                            <input type="date" class="form-control" id="admissionDate" value="2026-06-11">
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="studentPhoto">Student Photo (100px X 100px)</label>
                            <input type="file" class="form-control" id="studentPhoto">
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="bloodGroup">Blood Group</label>
                            <select class="form-select" id="bloodGroup">
                                <option value="">Select</option>
                            </select>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="house">House</label>
                            <select class="form-select" id="house">
                                <option value="">Select</option>
                            </select>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="height">Height</label>
                            <input type="text" class="form-control" id="height">
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="weight">Weight</label>
                            <input type="text" class="form-control" id="weight">
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="measurementDate">Measurement Date</label>
                            <input type="date" class="form-control" id="measurementDate">
                        </div>

                    </div>
                </div>
            </div>


            <div class="content-card">
                <h4 class="fs-20">Transport Details</h4>
                <div class="content-body">
                    <div class="row ">
                        <div class="col-md-3 col-sm-6">
                            <label for="routeList">Route List</label>
                            <select class="form-select" id="routeList">
                                <option value="">Select</option>
                            </select>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="pickupPoint">Pickup Point</label>
                            <select class="form-select" id="pickupPoint">
                                <option value="">Select</option>
                            </select>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="feesMonth">Fees Month</label>
                            <input type="text" class="form-control" id="feesMonth">
                        </div>
                    </div>
                </div>
            </div>

            <div class="content-card">
                <h4 class="fs-20">Fees Details</h4>
                <div class="content-body">
                    <div class="fees-group">
                        <div class="fees-group-header"
                            data-bs-toggle="collapse"
                            data-bs-target="#generalFees">

                            <div class="fees-group-title">
                                <i class="bi bi-plus-lg"></i>
                                <input type="checkbox">
                                <span>Class 1 General</span>
                            </div>

                            <div class="fees-group-total">
                                ₹ 8,710.00
                            </div>

                        </div>
                        <div class="collapse" id="generalFees">

                            <div class="fees-group-body">

                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Fees Type</th>
                                            <th>Due Date</th>
                                            <th class="text-end">Amount</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <td>April Month Fees</td>
                                            <td>04/11/2026</td>
                                            <td class="text-end">350.00</td>
                                        </tr>

                                        <tr>
                                            <td>Admission Fees</td>
                                            <td>04/11/2026</td>
                                            <td class="text-end">2500.00</td>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>

                        </div>
                    </div>

                    <div class="fees-group">
                        <div class="fees-group-header"
                            data-bs-toggle="collapse"
                            data-bs-target="#class-02">

                            <div class="fees-group-title">
                                <i class="bi bi-plus-lg"></i>
                                <input type="checkbox">
                                <span>Class 1 Lump Sum</span>
                            </div>
                            <div class="fees-group-total">
                                ₹ 8,710.00
                            </div>
                        </div>

                        <div class="collapse" id="class-02">

                            <div class="fees-group-body">

                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Fees Type</th>
                                            <th>Due Date</th>
                                            <th class="text-end">Amount</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <td>April Month Fees</td>
                                            <td>04/11/2026</td>
                                            <td class="text-end">350.00</td>
                                        </tr>

                                        <tr>
                                            <td>Admission Fees</td>
                                            <td>04/11/2026</td>
                                            <td class="text-end">2500.00</td>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>

                        </div>

                    </div>
                </div>
            </div>

            <div class="content-card">
                <h4 class="fs-20">Parent Guardian Detail</h4>
                <div class="content-body">
                    <div class="row">

                        <div class="col-md-3 col-sm-6">
                            <label for="fatherName">Father Name</label>
                            <input type="text" class="form-control" id="fatherName">
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="fatherPhone">Father Phone</label>
                            <input type="text" class="form-control" id="fatherPhone">
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="fatherOccupation">Father Occupation</label>
                            <input type="text" class="form-control" id="fatherOccupation">
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="fatherPhoto">Father Photo (100px X 100px)</label>
                            <input type="file" class="form-control" id="fatherPhoto">
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="motherName">Mother Name</label>
                            <input type="text" class="form-control" id="motherName">
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="motherPhone">Mother Phone</label>
                            <input type="text" class="form-control" id="motherPhone">
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="motherOccupation">Mother Occupation</label>
                            <input type="text" class="form-control" id="motherOccupation">
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="motherPhoto">Mother Photo (100px X 100px)</label>
                            <input type="file" class="form-control" id="motherPhoto">
                        </div>

                        <div class="col-12 mt-2 mb-2">
                            <div class="d-flex align-items-center gap-3">
                                <label>If Guardian Is <span class="text-danger">*</span></label>

                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="guardian" id="fatherGuardian">
                                        <label class="form-check-label" for="fatherGuardian">
                                            Father
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="guardian" id="motherGuardian">
                                        <label class="form-check-label" for="motherGuardian">
                                            Mother
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="guardian" id="otherGuardian">
                                        <label class="form-check-label" for="otherGuardian">
                                            Other
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="guardianName">Guardian Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="guardianName">
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="guardianRelation">Guardian Relation</label>
                            <input type="text" class="form-control" id="guardianRelation" value="Mother">
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="guardianPhone">Guardian Phone <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="guardianPhone">
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="guardianOccupation">Guardian Occupation</label>
                            <input type="text" class="form-control" id="guardianOccupation">
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="guardianEmail">Guardian Email</label>
                            <input type="email" class="form-control" id="guardianEmail">
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="guardianPhoto">Guardian Photo (100px X 100px)</label>
                            <input type="file" class="form-control" id="guardianPhoto">
                        </div>

                        <div class="col-md-6 col-sm-12">
                            <label for="guardianAddress">Guardian Address</label>
                            <textarea class="form-control" id="guardianAddress" rows="3"></textarea>
                        </div>

                    </div>
                </div>
            </div>

        </form>
    </div>

@endsection