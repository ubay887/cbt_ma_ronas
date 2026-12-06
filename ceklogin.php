<?php
require("config/config.default.php");
$username = trim(isset($_POST['username']) ? $_POST['username'] : '');
$password = isset($_POST['password']) ? $_POST['password'] : '';
if ($username <> "" and $password <> "") {
	$stmt = mysqli_prepare($koneksi, "SELECT id_siswa, password, status FROM siswa WHERE username = ? LIMIT 1");
	if (!$stmt) {
		echo "td";
		exit();
	}
	mysqli_stmt_bind_param($stmt, 's', $username);
	mysqli_stmt_execute($stmt);
	mysqli_stmt_bind_result($stmt, $siswaId, $siswaPassword, $siswaStatus);
	$found = mysqli_stmt_fetch($stmt);
	mysqli_stmt_close($stmt);
	if (!$found) {
		echo "td";
	} else {
		if ($siswaStatus == "aktif") {
			//$ceklogin=mysqli_num_rows(mysqli_query($koneksi, "select * from login where id_siswa='$siswa[id_siswa]'"));
			$storedPassword = (string) $siswaPassword;
			$hashInfo = password_get_info($storedPassword);
			// PHP >= 7.4 returns null (older: 0) as algo for non-hashed strings
			$isHashedPassword = !empty($hashInfo['algo']);
			$passwordValid = $isHashedPassword
				? password_verify($password, $storedPassword)
				: hash_equals($storedPassword, $password);

			if (!$passwordValid) {
				echo "nopass";
			} else {
				// Password tidak di-upgrade ke hash otomatis: kartu peserta
				// (panel/mod_kartu) masih mencetak password asli siswa.
				//if($ceklogin==0){
				session_regenerate_id(true);
				$_SESSION['id_siswa'] = $siswaId;
				mysqli_query($koneksi, "INSERT INTO log (id_siswa,type,text,date) VALUES ('$siswaId','login','masuk','$tanggal $waktu')");
				mysqli_query($koneksi, "UPDATE siswa set online='1' where id_siswa='$siswaId'");
				echo "ok";
				//}else{
				//	echo "nologin";
				//}
			}
		} else {
			echo "ta";
		}
	}
}
