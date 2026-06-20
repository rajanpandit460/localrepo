<aside class="sidebar" id="appSidebar">
    <nav class="sidebar-nav">

        <ul class="sidebar-menu ps-0">

            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.dashboard')}}">
                    <span class="nav-link-content">
                        <span class="sidebar-icon">
                            <i class="bi bi-grid-fill"></i>
                        </span>
                        <span class="sidebar-text">Dashboard</span>
                    </span>
                </a>
            </li>

            <!-- Student Management -->
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-toggle="collapse" href="#studentMenu">
                    <span class="nav-link-content">
                        <span class="sidebar-icon">
                            <i class="bi bi-mortarboard-fill"></i>
                        </span>
                        <span class="sidebar-text">Students</span>
                    </span>
                    <span class="submenu-arrow">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                </a>

                <div class="collapse submenu-collapse" id="studentMenu">
                    <ul class="sidebar-submenu">
                        <li><a href="{{ route('admin.student-admission')}}">Student Admission</a></li>
                        <li><a href="{{ route('admin.student-details') }}">Students Details</a></li>
                        <li><a href="{{ route('admin.all-students')}}">All Students</a></li>
                        <li><a href="{{ route('admin.student-attendance')}}">Student Attendance</li>
                        <li><a href="#">Student Reports</a></li>
                    </ul>
                </div>
            </li>

            <!-- Teacher Management -->
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-toggle="collapse" href="#teacherMenu">
                    <span class="nav-link-content">
                        <span class="sidebar-icon">
                            <i class="bi bi-person-badge-fill"></i>
                        </span>
                        <span class="sidebar-text">Teachers</span>
                    </span>
                    <span class="submenu-arrow">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                </a>

                <div class="collapse submenu-collapse" id="teacherMenu">
                    <ul class="sidebar-submenu">
                        <li><a href="#">All Teachers</a></li>
                        <li><a href="#">Add Teacher</a></li>
                        <li><a href="#">Teacher Attendance</a></li>
                        <li><a href="#">Salary Management</a></li>
                        <li><a href="#">Teacher Reports</a></li>
                    </ul>
                </div>
            </li>

            <!-- Parents -->
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-toggle="collapse" href="#parentMenu">
                    <span class="nav-link-content">
                        <span class="sidebar-icon">
                            <i class="bi bi-people-fill"></i>
                        </span>
                        <span class="sidebar-text">Parents</span>
                    </span>
                    <span class="submenu-arrow">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                </a>

                <div class="collapse submenu-collapse" id="parentMenu">
                    <ul class="sidebar-submenu">
                        <li><a href="#">All Parents</a></li>
                        <li><a href="#">Parent Details</a></li>
                    </ul>
                </div>
            </li>

            <!-- Academic -->
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-toggle="collapse" href="#academicMenu">
                    <span class="nav-link-content">
                        <span class="sidebar-icon">
                            <i class="bi bi-book-fill"></i>
                        </span>
                        <span class="sidebar-text">Academics</span>
                    </span>
                    <span class="submenu-arrow">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                </a>

                <div class="collapse submenu-collapse" id="academicMenu">
                    <ul class="sidebar-submenu">
                        <li><a href="#">Classes</a></li>
                        <li><a href="#">Sections</a></li>
                        <li><a href="#">Subjects</a></li>
                        <li><a href="#">Class Routine</a></li>
                        <li><a href="#">Syllabus</a></li>
                    </ul>
                </div>
            </li>

            <!-- Attendance -->
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-toggle="collapse" href="#attendanceMenu">
                    <span class="nav-link-content">
                        <span class="sidebar-icon">
                            <i class="bi bi-calendar-check-fill"></i>
                        </span>
                        <span class="sidebar-text">Attendance</span>
                    </span>
                    <span class="submenu-arrow">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                </a>

                <div class="collapse submenu-collapse" id="attendanceMenu">
                    <ul class="sidebar-submenu">
                        <li><a href="{{ route('admin.student-attendance')}}">Student Attendance</a></li>
                        <li><a href="#">Teacher Attendance</a></li>
                        <li><a href="#">Attendance Reports</a></li>
                    </ul>
                </div>
            </li>

            <!-- Fees -->
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-toggle="collapse" href="#feesMenu">
                    <span class="nav-link-content">
                        <span class="sidebar-icon">
                            <i class="bi bi-cash-stack"></i>
                        </span>
                        <span class="sidebar-text">Fees Management</span>
                    </span>
                    <span class="submenu-arrow">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                </a>

                <div class="collapse submenu-collapse" id="feesMenu">
                    <ul class="sidebar-submenu">
                        <li><a href="#">Fee Collection</a></li>
                        <li><a href="#">Fee Structure</a></li>
                        <li><a href="#">Due Fees</a></li>
                        <li><a href="#">Fee Reports</a></li>
                    </ul>
                </div>
            </li>

            <!-- Examination -->
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-toggle="collapse" href="#examMenu">
                    <span class="nav-link-content">
                        <span class="sidebar-icon">
                            <i class="bi bi-journal-check"></i>
                        </span>
                        <span class="sidebar-text">Examination</span>
                    </span>
                    <span class="submenu-arrow">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                </a>

                <div class="collapse submenu-collapse" id="examMenu">
                    <ul class="sidebar-submenu">
                        <li><a href="#">Exam Schedule</a></li>
                        <li><a href="#">Marks Entry</a></li>
                        <li><a href="#">Results</a></li>
                        <li><a href="#">Report Cards</a></li>
                    </ul>
                </div>
            </li>

            <!-- Notice Board -->
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <span class="nav-link-content">
                        <span class="sidebar-icon">
                            <i class="bi bi-megaphone-fill"></i>
                        </span>
                        <span class="sidebar-text">Notice Board</span>
                    </span>
                </a>
            </li>

            <!-- Library -->
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <span class="nav-link-content">
                        <span class="sidebar-icon">
                            <i class="bi bi-book-half"></i>
                        </span>
                        <span class="sidebar-text">Library</span>
                    </span>
                </a>
            </li>

            <!-- Transport -->
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <span class="nav-link-content">
                        <span class="sidebar-icon">
                            <i class="bi bi-bus-front-fill"></i>
                        </span>
                        <span class="sidebar-text">Transport</span>
                    </span>
                </a>
            </li>

            <!-- Reports -->
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <span class="nav-link-content">
                        <span class="sidebar-icon">
                            <i class="bi bi-bar-chart-fill"></i>
                        </span>
                        <span class="sidebar-text">Reports</span>
                    </span>
                </a>
            </li>

            <!-- Settings -->
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <span class="nav-link-content">
                        <span class="sidebar-icon">
                            <i class="bi bi-gear-fill"></i>
                        </span>
                        <span class="sidebar-text">Settings</span>
                    </span>
                </a>
            </li>

        </ul>

    </nav>
</aside>





    