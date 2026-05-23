<div>
    <!-- Smile, breathe, and go slowly. - Thich Nhat Hanh -->
</div>
<h1>{{ $title }}</h1>
@foreach ($list_barang as $barang)
    <li>{{ $barang->nama_barang }} | {{ $barang->harga }}</li>
@endforeach
