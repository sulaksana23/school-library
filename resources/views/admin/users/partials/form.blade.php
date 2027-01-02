<div class="grid grid-cols-2 gap-2.5 sm:grid-cols-6">
    <div class="col-span-2 sm:col-span-3">
        <label class="label" for="name">Nama</label>
        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="field" required>
    </div>

    <div class="col-span-2 sm:col-span-3">
        <label class="label" for="username">Username</label>
        <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" class="field" placeholder="Opsional">
    </div>

    <div class="col-span-2 sm:col-span-3">
        <label class="label" for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="field" required>
    </div>

    <div class="col-span-2 sm:col-span-3">
        <label class="label" for="phone">Nomor HP</label>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="field" placeholder="Opsional">
    </div>

    <div class="sm:col-span-3">
        <label class="label" for="role">Peran</label>
        <select id="role" name="role" class="field" required>
            @foreach($roleOptions as $option)
                <option value="{{ $option }}" @selected(old('role', $user->role ?: 'user') === $option)>{{ $option === 'admin' ? 'Admin' : 'Anggota' }}</option>
            @endforeach
        </select>
    </div>

    <div class="sm:col-span-3">
        <label class="label" for="status_akun">Status Akun</label>
        <select id="status_akun" name="status_akun" class="field" required>
            @foreach($statusOptions as $option)
                <option value="{{ $option }}" @selected(old('status_akun', $user->status_akun ?: 'active') === $option)>{{ ['active' => 'Aktif', 'pending' => 'Menunggu', 'rejected' => 'Nonaktif'][$option] }}</option>
            @endforeach
        </select>
        <small class="text-sm text-muted">Akun admin selalu aktif.</small>
    </div>

    <div class="col-span-2 sm:col-span-6">
        <label class="label" for="address">Alamat</label>
        <textarea id="address" name="address" rows="3" class="field" placeholder="Opsional">{{ old('address', $user->address) }}</textarea>
    </div>

    <div class="sm:col-span-3">
        <label class="label" for="password">Kata sandi {{ $user->exists ? 'Baru' : '' }}</label>
        <input type="password" id="password" name="password" class="field" {{ $user->exists ? '' : 'required' }}>
    </div>

    <div class="sm:col-span-3">
        <label class="label" for="password_confirmation">Ulangi sandi</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="field" {{ $user->exists ? '' : 'required' }}>
    </div>
</div>
