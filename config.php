<?php
// Konfigurasi mengikuti pola class Database pada contoh SIAKAD Pak Yusuf.
class Database {
    private $db = null;
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "komo_rice_speed";
    private $port = "3306";

    public function __construct() {
        try {
            $this->db = new PDO(
                "mysql:host={$this->servername};port={$this->port};dbname={$this->dbname};charset=utf8mb4",
                $this->username,
                $this->password
            );
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Koneksi database gagal. Periksa config.php dan pastikan database sudah diimpor.");
        }
    }

    private function cekTabel($tabel) {
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $tabel)) {
            throw new Exception("Nama tabel tidak valid.");
        }
    }

    public function show($tabel) {
        $this->cekTabel($tabel);
        $query = $this->db->prepare("SELECT * FROM `$tabel`");
        $query->execute();
        return $query->fetchAll();
    }

    public function getWhere($tabel, $where) {
        $this->cekTabel($tabel);
        $kondisi = [];
        foreach ($where as $key => $value) {
            $this->cekTabel($key);
            $kondisi[] = "`$key` = ?";
            $nilai[] = $value;
        }
        $sql = "SELECT * FROM `$tabel` WHERE " . implode(" AND ", $kondisi);
        $query = $this->db->prepare($sql);
        $query->execute($nilai ?? []);
        return $query->fetchAll();
    }

    public function get($tabel, $where) {
        $data = $this->getWhere($tabel, $where);
        return $data ? $data[0] : false;
    }

    public function countWhere($tabel, $where) {
        $this->cekTabel($tabel);
        $kondisi = [];
        foreach ($where as $key => $value) {
            $this->cekTabel($key);
            $kondisi[] = "`$key` = ?";
            $nilai[] = $value;
        }
        $query = $this->db->prepare("SELECT COUNT(*) AS jumlah FROM `$tabel` WHERE " . implode(" AND ", $kondisi));
        $query->execute($nilai ?? []);
        $data = $query->fetch();
        return (int)$data['jumlah'];
    }

    public function insert($tabel, $data = []) {
        $this->cekTabel($tabel);
        if (!$data) return 0;
        $kolom = array_keys($data);
        foreach ($kolom as $key) $this->cekTabel($key);
        $tanda = array_fill(0, count($kolom), '?');
        $sql = "INSERT INTO `$tabel` (`" . implode("`,`", $kolom) . "`) VALUES (" . implode(",", $tanda) . ")";
        $query = $this->db->prepare($sql);
        return $query->execute(array_values($data)) ? 1 : 0;
    }

    public function save($tabel, $setvals = [], $condition = []) {
        $this->cekTabel($tabel);
        if (!$setvals || !$condition) return 0;
        $set = [];
        foreach ($setvals as $key => $value) {
            $this->cekTabel($key);
            $set[] = "`$key` = ?";
            $nilai[] = $value;
        }
        $kondisi = [];
        foreach ($condition as $key => $value) {
            $this->cekTabel($key);
            $kondisi[] = "`$key` = ?";
            $nilai[] = $value;
        }
        $sql = "UPDATE `$tabel` SET " . implode(", ", $set) . " WHERE " . implode(" AND ", $kondisi);
        $query = $this->db->prepare($sql);
        return $query->execute($nilai) ? 1 : 0;
    }

    public function del($tabel, $where) {
        $this->cekTabel($tabel);
        if (!$where) return 0;
        $kondisi = [];
        foreach ($where as $key => $value) {
            $this->cekTabel($key);
            $kondisi[] = "`$key` = ?";
            $nilai[] = $value;
        }
        $query = $this->db->prepare("DELETE FROM `$tabel` WHERE " . implode(" AND ", $kondisi));
        $query->execute($nilai);
        return $query->rowCount();
    }

    public function sql($sql, $parameter = []) {
        $query = $this->db->prepare($sql);
        $query->execute($parameter);
        return $query->fetchAll();
    }

    public function lastId() {
        return $this->db->lastInsertId();
    }

    public function mulaiTransaksi() { $this->db->beginTransaction(); }
    public function berhasil() { $this->db->commit(); }
    public function batal() { if ($this->db->inTransaction()) $this->db->rollBack(); }
}
