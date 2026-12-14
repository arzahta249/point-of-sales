-- ============================================================================
-- PostgreSQL / Supabase Schema untuk TitikJual POS
-- Dapat dijalankan langsung di Supabase -> SQL Editor
-- ============================================================================

CREATE TABLE IF NOT EXISTS categories (
    id BIGSERIAL PRIMARY KEY,
    nama VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS customers (
    id BIGSERIAL PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    no_hp VARCHAR(50) NULL
);

CREATE TABLE IF NOT EXISTS users (
    id BIGSERIAL PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'aktif'
);

CREATE TABLE IF NOT EXISTS products (
    id BIGSERIAL PRIMARY KEY,
    category_id BIGINT NOT NULL REFERENCES categories(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    sku VARCHAR(100) NOT NULL UNIQUE,
    nama VARCHAR(255) NOT NULL,
    foto VARCHAR(255) NULL,
    harga_beli NUMERIC(15, 2) NOT NULL,
    harga_jual NUMERIC(15, 2) NOT NULL,
    stok INTEGER NOT NULL,
    stok_minimum INTEGER NOT NULL
);

CREATE TABLE IF NOT EXISTS transactions (
    id BIGSERIAL PRIMARY KEY,
    user_id BIGINT NOT NULL REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    customer_id BIGINT NULL REFERENCES customers(id) ON DELETE SET NULL ON UPDATE CASCADE,
    no_invoice VARCHAR(100) NOT NULL UNIQUE,
    tanggal TIMESTAMP NOT NULL,
    subtotal NUMERIC(15, 2) NOT NULL,
    diskon NUMERIC(15, 2) NOT NULL,
    total NUMERIC(15, 2) NOT NULL,
    status VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS transaction_items (
    id BIGSERIAL PRIMARY KEY,
    transaction_id BIGINT NOT NULL REFERENCES transactions(id) ON DELETE CASCADE ON UPDATE CASCADE,
    product_id BIGINT NOT NULL REFERENCES products(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    qty INTEGER NOT NULL,
    harga_satuan NUMERIC(15, 2) NOT NULL,
    subtotal NUMERIC(15, 2) NOT NULL
);

CREATE TABLE IF NOT EXISTS payments (
    id BIGSERIAL PRIMARY KEY,
    transaction_id BIGINT NOT NULL REFERENCES transactions(id) ON DELETE CASCADE ON UPDATE CASCADE,
    metode VARCHAR(50) NOT NULL,
    jumlah_bayar NUMERIC(15, 2) NOT NULL,
    kembalian NUMERIC(15, 2) NOT NULL
);

CREATE TABLE IF NOT EXISTS stock_logs (
    id BIGSERIAL PRIMARY KEY,
    product_id BIGINT NOT NULL REFERENCES products(id) ON DELETE CASCADE ON UPDATE CASCADE,
    user_id BIGINT NOT NULL REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    tipe VARCHAR(50) NOT NULL,
    qty INTEGER NOT NULL,
    tanggal TIMESTAMP NOT NULL
);
