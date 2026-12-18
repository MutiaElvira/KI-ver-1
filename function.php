<?php

	function start_secure_session() {
		if (session_status() === PHP_SESSION_ACTIVE) return;

		ini_set('session.cookie_httponly', '1');
		ini_set('session.cookie_samesite', 'Lax');
		ini_set('session.use_strict_mode', '1');
		ini_set('session.use_only_cookies', '1');
		ini_set('session.cookie_secure', (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? '1' : '0');

		session_set_cookie_params([
			'lifetime' => 0,
			'path' => '/',
			'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
			'httponly' => true,
			'samesite' => 'Lax'
		]);
		session_start();
	}

	function terlambat ($tanggal_dateline, $tanggal_kembali){
		$selisih = (strtotime($tanggal_kembali) - strtotime($tanggal_dateline)) / 86400;
		return $selisih >= 1 ? floor($selisih) : 0;
	}

	function e($teks) {
		return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
	}

	function rupiah($angka) {
		return 'Rp ' . number_format((float) $angka, 0, ',', '.');
	}

	function work_hours_allowed() {
		if (!empty($_SESSION['admin'])) return true;
		if (empty($_SESSION['petugas'])) return false;

		$now = (int) date('G');
		return $now >= 6 && $now < 23;
	}

	function enforce_work_hours() {
		if (work_hours_allowed()) return;

		audit_log('WORK_HOURS_VIOLATION', 'Akses petugas di luar jam 06:00-23:00', 'DENIED');
		http_response_code(403);
		$redirect_url = 'index.php';
		include __DIR__ . '/403.php';
		exit;
	}

	function request_log() {
		$user_id = $_SESSION['admin'] ?? $_SESSION['petugas'] ?? '-';
		$waktu = date('Y-m-d H:i:s');
		$ip_address = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
		$referrer = $_SERVER['HTTP_REFERER'] ?? '-';
		$url = $_SERVER['REQUEST_METHOD'] . ' ' . ($_SERVER['REQUEST_URI'] ?? '-');
		$browser = $_SERVER['HTTP_USER_AGENT'] ?? '-';
		$line = implode(' | ', [
			'User ID: ' . $user_id,
			'Waktu: ' . $waktu,
			'IP: ' . $ip_address,
			'Referrer: ' . $referrer,
			'URL: ' . $url,
			'Browser: ' . $browser
		]) . PHP_EOL;
		file_put_contents(__DIR__ . '/log.txt', $line, FILE_APPEND | LOCK_EX);
	}

	function report_query($table, $date_column, $month, $year, $status = null) {
		global $koneksi;
		$allowed_tables = ['tb_buku', 'tb_transaksi'];
		$allowed_columns = ['tanggal_input', 'tanggal_pinjam'];
		if (!in_array($table, $allowed_tables, true) || !in_array($date_column, $allowed_columns, true)) return false;

		if ($month === 'all') {
			$stmt = $koneksi->prepare(
				$status === null
					? "SELECT * FROM $table WHERE YEAR($date_column)=?"
					: "SELECT * FROM $table WHERE status=? AND YEAR($date_column)=?"
			);
			if ($status === null) $stmt->bind_param("i", $year);
			else $stmt->bind_param("si", $status, $year);
		} else {
			$stmt = $koneksi->prepare(
				$status === null
					? "SELECT * FROM $table WHERE MONTH($date_column)=? AND YEAR($date_column)=?"
					: "SELECT * FROM $table WHERE status=? AND MONTH($date_column)=? AND YEAR($date_column)=?"
			);
			if ($status === null) $stmt->bind_param("ii", $month, $year);
			else $stmt->bind_param("sii", $status, $month, $year);
		}
		$stmt->execute();
		return $stmt->get_result();
	}

	function csrf_token() {
		if (empty($_SESSION['csrf_token'])) {
			$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
		}
		return $_SESSION['csrf_token'];
	}

	function csrf_field() {
		return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
	}

	function csrf_check() {
		$token = $_POST['csrf_token'] ?? '';
		if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
			audit_log('ACCESS_VIOLATION', 'Token CSRF tidak valid', 'DENIED');
			http_response_code(403);
			exit('Permintaan ditolak: token keamanan tidak valid.');
		}
	}

	function audit_log($action, $description = '', $status = 'SUCCESS') {
		global $koneksi;
		if (!isset($koneksi) || !($koneksi instanceof mysqli)) return;

		$user_id = $_SESSION['admin'] ?? $_SESSION['petugas'] ?? null;
		$user_level = !empty($_SESSION['admin']) ? 'admin' : (!empty($_SESSION['petugas']) ? 'petugas' : 'guest');
		$ip_address = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
		$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
		$url = $_SERVER['REQUEST_URI'] ?? '';
		$referrer = $_SERVER['HTTP_REFERER'] ?? '';

		$stmt = $koneksi->prepare("
			INSERT INTO tb_audit_log
				(user_id, user_level, action, description, ip_address, user_agent, url, referrer, status)
			VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
		");
		if (!$stmt) return;

		$stmt->bind_param(
			"issssssss",
			$user_id,
			$user_level,
			$action,
			$description,
			$ip_address,
			$user_agent,
			$url,
			$referrer,
			$status
		);
		$stmt->execute();
	}

	// Simpan foto upload ke img/ dengan nama acak. Hanya gambar asli yang diterima (cegah upload .php).
	function simpan_foto($file) {
		$ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
		if (empty($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) return false;
		$info = @getimagesize($file['tmp_name']);
		if (!$info || !isset($ext[$info['mime']])) return false;
		$nama = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext[$info['mime']];
		return move_uploaded_file($file['tmp_name'], __DIR__ . '/img/' . $nama) ? $nama : false;
	}
