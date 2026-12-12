<x-input
    name="name"
    label="Nama"
    placeholder="Nama lengkap"
    :value="$user->name ?? ''"
    required
/>

<x-input
    type="email"
    name="email"
    label="Email"
    placeholder="nama@simaset.test"
    :value="$user->email ?? ''"
    required
/>

<div class="row">
    <div class="col-md-6">
        <x-input
            type="password"
            name="password"
            label="{{ isset($user) ? 'Password (kosongkan jika tidak diganti)' : 'Password' }}"
            :required="! isset($user)"
        />
    </div>
    <div class="col-md-6">
        <x-input
            type="password"
            name="password_confirmation"
            label="Konfirmasi Password"
            :required="! isset($user)"
        />
    </div>
</div>