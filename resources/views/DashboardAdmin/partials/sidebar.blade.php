<aside class="sidebar" style="overflow-y: auto">
    <div class="sidebar-logo" style="padding: 1.5rem; font-size: 1.5rem; font-weight: 700; color: var(--primary); text-align: center;">
        ADMIN<span style="color: white;">PRO</span>
    </div>

    <nav style="margin-top: 1rem;">
        <a href="{{ route('Dashboard.َAdmin',['lang' => app()->getLocale()]) }}" class="nav-link active">
            <i class="fas fa-th-large"></i> Dashboard
        </a>
        @role('administrator')
        <a href="{{ route('Dashboard.Users',['lang' => app()->getLocale()]) }}" class="nav-link">
            <i class="fas fa-users"></i> Users
        </a>
        @endrole
        <a href="{{ route('Dashboard.Products',['lang' => app()->getLocale()]) }}" class="nav-link">
            <i class="fas fa-shopping-cart"></i> Products
        </a>
        <a href="{{ route('Dashboard.categories',['lang' => app()->getLocale()]) }}" class="nav-link">
            <i class="fas fa-chart-line"></i> Categories
        </a>
        <a href="{{ route('Dashboard.comments',['lang' => app()->getLocale()]) }}" class="nav-link">
            <i class="fas fa-message"></i> Comments
        </a>
        <a href="{{ route('Dashboard.likes',['lang' => app()->getLocale()]) }}" class="nav-link">
            <i class="fas fa-heart"></i> Likes
        </a>
        @role('administrator')
        <a href="{{ route('Dashboard.orders',['lang' => app()->getLocale()]) }}" class="nav-link">
            <i class="fas fa-clipboard-list"></i> Orders
        </a>
        @endrole
        @role('administrator')
        <a href="{{ route('Dashboard.permissions',['lang' => app()->getLocale()]) }}" class="nav-link">
            <i class="fas fa-id-card"></i> Permission
        </a>
        @endrole
        @role('administrator')
        <a href="{{ route('Dashboard.roles',['lang' => app()->getLocale()]) }}" class="nav-link">
            <i class="fas fa-user-shield"></i> Role
        </a>
        <a href="{{ route('Dashboard.coupons',['lang' => app()->getLocale()]) }}" class="nav-link">
            <i class="fa-solid fa-gift"></i> Coupons
        </a>
        <a href="{{ route('Dashboard.couponUsages',['lang' => app()->getLocale()]) }}" class="nav-link">
            <i class="fas fa-receipt"></i> Coupon Usages
        </a>
        <a href="{{ route('Dashboard.departments',['lang' => app()->getLocale()]) }}" class="nav-link">
            <i class="fa fa-sitemap"></i> Departments
        </a>
        @endrole
        @role('administrator|department website|technical support')
        <a href="{{ route('Dashboard.tickets',['lang' => app()->getLocale()]) }}" class="nav-link">
            <i class="fa fa-headset"></i> Tickets
        </a>
        @endrole
        <div style="padding: 1rem 1.5rem; font-size: 0.75rem; color: var(--text-light); text-transform: uppercase; letter-spacing: 1px;">
            Settings
        </div>
        @role('administrator')
        <a href="{{ route('Dashboard.config',['lang' => app()->getLocale()]) }}" class="nav-link">
            <i class="fas fa-cog"></i> Configuration
        </a>
        @endrole
        <form action="{{ route('Dashboard.logout',['lang' => app()->getLocale()]) }}" class="nav-link" method="post">
            @csrf
            <i class="fas fa-sign-out-alt"></i>
            <button style="width: 100px;height: 30px;border-radius: 5px;border: none;background-color: red;color: white;cursor: pointer" type="submit">Logout</button>
        </form>
    </nav>
</aside>
