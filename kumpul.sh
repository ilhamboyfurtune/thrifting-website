#!/usr/bin/env bash
# Pakai: bash kumpul.sh NPM NAMA /lokasi/laporan.pdf
set -e
[ $# -eq 3 ] || { echo "Pakai: bash kumpul.sh NPM NAMA laporan.pdf"; exit 1; }
[ -f "$3" ] || { echo "File laporan tidak ditemukan."; exit 1; }
grep -q '^DB_CONNECTION=mysql' .env || { echo "Di .env belum memakai MySQL."; exit 1; }
N="UAS_PBW_$1_$2"
rm -rf "$N" "$N.zip"
mkdir "$N"
git archive --format=zip -o "$N/aplikasi.zip" HEAD
DB=$(grep '^DB_DATABASE=' .env | cut -d= -f2 | tr -d '\r"')
DUMP=$(command -v mysqldump || ls /c/laragon/bin/mysql/*/bin/mysqldump.exe | head -1)
"$DUMP" -u root "$DB" > "$N/database.sql"
cp "$3" "$N/"
cp -r storage/app/public "$N/gambar"
/c/Windows/System32/tar.exe -a -cf "$N.zip" "$N"
echo "Jadi: $N.zip"
