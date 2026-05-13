<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- bootstrap link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <!-- fontawesom link -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">



</head>
<style>
.blinking-text {
    animation: blink 1s step-start infinite;
}

@keyframes blink {
    50% {
        opacity: 0;
    }
}
</style>
<body>
    <div class="row">
        <div class="col-lg-5">
            <form action="">
                <img src="{{ asset('images/Logo-New.png') }}" style="margin-top: 100px; margin-left: 220px; " alt="My Image" width="200">
                <div class="mx-auto mt-5" style="width: 330px;">
                    <input type="text" name="" id="" placeholder="Student ID" class="form-control">
                </div>

                <!-- Password with Eye Icon -->
                <div class="position-relative mx-auto mt-3" style="width: 330px;">
                    <input type="password" id="password" class="form-control" placeholder="Enter password">
                    <i class="fa-solid fa-eye position-absolute" id="togglePassword"
                        style="top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer; color: gray;"></i>
                </div>

                <!-- Forget Password -->
                <div class="mx-auto mt-2" style="width: 330px;">
                    <a href="#" style="text-decoration: none;">Forget Password?</a>
                </div>

                <!-- Sign In Button -->
                <div class="mx-auto mt-4" style="width: 330px;">
                    <button class="btn btn-primary rounded-pill p-3 w-100">Sign In</button>
                </div><br><br><br><br>
                <!-- neche vale button se  -->
                <div style="margin-left: 150px;">
                   <a href="" class="d-flex text-decoration-none">
                     <i class="fa-solid fa-calendar-days mt-1 text-danger"></i>&nbsp;<p class="blinking-text text-danger fw-bold" >Check Your Date Sheet</p>
                   </a>
                </div>
                <!-- for notification icon and pragraf -->
                <div style="margin-left: 150px;">
                   <a href="" class="d-flex text-decoration-none">
                     <i class="fa-solid fa-bell mt-1">&nbsp;</i><p >Notice Board</p>
                   </a>
                </div>
                <!-- second same -->
                <div style="margin-left: 150px;">
                   <a href="" class="d-flex text-decoration-none">
                     <i class="fa-solid fa-book mt-1 "></i>&nbsp;</i><p>Student Hand Book</p>
                   </a>
                </div>
            </form>
        </div>
        <div class="col-lg-7">
            <img src="{{asset('images/main-img.jpg')}}" alt="" width="890px" height="720px">
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
    <script>
        const togglePassword = document.querySelector("#togglePassword");
        const password = document.querySelector("#password");

        togglePassword.addEventListener("click", function() {
            const type = password.getAttribute("type") === "password" ? "text" : "password";
            password.setAttribute("type", type);

            this.classList.toggle("fa-eye");
            this.classList.toggle("fa-eye-slash");
        });
    </script>
</body>

</html>