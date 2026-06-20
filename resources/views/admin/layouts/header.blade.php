
<header class="main-header">
    <nav class="main-navbar">
        <div class="sidebar-logo">
            <a href="#" class="brand-logo"> <h2 style="color: #000; margin:0">Logo</h2></a>
            <button class="sidebar-toggle-btn" id="sidebarToggle" type="button">
                <span class="btn-icon-wrap"><span></span><span></span><span></span></span>
            </button>
        </div>

        <ul class="navbar-nav">
            <li class="navbar-item">
                <button class="fullscreen-btn" type="button">
                    <!-- <i class="bi bi-fullscreen"></i> -->
                     <i class="fa-solid fa-expand"></i>
                </button>
            </li>

            <li class="navbar-item header-message">
                <a class="navbar-nav-link" href="#" role="button" data-toggle="dropdown" aria-expanded="true">
                    <i class="far fa-envelope"></i>
                    <div class="item-title d-md-none text-16 mg-l-10">Message</div>
                    <span class="GetNotification unRead">
                        <span class="number">5</span>
                    </span>
                </a>
                <div class="dropdown-menu">
                        <div class="item-header">
                            <h6 class="item-title">05 Message</h6>
                        </div>
                        <div class="item-content">
                            <div class="media">
                                <div class="item-img bg-skyblue author-online">
                                    <img src="" alt="img">
                                </div>
                                <div class="media-body space-sm">
                                    <div class="item-title">
                                        <a href="#">
                                            <span class="item-name">Naresh</span> 
                                            <span class="item-time">18:30</span> 
                                        </a>  
                                    </div>
                                    <p>What is the reason of buy this item. 
                                    Is it usefull for me.....</p>
                                </div>
                            </div>
                            <div class="media">
                                <div class="item-img bg-yellow author-online">
                                    <img src="" alt="img">
                                </div>
                                <div class="media-body space-sm">
                                    <div class="item-title">
                                        <a href="#">
                                            <span class="item-name">Ravindra Roy</span> 
                                            <span class="item-time">10:35</span> 
                                        </a>  
                                    </div>
                                    <p>What is the reason of buy this item. 
                                    Is it usefull for me.....</p>
                                </div>
                            </div>
                            
                            
                        </div>
                </div>
            </li>

            <li class="navbar-item header-notification">
                <a class="navbar-nav-link" href="#" role="button" data-toggle="dropdown" aria-expanded="true">
                    <i class="far fa-bell"></i>
                    <div class="item-title d-md-none text-16 mg-l-10">Notification</div>
                    <span class="GetNotification unRead">
                        <span class="number">8</span>
                    </span>
                </a>
                <div class="dropdown-menu">
                        <div class="item-header">
                            <h6 class="item-title">03 Notifiacations</h6>
                        </div>
                        <div class="item-content">
                            <div class="media">
                                <div class="item-icon bg-skyblue">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="media-body space-sm">
                                    <div class="post-title">Complete Today Task</div>
                                    <span>1 Mins ago</span>
                                </div>
                            </div>
                            <div class="media">
                                <div class="item-icon bg-skyblue">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="media-body space-sm">
                                    <div class="post-title">Complete Today Task</div>
                                    <span>1 Mins ago</span>
                                </div>
                            </div>
                        </div>
                    </div>
            </li>

            <li class="navbar-item dropdown profile-dropdown">
                <a class="navbar-nav-link dropdown-toggle"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                >
                    <div class="profile-avatar">
                        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Admin">
                    </div>
                    <div class="profile-info">
                        <h6>Hello English</h6>
                        <span>Admin</span>
                    </div>
                </a>


                <!-- Dropdown Menu -->
                <div class="dropdown-menu dropdown-menu-end profile-dropdown-menu">

                    <!-- Header -->
                    <div class="dropdown-header-box">
                        Hello English
                    </div>

                    <!-- Menu -->
                    <ul class="profile-menu-list">

                        <li>
                            <a href="#" class="dropdown-item">
                                <i class="bi bi-person-circle"></i>
                                My Profile
                            </a>
                        </li>

                        <li>
                            <a href="#" class="dropdown-item">
                                <i class="bi bi-card-checklist"></i>
                                Task
                            </a>
                        </li>

                        <li>
                            <a href="#" class="dropdown-item">
                                <i class="bi bi-chat-left-text"></i>
                                Message
                            </a>
                        </li>

                        <li>
                            <a href="#" class="dropdown-item">
                                <i class="bi bi-gear"></i>
                                Account Settings
                            </a>
                        </li>

                        <li>
                            <a href="#" class="dropdown-item">
                                <i class="bi bi-power"></i>
                                Log Out
                            </a>
                        </li>

                    </ul>

                </div>
            </li>

            <li class="navbar-item dropdown language-dropdown">
                <a class="navbar-nav-link language-toggle"
                        href="#"
                        role="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                    >

                    <i class="fas fa-globe-americas"></i>

                    <span class="language-short-name">
                        EN
                    </span>

                </a>


                <!-- Dropdown Menu -->
                <div class="dropdown-menu dropdown-menu-end language-dropdown-menu">

                    <div class="dropdown-header-box">
                        Choose Your Language
                    </div>
                    <!-- Language List -->
                    <ul class="language-list">

                        <li class="language-item active">

                            <div class="language-info">

                                <img src="https://flagcdn.com/w40/us.png" alt="English">

                                <span>English</span>

                            </div>

                            <span class="language-check">
                                <i class="bi bi-check"></i>
                            </span>

                        </li>

                        <li class="language-item">

                            <div class="language-info">

                                <img src="https://flagcdn.com/w40/jp.png" alt="Japan">

                                <span>Japan</span>

                            </div>

                            <span class="language-radio"></span>

                        </li>

                        <li class="language-item">

                            <div class="language-info">

                                <img src="https://flagcdn.com/w40/fr.png" alt="France">

                                <span>France</span>

                            </div>

                            <span class="language-radio"></span>

                        </li>

                    </ul>

                </div>
            </li>
        </ul>
    </nav>
</header>
