<x-input name="name" label="Nama Vendor" :value="$supplier->name ?? ''" required />

<x-input name="contact_person" label="Kontak Person" :value="$supplier->contact_person ?? ''" required />

<x-input name="phone" label="No. Telepon" :value="$supplier->phone ?? ''" required />

<x-textarea name="address" label="Alamat" :value="$supplier->address ?? ''" required />