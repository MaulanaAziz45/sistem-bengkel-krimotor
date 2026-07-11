@extends('layouts.admin')

@section('title', 'Dashboard Bengkel Krimotor')
@section('eyebrow', 'Manajemen Bengkel')


@section('toolbar')

<div style="display:flex; gap:12px;">

    <a href="{{ route('servis.create') }}" class="button">
        + Buat Servis
    </a>

</div>

@endsection



@section('content')


<style>

.bengkel-container{

    display:grid;
    gap:25px;

}


/* Header */

.bengkel-header{

    background:#0f172a;
    padding:30px;
    border-radius:25px;
    border:1px solid rgba(255,255,255,.08);

}


.bengkel-header h1{

    color:white;
    margin:0;
    font-size:28px;
    font-weight:900;

}


.bengkel-header p{

    color:#94a3b8;
    margin-top:8px;

}





/* Statistik */

.stat-grid{

    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;

}



.stat-card{

    background:#111827;
    padding:25px;
    border-radius:20px;
    border:1px solid rgba(255,255,255,.08);

}



.stat-card span{

    color:#94a3b8;
    font-size:13px;
    font-weight:700;

}



.stat-card strong{

    display:block;
    font-size:40px;
    margin-top:10px;
    font-weight:900;

}



.kendaraan{

    color:#a855f7;

}


.sparepart{

    color:#f97316;

}


.servis{

    color:#00e5ff;

}




/* Menu */

.menu-grid{

    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;

}



.menu-card{

    background:#0f172a;
    padding:30px;
    border-radius:22px;
    text-decoration:none;
    color:white;
    border:1px solid rgba(255,255,255,.08);
    transition:.3s;

}



.menu-card:hover{

    transform:translateY(-5px);

}



.menu-card h2{

    margin:0;
    font-size:22px;

}



.menu-card p{

    color:#94a3b8;
    margin-top:10px;

}



</style>





<div class="bengkel-container">



<!-- Header -->

<div class="bengkel-header">

<h1>
🚗🔩🛠 Sistem Manajemen Bengkel
</h1>


<p>
Kelola kendaraan, sparepart, dan servis dalam satu sistem
</p>


</div>






<!-- Statistik -->

<div class="stat-grid">



<div class="stat-card">

<span>
TOTAL KENDARAAN
</span>

<strong class="kendaraan">
{{ $stats['kendaraan'] ?? 0 }}
</strong>


</div>





<div class="stat-card">

<span>
TOTAL SPAREPART
</span>

<strong class="sparepart">
{{ $stats['sparepart'] ?? 0 }}
</strong>


</div>





<div class="stat-card">

<span>
TOTAL SERVIS
</span>

<strong class="servis">
{{ $stats['servis'] ?? 0 }}
</strong>


</div>



</div>







<!-- Menu Utama -->

<div class="menu-grid">



<a href="{{ route('kendaraan.index') }}" 
class="menu-card">


<h2>
🚗 Kendaraan
</h2>


<p>
Kelola data kendaraan pelanggan
</p>


</a>





<a href="{{ route('sparepart.index') }}" 
class="menu-card">


<h2>
🔩 Sparepart / Suku Cadang
</h2>


<p>
Kelola stok dan data sparepart
</p>


</a>





<a href="{{ route('servis.index') }}" 
class="menu-card">


<h2>
🛠 Servis
</h2>


<p>
Kelola proses servis kendaraan
</p>


</a>




</div>




</div>



@endsection