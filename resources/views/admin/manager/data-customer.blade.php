@extends('admin.layouts.app')

@section('title', 'Data Customer')

@section('content')
<style>
    .customer-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #f3e8ff;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .customer-avatar-img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }
    .profile-photo {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #e60012;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .detail-card {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 10px;
    }
    .detail-label {
        font-size: 12px;
        color: #6c757d;
        margin-bottom: 4px;
        letter-spacing: 0.5px;
    }
    .detail-value {
        font-size: 15px;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0;
        word-break: break-word;
    }
    .detail-row {
        border-bottom: 1px solid #e9ecef;
        padding: 12px 0;
    }
    .detail-row:last-child {
        border-bottom: none;
    }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="fas fa-user-friends me-2 text-danger"></i>Data Customer</h4>
            <p class="text-muted">Lihat data customer (hanya bisa melihat, tidak bisa edit/hapus)</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Total Pengiriman</th>
                            <th>Total Belanja</th>
                            <th>Bergabung</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $index => $customer)
                        <tr>
                            <td>{{ $customers->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($customer->photo)
                                        <img src="{{ asset('storage/' . $customer->photo) }}" class="customer-avatar-img">
                                    @else
                                        <div class="customer-avatar rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="fas fa-user fa-sm text-secondary"></i>
                                        </div>
                                    @endif
                                    <span class="fw-bold">{{ $customer->name }}</span>
                                </div>
                            </td>
                            <td>{{ $customer->email }}</td>
                            <td>{{ $customer->phone ?? '-' }}</td>
                            <td>{{ $customer->total_shipments ?? 0 }}</td>
                            <td>Rp {{ number_format($customer->total_spent ?? 0, 0, ',', '.') }}</td>
                            <td>{{ $customer->created_at->format('d/m/Y') }}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-info rounded-pill" onclick="viewCustomer({{ $customer->id }})">
                                    <i class="fas fa-eye me-1"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada data customer</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-end mt-3">
                {{ $customers->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Customer -->
<div class="modal fade" id="customerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header bg-danger text-white rounded-top-4 border-0">
                <h5 class="modal-title"><i class="fas fa-user-circle me-2"></i>Detail Customer</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Foto Profil -->
                <div class="text-center mb-4">
                    <img id="customerPhoto" src="" class="profile-photo" style="display: none;">
                    <h5 class="mt-3 mb-0" id="customerNameDisplay"></h5>
                    <small class="text-muted" id="customerRoleDisplay">Customer</small>
                </div>

                <!-- Informasi Detail -->
                <div class="detail-card">
                    <div class="detail-row">
                        <div class="detail-label">
                            <i class="fas fa-envelope me-2 text-danger"></i> Email
                        </div>
                        <div class="detail-value" id="customerEmail">-</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">
                            <i class="fas fa-phone-alt me-2 text-danger"></i> Nomor Telepon
                        </div>
                        <div class="detail-value" id="customerPhone">-</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">
                            <i class="fas fa-map-marker-alt me-2 text-danger"></i> Alamat Lengkap
                        </div>
                        <div class="detail-value" id="customerAddress">-</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">
                            <i class="fas fa-city me-2 text-danger"></i> Kota
                        </div>
                        <div class="detail-value" id="customerCity">-</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">
                            <i class="fas fa-calendar-alt me-2 text-danger"></i> Tanggal Bergabung
                        </div>
                        <div class="detail-value" id="customerJoined">-</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 justify-content-center pb-4">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
function viewCustomer(id) {
    console.log('View customer ID:', id);
    
    Swal.fire({
        title: 'Memuat...',
        text: 'Mohon tunggu',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    $.ajax({
        url: '/admin/manager/customer/' + id,
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            Swal.close();
            
            // Cek apakah response sukses
            let data = response;
            if (response.success === false) {
                Swal.fire('Gagal!', response.message || 'Gagal memuat data', 'error');
                return;
            }
            
            // Jika data dibungkus dalam key 'data'
            if (response.data) {
                data = response.data;
            }
            
            console.log('Data received:', data);
            
            // Set nama di header modal
            $('#customerNameDisplay').text(data.name || '-');
            
            // Set data ke modal
            $('#customerEmail').text(data.email || '-');
            $('#customerPhone').text(data.phone || '-');
            
            // Format alamat
            let fullAddress = data.address || '-';
            $('#customerAddress').text(fullAddress);
            
            // Tampilkan kota
            $('#customerCity').text(data.city || '-');
            
            // Format tanggal
            let joinedDate = '-';
            if (data.created_at) {
                try {
                    const date = new Date(data.created_at);
                    if (!isNaN(date.getTime())) {
                        joinedDate = date.toLocaleDateString('id-ID', { 
                            day: 'numeric', 
                            month: 'long', 
                            year: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        });
                    } else {
                        joinedDate = data.created_at;
                    }
                } catch(e) {
                    joinedDate = data.created_at;
                }
            }
            $('#customerJoined').text(joinedDate);
            
            // Set foto profil
            let photoUrl = null;

            // Cek apakah ada photo dari database
            if (data.photo && data.photo !== 'null' && data.photo !== '' && data.photo !== null) {
                photoUrl = data.photo;
                // Pastikan URL dimulai dengan /
                if (!photoUrl.startsWith('/') && !photoUrl.startsWith('http')) {
                    photoUrl = '/' + photoUrl;
                }
            } 
            // Jika tidak ada photo, gunakan UI Avatars dari nama
            else if (data.name && data.name !== '-') {
                photoUrl = 'https://ui-avatars.com/api/?background=e60012&color=fff&name=' + encodeURIComponent(data.name) + '&size=100&rounded=true&bold=true';
            }

            if (photoUrl) {
                $('#customerPhoto').attr('src', photoUrl);
                $('#customerPhoto').show();
                $('#customerPhotoPlaceholder').hide();
            } else {
                $('#customerPhoto').hide();
                $('#customerPhotoPlaceholder').show();
            }
            
            $('#customerModal').modal('show');
        },
        error: function(xhr) {
            Swal.close();
            console.error('Error:', xhr);
            console.error('Response text:', xhr.responseText);
            
            let errorMsg = 'Gagal memuat data customer';
            
            if (xhr.status === 404) {
                errorMsg = 'Customer tidak ditemukan';
            } else if (xhr.status === 405) {
                errorMsg = 'Method tidak diizinkan. Silakan hubungi administrator.';
            } else if (xhr.status === 500) {
                errorMsg = 'Terjadi kesalahan pada server. Silakan coba lagi.';
            } else if (xhr.responseJSON) {
                if (xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                } else if (xhr.responseJSON.error) {
                    errorMsg = xhr.responseJSON.error;
                }
            }
            
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: errorMsg,
                confirmButtonColor: '#e60012'
            });
        }
    });
}
</script>
@endsection