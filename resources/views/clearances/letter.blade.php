<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Bebas Laboratorium</title>
    <style>
        @page { margin: 2.2cm 2.5cm; }
        body { font-family: "Times New Roman", serif; font-size: 12pt; line-height: 1.5; color: #000; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 18px; }
        .kop .univ { font-size: 15pt; font-weight: bold; }
        .kop .fak  { font-size: 13pt; font-weight: bold; }
        .kop .addr { font-size: 10pt; }
        .judul { text-align: center; margin-bottom: 14px; }
        .judul .t { font-weight: bold; text-decoration: underline; font-size: 13pt; }
        table.data td { padding: 1px 6px 1px 0; vertical-align: top; }
        .status { text-align: center; font-weight: bold; margin: 14px 0; }
        ol { margin: 4px 0 12px 0; padding-left: 20px; }
        .ttd { margin-top: 24px; margin-left: 55%; }
        .ttd .space { height: 40px; }
        .verif { margin-top: 30px; font-size: 9pt; border-top: 1px solid #999; padding-top: 6px; }
    </style>
</head>
<body>
    <div class="kop">
        <div class="univ">{{ config('lab.university') }}</div>
        <div class="fak">{{ config('lab.faculty') }}</div>
        <div class="fak">{{ config('lab.lab_name') }} {{ ucwords(strtoupper(config('lab.campus'))) }}</div>
        <div class="addr">{{ config('lab.address') }}</div>
    </div>

    <div class="judul">
        <div class="t">SURAT KETERANGAN BEBAS LABORATORIUM</div>
        <div>Nomor: {{ $c->letter_number }}</div>
    </div>

    <p style="text-align: justify;">Yang bertanda tangan di bawah ini, pengelola {{ucwords(strtolower(config('lab.lab_name'))) }} {{ (config('lab.campus')) }},
       {{ucwords(strtolower(config('lab.university'))) }}, menerangkan bahwa:</p>

    <table class="data">
        <tr><td width="130">Nama</td><td>:</td><td>{{ $c->student_name }}</td></tr>
        <tr><td>NIM</td><td>:</td><td>{{ $c->nim }}</td></tr>
        <tr><td>Program Studi</td><td>:</td><td>{{ $c->study_program }}</td></tr>
        <tr><td>Fakultas</td><td>:</td><td>{{ ucwords(strtolower(config('lab.faculty'))) }}</td></tr>
    </table>

    <p style="margin-top:12px, text-align: justify;">Berdasarkan hasil pemeriksaan data administrasi peminjaman alat
       {{ ucwords(strtolower(config('lab.lab_name'))) }}, mahasiswa tersebut dinyatakan telah menyelesaikan
       seluruh kewajiban peminjaman alat laboratorium dan tidak memiliki tanggungan pengembalian alat. Dengan demikian, mahasiswa yang bersangkutan dinyatakan:</p>
    <div class="status">BEBAS DARI KEWAJIBAN PEMINJAMAN ALAT LABORATORIUM KOMPUTER</div>

    <p style="text-align: justify;">Dengan keterangan bahwa mahasiswa yang bersangkutan:</p>
    <ol>
        <li>Tidak memiliki tanggungan pengembalian alat laboratorium.</li>
        <li>Tidak memiliki transaksi peminjaman yang masih aktif.</li>
        <li>Tidak memiliki kewajiban administrasi terkait peminjaman alat laboratorium yang belum diselesaikan.</li>
    </ol>

    <p style="text-align: justify;">Demikian surat keterangan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</p>

    <div class="ttd">
        {{ config('lab.city') }}, {{ $c->issued_at->locale('id')->translatedFormat('d F Y') }}<br>
        Pengelola {{ ucwords(strtolower(config('lab.lab_name'))) }},
        <div class="space"></div>
        <strong><u>{{ $c->signer_name }}</u></strong><br>
        NIP. {{ $c->signer_nip }}
    </div>

    <div class="verif">
        Keaslian surat dapat diperiksa di: {{ $verifyUrl }}<br>
        Kode verifikasi: {{ $c->verification_code }}
    </div>
</body>
</html>