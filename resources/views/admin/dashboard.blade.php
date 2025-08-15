<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#4e73df',
                        'primary-dark': '#224abe',
                        secondary: '#858796',
                        success: '#1cc88a',
                        info: '#36b9cc',
                        warning: '#f6c23e',
                        danger: '#e74a3b',
                        light: '#f8f9fc',
                        dark: '#5a5c69',
                    },
                    spacing: {
                        'sidebar': '14rem',
                        'sidebar-collapsed': '4.5rem',
                        'navbar': '4.375rem',
                    },
                    boxShadow: {
                        'navbar': '0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15)',
                        'card': '0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1)',
                    },
                }
            }
        }
    </script>
</head>
<body class="bg-light ml-[14rem] font-['Nunito',_system-ui,_-apple-system,_'Segoe_UI',_Roboto,_'Helvetica_Neue',_Arial,_sans-serif]">
    <!-- Top Navigation Bar -->
    <nav class="fixed top-0 right-0 left-[14rem] h-[4.375rem] bg-white shadow-navbar z-50 flex justify-between items-center px-6 transition-all duration-300">
        <button class="text-secondary text-2xl hover:text-dark" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        
        <div class="flex items-center">
            <div class="ml-6">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left block px-3 py-2 rounded-md text-base font-medium text-gray-800 hover:bg-red-600 hover:text-white">
                        <i class="fas fa-sign-out-alt mr-2"></i> Log Out
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="fixed top-0 left-0 bottom-0 w-[14rem] bg-gradient-to-b from-primary to-primary-dark shadow-navbar z-[101] transition-all duration-300 overflow-y-auto" id="sidebar">
        <a href="#" class="h-[4.375rem] flex items-center justify-center text-white text-xl font-extrabold no-underline py-6 px-4 whitespace-nowrap">
            <i class="fas fa-cog mr-2"></i>
            <span class="[.sidebar-collapsed_&]:hidden">Admin Panel</span>
        </a>
        
        <div class="border-t border-white/15 mx-4 mb-4"></div>
        
        <div class="text-white/40 text-xs font-extrabold uppercase px-4 pb-4 whitespace-nowrap [.sidebar-collapsed_&]:hidden">Core</div>
        
        <div class="relative">
            <a href="{{ route('dashboards.index') }}" class="active flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 no-underline whitespace-nowrap">
                <i class="fas fa-fw fa-tachometer-alt text-sm mr-1 [.sidebar-collapsed_&]:text-xl [.sidebar-collapsed_&]:mr-0"></i>
                <span class="[.sidebar-collapsed_&]:hidden">Dashboard</span>
            </a>
        </div>
        
        <div class="border-t border-white/15 mx-4 mb-4"></div>
        
        <div class="relative">
            <a href="{{ route('movies.index') }}" class="flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 no-underline whitespace-nowrap">
                <span class="[.sidebar-collapsed_&]:hidden">Movies</span>
            </a>
        </div>

        <div class="relative">
            <a href="{{ route('halls.index') }}" class="flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 no-underline whitespace-nowrap">
                <span class="[.sidebar-collapsed_&]:hidden">Halls</span>
            </a>
        </div>

        <div class="relative">
            <a href="{{ route('showtimes.index') }}" class="flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 no-underline whitespace-nowrap">
                <span class="[.sidebar-collapsed_&]:hidden">Show Time</span>
            </a>
        </div>
        
        <div class="relative">
            <a href="{{ route('bookings.index') }}" class="flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 no-underline whitespace-nowrap">
                <span class="[.sidebar-collapsed_&]:hidden">Bookings</span>
            </a>
    </div>
        
        <div class="relative">
            <a href="{{ route('users.index') }}" class="flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 no-underline whitespace-nowrap">
                <span class="[.sidebar-collapsed_&]:hidden">Users</span>
            </a>
        </div>
    </div>




    <!-- Main Content -->
    <div class="mt-[4.375rem] p-6">
        @yield('content')
    </div>

    <script>
        // Toggle sidebar
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('sidebar-collapsed');
            document.querySelector('nav').classList.toggle('left-[4.5rem]');
            document.querySelector('nav').classList.toggle('left-[14rem]');
            document.body.classList.toggle('ml-[4.5rem]');
            document.body.classList.toggle('ml-[14rem]');
        });

        // Responsive sidebar toggle for mobile
        function handleResponsive() {
            if (window.innerWidth <= 768) {
                document.getElementById('sidebar').classList.remove('sidebar-collapsed');
                document.querySelector('nav').classList.remove('left-[4.5rem]');
                document.querySelector('nav').classList.add('left-0');
                document.body.classList.remove('ml-[4.5rem]');
                document.body.classList.add('ml-0');
            } else {
                if (document.getElementById('sidebar').classList.contains('sidebar-collapsed')) {
                    document.querySelector('nav').classList.add('left-[4.5rem]');
                    document.querySelector('nav').classList.remove('left-[14rem]');
                    document.body.classList.add('ml-[4.5rem]');
                    document.body.classList.remove('ml-[14rem]');
                } else {
                    document.querySelector('nav').classList.add('left-[14rem]');
                    document.querySelector('nav').classList.remove('left-[4.5rem]');
                    document.body.classList.add('ml-[14rem]');
                    document.body.classList.remove('ml-[4.5rem]');
                }
            }
        }

        // Initial check
        handleResponsive();

        // Add event listener for window resize
        window.addEventListener('resize', handleResponsive);
    </script>
</body>
</html>

