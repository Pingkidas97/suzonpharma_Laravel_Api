 <!DOCTYPE html>
 <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">

        <title>Suzan Pharma | Login</title>
        <link rel="icon" type="image/x-icon" href="image/suzan_pharma_fabicon.png">

        <link rel="stylesheet" href="css/icon.css">
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/table.css">
        <link rel="stylesheet" href="css/media450.css">
        <link rel="stylesheet" href="css/status.css">
    </head>
    <body >
        {{-- <section id="LoginContrainer">
            <section class="login_form">
            </section>
            <div class="form_section">
                <img src="image/suzan_pharma_logo.svg" alt="Suzan Pharma" class="login_logo">
                <section class="form_border ">
                    <div class="login-grid-container ">
                        <div data-url="{{ route('employee.login') }}" class="grid-item" id="employee">Employee</div>
                        <div data-url="{{ route('admin.login') }}" class="grid-item disabled" id="admin">Admin</div>
                    </div>
                    <form action="" id="loginForm">
                        @csrf
                        <label for="email" id="showEmail">Employee Id</label>
                        <input type="email" value="" id="email" name="email">
                        <label for="password">Password</label></label>
                        <input type="password" value="" id="password" name="password">
                        <button type="button" id="loginBtn">Login</button>
                        <span class="psw" >Forgot password?</span>
                    </form>
                </section>
            </div>
        </section> --}}
        <script>
            var url = "{{route("commonUrl")}}";
            alert(url);
            var sidebarUrl='';
        </script>
        <script src="js/script.js"></script>
        <script src="js/login.js"></script>
        <script src="js/calender.js"></script>
        <script src="js/doctor.js"></script>
        <script src="js/cip.js"></script>
        <script src="js/status.js"></script>
        <script src="js/edit.js"></script>
        <script src="js/location.js"></script>
        <script src="js/viewreport.js"></script>
        <script src="js/dashboard.js"></script>
        <script src="js/employee.js"></script>
        <script src="js/employeerole.js"></script>
        <script src="js/deesignation.js"></script>
        <script src="js/adminLocation.js"></script>
        <script src="js/adminDashboard.js"></script>
        <script src="js/plan.js"></script>
        <script src="js/work.js"></script>
        <script src="js/chemist.js"></script>
    </body>
 </html>
