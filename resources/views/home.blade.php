@extends('layouts.main')
@section('content')

        <div class="container my-5">
            <div class="row g-4">
                <!-- Card 1 -->
                <div class="col-12 col-lg-6">
                    <div class="card course-card">
                        <div class="course-header">
                            <h5 class="mb-1">CS101 - Introduction to Computing</h5>
                            <p class="mb-0 small">Computer Science </p>
                            <p class="mt-1">3 Credit Hour(s)</p>
                        </div>
                        <div class="d-flex align-items-center p-3 instructor-info">
                            <img src="{{asset('images/CS101_Instructor.jpg')}}" alt="Instructor" class="me-3 border border-5 border-light " style="border-radius: 12px">
                            <div style="margin-left: 40px; margin-bottom: 50px; ">
                                <strong>Dr. M. Tanvir Afzal</strong><br>
                                <small>PhD</small>
                                <p>Graz University of Tech</p>
                            </div>
                        </div>
                        <div class="icon-section d-flex justify-content-between text-center">
                            <a href="#" class="icon-text">
                                <i class="fas fa-file-alt"></i>
                                <span>Assignments</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-comments"></i>
                                <span>GDB</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-question-circle"></i>
                                <span>Quiz</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-tasks"></i>
                                <span>Activity</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-bullhorn"></i>
                                <span>Announcements</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-12 col-lg-6">
                    <div class="card course-card">
                        <div class="course-header">
                            <h5 class="mb-1">ENG101 - English Comprehension</h5>
                            <p class="mb-0 small">English </p>
                            <p class="mt-1">3 Credit Hour(s)</p>
                        </div>
                        <div class="d-flex align-items-center p-3 instructor-info">
                            <img src="{{asset('images/ENG101_Instructor.jpg')}}" alt="Instructor" class="me-3 border border-5 border-light " style="border-radius: 12px">
                            <div style="margin-left: 40px; margin-bottom: 50px; ">
                                <strong>Dr. Surriya Shaffi Mir</strong><br>
                                <small>PhD</small>
                                <p>Leeds University, UK</p>
                            </div>
                        </div>
                        <div class="icon-section d-flex justify-content-between text-center">
                            <a href="#" class="icon-text">
                                <i class="fas fa-file-alt"></i>
                                <span>Assignments</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-comments"></i>
                                <span>GDB</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-question-circle"></i>
                                <span>Quiz</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-tasks"></i>
                                <span>Activity</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-bullhorn"></i>
                                <span>Announcements</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-12 col-lg-6">
                    <div class="card course-card">
                        <div class="course-header">
                            <h5 class="mb-1">ISL202 - Islamic Studies</h5>
                            <p class="mb-0 small">Humanities Distribution</p>
                            <p class="mt-1">3 Credit Hour(s)</p>
                        </div>
                        <div class="d-flex align-items-center p-3 instructor-info">
                            <img src="{{asset('images/ISL202_Instructor.jpg')}}" alt="Instructor" class="me-3 border border-5 border-light " style="border-radius: 12px">
                            <div style="margin-left: 40px; margin-bottom: 50px; ">
                                <strong>Abdul Quddoos Durrani</strong><br>
                                <small>M.Phil </small>
                                <p>Minhaj University Lahore</p>
                            </div>
                        </div>
                        <div class="icon-section d-flex justify-content-between text-center">
                            <a href="#" class="icon-text">
                                <i class="fas fa-file-alt"></i>
                                <span>Assignments</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-comments"></i>
                                <span>GDB</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-question-circle"></i>
                                <span>Quiz</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-tasks"></i>
                                <span>Activity</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-bullhorn"></i>
                                <span>Announcements</span>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Card 4 -->
                <div class="col-12 col-lg-6">
                    <div class="card course-card">
                        <div class="course-header">
                            <h5 class="mb-1">MTH302 - Business Mathematics & Statistics</h5>
                            <p class="mb-0 small"> Mathematics</p>
                            <p class="mt-1">3 Credit Hour(s)</p>
                        </div>
                        <div class="d-flex align-items-center p-3 instructor-info">
                            <img src="{{asset('images/MTH302_Instructor.jpg')}}" alt="Instructor" class="me-3 border border-5 border-light " style="border-radius: 12px">
                            <div style="margin-left: 40px; margin-bottom: 50px; ">
                                <strong>Dr. Zahir Fikri</strong><br>
                                <small>Ph.D</small>
                                <p>Electric Power Engineering
                                    Kungliga Tekniska högskolan
                                </p>
                            </div>
                        </div>
                        <div class="icon-section d-flex justify-content-between text-center">
                            <a href="#" class="icon-text">
                                <i class="fas fa-file-alt"></i>
                                <span>Assignments</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-comments"></i>
                                <span>GDB</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-question-circle"></i>
                                <span>Quiz</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-tasks"></i>
                                <span>Activity</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-bullhorn"></i>
                                <span>Announcements</span>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Card 5 -->
                <div class="col-12 col-lg-6">
                    <div class="card course-card">
                        <div class="course-header">
                            <h5 class="mb-1">PAK301 - Pakistan Studies</h5>
                            <p class="mb-0 small">Pakistan Studies</p>
                            <p class="mt-1">3 Credit Hour(s)</p>
                        </div>
                        <div class="d-flex align-items-center p-3 instructor-info">
                            <img src="{{asset('images/PAK301_Instructor.jpg')}}" alt="Instructor" class="me-3 border border-5 border-light " style="border-radius: 12px">
                            <div style="margin-left: 40px; margin-bottom: 40px; ">
                                <strong>Dr. Hassan Askari Rizvi</strong><br>
                                <small>PhD</small>
                                <p>Ph.D in Political Science and International Relation
                                    University of Pennsylvania
                                </p>
                            </div>
                        </div>
                        <div class="icon-section d-flex justify-content-between text-center">
                            <a href="#" class="icon-text">
                                <i class="fas fa-file-alt"></i>
                                <span>Assignments</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-comments"></i>
                                <span>GDB</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-question-circle"></i>
                                <span>Quiz</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-tasks"></i>
                                <span>Activity</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-bullhorn"></i>
                                <span>Announcements</span>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Card 6 -->
                <div class="col-12 col-lg-6">
                    <div class="card course-card">
                        <div class="course-header">
                            <h5 class="mb-1">SOC101 - Introduction to Sociology</h5>
                            <p class="mb-0 small">Sociology</p>
                            <p class="mt-1">3 Credit Hour(s)</p>
                        </div>
                        <div class="d-flex align-items-center p-3 instructor-info">
                            <img src="{{asset('images/SOC101_Instructor.jpg')}}" alt="Instructor" class="me-3 border border-5 border-light " style="border-radius: 12px">
                            <div style="margin-left: 40px; margin-bottom: 50px; ">
                                <strong>Dr. Imran Sabir</strong><br>
                                <small>PhD</small>
                                <p>
                                    France
                                </p>
                            </div>
                        </div>
                        <div class="icon-section d-flex justify-content-between text-center">
                            <a href="#" class="icon-text">
                                <i class="fas fa-file-alt"></i>
                                <span>Assignments</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-comments"></i>
                                <span>GDB</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-question-circle"></i>
                                <span>Quiz</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-tasks"></i>
                                <span>Activity</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-bullhorn"></i>
                                <span>Announcements</span>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Card 7 -->
                <div class="col-12 col-lg-6">
                    <div class="card course-card">
                        <div class="course-header">
                            <h5 class="mb-1">VU001 - Introduction to e-Learning</h5>
                            <p class="mb-0 small">Virtual Universty</p>
                            <p class="mt-1">1 Credit Hour(s)</p>
                        </div>
                        <div class="d-flex align-items-center p-3 instructor-info">
                            <img src="{{asset('images/VU001_Instructor.jpg')}}" alt="Instructor" class="me-3 border border-5 border-light " style="border-radius: 12px">
                            <div style="margin-left: 40px; margin-bottom: 100px; ">
                                <strong>Virtual Universty Of Pakistan</strong><br>

                            </div>
                        </div>
                        <div class="icon-section d-flex justify-content-between text-center">
                            <a href="#" class="icon-text">
                                <i class="fas fa-file-alt"></i>
                                <span>Assignments</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-comments"></i>
                                <span>GDB</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-question-circle"></i>
                                <span>Quiz</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-tasks"></i>
                                <span>Activity</span>
                            </a>
                            <a href="#" class="icon-text">
                                <i class="fas fa-bullhorn"></i>
                                <span>Announcements</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    
@endsection