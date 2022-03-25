{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Suzan Pharma | Dashboard</title>
    <link rel="icon" type="image/x-icon" href="image/suzan_pharma_fabicon.png">
</head> --}}
<body id="dashboardBody">
    <section  class="sidebar">
        <span id="MenuIcon" class="sidebar_icon"></span>
        <img src="image/suzan_pharma_logo.png" alt="Suzan Pharma" class="dashboard_logo">
        <nav id="MenuItems">
            <a id="DashboardSidebar" class="sidebar_item active" data-url="{{route("employee.dashboard")}}">
                <span id="DashboardIcon" class="sidebar_icon"></span>Dashboard
            </a>
            <a id="DoctorSidebar" class="sidebar_item" data-url="{{ route('employee.doctor.show') }}">
                <span id="DoctorIcon" class="sidebar_icon"></span>Doctor
            </a>
            <a id="CipSidebar" class="sidebar_item" data-url="{{ route('employee.cip.show') }}">
                <span id="CipIcon" class="sidebar_icon"></span>Cip
            </a>
            <a id="PlanSidebar" class="sidebar_item" data-url="{{ route('employee.plan.show') }}">
                <span id="PlanIcon" class="sidebar_icon"></span>Plan
            </a>
            <a id="ReportSidebar" class="sidebar_item" data-url="{{ route('employee.report.show') }}">
                <span id="ReportIcon" class="sidebar_icon"></span>View Report
            </a>
            <a id="SubordinatesSidebar" class="sidebar_item" data-url="{{ route('employee.plan.show') }}">
                <span id="SubordinatesIcon" class="sidebar_icon"></span>Subordinates
            </a>
            <a id="LocationSidebar" class="sidebar_item" data-url="{{ route('employee.location.show') }}">
                <span id="LocationIcon" class="sidebar_icon"></span>Location
            </a>
        </nav>
        <section class="dropdown">
            <span id="UserIcon" class="sidebar_icon"></span>
            <span id="UserName"> Pingki das</span>
            <span id="ArrowIcon" class="sidebar_icon"></span>
            <nav class="dropdown-content">
                <a class="sidebar_item"  ><span id="ProfileIcon" class="sidebar_icon"></span>My Profile</a>
                <a><span id="ChangepasswordIcon" class="sidebar_icon"></span>Change Password</a>
                <a id="logout" data-url="{{ route('employee.logout') }}"> <span id="LogoutIcon" class="sidebar_icon"></span>LogOut</a>
            </nav>
        </section>
    </section>
    <main id="mainSection">
        <section class="left_section">
        <table id="calenderTable">
            <thead>
                <tr>
                    <th colspan="7">March, 2020</th>
                </tr>
                <tr>
                    <th>mon</th>
                    <th>tue</th>
                    <th>wed</th>
                    <th>thu</th>
                    <th>fri</th>
                    <th>sat</th>
                    <th>sun</th>
                </tr>
            </thead>
            <tbody id="calender">

            </tbody>

        </table>
        </section>
        <section class="right_section">
            <h1 style="padding: 5px;">12/05/2022</h1>
            <label>Location1</label>
            <ul>
                <li>aaab aaa sdddddd dddddddaa</li>
                <li>bbbbbbbb</li>
                <li>cccccccc</li>
                <li>dddddddd</li>
                <li>eeeeeeee</li>
            </ul>
            <label>Location2</label>
            <ul>
                <li>aaaaaaaa</li>
                <li>bbbbbbbb</li>
                <li>cccccccc</li>
                <li>dddddddd</li>
                <li>eeeeeeee</li>
            </ul>
            <label>Location3</label>
            <ul>
                <li>aaaaaaaa</li>
                <li>bbbbbbbb</li>
                <li>cccccccc</li>
                <li>dddddddd</li>
                <li>eeeeeeee</li>
            </ul>
        </section>
    </main>
    <script src="js/calender.js"></script>
</body>
{{-- </html> --}}
