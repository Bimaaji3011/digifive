<?php
class AuthController {
    private User $users;
    public function __construct(private $db) { $this->users = new User($db); }
    public function register(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        verify_csrf();
        $nama=trim($_POST['nama']??''); $email=trim($_POST['email']??'');
        $pass=$_POST['password']??'';
        if ($nama==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($pass)<8) {
            flash('Isi nama dan email yang valid. Password minimal 8 karakter.','error'); redirect('index.php?page=register');
        }
        if ($this->users->findByEmail($email)) {
            flash('Email sudah terdaftar.','error'); redirect('index.php?page=register');
        }
        if ($this->users->create($nama,$email,$pass)) {
            flash('Registrasi berhasil. Silakan login.'); redirect('index.php?page=login');
        }
        flash('Registrasi gagal. Periksa email atau koneksi database.','error'); redirect('index.php?page=register');
    }
    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        verify_csrf();
        $email=trim($_POST['email']??''); $pass=$_POST['password']??'';
        $u=$this->users->findByEmail($email);
        if (!$u || !$this->users->passwordMatches($u,$pass)) {
            flash('Email atau password salah.','error'); redirect('index.php?page=login');
        }
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id_user'=>(int)$u['id_user'], 'nama_user'=>$u['nama_user'],
            'email'=>$u['email'], 'role'=>$u['role'] ?: 'customer'
        ];

        if (($u['role'] ?? 'customer') === 'owner') {
            redirect('index.php?page=owner');
        }
        if (($u['role'] ?? 'customer') === 'admin') {
            redirect('index.php?page=admin');
        }
        redirect('index.php');
    }
    public function logout(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('');
        verify_csrf();
        $_SESSION=[]; session_destroy(); redirect('index.php');
    }
}
