BEGIN TRANSACTION;
CREATE TABLE IF NOT EXISTS "layanan" (
	"id"	integer NOT NULL,
	"name"	varchar NOT NULL,
	"deskripsi"	varchar,
	"durasi"	integer NOT NULL,
	"harga"	numeric NOT NULL,
	"created_at"	datetime,
	"updated_at"	datetime,
	PRIMARY KEY("id" AUTOINCREMENT)
);
CREATE TABLE IF NOT EXISTS "pelanggan" (
	"id"	integer NOT NULL,
	"name"	varchar NOT NULL,
	"email"	varchar NOT NULL,
	"nameHewan"	varchar NOT NULL,
	"jenisHewan"	varchar NOT NULL,
	"kontak"	varchar NOT NULL,
	"transaksi"	integer,
	"created_at"	datetime,
	"updated_at"	datetime,
	PRIMARY KEY("id" AUTOINCREMENT)
);
CREATE TABLE IF NOT EXISTS "products" (
	"id"	integer NOT NULL,
	"name"	varchar NOT NULL,
	"deskripsi"	varchar,
	"kategori"	varchar NOT NULL,
	"stok"	integer NOT NULL,
	"harga"	numeric NOT NULL,
	"created_at"	datetime,
	"updated_at"	datetime,
	PRIMARY KEY("id" AUTOINCREMENT)
);
CREATE TABLE IF NOT EXISTS "transaksi" (
	"id"	integer NOT NULL,
	"pelanggan"	varchar NOT NULL,
	"jenis"	varchar NOT NULL,
	"total"	numeric NOT NULL,
	"created_at"	datetime,
	"updated_at"	datetime,
	PRIMARY KEY("id" AUTOINCREMENT)
);
INSERT INTO "layanan" VALUES (1,'Grooming Kucing','Termasuk mandi, potong kuku, bersihkan telinga',120,120000,'2025-06-18 15:43:26','2025-06-18 15:43:26');
INSERT INTO "layanan" VALUES (2,'Vaksinasi Dasar','Vaksin rabies dan feline distemper',30,150000,'2025-06-18 15:44:55','2025-06-18 15:44:55');
INSERT INTO "layanan" VALUES (3,'Penitipan Harian','Termasuk makan 2x sehari',1440,80000,'2025-06-18 15:45:30','2025-06-18 15:45:30');
INSERT INTO "layanan" VALUES (4,'Grooming Anjing','Termasuk mandi, potong kuku, bersihkan telinga',120,150000,'2025-06-18 15:48:57','2025-06-18 15:48:57');
INSERT INTO "pelanggan" VALUES (1,'Irfan Nugraha','asdbg@gmai.com','Winner','Kucing','089568827371',3,'2025-06-18 15:47:09','2025-06-21 11:01:39');
INSERT INTO "pelanggan" VALUES (2,'Jack .D Kiper','aslanboy@gmail.com','Autelion','Burung','087468429841',1,'2025-06-18 23:14:56','2025-06-18 23:15:37');
INSERT INTO "products" VALUES (1,'Makanan Kucing Premium','Makanan kucing usia 1-7 tahun','Makanan',9,75000,'2025-06-18 15:40:35','2025-06-18 15:47:27');
INSERT INTO "products" VALUES (2,'Kandang Anjing Sedang','Ukuran 60x45x50 cm','Aksesoris',7,250000,'2025-06-18 15:41:15','2025-06-21 11:01:39');
INSERT INTO "products" VALUES (3,'Vitamin Bulu Kucing','Mengurangi rontok dan memperindah bulu','Vitamin',14,45000,'2025-06-18 15:42:20','2025-06-18 23:15:36');
INSERT INTO "transaksi" VALUES (1,'Irfan Nugraha','Produk',75000,'2025-06-18 15:47:27','2025-06-18 15:47:27');
INSERT INTO "transaksi" VALUES (2,'Irfan Nugraha','Layanan',120000,'2025-06-18 15:48:10','2025-06-18 15:48:10');
INSERT INTO "transaksi" VALUES (3,'Jack .D Kiper','Produk',45000,'2025-06-18 23:15:36','2025-06-18 23:15:36');
INSERT INTO "transaksi" VALUES (4,'Irfan Nugraha','Produk',250000,'2025-06-21 11:01:39','2025-06-21 11:01:39');
COMMIT;
