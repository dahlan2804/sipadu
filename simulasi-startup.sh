#!/usr/bin/env bash
# Simulasi cold start: matikan Apache & MySQL, jalankan kedua autostart, ukur waktu.
MYSQL_BIN="/c/xampp/mysql/bin"
APP="http://localhost/sipadu"

now() { date +%s%3N; }

echo "=== kondisi awal ==="
"$MYSQL_BIN/mysqladmin.exe" -uroot ping 2>&1 | tail -1
powershell -NoProfile -Command "'httpd: ' + (Get-Process httpd -ErrorAction SilentlyContinue | Measure-Object).Count + ' | mysqld: ' + (Get-Process mysqld -ErrorAction SilentlyContinue | Measure-Object).Count"

echo "=== matikan Apache & MySQL dengan benar ==="
powershell -NoProfile -Command "Stop-Process -Name httpd -Force -ErrorAction SilentlyContinue"
"$MYSQL_BIN/mysqladmin.exe" -uroot shutdown 2>&1
sleep 4
powershell -NoProfile -Command "'httpd: ' + (Get-Process httpd -ErrorAction SilentlyContinue | Measure-Object).Count + ' | mysqld: ' + (Get-Process mysqld -ErrorAction SilentlyContinue | Measure-Object).Count"
curl -s -m 5 -o /dev/null -w "mati: /sipadu=%{http_code} (000 = mati)\n" "$APP/"

echo "=== jalankan kedua skrip autostart bersamaan ==="
T0=$(now)
powershell -NoProfile -ExecutionPolicy Bypass -File /tmp/launch.ps1 >> /tmp/launch.out 2>&1

M=""; P=""; A=""; B=""; C=""
# MySQL siap
for i in $(seq 1 300); do
  if "$MYSQL_BIN/mysqladmin.exe" -uroot ping >/dev/null 2>&1; then M=$(( $(now) - T0 )); break; fi
  sleep 0.1
done
# Apache listen port 80 (cek TCP ringan)
for i in $(seq 1 300); do
  if (exec 3<>/dev/tcp/127.0.0.1/80) 2>/dev/null; then exec 3<&- 3>&-; P=$(( $(now) - T0 )); break; fi
  sleep 0.1
done
# /sipadu 200
for i in $(seq 1 300); do
  code=$(curl -s -m 2 -o /dev/null -w "%{http_code}" "$APP/" 2>/dev/null)
  if [ "$code" = "200" ]; then A=$(( $(now) - T0 )); break; fi
  sleep 0.2
done
# halaman login siap
for i in $(seq 1 300); do
  T=$(curl -s -m 2 -c /tmp/sim.txt "$APP/login" 2>/dev/null | grep -o 'name="_token" value="[^"]*"' | head -1 | sed 's/.*value="//;s/"//')
  if [ -n "$T" ]; then B=$(( $(now) - T0 )); break; fi
  sleep 0.2
done
# login admin -> dashboard
if [ -n "$T" ]; then
  curl -s -m 10 -o /dev/null -b /tmp/sim.txt -c /tmp/sim.txt -X POST "$APP/login" -d "_token=$T&email=admin@stmikharmapalariau.ac.id&password=sipadu123"
  code=$(curl -s -m 10 -o /dev/null -w "%{http_code}" -b /tmp/sim.txt "$APP/admin/dashboard")
  C=$(( $(now) - T0 ))
else
  code="GAGAL"
fi

echo "--- HASIL (ms sejak kedua skrip dijalankan) ---"
echo "MySQL siap menerima koneksi : ${M:-TIDAK TERCAPAI}"
echo "Apache listen port 80       : ${P:-TIDAK TERCAPAI}"
echo "/sipadu 200                 : ${A:-TIDAK TERCAPAI}"
echo "halaman /login siap         : ${B:-TIDAK TERCAPAI}"
echo "login admin -> dashboard $code : ${C:-TIDAK TERCAPAI}"

echo "=== status akhir ==="
"$MYSQL_BIN/mysqladmin.exe" -uroot ping 2>&1
powershell -NoProfile -Command "'httpd: ' + (Get-Process httpd -ErrorAction SilentlyContinue | Measure-Object).Count + ' | mysqld: ' + (Get-Process mysqld -ErrorAction SilentlyContinue | Measure-Object).Count"
"$MYSQL_BIN/mysql.exe" -uroot sipadu_db -e "SELECT COUNT(*) AS pengaduan FROM complaints;" 2>&1
