/*
 * Pixelfed المركزي - تطبيق Android
 */

class PixelfedApp {
    constructor() {
        this.pixelfedUrl = 'http://localhost:12000'; // رابط مشروع Pixelfed المركزي المحلي
        this.isOnline = navigator.onLine;
        this.init();
    }

    init() {
        document.addEventListener('deviceready', this.onDeviceReady.bind(this), false);
        document.addEventListener('online', this.onOnline.bind(this), false);
        document.addEventListener('offline', this.onOffline.bind(this), false);
        document.addEventListener('backbutton', this.onBackButton.bind(this), false);
    }

    onDeviceReady() {
        console.log('Device is ready');
        this.setupStatusBar();
        this.loadPixelfed();
    }

    setupStatusBar() {
        if (window.StatusBar) {
            StatusBar.styleDefault();
            StatusBar.backgroundColorByHexString('#667eea');
        }
    }

    loadPixelfed() {
        const loadingElement = document.getElementById('loading');
        const frameElement = document.getElementById('pixelfed-frame');

        if (!this.isOnline) {
            this.showOfflineMessage();
            return;
        }

        // تحديد رابط الموقع
        const url = this.getPixelfedUrl();
        
        // تحميل الموقع في iframe
        frameElement.src = url;
        
        // إخفاء شاشة التحميل وإظهار الموقع
        frameElement.onload = () => {
            setTimeout(() => {
                loadingElement.style.display = 'none';
                frameElement.style.display = 'block';
            }, 1000);
        };

        // في حالة فشل التحميل
        frameElement.onerror = () => {
            this.showErrorMessage();
        };
    }

    getPixelfedUrl() {
        // عرض الصفحة التوضيحية لـ Pixelfed المركزي
        return 'pixelfed-demo.html'; // الصفحة التوضيحية المحلية
    }

    showOfflineMessage() {
        const loadingElement = document.getElementById('loading');
        loadingElement.innerHTML = `
            <div class="logo">
                <h1>📸 Pixelfed</h1>
                <p>النسخة المركزية</p>
            </div>
            <div class="offline-icon">📡</div>
            <p>لا يوجد اتصال بالإنترنت</p>
            <button onclick="app.retry()" class="retry-btn">إعادة المحاولة</button>
        `;
    }

    showErrorMessage() {
        const loadingElement = document.getElementById('loading');
        loadingElement.style.display = 'block';
        loadingElement.innerHTML = `
            <div class="logo">
                <h1>📸 Pixelfed</h1>
                <p>النسخة المركزية</p>
            </div>
            <div class="error-icon">⚠️</div>
            <p>فشل في تحميل التطبيق</p>
            <button onclick="app.retry()" class="retry-btn">إعادة المحاولة</button>
        `;
    }

    retry() {
        location.reload();
    }

    onOnline() {
        this.isOnline = true;
        console.log('Connection restored');
        if (document.getElementById('pixelfed-frame').style.display === 'none') {
            this.loadPixelfed();
        }
    }

    onOffline() {
        this.isOnline = false;
        console.log('Connection lost');
        this.showOfflineMessage();
    }

    onBackButton(e) {
        const frameElement = document.getElementById('pixelfed-frame');
        
        if (frameElement.style.display === 'block') {
            // محاولة الرجوع في تاريخ المتصفح داخل iframe
            try {
                frameElement.contentWindow.history.back();
            } catch (error) {
                // إذا لم يكن هناك صفحة للرجوع إليها، اسأل المستخدم
                if (confirm('هل تريد الخروج من التطبيق؟')) {
                    navigator.app.exitApp();
                }
            }
        } else {
            // إذا كنا في شاشة التحميل أو الخطأ
            if (confirm('هل تريد الخروج من التطبيق؟')) {
                navigator.app.exitApp();
            }
        }
        
        e.preventDefault();
        return false;
    }

    // وظائف إضافية للتفاعل مع الموقع
    injectCustomCSS() {
        const frameElement = document.getElementById('pixelfed-frame');
        try {
            const customCSS = `
                <style>
                    /* تحسينات للجوال */
                    body { 
                        -webkit-user-select: none;
                        -webkit-touch-callout: none;
                    }
                    
                    /* إخفاء عناصر غير ضرورية للجوال */
                    .desktop-only { display: none !important; }
                    
                    /* تحسين أزرار اللمس */
                    button, .btn, a {
                        min-height: 44px;
                        min-width: 44px;
                    }
                </style>
            `;
            
            frameElement.contentDocument.head.insertAdjacentHTML('beforeend', customCSS);
        } catch (error) {
            console.log('Cannot inject CSS due to CORS policy');
        }
    }
}

// إنشاء مثيل التطبيق
const app = new PixelfedApp();

// إضافة أنماط CSS للأزرار
const additionalCSS = `
    .retry-btn {
        background: rgba(255,255,255,0.2);
        border: 2px solid white;
        color: white;
        padding: 12px 24px;
        border-radius: 25px;
        font-size: 1rem;
        margin-top: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .retry-btn:hover {
        background: rgba(255,255,255,0.3);
        transform: translateY(-2px);
    }
    
    .offline-icon, .error-icon {
        font-size: 3rem;
        margin: 1rem 0;
    }
`;

// إضافة الأنماط إلى الصفحة
const style = document.createElement('style');
style.textContent = additionalCSS;
document.head.appendChild(style);