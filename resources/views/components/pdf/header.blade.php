{{-- resources/views/components/pdf/header.blade.php --}}
<style>
    /* CABECERA CON LOGOS */
    .header-table {
        width: 100%;
        margin-bottom: 30px;
    }
    .header-table td {
        vertical-align: middle;
        text-align: center;
    }
    .header-text h3, .header-text h4, .header-text p {
        margin: 5px 0;
        font-weight: bold;
    }
    .header-text h3 { font-size: 16px; text-transform: uppercase; }
    .header-text h4 { font-size: 14px; }
    .header-text p { font-size: 14px; }
</style>

<table class="header-table">
    <tr>
        <td width="20%">
            <div style="font-weight: bold; font-size: 16px; text-align: center;">
                <img src="{{ public_path('img/logo_alcaldia_bruzual.jpg') }}" alt="ALCALDIA" style="max-width: 140px; max-height: 120px;">
            </div>
        </td>
        <td width="60%" class="header-text">
            <h3>ALCALDIA BOLIVARIANA DEL MUNICIPIO BRUZUAL</h3>
            <h4>INSTITUTO MUNICIPAL DE DEPORTE</h4>
            <p>CHIVACOA EDO- YARACUY</p>
        </td>
        <td width="20%">
            <div style="font-weight: bold; font-size: 16px; text-align: center;">
                <img src="{{ public_path('img/imdebruz_logo_original.png') }}" alt="IMDEBRUZ" style="max-width: 140px; max-height: 120px;">
            </div>
        </td>
    </tr>
</table>