<div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="form-control" required>
</div>

<div class="mb-3">
    <label for="password" class="form-label">Password</label>
    <input type="password" name="password" class="form-control">
    @error('password')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Konfirmasi Password</label>
    <input type="password" name="password_confirmation" class="form-control">
</div>

<div class="mb-4">
    <label class="form-label">Role</label>
    <select name="role" class="form-control" required>
        <option value="">-- Pilih Role --</option>
        <option value="administrator" {{ old('role', $user->role ?? '') == 'administrator' ? 'selected' : '' }}>Administrator</option>
        <option value="petugas" {{ old('role', $user->role ?? '') == 'petugas' ? 'selected' : '' }}>Petugas</option>
        <option value="peminjam" {{ old('role', $user->role ?? '') == 'peminjam' ? 'selected' : '' }}>Peminjam</option>
    </select>
</div>

<div class="d-flex justify-content-between">
    <a href="{{ route('AddUser') }}" class="btn btn-secondary">⬅️ Cancel</a>
    <button type="submit" class="btn btn-success">{{ $submit }}</button>
</div>
