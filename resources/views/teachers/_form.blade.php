@php $teacher = $teacher ?? null; @endphp

<div class="grid grid-cols-1 gap-4">

  <div>
    <label class="block text-sm font-medium text-gray-700">Nama Guru</label>
    <input type="text" name="name"
      value="{{ old('name',$teacher->name ?? '') }}"
      class="mt-1 w-full rounded-lg border-gray-300">
  </div>

  <div>
    <label class="block text-sm font-medium text-gray-700">NIP</label>
    <input type="text" name="nip"
      value="{{ old('nip',$teacher->nip ?? '') }}"
      class="mt-1 w-full rounded-lg border-gray-300">
  </div>

  <div>
    <label class="block text-sm font-medium text-gray-700">Gender</label>
    <select name="gender" class="mt-1 w-full rounded-lg border-gray-300">
      <option value="">-</option>
      <option value="L" @selected(old('gender',$teacher->gender ?? '')=='L')>Laki-laki</option>
      <option value="P" @selected(old('gender',$teacher->gender ?? '')=='P')>Perempuan</option>
    </select>
  </div>

  <div>
    <label class="block text-sm font-medium text-gray-700">No HP</label>
    <input type="text" name="phone"
      value="{{ old('phone',$teacher->phone ?? '') }}"
      class="mt-1 w-full rounded-lg border-gray-300">
  </div>

  <div>
    <label class="block text-sm font-medium text-gray-700">Email</label>
    <input type="email" name="email"
      value="{{ old('email',$teacher->email ?? '') }}"
      class="mt-1 w-full rounded-lg border-gray-300">
  </div>

  <div>
    <label class="block text-sm font-medium text-gray-700">Alamat</label>
    <textarea name="address" class="mt-1 w-full rounded-lg border-gray-300">{{ old('address',$teacher->address ?? '') }}</textarea>
  </div>

</div>