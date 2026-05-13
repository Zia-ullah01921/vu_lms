<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>VU LMS Sidebar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{asset('js/index.js')}}">
</head>

<body>

    <!-- Sidebar -->
    <div id="sidebar" class="sidebar d-flex flex-column">
        <div class="sidebar-header">
            <div class="logo-container">
                <img src="{{ asset('images/logo_govt_of_pakistan_t55.png') }}" alt="Gov Logo" class="logo-img" style="background-color: white;" />
                <img src="{{ asset('images/VU_Logo_t55.png') }}" alt="VU Logo" class="logo-img" style="background-color: white;" />
            </div>
            <span class="toggle-btn" onclick="toggleSidebar()"><i class="fas fa-bars"></i></span>
        </div>

        <!-- Sidebar Links -->
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-home"></i> <span class="link-text">Home</span></a></li>
            <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-calendar"></i> <span class="link-text">To Do Calendar</span></a></li>
            <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-book"></i> <span class="link-text">Grade Book</span></a></li>
            <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-wallet"></i> <span class="link-text">Account Book</span></a></li>
            <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-chart-line"></i> <span class="link-text">Progress</span></a></li>
            <li class="nav-item"><a class="nav-link" href="{{route('lectureup')}}"><i class="fas fa-video"></i> <span class="link-text">Lecture Schedule</span></a></li>
            <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-envelope"></i> <span class="link-text">Mail</span></a></li>
            <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-sticky-note"></i> <span class="link-text">Notes</span></a></li>
            <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-list-alt"></i> <span class="link-text">My Study Scheme</span></a></li>
            <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-book-reader"></i> <span class="link-text">My Studied Courses</span></a></li>
            <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-user-cog"></i> <span class="link-text">Student Services</span></a></li>
            <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-tasks"></i> <span class="link-text">Course Selection</span></a></li>
            <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-phone-alt"></i> <span class="link-text">Contact Us</span></a></li>
            <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-question-circle"></i> <span class="link-text">Help</span></a></li>
        </ul>

        <a href="#" style="text-decoration: none; font-weight:bold; color: white; font-size: 12px; margin-left:20px;">Virtual University Of Pakistan</a>
        <a href="#" style="text-decoration: none; font-weight:bold; color: #00ff00; font-size: 12px; margin-left:20px;">Federal Government University</a>
    </div>

    <!-- Main Content -->
    <div class="content-area">
        <div class="topbar">
            <div class="left-section">
                <img src="{{asset('images/Logo-New.png')}}" alt="Logo" class="logo" />
                <h1 class="ms-3"> Learning Management System</h1>
            </div>

            <!--  profile image upload -->
            <div class="right-section">
                <i class="fa-regular fa-bell bell-icon" id="bellIcon"></i>
                <div class="user-info">
                    <div class="name fs-5 me-1">Zia ullah</div>
                    <div class="id">BC250213918</div>
                </div>

                <label for="profilePicInput" style="margin: 0;">
                    <img id="profilePic" src="https://randomuser.me/api/portraits/men/75.jpg" alt="Profile Picture" class="profile-pic" />
                </label>
                <input type="file" id="profilePicInput" accept="image/*" style="display: none;" />
            </div>
        </div>
    