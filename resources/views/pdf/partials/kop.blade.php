<table style="width:100%; border-collapse:collapse;">
    <tr>
        <td style="width:58px; text-align:center; vertical-align:middle; padding:5px 6px;">
            @if(!empty($logoKab))
                <img src="{{ $logoKab }}" style="width:50px; height:50px; object-fit:contain;" alt="">
            @else
                <div style="width:50px;height:50px;border:1px solid #bbb;font-size:6px;color:#aaa;text-align:center;padding-top:18px;">Logo Kab</div>
            @endif
        </td>
        <td style="text-align:center; vertical-align:middle; padding:5px 4px;">
            <div style="font-size:8px; letter-spacing:0.3px;">PEMERINTAH KABUPATEN BANDUNG</div>
            <div style="font-size:13.5px; font-weight:bold; letter-spacing:0.5px; margin:2px 0;">RUMAH SAKIT UMUM DAERAH OTO ISKANDAR DI NATA</div>
            <div style="font-size:7.5px; color:#333; line-height:1.5;">
                Jalan Raya Gading Tutuka, Desa Cingcin, Kec. Soreang, Kab. Bandung, Prov. Jawa Barat.<br>
                Telp. (022) 85891355 | Email: rsudotista@bandungkab.go.id | Website: rsudotista.bandungkab.go.id
            </div>
        </td>
        <td style="width:58px; text-align:center; vertical-align:middle; padding:5px 6px;">
            @if(!empty($logoRsud))
                <img src="{{ $logoRsud }}" style="width:50px; height:50px; object-fit:contain;" alt="">
            @else
                <div style="width:50px;height:50px;border:1px solid #bbb;font-size:6px;color:#aaa;text-align:center;padding-top:18px;">Logo RSUD</div>
            @endif
        </td>
    </tr>
</table>
<div style="border-top:3px solid #555;"></div>
