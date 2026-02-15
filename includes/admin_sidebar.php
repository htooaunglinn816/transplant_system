<!-- Admin Sidebar -->
<nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="#" class="sidebar-brand">
            <i class="bi bi-heart-pulse-fill"></i>
            <span id="system-title">Transplant Management System</span>
        </a>
    </div>
    <ul class="nav-menu list-unstyled">
        <li class="nav-item">
            <a class="nav-link active" data-page="dashboard" onclick="showPage('dashboard')">
                <i class="bi bi-grid-fill"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-page="profile" onclick="showPage('profile')">
                <i class="bi bi-person-fill"></i>
                <span>Profile</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-page="home" onclick="showPage('home')">
                <i class="bi bi-house-fill"></i>
                <span>Home Page</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-page="manage" onclick="showPage('manage')">
                <i class="bi bi-building"></i>
                <span>Manage Accounts</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-page="about" onclick="showPage('about')">
                <i class="bi bi-info-circle-fill"></i>
                <span>About System</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-page="contact" onclick="showPage('contact')">
                <i class="bi bi-envelope-fill"></i>
                <span>Contact Us</span>
            </a>
        </li>
        <div class="nav-divider"></div>
        <li class="nav-item">
            <a class="nav-link" onclick="showLogoutModal()">
                <i class="bi bi-box-arrow-left"></i>
                <span>Log Out</span>
            </a>
        </li>
    </ul>
</nav>

<!-- Sidebar Overlay for mobile -->
<div class="sidebar-overlay" id="sidebar-overlay" onclick="toggleSidebar()"></div>