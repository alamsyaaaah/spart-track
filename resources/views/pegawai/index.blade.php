<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pegawai | Spart-Track</title>

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary: #ff6b2c;
            --primary-dark: #e85a20;
            --sidebar-width: 250px;
        }

        body {
            background: #f5f6f8;
            color: #252b36;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: #fff;
            border-right: 1px solid #e9ecef;
            padding: 24px 16px;
            overflow-y: auto;
            z-index: 1030;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 28px;
            font-size: 21px;
            font-weight: 700;
            color: #252b36;
            text-decoration: none;
        }

        .brand-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            background: var(--primary);
            color: white;
            border-radius: 12px;
            font-size: 22px;
        }

        .menu-label {
            margin: 12px 10px 10px;
            color: #9298a2;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 5px;
            border-radius: 9px;
            color: #687080;
            font-weight: 500;
            text-decoration: none;
        }

        .sidebar .nav-link i {
            font-size: 18px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #fff0e9;
            color: var(--primary-dark);
        }

        .submenu-container {
            border-left: 2px solid #fed7aa;
            margin-left: 20px;
            padding-left: 6px;
        }

        .sidebar .nav-link.sub-link {
            padding: 7px 12px;
            font-size: 13px;
            margin-bottom: 3px;
        }

        .transition-icon {
            transition: transform 0.2s ease;
        }

        [aria-expanded="true"] .transition-icon {
            transform: rotate(180deg);
        }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        .topbar {
            height: 76px;
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
        }

        .profile-avatar {
            width: 38px;
            height: 38px;
            background: #fff0e9;
            color: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .content {
            padding: 32px;
        }

        .page-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .muted {
            color: #727a87;
        }

        .card-custom {
            background: white;
            border-radius: 14px;
            border: 1px solid #e9ecef;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
            padding: 24px;
        }

        .btn-primary-custom {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .btn-primary-custom:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
            color: white;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
                border-right: none;
                border-bottom: 1px solid #e9ecef;
            }

            .main-content {
                margin-left: 0;
            }

            .topbar {
                padding: 0 20px;
                height: 65px;
            }

            .content {
                padding: 24px 20px;
            }
        }
    </style>
</head>
<body>

    @include('layouts.sidebar')

    <main class="main-content">
        <header class="topbar">
            <div class="fw-semibold">Manajemen Akun Pegawai</div>

            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-sm-block">
                    <div class="fw-semibold">{{ auth()->user()->name }}</div>
                    <div class="muted small">Administrator</div>
                </div>
                <div class="profile-avatar">
                    <i class="bi bi-person"></i>
                </div>
            </div>
        </header>

        <div class="content">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                <div>
                    <div class="page-title">Manajemen Pegawai</div>
                    <p class="muted mb-0">
                        Kelola data dan buat akun pegawai baru. Pegawai tidak dapat mendaftar sendiri, akun hanya dibuat oleh Administrator.
                    </p>
                </div>
                <div>
                    <button class="btn btn-primary-custom px-3 py-2 rounded-3 shadow-sm d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTambahPegawai">
                        <i class="bi bi-person-plus-fill fs-6"></i>
                        <span>Buat Akun Pegawai</span>
                    </button>
                </div>
            </div>

            <!-- Flash Alert -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                    <strong><i class="bi bi-exclamation-circle me-1"></i> Terjadi kesalahan:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Tabel Pegawai -->
            <div class="card-custom">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Daftar Pegawai & Akun Login</h5>
                    <span class="badge text-bg-light border px-2 py-1">Total: {{ $pegawaiList->count() }} Orang</span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">No.</th>
                                <th>Nama Pegawai</th>
                                <th>Email Login</th>
                                <th>Role Akses</th>
                                <th>Status Akun</th>
                                <th style="width: 140px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pegawaiList as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $item->nama }}</div>
                                        <div class="small muted">ID Pegawai: #{{ $item->id }}</div>
                                    </td>
                                    <td>
                                        @if($item->user)
                                            <span class="fw-medium">{{ $item->user->email }}</span>
                                        @else
                                            <span class="text-danger small fst-italic">Belum memiliki akun login</span>
                                        @endif
                                    </td>
                                    <td>
                                        @forelse($item->rolePegawai as $rp)
                                            @if($rp->role->nama_role === 'Admin')
                                                <span class="badge rounded-pill text-bg-danger px-3 py-1">
                                                    <i class="bi bi-shield-lock-fill me-1"></i> Admin
                                                </span>
                                            @else
                                                <span class="badge rounded-pill text-bg-primary px-3 py-1">
                                                    <i class="bi bi-person-badge me-1"></i> {{ $rp->role->nama_role }}
                                                </span>
                                            @endif
                                        @empty
                                            <span class="badge rounded-pill text-bg-secondary">Belum ada role</span>
                                        @endforelse
                                    </td>
                                    <td>
                                        @if($item->user)
                                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                                <i class="bi bi-check2-circle me-1"></i> Akun Aktif
                                            </span>
                                        @else
                                            <span class="badge rounded-pill bg-warning-subtle text-warning border border-warning-subtle px-2 py-1">
                                                <i class="bi bi-clock-history me-1"></i> Belum Dibuat
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalEditPegawai-{{ $item->id }}" title="Edit Pegawai / Reset Password">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            @if(!$item->user || $item->user->id !== auth()->id())
                                                <form action="{{ route('pegawai.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pegawai {{ $item->nama }} beserta akun loginnya?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Pegawai">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>

                                        <!-- Modal Edit Pegawai -->
                                        <div class="modal fade" id="modalEditPegawai-{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered text-start">
                                                <div class="modal-content rounded-4 border-0 shadow">
                                                    <div class="modal-header border-bottom-0 pb-0">
                                                        <h5 class="modal-title fw-bold">Edit Akun Pegawai</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="{{ route('pegawai.update', $item->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label class="form-label fw-semibold">Nama Lengkap</label>
                                                                <input type="text" name="nama" class="form-control" value="{{ old('nama', $item->nama) }}" required>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label fw-semibold">Email Login</label>
                                                                <input type="email" name="email" class="form-control" value="{{ old('email', $item->user?->email) }}" required>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label fw-semibold">Role Akses</label>
                                                                <select name="id_role" class="form-select" required>
                                                                    @php
                                                                        $currentRoleId = $item->rolePegawai->first()?->id_role;
                                                                    @endphp
                                                                    @foreach($roles as $role)
                                                                        <option value="{{ $role->id }}" {{ $currentRoleId == $role->id ? 'selected' : '' }}>
                                                                            {{ $role->nama_role }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            <hr class="my-3 text-muted">
                                                            <div class="small muted mb-2">Ganti Password (Kosongkan bila tidak ingin mengubah)</div>

                                                            <div class="mb-3">
                                                                <label class="form-label fw-semibold">Password Baru</label>
                                                                <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter">
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                                                                <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer border-top-0 pt-0">
                                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-primary-custom px-4">Simpan Perubahan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        <i class="bi bi-people fs-1 d-block mb-2"></i>
                                        Belum ada data pegawai. Silakan buat akun pegawai pertama.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Tambah Pegawai & Akun -->
    <div class="modal fade" id="modalTambahPegawai" tabindex="-1" aria-labelledby="modalTambahPegawaiLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-bottom-0 pb-0">
                    <div>
                        <h5 class="modal-title fw-bold" id="modalTambahPegawaiLabel">Buat Akun Pegawai Baru</h5>
                        <p class="muted small mb-0">Pegawai tidak dapat mendaftar sendiri, akun dibuat oleh Admin.</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('pegawai.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap Pegawai <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" placeholder="Contoh: Budi Santoso" value="{{ old('nama') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email Login <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="pegawai@sparttrack.local" value="{{ old('email') }}" required>
                            <div class="form-text">Digunakan oleh pegawai untuk login ke sistem.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Role Akses <span class="text-danger">*</span></label>
                            <select name="id_role" class="form-select" required>
                                <option value="" disabled selected>-- Pilih Role --</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" {{ old('id_role') == $role->id ? 'selected' : '' }}>
                                        {{ $role->nama_role }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">Konfirmasi Password <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary-custom px-4">Buat Akun Pegawai</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
