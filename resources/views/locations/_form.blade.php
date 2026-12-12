<x-input name="name" label="Nama Lokasi" :value="$location->name ?? ''" required />

<x-input name="building" label="Gedung" :value="$location->building ?? ''" required />

<x-input name="floor" label="Lantai" :value="$location->floor ?? ''" />