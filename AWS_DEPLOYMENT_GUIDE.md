# دليل نشر Pixelfed المركزي على AWS

## نظرة عامة

تم تحويل هذا المشروع من نظام لا مركزي (federated) إلى نظام مركزي (centralized) مع تكامل كامل مع خدمات AWS. جميع وظائف ActivityPub والفيدرالية تم تعطيلها.

## المتطلبات الأساسية

### خدمات AWS المطلوبة

1. **Amazon RDS** - قاعدة البيانات
2. **Amazon S3** - تخزين الملفات والفيديوهات
3. **Amazon ElastiCache** - Redis للتخزين المؤقت
4. **Amazon SES** - إرسال الإيميلات
5. **Amazon CloudFront** - CDN (اختياري)
6. **Amazon CloudWatch** - المراقبة والسجلات (اختياري)

### الأدوات المطلوبة

- Docker & Docker Compose
- AWS CLI
- PHP 8.2+
- Composer
- Node.js & NPM

## خطوات النشر

### 1. إعداد خدمات AWS

#### إنشاء RDS Instance

```bash
# إنشاء قاعدة بيانات MySQL
aws rds create-db-instance \
    --db-instance-identifier pixelfed-db \
    --db-instance-class db.t3.micro \
    --engine mysql \
    --engine-version 8.0 \
    --master-username pixelfed_admin \
    --master-user-password YOUR_SECURE_PASSWORD \
    --allocated-storage 20 \
    --storage-type gp2 \
    --vpc-security-group-ids sg-xxxxxxxxx \
    --db-subnet-group-name default \
    --backup-retention-period 7 \
    --storage-encrypted
```

#### إنشاء S3 Buckets

```bash
# Bucket رئيسي للملفات
aws s3 mb s3://your-pixelfed-bucket --region us-east-1

# Bucket احتياطي
aws s3 mb s3://your-pixelfed-backup-bucket --region us-west-2

# Bucket للنسخ الاحتياطية
aws s3 mb s3://your-pixelfed-backups --region us-east-1

# تكوين CORS للـ bucket الرئيسي
aws s3api put-bucket-cors --bucket your-pixelfed-bucket --cors-configuration file://cors-config.json
```

#### إنشاء ElastiCache Cluster

```bash
# إنشاء Redis cluster
aws elasticache create-cache-cluster \
    --cache-cluster-id pixelfed-redis \
    --cache-node-type cache.t3.micro \
    --engine redis \
    --num-cache-nodes 1 \
    --security-group-ids sg-xxxxxxxxx
```

#### إعداد SES

```bash
# التحقق من الدومين
aws ses verify-domain-identity --domain your-domain.com

# إنشاء SMTP credentials
aws ses create-smtp-credentials --user-name pixelfed-ses-user
```

### 2. تكوين متغيرات البيئة

انسخ ملف `.env.centralized` إلى `.env` وقم بتحديث القيم:

```bash
cp .env.centralized .env
```

قم بتحديث المتغيرات التالية:

```env
# Application
APP_URL="https://your-domain.com"
APP_DOMAIN="your-domain.com"

# Database - AWS RDS
DB_HOST="your-rds-endpoint.region.rds.amazonaws.com"
DB_DATABASE="pixelfed"
DB_USERNAME="pixelfed_admin"
DB_PASSWORD="YOUR_SECURE_PASSWORD"

# Redis - AWS ElastiCache
REDIS_HOST="your-elasticache-endpoint.cache.amazonaws.com"
REDIS_PASSWORD="your-redis-password"

# AWS S3
AWS_ACCESS_KEY_ID="your-access-key"
AWS_SECRET_ACCESS_KEY="your-secret-key"
AWS_BUCKET="your-pixelfed-bucket"
AWS_URL="https://your-pixelfed-bucket.s3.amazonaws.com"

# AWS SES
AWS_SES_KEY="your-ses-access-key"
AWS_SES_SECRET="your-ses-secret-key"
MAIL_FROM_ADDRESS="noreply@your-domain.com"

# Backup Storage
ALT_PRI_ENABLED="true"
ALT_PRI_AWS_BUCKET="your-pixelfed-backup-bucket"

# CloudFront CDN (اختياري)
CDN_ENABLED="true"
CDN_DOMAIN="your-cloudfront-domain.cloudfront.net"
```

### 3. إعداد التطبيق

```bash
# تثبيت dependencies
composer install --no-dev --optimize-autoloader
npm install && npm run production

# إنشاء مفتاح التطبيق
php artisan key:generate

# تشغيل migrations
php artisan migrate --force

# إنشاء Passport keys
php artisan passport:install

# تحسين التطبيق
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 4. نشر التطبيق باستخدام Docker

```bash
# بناء وتشغيل الحاويات
docker-compose -f docker-compose.aws.yml up -d

# التحقق من حالة الحاويات
docker-compose -f docker-compose.aws.yml ps

# عرض السجلات
docker-compose -f docker-compose.aws.yml logs -f pixelfed
```

### 5. إعداد Nginx (اختياري)

إذا كنت تستخدم Nginx منفصل:

```nginx
server {
    listen 80;
    listen 443 ssl http2;
    server_name your-domain.com;

    # SSL Configuration
    ssl_certificate /path/to/ssl/cert.pem;
    ssl_certificate_key /path/to/ssl/private.key;

    # Security Headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;

    # Proxy to Docker container
    location / {
        proxy_pass http://localhost:8080;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
    }

    # Static files from S3/CloudFront
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|pdf|mp4|mov|avi)$ {
        proxy_pass https://your-cloudfront-domain.cloudfront.net;
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

### 6. إعداد CloudFront (اختياري)

```bash
# إنشاء CloudFront distribution
aws cloudfront create-distribution --distribution-config file://cloudfront-config.json
```

### 7. إعداد المراقبة

#### CloudWatch Logs

```bash
# إنشاء log group
aws logs create-log-group --log-group-name pixelfed-logs

# إنشاء log stream
aws logs create-log-stream \
    --log-group-name pixelfed-logs \
    --log-stream-name pixelfed-app
```

#### CloudWatch Alarms

```bash
# إنذار لاستخدام CPU
aws cloudwatch put-metric-alarm \
    --alarm-name "Pixelfed-High-CPU" \
    --alarm-description "Pixelfed high CPU usage" \
    --metric-name CPUUtilization \
    --namespace AWS/EC2 \
    --statistic Average \
    --period 300 \
    --threshold 80 \
    --comparison-operator GreaterThanThreshold
```

## وظيفة Lees

### التحقق من عمل Lees

```bash
# اختبار رفع فيديو
curl -X POST "https://your-domain.com/api/lees/upload" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -F "video=@test-video.mp4" \
  -F "description=Test video" \
  -F "hashtags[]=test"

# اختبار عرض الفيديوهات
curl "https://your-domain.com/api/lees/feed" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### مسارات Lees API

- `POST /api/lees/upload` - رفع فيديو جديد
- `GET /api/lees/feed` - عرض الفيديوهات
- `GET /api/lees/video/{id}` - عرض فيديو محدد
- `POST /api/lees/like` - إعجاب بفيديو
- `POST /api/lees/comment` - تعليق على فيديو
- `POST /api/lees/share` - مشاركة فيديو
- `DELETE /api/lees/video` - حذف فيديو

## الأمان والأداء

### إعدادات الأمان

1. **تشفير البيانات**: جميع البيانات مشفرة في الراحة والحركة
2. **SSL/TLS**: استخدام HTTPS فقط
3. **IAM Roles**: استخدام أدوار IAM بدلاً من مفاتيح الوصول
4. **VPC**: نشر في VPC خاص
5. **Security Groups**: تقييد الوصول للمنافذ المطلوبة فقط

### تحسين الأداء

1. **CloudFront CDN**: لتسريع تحميل الملفات
2. **ElastiCache**: للتخزين المؤقت
3. **RDS Read Replicas**: لتحسين أداء القراءة
4. **S3 Intelligent Tiering**: لتوفير التكاليف

## النسخ الاحتياطي والاستعادة

### النسخ الاحتياطي التلقائي

```bash
# تشغيل النسخ الاحتياطي
php artisan backup:run

# جدولة النسخ الاحتياطي
# أضف إلى crontab:
# 0 2 * * * cd /path/to/pixelfed && php artisan backup:run
```

### استعادة النسخة الاحتياطية

```bash
# استعادة قاعدة البيانات
mysql -h your-rds-endpoint -u username -p database_name < backup.sql

# استعادة الملفات من S3
aws s3 sync s3://your-backup-bucket/files s3://your-main-bucket/
```

## استكشاف الأخطاء

### مشاكل شائعة

1. **خطأ في الاتصال بقاعدة البيانات**
   - تحقق من security groups
   - تأكد من صحة endpoint وبيانات الاعتماد

2. **فشل رفع الملفات إلى S3**
   - تحقق من صلاحيات IAM
   - تأكد من تكوين CORS

3. **مشاكل في Redis**
   - تحقق من endpoint وكلمة المرور
   - تأكد من security groups

### السجلات

```bash
# عرض سجلات التطبيق
docker-compose -f docker-compose.aws.yml logs pixelfed

# عرض سجلات CloudWatch
aws logs get-log-events \
    --log-group-name pixelfed-logs \
    --log-stream-name pixelfed-app
```

## الصيانة

### التحديثات

```bash
# تحديث التطبيق
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
docker-compose -f docker-compose.aws.yml restart
```

### مراقبة الأداء

- استخدم CloudWatch لمراقبة الموارد
- راقب استخدام S3 والتكاليف
- تحقق من أداء قاعدة البيانات

## الدعم

للحصول على المساعدة:

1. تحقق من السجلات أولاً
2. راجع وثائق AWS
3. تأكد من تكوين جميع الخدمات بشكل صحيح

---

**ملاحظة مهمة**: هذا التكوين مخصص للنظام المركزي فقط. جميع وظائف الفيدرالية (ActivityPub) معطلة.