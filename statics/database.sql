PRAGMA foreign_keys=ON;
BEGIN TRANSACTION;
CREATE TABLE IF NOT EXISTS "countries" (
	"id"	INTEGER NOT NULL PRIMARY KEY AUTOINCREMENT,
	"name"  VARCHAR(100) NOT NULL UNIQUE,
	"code"  VARCHAR(2) NOT NULL UNIQUE, -- https://www.iban.com/country-codes
	"active" INTEGER(1) NOT NULL DEFAULT 1
);
CREATE TABLE IF NOT EXISTS "deliveries" (
	"id"	INTEGER NOT NULL PRIMARY KEY AUTOINCREMENT,
	"name"  VARCHAR(50) NOT NULL UNIQUE,
	"active" INTEGER(1) NOT NULL DEFAULT 1
);
CREATE TABLE IF NOT EXISTS "payments" (
	"id"	 INTEGER NOT NULL PRIMARY KEY AUTOINCREMENT,
	"name"   VARCHAR(50) NOT NULL UNIQUE,
	"active" INTEGER(1) NOT NULL DEFAULT 1
);
CREATE TABLE IF NOT EXISTS "items" (
	"id"	INTEGER NOT NULL PRIMARY KEY AUTOINCREMENT,
	"title" VARCHAR(100) NOT NULL UNIQUE,
	"units"	INTEGER NOT NULL,
	"price" INTEGER NOT NULL
);
CREATE TABLE IF NOT EXISTS "orders" (
	"id"		 INTEGER NOT NULL PRIMARY KEY AUTOINCREMENT,
	"first_name" TEXT NOT NULL,
	"last_name"	 TEXT NOT NULL,
	"street"	 VARCHAR(100) NOT NULL,
	"city"		 VARCHAR(100) NOT NULL,
	"npa"		 VARCHAR(10) NOT NULL,
	"country"	 VARCHAR(50) NOT NULL,
	"email"		 TEXT NOT NULL,
	"phone"		 TEXT NOT NULL,
	"date"		 VARCHAR(20) NOT NULL,
	"total"		 REAL NOT NULL,
	"deliver_id" INTEGER NOT NULL,
	"payment_id" INTEGER NOT NULL,
	FOREIGN KEY(deliver_id) REFERENCES deliveries(id),
	FOREIGN KEY(payment_id)  REFERENCES payments(id)
);
CREATE TABLE IF NOT EXISTS "order_item" (
	"units"    INTEGER NOT NULL,
	"total"	   REAL NOT NULL,
	"order_id" INTEGER NOT NULL,
	"item_id"  INTEGER NOT NULL,
	FOREIGN KEY(order_id) REFERENCES orders(id),
	FOREIGN KEY(item_id)  REFERENCES item(id),
	UNIQUE(order_id, item_id)
);
-- CREATE TABLE IF NOT EXISTS "prices" (
-- 	"id"	     INTEGER NOT NULL PRIMARY KEY AUTOINCREMENT,
-- 	"units"      INTEGER NOT NULL,
-- 	"price"      INTEGER NOT NULL,
-- 	"item_id"    INTEGER NOT NULL,
-- 	"country_id" VARCHAR(2) NOT NULL,
-- 	FOREIGN KEY(item_id)    REFERENCES item(id)
-- 	FOREIGN KEY(country_id) REFERENCES country(id)
-- );

DELETE FROM sqlite_sequence;
INSERT INTO countries VALUES(NULL, "Switzerland", "CH");
INSERT INTO deliveries VALUES(1, "local-delivery", 1);
INSERT INTO deliveries VALUES(2, "pickup", 1);
INSERT INTO deliveries VALUES(3, "swiss-post", 1);
INSERT INTO payments VALUES(1, "direct-transfer", 1);
INSERT INTO payments VALUES(2, "paypal", 1);
INSERT INTO payments VALUES(3, "twint", 0);
INSERT INTO items VALUES(1, "La Locloise", 160, 38);
COMMIT;
