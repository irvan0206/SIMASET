<x-input name="name" label="Nama Kategori" :value="$category->name ?? ''" required />

<x-textarea name="description" label="Deskripsi" :value="$category->description ?? ''" />