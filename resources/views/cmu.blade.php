@extends('layouts.app')

@section('title','Command Media Umum - Danantara Indonesia')
@section('body_class','cmu-body')

@section('content')
  <div class="min-h-screen bg-cover bg-center" style="background-image: url('{{ asset('assets/plane-bg.jpg') }}')">
    <div class="py-8">
  <header class="navbar max-w-5xl mx-auto flex items-center justify-between px-4">
        <h4 class="text-xl font-semibold text-white">📘 Command Media Umum</h4>
        <div class="flex items-center gap-2">
          <input type="text" placeholder="Cari Dokumen" class="border rounded px-3 py-2" style="width:200px;">
          <button class="bg-blue-600 text-white px-3 py-2 rounded">Cari</button>
        </div>
      </header>

      <div class="mt-6 max-w-5xl mx-auto px-4">
        <div class="bg-white text-slate-900 rounded-xl p-6 shadow-sm">
          <h5 class="text-lg font-semibold mb-4">Daftar Command Media</h5>
          <div class="overflow-x-auto">
          <table class="w-full table-auto">
            <thead>
              <tr class="text-left">
                <th class="pr-4"><input type="checkbox" id="selectAll"></th>
                <th>Judul Dokumen</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="docTable" class="divide-y">
              <tr class="align-middle">
                <td class="pr-4"><input type="checkbox" class="check"></td>
                <td>Command Media No. 01</td>
                <td><span class="inline-block bg-green-600 text-white px-2 py-1 rounded">Active</span></td>
                <td>14/07/2025</td>
                <td class="space-x-2">
                  <button class="px-2 py-1 rounded bg-yellow-400">Edit</button>
                  <button class="px-2 py-1 rounded bg-red-600 text-white">Hapus</button>
                </td>
              </tr>
              <tr>
                <td class="pr-4"><input type="checkbox" class="check"></td>
                <td>Command Media No. 02</td>
                <td><span class="inline-block bg-gray-500 text-white px-2 py-1 rounded">Inactive</span></td>
                <td>09/05/2025</td>
                <td class="space-x-2">
                  <button class="px-2 py-1 rounded bg-yellow-400">Edit</button>
                  <button class="px-2 py-1 rounded bg-red-600 text-white">Hapus</button>
                </td>
              </tr>
            </tbody>
          </table>
          </div>

          <div class="mt-4 flex gap-2">
          <button class="px-3 py-2 rounded bg-red-600 text-white">🗑 Hapus Terpilih</button>
          <button class="px-3 py-2 rounded border"> Ekspor</button>
          <button class="px-3 py-2 rounded bg-green-600 text-white"> Tambah Dokumen</button>
          </div>
        </div>
      </div>

      <div class="max-w-5xl mx-auto px-4 mt-6">
        <a href="{{ route('sistemmanajemen') }}" class="inline-block px-3 py-2 bg-gray-500 text-white rounded">⬅ Kembali</a>
      </div>
    </div>
  </div>
@endsection
