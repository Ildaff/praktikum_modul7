<!DOCTYPE html>
<html>
<head>
    <title>Form Register</title>
</head>
<body>
    <form enctype="multipart/form-data" id="form_text" name="form_text" method="POST" action="simpan.php">
        <p>nama <input type="text" name="nama" id="nama"></p>
        <p>NIM <input type="text" name="nim" id="nim"></p>
        <p>tempat <input type="text" name="tempat" id="tempat"></p>
        <p>tanggal lahir <input type="date" name="tanggal_lahir" id="tanggal_lahir"></p>
        <p>jenis kelamin <br>
            laki-laki<input type="radio" name="jk" value="laki-laki">
            perempuan<input type="radio" name="jk" value="perempuan">
        </p>
        <p>agama
            <select name="agama">
                <option value="islam">islam</option>
                <option value="kristen">kristen</option>
                <option value="katolik">katolik</option>
                <option value="hindu">hindu</option>
                <option value="budha">budha</option>
                <option value="konghucu">konghuchu</option>
                <option value="ktp">ktp</option>
                <option value="atheis">atheis</option>
            </select>
        </p>
        <p>alamat <br> <textarea name="alamat" id="alamat" cols="30" rows="10"></textarea></p>
        <p>hobi : <br>
            <input type="checkbox" name="hobi1" id="" value="sepak_bola"> sepak bola <br>
            <input type="checkbox" name="hobi2" id="" value="berlari"> berlari <br>
            <input type="checkbox" name="hobi3" id="" value="berjalan"> berjalan <br>
            <input type="checkbox" name="hobi4" id="" value="tidur"> tidur <br>
            <input type="checkbox" name="hobi5" id="" value="lainnya"> lainnya <br>
        </p>
        <input type="checkbox" name="hobi4" value="Lainnya"> Lainnya</p>
        <br>
        <p>Masukan Foto : <input type="file" name="file"></p>
        <p><input type="submit" name="button" id="button" value="tampil"> </p>
    </form>
</body>

</html>