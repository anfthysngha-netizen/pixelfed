# Pixelfed - النسخة المركزية مع AWS

<p align="center">
<picture>
  <source media="(prefers-color-scheme: dark)" srcset="https://pix.nyc3.cdn.digitaloceanspaces.com/logos/pix-full-color-dark.svg">
  <source media="(prefers-color-scheme: light)" srcset="https://pix.nyc3.cdn.digitaloceanspaces.com/logos/pix-full-color.svg">
  <img alt="Pix logo" src="https://pix.nyc3.cdn.digitaloceanspaces.com/logos/pix-full-color.svg">
</picture>
</p>

## نظرة عامة

هذه نسخة محولة من Pixelfed تعمل في **النمط المركزي** مع تكامل كامل مع خدمات AWS. تم تعطيل جميع وظائف الفيدرالية (ActivityPub) لتوفير تجربة مركزية محسنة.

## ✨ المميزات الرئيسية

### الوظائف الأساسية
- 📸 **مشاركة الصور**: رفع ومشاركة الصور عالية الجودة
- 🎬 **دعم الفيديو**: مشاركة الفيديوهات مع تشغيل محسن
- 📱 **تطبيقات الجوال**: تطبيقات iOS و Android أصلية
- 🔒 **التحكم في الخصوصية**: إعدادات خصوصية مفصلة للمنشورات والملفات الشخصية
- 📊 **القصص**: مشاركة محتوى مؤقت يختفي بعد 24 ساعة
- 👥 **المجموعات**: إنشاء والانضمام إلى مجتمعات حول اهتمامات مشتركة

### وظيفة Lees - مشاركة الفيديوهات القصيرة
- 🎥 **مشاركة الفيديوهات القصيرة**: رفع فيديوهات حتى 100 ميجابايت
- 🎵 **تكامل الموسيقى**: إضافة موسيقى خلفية للفيديوهات
- 🏷️ **دعم الهاشتاغ**: تنظيم المحتوى بحتى 10 هاشتاغ
- 💬 **عناصر تفاعلية**: إعجاب، تعليق، ومشاركة الفيديوهات
- 📈 **التحليلات**: تتبع المشاهدات، الإعجابات، والتفاعل
- 🖼️ **صور مصغرة مخصصة**: رفع صور معاينة مخصصة
- 📐 **تصميم متجاوب**: محسن لجميع أحجام الشاشات
- ☁️ **تخزين سحابي**: تكامل AWS S3 لاستضافة فيديو موثوقة

## 🚫 الوظائف المعطلة (النمط المركزي)

- ❌ **ActivityPub**: معطل بالكامل
- ❌ **الفيدرالية**: لا يوجد اتصال مع خوادم خارجية
- ❌ **Webfinger**: معطل
- ❌ **NodeInfo**: معطل
- ❌ **الخلاصة الشبكية**: معطلة
- ❌ **الرموز التعبيرية المخصصة**: معطلة
- ❌ **ترحيل الحسابات**: معطل

## 🏗️ البنية التحتية AWS

### الخدمات المستخدمة

1. **Amazon RDS** - قاعدة البيانات MySQL
2. **Amazon S3** - تخزين الملفات والفيديوهات
3. **Amazon ElastiCache** - Redis للتخزين المؤقت
4. **Amazon SES** - إرسال الإيميلات
5. **Amazon CloudFront** - CDN لتسريع التحميل
6. **Amazon CloudWatch** - المراقبة والسجلات

### المواصفات التقنية

- **صيغ الفيديو المدعومة**: MP4, MOV, AVI
- **الحد الأقصى لحجم الفيديو**: 100 ميجابايت (قابل للتكوين)
- **الحد الأقصى لحجم الصورة المصغرة**: 10 ميجابايت (قابل للتكوين)
- **أبعاد الفيديو**: متجاوبة مع ارتفاع أدنى 300px، أقصى 500px
- **قاعدة البيانات**: مفاتيح أساسية UUID للقابلية للتوسع
- **التخزين**: AWS S3 مع نسخ احتياطية

## 🚀 التثبيت والإعداد

### المتطلبات الأساسية

- Docker & Docker Compose
- AWS CLI
- PHP 8.2+
- Composer
- Node.js & NPM

### الإعداد السريع

1. **استنساخ المشروع**
```bash
git clone <repository-url>
cd pixelfed
```

2. **إعداد متغيرات البيئة**
```bash
cp .env.centralized .env
# قم بتحديث القيم في .env
```

3. **تثبيت التبعيات**
```bash
composer install --no-dev --optimize-autoloader
npm install && npm run production
```

4. **إعداد قاعدة البيانات**
```bash
php artisan key:generate
php artisan migrate --force
php artisan passport:install
```

5. **تشغيل التطبيق**
```bash
docker-compose -f docker-compose.aws.yml up -d
```

### تكوين AWS

راجع [دليل النشر على AWS](AWS_DEPLOYMENT_GUIDE.md) للحصول على تعليمات مفصلة.

## 📱 واجهة برمجة التطبيقات Lees

### نقاط النهاية الرئيسية

```bash
# رفع فيديو جديد
POST /api/lees/upload

# عرض الخلاصة
GET /api/lees/feed

# عرض فيديو محدد
GET /api/lees/video/{id}

# إعجاب بفيديو
POST /api/lees/like

# تعليق على فيديو
POST /api/lees/comment

# مشاركة فيديو
POST /api/lees/share

# تسجيل مشاهدة
POST /api/lees/view

# حذف فيديو
DELETE /api/lees/video
```

### مثال على رفع فيديو

```bash
curl -X POST "https://your-domain.com/api/lees/upload" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -F "video=@video.mp4" \
  -F "thumbnail=@thumbnail.jpg" \
  -F "description=فيديو رائع!" \
  -F "hashtags[]=تجربة" \
  -F "hashtags[]=aws" \
  -F "song=أغنية جميلة"
```

## 🔧 التكوين

### متغيرات البيئة الأساسية

```env
# التطبيق
APP_URL="https://your-domain.com"
APP_DOMAIN="your-domain.com"

# قاعدة البيانات - AWS RDS
DB_HOST="your-rds-endpoint.region.rds.amazonaws.com"
DB_DATABASE="pixelfed"
DB_USERNAME="pixelfed_admin"
DB_PASSWORD="your-secure-password"

# Redis - AWS ElastiCache
REDIS_HOST="your-elasticache-endpoint.cache.amazonaws.com"
REDIS_PASSWORD="your-redis-password"

# AWS S3
AWS_ACCESS_KEY_ID="your-access-key"
AWS_SECRET_ACCESS_KEY="your-secret-key"
AWS_BUCKET="your-pixelfed-bucket"
AWS_URL="https://your-pixelfed-bucket.s3.amazonaws.com"

# تكوين Lees
LEES_ENABLED="true"
LEES_STORAGE_DISK="s3"
LEES_MAX_VIDEO_SIZE="104857600"
LEES_MAX_THUMBNAIL_SIZE="10485760"
```

## 🧪 الاختبار

```bash
# تشغيل جميع الاختبارات
php artisan test

# اختبار وظائف Lees فقط
php artisan test --filter=LeesAwsTest

# اختبار تعطيل الفيدرالية
php artisan test --filter=FederationDisabledTest
```

## 📊 المراقبة والأداء

### CloudWatch Metrics

- استخدام CPU والذاكرة
- عدد الطلبات والاستجابات
- أوقات الاستجابة
- معدلات الخطأ

### التحسينات

- **CDN**: CloudFront لتسريع تحميل الملفات
- **التخزين المؤقت**: Redis لتحسين الأداء
- **ضغط الصور**: تحسين تلقائي للصور
- **تجميع الأصول**: تحسين CSS و JavaScript

## 🔒 الأمان

### الميزات الأمنية

- تشفير البيانات في الراحة والحركة
- HTTPS إجباري
- حماية CSRF
- تنظيف المدخلات
- حدود معدل الطلبات
- مصادقة قوية

### أفضل الممارسات

- استخدام IAM roles بدلاً من مفاتيح الوصول
- تشفير S3 buckets
- VPC للشبكة الخاصة
- Security Groups مقيدة
- مراقبة السجلات

## 📈 القابلية للتوسع

### التوسع الأفقي

- Load Balancer مع عدة instances
- RDS Read Replicas
- ElastiCache Cluster
- S3 مع CloudFront

### التوسع العمودي

- زيادة موارد EC2
- تحسين RDS instance
- زيادة ElastiCache memory

## 🔄 النسخ الاحتياطي والاستعادة

### النسخ الاحتياطي التلقائي

```bash
# تشغيل النسخ الاحتياطي
php artisan backup:run

# جدولة النسخ الاحتياطي (crontab)
0 2 * * * cd /path/to/pixelfed && php artisan backup:run
```

### الاستعادة

```bash
# استعادة قاعدة البيانات
mysql -h rds-endpoint -u username -p database < backup.sql

# استعادة الملفات
aws s3 sync s3://backup-bucket/ s3://main-bucket/
```

## 🐛 استكشاف الأخطاء

### مشاكل شائعة

1. **خطأ اتصال قاعدة البيانات**
   - تحقق من Security Groups
   - تأكد من صحة بيانات الاعتماد

2. **فشل رفع الملفات**
   - تحقق من صلاحيات S3
   - تأكد من تكوين CORS

3. **مشاكل Redis**
   - تحقق من endpoint
   - تأكد من كلمة المرور

### السجلات

```bash
# سجلات التطبيق
docker-compose logs pixelfed

# سجلات CloudWatch
aws logs get-log-events --log-group-name pixelfed-logs
```

## 📞 الدعم

للحصول على المساعدة:

1. راجع [دليل النشر](AWS_DEPLOYMENT_GUIDE.md)
2. تحقق من السجلات
3. راجع وثائق AWS
4. تأكد من التكوين الصحيح

## 📄 الترخيص

Pixelfed مرخص تحت رخصة AGPL.

## 🤝 المساهمة

نرحب بالمساهمات! يرجى قراءة [دليل المساهمة](CONTRIBUTING.md) قبل البدء.

---

**ملاحظة مهمة**: هذه النسخة مخصصة للعمل في النمط المركزي فقط. جميع وظائف الفيدرالية معطلة.