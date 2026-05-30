#!/bin/bash

# .env dosyasını oku
export $(grep -v '^#' .env | xargs)

DATE=$(date +%F_%H-%M)
BACKUP_NAME="../backup_$DATE.tar.gz"

echo "📂 Yedekleme başlatıldı: $DATE"

# 1. Veritabanını dump et
echo "DATABASE: $DB_DATABASE yedekleniyor..."
mysqldump -u "$DB_USERNAME" -p"$DB_PASSWORD" "$DB_DATABASE" > db_backup.sql

# 2. Dosyaları paketle (SIRALAMA DÜZELTİLDİ)
echo "📦 Dosyalar paketleniyor..."
tar -czvf "$BACKUP_NAME" \
    --exclude='./node_modules' \
    --exclude='./vendor' \
    --exclude='./storage/framework' \
    --exclude='./.git' \
    .  # <-- Nokta en sonda olmalı!

# 3. Geçici SQL dosyasını temizle
rm db_backup.sql

echo "✅ İşlem tamamlandı: $BACKUP_NAME"