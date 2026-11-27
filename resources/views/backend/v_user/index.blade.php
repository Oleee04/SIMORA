@extends('backend.v_layouts.app')

@section('content')
<!-- contentAwal -->

<style>
    .user-page {
        padding: 4px 0 28px;
        background: transparent;
    }

    .page-header {
        display: flex;
        justify-content: flex-start;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
        padding-bottom: 20px;
        border-bottom: 1px solid #e5e7eb;
    }

    .page-title-wrap {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .page-icon {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: #fff1f1;
        color: #d71920;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .page-title h4 {
        margin: 0;
        color: #151515;
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.25px;
    }

    .page-title p {
        margin: 6px 0 0;
        color: #7b7b7b;
        font-size: 14px;
        font-weight: 500;
    }

    .user-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        box-shadow: none;
        overflow: hidden;
    }

    .user-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    .user-card-title h5 {
        margin: 0;
        color: #151515;
        font-size: 19px;
        font-weight: 800;
        letter-spacing: -0.18px;
    }

    .user-card-title p {
        margin: 6px 0 0;
        color: #858585;
        font-size: 13.5px;
        font-weight: 500;
    }

    .user-card-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .user-total {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: 1px solid #e5e7eb;
        border-radius: 999px;
        padding: 8px 13px;
        color: #333333;
        background: #ffffff;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
    }

    .user-total i {
        color: #d71920;
        font-size: 12px;
    }

    .btn-add-user {
        background: #d71920;
        border: 1px solid #d71920;
        color: #ffffff;
        border-radius: 11px;
        padding: 8px 13px;
        min-height: 38px;
        font-size: 12.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        box-shadow: none;
        transition: 0.2s ease;
        text-decoration: none;
        white-space: nowrap;
    }

    .btn-add-user:hover {
        background: #b9151b;
        border-color: #b9151b;
        color: #ffffff;
        text-decoration: none;
    }

    .user-card-body {
        padding: 18px 22px 22px;
    }

    .user-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .search-box-user {
        position: relative;
        width: 330px;
        max-width: 100%;
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    .search-box-user i {
        position: absolute;
        top: 50%;
        left: 13px;
        transform: translateY(-50%);
        color: #9a9a9a;
        font-size: 13px;
        pointer-events: none;
    }

    .search-box-user input {
        width: 100%;
        height: 39px;
        border: 1px solid #dddddd;
        background: #ffffff;
        border-radius: 10px;
        padding: 0 13px 0 38px;
        font-size: 13px;
        color: #333333;
        outline: none;
        transition: 0.2s ease;
        box-shadow: none;
        font-weight: 500;
    }

    .search-box-user input::placeholder {
        color: #9a9a9a;
        font-weight: 500;
    }

    .search-box-user input:focus {
        border-color: #d71920;
        box-shadow: none;
    }

    .search-info {
        color: #888888;
        font-size: 13px;
        font-weight: 500;
    }

    .user-table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: collapse;
    }

    .user-table thead th {
        background: #ffffff;
        color: #7b7b7b;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.35px;
        padding: 15px 13px;
        border-top: none;
        border-bottom: 1px solid #eeeeee;
        white-space: nowrap;
        text-align: center;
    }

    .user-table tbody td {
        padding: 15px 13px;
        border-top: none;
        border-bottom: 1px solid #f3f3f3;
        vertical-align: middle;
        color: #333333;
        font-size: 14px;
        font-weight: 500;
        white-space: nowrap;
        text-align: center;
    }

    .user-table tbody tr:last-child td {
        border-bottom: none;
    }

    .user-table tbody tr:hover {
        background: #fafafa;
    }

    .row-number {
        width: 31px;
        height: 31px;
        border-radius: 10px;
        background: #f5f5f5;
        color: #555555;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 700;
    }

    .user-profile {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .user-profile-inner {
        display: inline-flex;
        align-items: center;
        justify-content: flex-start;
        gap: 14px;
        min-width: 260px;
    }

    .user-profile-text {
        text-align: left;
        min-width: 150px;
    }

    .user-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #fff1f1;
        border: 1px solid #ffd6d6;
        color: #d71920;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        font-weight: 800;
        flex-shrink: 0;
        text-transform: uppercase;
        overflow: hidden;
    }

    .user-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .user-name {
        color: #151515 !important;
        font-size: 14px;
        font-weight: 800;
        line-height: 1.3;
    }

    .user-sub {
        display: block;
        color: #8a8a8a !important;
        font-size: 12px;
        font-weight: 600;
        margin-top: 3px;
    }

    .user-email {
        display: inline-block;
        color: #555555;
        font-size: 13.5px;
        font-weight: 600;
        word-break: break-word;
        white-space: normal;
        text-align: center;
    }

    .badge-role,
    .badge-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 11px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1;
        white-space: nowrap;
        border: 1px solid transparent;
    }

    .badge-role-super {
        background: #fff5f5;
        border-color: #f3c6c8;
        color: #cf1e23;
    }

    .badge-role-admin {
        background: #f3f4f6;
        border-color: #e5e7eb;
        color: #374151;
    }

    .badge-role-customer {
        background: #f6f1ff;
        border-color: #e3d5ff;
        color: #7648c8;
    }

    .badge-status-active {
        background: #e8f7ee;
        color: #18a255;
        border-color: #ccefd9;
    }

    .badge-status-nonactive {
        background: #f2f4f6;
        color: #6b7280;
        border-color: #e5e7eb;
    }

    .action-user {
        display: flex;
        align-items: center;
        gap: 8px;
        justify-content: center;
    }

    .btn-action-edit,
    .btn-action-delete {
        width: 35px;
        height: 35px;
        border-radius: 11px;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s ease;
        font-size: 13px;
        cursor: pointer;
        box-shadow: none;
    }

    .btn-action-edit {
        background: #f2f2f2;
        color: #222222;
    }

    .btn-action-edit:hover {
        background: #dedede;
        color: #111111;
    }

    .btn-action-delete {
        background: #fff1f1;
        color: #d71920;
    }

    .btn-action-delete:hover {
        background: #d71920;
        color: #ffffff;
    }

    .empty-user {
        text-align: center;
        padding: 34px 12px;
        color: #999999;
        font-size: 14px;
        background: #fafafa;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .page-header,
        .user-card-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .user-card-actions {
            width: 100%;
            flex-direction: column;
            align-items: stretch;
        }

        .btn-add-user,
        .user-total {
            width: 100%;
            justify-content: center;
        }

        .user-card-body {
            padding: 14px;
        }

        .user-toolbar {
            flex-direction: column;
            align-items: stretch;
        }

        .search-box-user {
            width: 100%;
        }

        .search-info {
            width: 100%;
        }

        .user-table {
            min-width: 820px;
        }
    }
</style>

<div class="user-page">

    <div class="page-header">
        <div class="page-title-wrap">
            <div class="page-icon">
                <i class="fas fa-users-cog"></i>
            </div>

            <div class="page-title">
                <h4>{{ $judul ?? 'Data User' }}</h4>
                <p>Kelola data akun super admin, admin, dan customer pada sistem.</p>
            </div>
        </div>
    </div>

    <div class="user-card">
        <div class="user-card-header">
            <div class="user-card-title">
                <h5>Daftar User</h5>
                <p>Data akun yang terdaftar dan memiliki akses ke sistem.</p>
            </div>

            <div class="user-card-actions">
                <div class="user-total">
                    <i class="fas fa-user-check"></i>
                    <span id="userCountText">{{ count($index) }} User</span>
                </div>

                <a href="{{ route('backend.user.create') }}" class="btn-add-user">
                    <i class="fas fa-plus"></i>
                    Tambah User
                </a>
            </div>
        </div>

        <div class="user-card-body">
            <div class="user-toolbar">
                <div class="search-box-user">
                    <i class="fas fa-search"></i>
                    <input
                        type="text"
                        id="customSearchUser"
                        placeholder="Cari user..."
                        autocomplete="off"
                    >
                </div>

                <div class="search-info" id="searchInfo">
                    Menampilkan {{ count($index) }} data user.
                </div>
            </div>

            <div class="table-responsive">
                <table id="user_table" class="table user-table">
                    <thead>
                        <tr>
                            <th width="70">No</th>
                            <th style="width: 34%;">Nama User</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th class="text-center" width="110">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($index as $row)
                            @php
                                $namaUser = $row->nama ?? '-';
                                $emailUser = $row->email ?? '-';
                                $fotoUser = $row->foto ?? null;
                                $inisial = $namaUser !== '-' ? strtoupper(substr($namaUser, 0, 1)) : 'U';

                                $pathFoto = $fotoUser ? 'img-user/' . $fotoUser : null;
                                $fotoAda = $pathFoto && \Illuminate\Support\Facades\Storage::disk('public')->exists($pathFoto);

                                if ($row->role == 1) {
                                    $roleText = 'Super Admin';
                                } elseif ($row->role == 0) {
                                    $roleText = 'Admin';
                                } elseif ($row->role == 2) {
                                    $roleText = 'Customer';
                                } elseif ($row->role == 3) {
                                    $roleText = 'Kasir';
                                } elseif ($row->role == 4) {
                                    $roleText = 'Mitra Showroom';
                                } else {
                                    $roleText = 'Tidak diketahui';
                                }

                                if ($row->status == 1) {
                                    $statusText = 'Aktif';
                                } elseif ($row->status == 0) {
                                    $statusText = 'Nonaktif';
                                } else {
                                    $statusText = 'Tidak diketahui';
                                }

                                $searchText = strtolower(
                                    $namaUser . ' ' .
                                    $emailUser . ' ' .
                                    $roleText . ' ' .
                                    $statusText . ' ' .
                                    $row->id_user
                                );
                            @endphp

                            <tr class="user-row" data-search="{{ $searchText }}">
                                <td>
                                    <span class="row-number">{{ $loop->iteration }}</span>
                                </td>

                                <td>
                                    <div class="user-profile">
                                        <div class="user-profile-inner">
                                            <div class="user-avatar">
                                                @if ($fotoAda)
                                                    <img
                                                        src="{{ asset('storage/' . $pathFoto) }}"
                                                        alt="{{ $namaUser }}"
                                                    >
                                                @else
                                                    {{ $inisial }}
                                                @endif
                                            </div>

                                            <div class="user-profile-text">
                                                <div class="user-name">
                                                    {{ $namaUser }}
                                                </div>

                                                <span class="user-sub">
                                                    ID User: {{ $row->id_user }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="user-email">
                                        {{ $emailUser }}
                                    </span>
                                </td>

                                <td>
                                    @if ($row->role == 1)
                                        <span class="badge-role badge-role-super">Super Admin</span>
                                    @elseif ($row->role == 0)
                                        <span class="badge-role badge-role-admin">Admin</span>
                                    @elseif ($row->role == 2)
                                        <span class="badge-role badge-role-customer">Customer</span>
                                    @elseif ($row->role == 3)
                                        <span class="badge-role badge-role-admin">Kasir</span>
                                    @elseif ($row->role == 4)
                                        <span class="badge-role badge-role-customer">Mitra Showroom</span>
                                    @else
                                        <span class="badge-role badge-role-admin">Tidak diketahui</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($row->status == 1)
                                        <span class="badge-status badge-status-active">Aktif</span>
                                    @elseif ($row->status == 0)
                                        <span class="badge-status badge-status-nonactive">Nonaktif</span>
                                    @else
                                        <span class="badge-status badge-status-nonactive">Tidak diketahui</span>
                                    @endif
                                    @if ($row->is_verified)
                                        <span class="badge-status badge-status-active" style="margin-left:4px;">
                                            <i class="fas fa-check-circle"></i> Verified
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="action-user">
                                        <form
                                            method="POST"
                                            action="{{ route('backend.user.verify', $row->id_user) }}"
                                            style="display: inline-block; margin: 0;"
                                        >
                                            @csrf
                                            <button
                                                type="submit"
                                                class="btn-action-edit"
                                                style="background:{{ $row->is_verified ? '#16a34a' : '#f3f4f6' }};color:{{ $row->is_verified ? '#fff' : '#111' }};"
                                                title="{{ $row->is_verified ? 'Cabut Verifikasi Penjual' : 'Verifikasi Penjual' }}"
                                            >
                                                <i class="fas fa-user-check"></i>
                                            </button>
                                        </form>

                                        <a href="{{ route('backend.user.edit', $row->id_user) }}" title="Ubah Data">
                                            <button type="button" class="btn-action-edit">
                                                <i class="far fa-edit"></i>
                                            </button>
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('backend.user.destroy', $row->id_user) }}"
                                            style="display: inline-block; margin: 0;"
                                        >
                                            @method('delete')
                                            @csrf

                                            <button
                                                type="submit"
                                                class="btn-action-delete show_confirm"
                                                data-konf-delete="{{ $namaUser }}"
                                                title="Hapus Data"
                                            >
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr id="emptyUserRow">
                                <td colspan="6">
                                    <div class="empty-user">
                                        Belum ada data user yang tersedia.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('customSearchUser');
        const rows = document.querySelectorAll('#user_table tbody tr.user-row');
        const userCountText = document.getElementById('userCountText');
        const searchInfo = document.getElementById('searchInfo');
        const tableBody = document.querySelector('#user_table tbody');

        function removeNoResultRow() {
            const noResultRow = document.getElementById('noResultUserRow');

            if (noResultRow) {
                noResultRow.remove();
            }
        }

        function createNoResultRow() {
            let noResultRow = document.getElementById('noResultUserRow');

            if (!noResultRow) {
                noResultRow = document.createElement('tr');
                noResultRow.id = 'noResultUserRow';
                noResultRow.innerHTML = `
                    <td colspan="6">
                        <div class="empty-user">
                            Data user tidak ditemukan.
                        </div>
                    </td>
                `;

                tableBody.appendChild(noResultRow);
            }
        }

        function filterUsers() {
            const keyword = searchInput.value.toLowerCase().trim();
            let visibleCount = 0;

            rows.forEach(function (row) {
                const text = row.getAttribute('data-search');

                if (text.includes(keyword)) {
                    row.style.display = '';
                    visibleCount++;

                    const number = row.querySelector('.row-number');
                    if (number) {
                        number.textContent = visibleCount;
                    }
                } else {
                    row.style.display = 'none';
                }
            });

            if (visibleCount === 0 && rows.length > 0) {
                createNoResultRow();
            } else {
                removeNoResultRow();
            }

            if (userCountText) {
                userCountText.textContent = visibleCount + ' User';
            }

            if (searchInfo) {
                if (keyword) {
                    searchInfo.textContent = 'Menampilkan ' + visibleCount + ' hasil pencarian.';
                } else {
                    searchInfo.textContent = 'Menampilkan ' + visibleCount + ' data user.';
                }
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', filterUsers);
            searchInput.addEventListener('keyup', filterUsers);
        }
    });
</script>

<!-- contentAkhir -->
@endsection