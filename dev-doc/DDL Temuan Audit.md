1. au_temuanaudit
   CREATE TABLE "mutu"."au_temuanaudit" (
   "notemuan" varchar(15) COLLATE "pg_catalog"."default" NOT NULL,
   "kodelap" varchar(15) COLLATE "pg_catalog"."default" NOT NULL,
   "lingkupaudit" varchar(100) COLLATE "pg_catalog"."default",
   "bagian" varchar(100) COLLATE "pg_catalog"."default",
   "kriteria" text COLLATE "pg_catalog"."default",
   "tglselesaikoreksi" date,
   "tglaudit" date,
   "statuskoreksi" int4,
   "auditee" varchar(15) COLLATE "pg_catalog"."default" NOT NULL,
   "wakilmanajemen" varchar(100) COLLATE "pg_catalog"."default",
   "rencanatindakankoreksi" varchar(100) COLLATE "pg_catalog"."default",
   "t_ipaddress" varchar(30) COLLATE "pg_catalog"."default",
   "t_updatetime" varchar(30) COLLATE "pg_catalog"."default",
   "t_username" varchar(30) COLLATE "pg_catalog"."default",
   "tglrencanakoreksi" date,
   "nochecklist" int4,
   "mayor" int4,
   "minor" int4,
   "observasi" int4,
   CONSTRAINT "pk_au_temuanaudit" PRIMARY KEY ("notemuan", "kodelap"),
   CONSTRAINT "fk_pk_au_temuanaudit" FOREIGN KEY ("kodelap") REFERENCES "mutu"."au_laporanaudit" ("kodelap") ON DELETE RESTRICT ON UPDATE CASCADE
   );

2. au_uraian - uraian temuan
   CREATE TABLE "mutu"."au_uraian" (
   "kodeuraian" int4 NOT NULL DEFAULT nextval('"mutu".au_uraian_kodeuraian_seq'::regclass),
   "notemuan" varchar(15) COLLATE "pg_catalog"."default" NOT NULL,
   "uraian" text COLLATE "pg_catalog"."default",
   "t_ipaddress" varchar(30) COLLATE "pg_catalog"."default",
   "t_updatetime" varchar(30) COLLATE "pg_catalog"."default",
   "t_username" varchar(30) COLLATE "pg_catalog"."default",
   "kodelap" varchar(15) COLLATE "pg_catalog"."default",
   "nochecklist" int4,
   CONSTRAINT "pk_au_uraian" PRIMARY KEY ("kodeuraian"),
   CONSTRAINT "fk_au_uraian" FOREIGN KEY ("notemuan", "kodelap") REFERENCES "mutu"."au_temuanaudit" ("notemuan", "kodelap") ON DELETE CASCADE ON UPDATE CASCADE
   );

3. au_akarpenyebab - akar penyebab
   CREATE TABLE "mutu"."au_akarpenyebab" (
   "kodeakarpenyebab" int4 NOT NULL DEFAULT nextval('"mutu".au_akarpenyebab_kodeakarpenyebab_seq'::regclass),
   "kodelap" varchar(15) COLLATE "pg_catalog"."default",
   "notemuan" varchar(15) COLLATE "pg_catalog"."default" NOT NULL,
   "akarpenyebab" text COLLATE "pg_catalog"."default",
   "t_ipaddress" varchar(30) COLLATE "pg_catalog"."default",
   "t_updatetime" varchar(30) COLLATE "pg_catalog"."default",
   "t_username" varchar(30) COLLATE "pg_catalog"."default",
   CONSTRAINT "pk_au_akarpenyebab" PRIMARY KEY ("kodeakarpenyebab")
   );

4. au_tindakantemuan - tindakan untuk temuan
   CREATE TABLE "mutu"."au_tindakantemuan" (
   "kodetindakantemuan" int4 NOT NULL DEFAULT nextval('"mutu".au_tindakantemuan_kodetindakantemuan_seq'::regclass),
   "kodelap" varchar(15) COLLATE "pg_catalog"."default",
   "notemuan" varchar(9) COLLATE "pg_catalog"."default" NOT NULL,
   "tindakantemuan" text COLLATE "pg_catalog"."default",
   "t_ipaddress" varchar(30) COLLATE "pg_catalog"."default",
   "t_updatetime" varchar(30) COLLATE "pg_catalog"."default",
   "t_username" varchar(30) COLLATE "pg_catalog"."default",
   CONSTRAINT "pk_au_tindakantemuan" PRIMARY KEY ("kodetindakantemuan"),
   CONSTRAINT "fk_aulaporan" FOREIGN KEY ("kodelap") REFERENCES "mutu"."au_laporanaudit" ("kodelap") ON DELETE CASCADE ON UPDATE CASCADE
   );

5. au_tindakanpenyebab - tindakan untuk penyebab
   CREATE TABLE "mutu"."au_tindakanpenyebab" (
   "kodetindakanpenyebab" int4 NOT NULL DEFAULT nextval('"mutu".au_tindakanpenyebab_kodetindakanpenyebab_seq'::regclass),
   "kodelap" varchar(15) COLLATE "pg_catalog"."default",
   "notemuan" varchar(9) COLLATE "pg_catalog"."default" NOT NULL,
   "tindakanpenyebab" text COLLATE "pg_catalog"."default",
   "t_ipaddress" varchar(30) COLLATE "pg_catalog"."default",
   "t_updatetime" varchar(30) COLLATE "pg_catalog"."default",
   "t_username" varchar(30) COLLATE "pg_catalog"."default",
   CONSTRAINT "pk_au_tindakanpenyebab" PRIMARY KEY ("kodetindakanpenyebab"),
   CONSTRAINT "fk_laporan" FOREIGN KEY ("kodelap") REFERENCES "mutu"."au_laporanaudit" ("kodelap") ON DELETE CASCADE ON UPDATE CASCADE
   );

6. au_saranperbaikan - saran perbaikan
   CREATE TABLE "mutu"."au_saranperbaikan" (
   "kodesaranperbaikan" int4 NOT NULL DEFAULT nextval('"mutu".au_saranperbaikan_kodesaranperbaikan_seq'::regclass),
   "notemuan" varchar(15) COLLATE "pg_catalog"."default" NOT NULL,
   "saranperbaikan" text COLLATE "pg_catalog"."default",
   "t_ipaddress" varchar(30) COLLATE "pg_catalog"."default",
   "t_updatetime" varchar(30) COLLATE "pg_catalog"."default",
   "t_username" varchar(30) COLLATE "pg_catalog"."default",
   "kodelap" varchar(15) COLLATE "pg_catalog"."default",
   CONSTRAINT "pk_au_au_saranperbaikan" PRIMARY KEY ("kodesaranperbaikan"),
   CONSTRAINT "fk_au_saranperbaikan" FOREIGN KEY ("notemuan", "kodelap") REFERENCES "mutu"."au_temuanaudit" ("notemuan", "kodelap") ON DELETE CASCADE ON UPDATE CASCADE
   );

7. au_analispenyebab - analisis penyebab
   CREATE TABLE "mutu"."au_analispenyebab" (
   "kodeanalispenyebab" int4 NOT NULL DEFAULT nextval('"mutu".au_analispenyebab_kodeanalispenyebab_seq'::regclass),
   "notemuan" varchar(15) COLLATE "pg_catalog"."default" NOT NULL,
   "analispenyebab" text COLLATE "pg_catalog"."default",
   "t_ipaddress" varchar(30) COLLATE "pg_catalog"."default",
   "t_updatetime" varchar(30) COLLATE "pg_catalog"."default",
   "t_username" varchar(30) COLLATE "pg_catalog"."default",
   "kodelap" varchar(15) COLLATE "pg_catalog"."default",
   CONSTRAINT "pk_au_au_analispenyebab" PRIMARY KEY ("kodeanalispenyebab"),
   CONSTRAINT "fk_au_analispenyebab" FOREIGN KEY ("notemuan", "kodelap") REFERENCES "mutu"."au_temuanaudit" ("notemuan", "kodelap") ON DELETE CASCADE ON UPDATE CASCADE
   );

8. au_akibat - akibat dari temuan
   CREATE TABLE "mutu"."au_akibat" (
   "kodeakibat" int4 NOT NULL DEFAULT nextval('"mutu".au_akibat_kodeakibat_seq'::regclass),
   "notemuan" varchar(15) COLLATE "pg_catalog"."default" NOT NULL,
   "kodelap" varchar(15) COLLATE "pg_catalog"."default",
   "akibat" text COLLATE "pg_catalog"."default",
   "t_ipaddress" varchar(30) COLLATE "pg_catalog"."default",
   "t_updatetime" varchar(30) COLLATE "pg_catalog"."default",
   "t_username" varchar(30) COLLATE "pg_catalog"."default",
   CONSTRAINT "pk_au_au_akibat" PRIMARY KEY ("kodeakibat"),
   CONSTRAINT "fk_au_akibat" FOREIGN KEY ("notemuan", "kodelap") REFERENCES "mutu"."au_temuanaudit" ("notemuan", "kodelap") ON DELETE CASCADE ON UPDATE CASCADE
   );

9. au_tindakankoreksi - tindakan koreksi
   CREATE TABLE "mutu"."au_tindakankoreksi" (
   "kodetindakankoreksi" int4 NOT NULL DEFAULT nextval('"mutu".au_tindakankoreksi_kodetindakankoreksi_seq'::regclass),
   "notemuan" varchar(15) COLLATE "pg_catalog"."default" NOT NULL,
   "tindakankoreksi" text COLLATE "pg_catalog"."default",
   "t_ipaddress" varchar(30) COLLATE "pg_catalog"."default",
   "t_updatetime" varchar(30) COLLATE "pg_catalog"."default",
   "t_username" varchar(30) COLLATE "pg_catalog"."default",
   "kodelap" varchar(15) COLLATE "pg_catalog"."default",
   CONSTRAINT "pk_au_au_tindakankoreksi" PRIMARY KEY ("kodetindakankoreksi"),
   CONSTRAINT "fk_au_tindakankoreksi" FOREIGN KEY ("notemuan", "kodelap") REFERENCES "mutu"."au_temuanaudit" ("notemuan", "kodelap") ON DELETE CASCADE ON UPDATE CASCADE
   );
