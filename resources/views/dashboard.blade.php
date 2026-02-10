<x-app-layout>
    <h2 class="font-semibold text-xl text-gray-800 ">
        <style>

            img {
                margin-top: 0px;
                height: 30px;
                width: 150px;
            }

            .sidebar {
                width: 220px;
                height: 100vh;
                background-color: #2c3e50;
                color: white;
                display: flex;
                flex-direction: column;
                font-family: 'Poppins', sans-serif;
                overflow: hidden;
            }

            .sidebar-header {
                padding: 20px;
                font-size: 22px;
                font-weight: 600;
                border-bottom: 1px solid #34495e;
            }

            .sidebar-menu {
                flex: 1;
                padding: 10px;
                overflow: hidden;
            }

            .sidebar-menu a {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 12px 15px;
                margin-bottom: 5px;
                color: white;
                text-decoration: none;
                border-radius: 4px;
                font-size: 14px;
                font-weight: 500;
            }

            .sidebar-menu a:hover {
                background-color: #34495e;
            }

            .sidebar-footer {
                padding: 15px;
                font-size: 13px;
                border-top: 1px solid #34495e;
                color: #bdc3c7;
            }

            .layout {
                display: flex;
            }

            .content {
                flex: 1;
                padding: 20px;
                background-color: #f4f6f8;
                min-height: 100vh;
            }
        </style>

        <aside class="sidebar">
            <div class="sidebar-header">
                Student Panel
            </div>

            <nav class="sidebar-menu">
                <a href="">
                    <i class="fa-solid fa-gauge"></i>
                    Dashboard
                </a>

                <a href="{{ route('student.serial') }}">
                    <i class="fa-solid fa-list"></i>
                    View Serial
                </a>

                <a href="{{ route('student.token') }}">
                    <i class="fa-solid fa-ticket"></i>
                    Get Token
                </a>
            </nav>
        </aside>


</x-app-layout>