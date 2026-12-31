<?php
class AdminController {
    public function __construct(private $db) {}
    public function createCategory(): void {
        require_admin(); verify_csrf();
        $nama=trim($_POST['nama_kategori']??''); $desc=trim($_POST['deskripsi_kategori']??'');
        if ($nama==='' || $desc==='') { flash('Nama dan deskripsi kategori wajib diisi.','error'); redirect('index.php?page=admin-categories'); }
        $ok=(new Kategori($this->db))->create($nama,$desc);
        flash($ok?'Kategori ditambahkan.':'Gagal menambah kategori.',$ok?'success':'error');
        redirect('index.php?page=admin-categories');
    }
    public function updateCategory(): void {
        require_admin(); verify_csrf();
        $id=(int)($_POST['id_kategori']??0);
        $nama=trim($_POST['nama_kategori']??''); $desc=trim($_POST['deskripsi_kategori']??'');
        if ($id<1 || $nama==='' || $desc==='') {
            flash('Data kategori tidak valid.','error');
            redirect('index.php?page=admin-categories');
        }
        $ok=(new Kategori($this->db))->update($id,$nama,$desc);
        flash($ok?'Kategori diperbarui.':'Gagal memperbarui kategori.',$ok?'success':'error');
        redirect('index.php?page=admin-categories');
    }
    public function deleteCategory(): void {
        require_admin(); verify_csrf();
        $ok=(new Kategori($this->db))->delete((int)($_POST['id_kategori']??0));
        flash($ok?'Kategori dinonaktifkan.':'Gagal menonaktifkan kategori.',$ok?'success':'error');
        redirect('index.php?page=admin-categories');
    }
    public function setCategoryStatus(): void {
        require_admin(); verify_csrf();
        $id=(int)($_POST['id_kategori']??0);
        $status=$_POST['status']??'';
        if ($id<1 || !in_array($status,['aktif','nonaktif'],true)) {
            flash('Data kategori tidak valid.','error');
            redirect('index.php?page=admin-categories');
        }
        $ok=(new Kategori($this->db))->setActive($id,$status==='aktif');
        flash($ok?($status==='aktif'?'Kategori diaktifkan.':'Kategori dinonaktifkan.'):'Gagal memperbarui status kategori.',$ok?'success':'error');
        redirect('index.php?page=admin-categories');
    }
    public function createProduct(): void {
        require_admin(); verify_csrf();
        $nama=trim($_POST['nama_produk']??''); $desc=trim($_POST['deskripsi_produk']??'');
        $hargaInput=$_POST['harga']??null;
        $harga=is_numeric($hargaInput) ? (float)$hargaInput : -1;
        $kategori=(int)($_POST['id_kategori']??0);
        if ($nama==='' || $desc==='' || $harga<0 || $kategori<1 || empty($_FILES['file_produk']['name'])) {
            flash('Lengkapi data produk dan pilih file.','error'); redirect('index.php?page=admin-products');
        }
        if (!is_dir(PRODUCT_STORAGE)) mkdir(PRODUCT_STORAGE,0750,true);
        $ext=strtolower(pathinfo($_FILES['file_produk']['name'],PATHINFO_EXTENSION));
        $allowed=['zip','pdf','png','jpg','jpeg','txt','docx','xlsx','pptx'];
        if (!in_array($ext,$allowed,true) || $_FILES['file_produk']['error']!==UPLOAD_ERR_OK || $_FILES['file_produk']['size']>25*1024*1024) {
            flash('File tidak valid. Format yang diizinkan: zip, pdf, gambar, txt, docx, xlsx, pptx; maksimal 25 MB.','error');
            redirect('index.php?page=admin-products');
        }
        $filename=bin2hex(random_bytes(16)).'.'.$ext;
        if (!move_uploaded_file($_FILES['file_produk']['tmp_name'],PRODUCT_STORAGE.'/'.$filename)) {
            flash('Gagal menyimpan file produk.','error'); redirect('index.php?page=admin-products');
        }
        $ok=(new Produk($this->db))->create($nama,$desc,$harga,$kategori,$filename);
        flash($ok?'Produk ditambahkan.':'Gagal menyimpan produk. Periksa kategori/database.',$ok?'success':'error');
        redirect('index.php?page=admin-products');
    }
    public function updateProduct(): void {
        require_admin(); verify_csrf();
        $id=(int)($_POST['id_produk']??0);
        $nama=trim($_POST['nama_produk']??''); $desc=trim($_POST['deskripsi_produk']??'');
        $hargaInput=$_POST['harga']??null;
        $harga=is_numeric($hargaInput) ? (float)$hargaInput : -1;
        $kategori=(int)($_POST['id_kategori']??0);
        $status=$_POST['status_aktif']??'';
        $activeCategories=array_column((new Kategori($this->db))->allActive(),'id_kategori');
        if ($id<1 || $nama==='' || $desc==='' || $harga<0 || !in_array((string)$kategori,$activeCategories,true) || !in_array($status,['aktif','nonaktif'],true)) {
            flash('Data produk tidak valid.','error');
            redirect('index.php?page=admin-products');
        }
        $ok=(new Produk($this->db))->update($id,$nama,$desc,$harga,$kategori,'Aktif',$status==='aktif');
        flash($ok?'Produk diperbarui.':'Gagal memperbarui produk.',$ok?'success':'error');
        redirect('index.php?page=admin-products');
    }
    public function deleteProduct(): void {
        require_admin(); verify_csrf();
        $ok=(new Produk($this->db))->delete((int)($_POST['id_produk']??0));
        flash($ok?'Produk dinonaktifkan.':'Gagal menonaktifkan produk.',$ok?'success':'error');
        redirect('index.php?page=admin-products');
    }
    public function setCustomerStatus(): void {
        require_admin(); verify_csrf();
        $id = (int)($_POST['id_user'] ?? 0);
        $active = ($_POST['status'] ?? '') === 'aktif';
        if ($id < 1 || !in_array($_POST['status'] ?? '', ['aktif', 'nonaktif'], true)) {
            flash('Data pelanggan tidak valid.','error');
            redirect('index.php?page=admin-customers');
        }
        $ok = (new User($this->db))->setCustomerActive($id, $active);
        flash($ok ? ($active ? 'Pelanggan diaktifkan.' : 'Pelanggan dinonaktifkan.') : 'Gagal memperbarui status pelanggan.',$ok?'success':'error');
        redirect('index.php?page=admin-customers');
    }
}
