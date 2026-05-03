<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <i class="fas fa-truck-fast"></i>
            <h4>Ekspedisi</h4>
        </div>
        <small class="opacity-50 mt-2 d-block">{{ ucfirst($role) }} Panel</small>
    </div>
    
    <div class="sidebar-menu">
        <div class="sidebar-menu-title">MAIN MENU</div>
        <div class="sidebar-menu-item {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}" onclick="location.href='{{ route('admin.dashboard') }}'">
            <i class="fas fa-chart-line"></i> Dashboard
        </div>
        
        @if($role == 'courier')
        <div class="sidebar-menu-title mt-2">TUGAS KURIR</div>
        <div class="sidebar-menu-item {{ Request::routeIs('admin.penjemputan.saya') ? 'active' : '' }}" onclick="location.href='{{ route('admin.penjemputan.saya') }}'">
            <i class="fas fa-box-open"></i> Penjemputan Saya
            @if(isset($stats['penjemputan_saya']) && $stats['penjemputan_saya'] > 0)
            <span class="badge bg-warning ms-2">{{ $stats['penjemputan_saya'] }}</span>
            @endif
        </div>
        <div class="sidebar-menu-item {{ Request::routeIs('admin.pengiriman.saya') ? 'active' : '' }}" onclick="location.href='{{ route('admin.pengiriman.saya') }}'">
            <i class="fas fa-truck"></i> Pengiriman Saya
            @if(isset($stats['pengiriman_saya']) && $stats['pengiriman_saya'] > 0)
            <span class="badge bg-primary ms-2">{{ $stats['pengiriman_saya'] }}</span>
            @endif
        </div>
        @endif
        
        @if(in_array($role, ['admin', 'manager', 'cashier']))
        <div class="sidebar-menu-title mt-2">MANAGEMENT</div>
        <div class="sidebar-menu-item" onclick="location.href='/admin/shipments'">
            <i class="fas fa-box"></i> Pengiriman
        </div>
        <div class="sidebar-menu-item" onclick="location.href='/admin/payments'">
            <i class="fas fa-credit-card"></i> Pembayaran
        </div>
        @endif
        
        @if(in_array($role, ['admin', 'manager']))
        <div class="sidebar-menu-item" onclick="location.href='/admin/customers'">
            <i class="fas fa-users"></i> Customers
        </div>
        @endif
        
        @if($role == 'admin')
        <div class="sidebar-menu-title mt-2">SETTINGS</div>
        <div class="sidebar-menu-item" onclick="location.href='/admin/users'">
            <i class="fas fa-user-shield"></i> User Management
        </div>
        <div class="sidebar-menu-item" onclick="location.href='/admin/rates'">
            <i class="fas fa-money-bill-wave"></i> Tarif
        </div>
        <div class="sidebar-menu-item" onclick="location.href='/admin/branches'">
            <i class="fas fa-store"></i> Cabang
        </div>
        @endif
        
        <div class="sidebar-menu-title mt-2">ACCOUNT</div>
        <div class="sidebar-menu-item" onclick="document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt"></i> Logout
        </div>
        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">@csrf</form>
    </div>
    
    <div class="position-absolute bottom-0 p-3 w-100 text-center small opacity-50">
        {{ Auth::guard('admin')->user()->name }}
    </div>
</div>