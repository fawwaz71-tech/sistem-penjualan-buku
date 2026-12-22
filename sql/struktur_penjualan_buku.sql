-- Struktur database Sistem Penjualan Buku (PostgreSQL)
-- Jalankan pada database penjualan_buku yang masih kosong.

CREATE TABLE users (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'petugas' CHECK (role IN ('admin', 'petugas')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE kategori (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL UNIQUE,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE penulis (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nama_penulis VARCHAR(150) NOT NULL,
    email VARCHAR(100),
    biografi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE penerbit (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nama_penerbit VARCHAR(150) NOT NULL,
    alamat TEXT,
    telepon VARCHAR(20),
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE buku (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    kode_buku VARCHAR(30) NOT NULL UNIQUE,
    isbn VARCHAR(30) UNIQUE,
    judul VARCHAR(200) NOT NULL,
    kategori_id BIGINT NOT NULL REFERENCES kategori(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    penulis_id BIGINT NOT NULL REFERENCES penulis(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    penerbit_id BIGINT NOT NULL REFERENCES penerbit(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    tahun_terbit SMALLINT,
    harga NUMERIC(14,2) NOT NULL CHECK (harga >= 0),
    stok INTEGER NOT NULL DEFAULT 0 CHECK (stok >= 0),
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE pelanggan (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nama_pelanggan VARCHAR(150) NOT NULL,
    jenis_kelamin VARCHAR(20),
    alamat TEXT,
    telepon VARCHAR(20),
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE penjualan (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    kode_penjualan VARCHAR(30) NOT NULL UNIQUE,
    tanggal_penjualan TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    pelanggan_id BIGINT NOT NULL REFERENCES pelanggan(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    user_id BIGINT NOT NULL REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    total NUMERIC(14,2) NOT NULL DEFAULT 0 CHECK (total >= 0),
    status VARCHAR(20) NOT NULL DEFAULT 'selesai' CHECK (status IN ('selesai', 'batal')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE detail_penjualan (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    penjualan_id BIGINT NOT NULL REFERENCES penjualan(id) ON UPDATE CASCADE ON DELETE CASCADE,
    buku_id BIGINT NOT NULL REFERENCES buku(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    jumlah INTEGER NOT NULL CHECK (jumlah > 0),
    harga_satuan NUMERIC(14,2) NOT NULL CHECK (harga_satuan >= 0),
    subtotal NUMERIC(14,2) GENERATED ALWAYS AS (jumlah * harga_satuan) STORED,
    CONSTRAINT uq_penjualan_buku UNIQUE (penjualan_id, buku_id)
);

CREATE INDEX idx_buku_judul ON buku(judul);
CREATE INDEX idx_penjualan_tanggal ON penjualan(tanggal_penjualan);
CREATE INDEX idx_penjualan_pelanggan ON penjualan(pelanggan_id);
CREATE INDEX idx_detail_buku ON detail_penjualan(buku_id);
