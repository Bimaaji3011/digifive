<?php
class User {
    public function __construct(private $db) {}

    public function findByEmail(string $email): ?array {
        $q = pg_query_params($this->db,
            'SELECT u.*, u."role(admin/customer)" AS role
             FROM public."user" u
             WHERE lower(btrim(u.email))=lower(btrim($1))
               AND COALESCE(u.status_aktif, true)=true
             LIMIT 1',
            [$email]);
        return $q ? (pg_fetch_assoc($q) ?: null) : null;
    }

    public function findById(int $id): ?array {
        $q = pg_query_params($this->db,
            'SELECT id_user, nama_user, email, no_hp, alamat, "role(admin/customer)" AS role
             FROM public."user" WHERE id_user=$1 AND COALESCE(status_aktif, true)=true',
            [$id]);
        return $q ? (pg_fetch_assoc($q) ?: null) : null;
    }

    public function customers(): array {
        $q = pg_query($this->db,
            'SELECT id_user, nama_user, email, no_hp, alamat, status_aktif, tgl_daftar
             FROM public."user"
             WHERE "role(admin/customer)" = \'customer\'
             ORDER BY id_user DESC');
        if (!$q) {
            error_log('Gagal mengambil daftar pelanggan: ' . pg_last_error($this->db));
            return [];
        }
        return pg_fetch_all($q) ?: [];
    }

    public function setCustomerActive(int $id, bool $active): bool {
        $q = pg_query_params($this->db,
            'UPDATE public."user" SET status_aktif=$1, tgl_update=NOW()
             WHERE id_user=$2 AND "role(admin/customer)" = \'customer\'',
            [$active ? 'true' : 'false', $id]);
        if (!$q) {
            error_log('Gagal memperbarui status pelanggan: ' . pg_last_error($this->db));
            return false;
        }
        return pg_affected_rows($q) > 0;
    }

    public function create(string $nama, string $email, string $password): bool {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $q = pg_query_params($this->db,
            'INSERT INTO public."user" (nama_user, email, password, "role(admin/customer)", status_aktif, tgl_daftar)
             VALUES ($1, $2, $3, \'customer\', true, NOW())',
            [$nama, $email, $hash]);
        if (!$q) {
            error_log('Gagal membuat akun: ' . pg_last_error($this->db));
        }
        return (bool)$q;
    }

    public function passwordMatches(array $user, string $password): bool {
        $stored = (string)($user['password'] ?? '');
        if (password_verify($password, $stored)) {
            return true;
        }

        // Passwords created before the schema migration were stored as integers.
        if ($stored === '' || !hash_equals($stored, $password)) {
            return false;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $q = pg_query_params($this->db,
            'UPDATE public."user" SET password=$1, tgl_update=NOW() WHERE id_user=$2 AND password=$3',
            [$hash, (int)$user['id_user'], $stored]);
        if (!$q) {
            error_log('Gagal memperbarui hash password legacy: ' . pg_last_error($this->db));
            return false;
        }
        return true;
    }
}
