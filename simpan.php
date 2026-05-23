<?php
$nama = $_POST['nama'];
$nim = $_POST['nim'];
$tempat = $_POST['tempat'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$jenis_kelamin = $_POST['jk'];
$agama = $_POST['agama'];
$alamat = $_POST['alamat'];
$dir="image/";
$upload = $dir.$_FILES['file']['name'];
// $hobi1 = isset($_POST['hobi1']) ? $_POST['hobi1']

echo "nama : $nama <br>";
echo "nim : $nim <br>";
echo "tempat : $tempat <br>";
echo "tanggal_lahir : $tanggal_lahir <br>";
echo "jenis_kelamin : $jenis_kelamin <br>";
echo "agama : $agama <br>";
echo "alamat : $alamat <br>";

if (isset($_POST['hobi1'])){
    $hobi1=$_POST['hobi1'];
    echo "$hobi1";
}
if (isset($_POST['hobi2'])){
    $hobi2=$_POST['hobi2'];
    echo "$hobi2";
}
if (isset($_POST['hobi3'])){
    $hobi3=$_POST['hobi3'];
    echo "$hobi3";
}
if (isset($_POST['hobi4'])){
    $hobi4=$_POST['hobi4'];
    echo "$hobi4";
}
if (isset($_POST['hobi5'])){
    $hobi5=$_POST['hobi5'];
    echo "$hobi5";
}
echo "<br>";
if(is_uploaded_file($_FILES['file']['tmp_name'])){
    $kirim = move_uploaded_file($_FILES['file']['tmp_name'], $upload);
    if($kirim){
        echo "Foto berhasil di upload <br> <br>";
        echo "Nama File : " . $_FILES['file']['name'] . "<br>";
        echo "<img src='$upload' width='200px'>";
}else{
    echo "Foto gagal di upload <br>";
    echo "error : " . $_FILES['file']['error'] . "<br>";
}
}
?>