BEGIN;

DO $$
BEGIN
    IF EXISTS (
        SELECT lower(btrim(email))
        FROM public."user"
        WHERE email IS NOT NULL AND btrim(email) <> ''
        GROUP BY lower(btrim(email))
        HAVING count(*) > 1
    ) THEN
        RAISE EXCEPTION 'Database contains duplicate email addresses; resolve them before applying this migration.';
    END IF;
END
$$;

ALTER TABLE public."user"
    ALTER COLUMN password TYPE character varying(255)
    USING password::text;

CREATE UNIQUE INDEX IF NOT EXISTS user_email_lower_unique
    ON public."user" (lower(btrim(email)))
    WHERE email IS NOT NULL AND btrim(email) <> '';

ALTER TABLE public.detail_transaksi
    ALTER COLUMN harga_produk TYPE numeric(12, 2)
        USING harga_produk::numeric(12, 2),
    ALTER COLUMN subtotal TYPE numeric(12, 2)
        USING subtotal::numeric(12, 2);

ALTER TABLE public.pembayaran
    ALTER COLUMN jumlah_pembayaran TYPE numeric(12, 2)
        USING jumlah_pembayaran::numeric(12, 2);

CREATE TABLE IF NOT EXISTS public.stok (
    id_stok bigserial PRIMARY KEY,
    id_produk integer NOT NULL UNIQUE
        REFERENCES public.produk (id_produk) ON DELETE CASCADE,
    jumlah_stok integer NOT NULL DEFAULT 0 CHECK (jumlah_stok >= 0),
    tgl_update timestamp without time zone NOT NULL DEFAULT NOW()
);

INSERT INTO public.stok (id_produk)
SELECT id_produk
FROM public.produk
ON CONFLICT (id_produk) DO NOTHING;

DO $$
BEGIN
    IF to_regclass('public.keranjang') IS NULL THEN
        IF to_regclass('public.tambah_keranjang') IS NOT NULL THEN
            ALTER TABLE public.tambah_keranjang RENAME TO keranjang;
        ELSIF to_regclass('public.tamnah_keranjang') IS NOT NULL THEN
            ALTER TABLE public.tamnah_keranjang RENAME TO keranjang;
        END IF;
    END IF;
END
$$;

CREATE TABLE IF NOT EXISTS public.keranjang (
    id_keranjang bigserial PRIMARY KEY,
    id_user integer NOT NULL
        REFERENCES public."user" (id_user) ON DELETE CASCADE,
    id_produk integer NOT NULL
        REFERENCES public.produk (id_produk) ON DELETE CASCADE,
    jumlah integer NOT NULL DEFAULT 1 CHECK (jumlah > 0),
    tgl_create timestamp without time zone NOT NULL DEFAULT NOW(),
    tgl_update timestamp without time zone,
    CONSTRAINT keranjang_user_produk_unique UNIQUE (id_user, id_produk)
);

SELECT setval(
    pg_get_serial_sequence('public."user"', 'id_user'),
    COALESCE(MAX(id_user), 1),
    COUNT(*) > 0
) FROM public."user";

SELECT setval(
    pg_get_serial_sequence('public.transaksi', 'id_transaksi'),
    COALESCE(MAX(id_transaksi), 1),
    COUNT(*) > 0
) FROM public.transaksi;

SELECT setval(
    pg_get_serial_sequence('public.produk', 'id_produk'),
    COALESCE(MAX(id_produk), 1),
    COUNT(*) > 0
) FROM public.produk;

SELECT setval(
    pg_get_serial_sequence('public.kategori', 'id_kategori'),
    COALESCE(MAX(id_kategori), 1),
    COUNT(*) > 0
) FROM public.kategori;

SELECT setval(
    pg_get_serial_sequence('public.detail_transaksi', 'id_detail'),
    COALESCE(MAX(id_detail), 1),
    COUNT(*) > 0
) FROM public.detail_transaksi;

SELECT setval(
    pg_get_serial_sequence('public.pembayaran', 'id_pembayaran'),
    COALESCE(MAX(id_pembayaran), 1),
    COUNT(*) > 0
) FROM public.pembayaran;

SELECT setval(
    pg_get_serial_sequence('public.download_produk', 'id_download'),
    COALESCE(MAX(id_download), 1),
    COUNT(*) > 0
) FROM public.download_produk;

COMMIT;
