
<div class="row g-3">

    {{-- Nama Lengkap --}}
    <div class="col-md-6">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="name"
            class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $user->name ?? '') }}" required>

        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Email Login --}}
    <div class="col-md-6">
        <label class="form-label">Email Login</label>
        <input type="email" name="email"
            class="form-control @error('email') is-invalid @enderror"
            value="{{ old('email', $user->email ?? '') }}" required>

        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Role --}}
    <div class="col-md-6">
        <label class="form-label">Role Pengguna</label>
        <select name="role"
            class="form-select @error('role') is-invalid @enderror"
            required>

            @foreach([
                'admin' => 'Administrator',
                'pengurus' => 'Pengurus',
                'user' => 'User / Anggota',
            ] as $key => $label)

                <option value="{{ $key }}"
                    @selected(old('role', $user->role ?? 'user') === $key)>
                    {{ $label }}
                </option>

            @endforeach
        </select>

        @error('role')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Hubungkan dengan Anggota --}}
    <div class="col-md-6">
        <label class="form-label">Hubungkan dengan Anggota</label>

        <select name="anggota_id"
            class="form-select @error('anggota_id') is-invalid @enderror">

            <option value="">-- Pilih Anggota --</option>

            @foreach($anggotas as $anggota)
                <option value="{{ $anggota->id }}"
                    @selected(
                        (string) old(
                            'anggota_id',
                            $user->anggota?->id ?? ''
                        ) === (string) $anggota->id
                    )>
                    {{ $anggota->no_anggota }} - {{ $anggota->nama }}
                </option>
            @endforeach

        </select>

        @error('anggota_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <small class="text-muted">
            Pilih anggota yang sesuai jika membuat akun dengan role User.
        </small>
    </div>

    {{-- Status Akun --}}
    <div class="col-md-6">
        <label class="form-label">Status Akun</label>

        <select name="is_active"
            class="form-select @error('is_active') is-invalid @enderror"
            required>

            <option value="1"
                @selected((string) old(
                    'is_active',
                    isset($user) ? (int) $user->is_active : 1
                ) === '1')>
                Aktif
            </option>

            <option value="0"
                @selected((string) old(
                    'is_active',
                    isset($user) ? (int) $user->is_active : 1
                ) === '0')>
                Nonaktif
            </option>

        </select>

        @error('is_active')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Password --}}
    <div class="col-md-6">
        <label class="form-label">Password</label>

        <input type="password" name="password"
            class="form-control @error('password') is-invalid @enderror"
            minlength="12"
            autocomplete="new-password"
            {{ isset($user) ? '' : 'required' }}>

        @if(isset($user))
            <small class="text-muted">
                Kosongkan jika password tidak ingin diubah.
            </small>
        @else
            <small class="text-muted">
                Minimal 12 karakter, gunakan huruf besar, huruf kecil,
                angka, dan simbol.
            </small>
        @endif

        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Konfirmasi Password --}}
    <div class="col-md-6">
        <label class="form-label">Konfirmasi Password</label>

        <input type="password" name="password_confirmation"
            class="form-control"
            minlength="12"
            autocomplete="new-password"
            {{ isset($user) ? '' : 'required' }}>
    </div>

</div>

{{-- Tombol --}}
<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save me-1"></i>
        Simpan User
    </button>

    <a href="{{ route('users.index') }}"
        class="btn btn-outline-secondary">
        Batal
    </a>
</div>