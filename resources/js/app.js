import { initHeroMarquees } from './hero-marquee';

document.addEventListener('DOMContentLoaded', () => {
    initHeroMarquees();

    // Dismissible top announcement bar
    document.querySelectorAll('[data-promo-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.documentElement.classList.add('promo-dismissed');
            try {
                sessionStorage.setItem('wasla-promo-closed', '1');
            } catch {
                // Ignore storage errors in private mode.
            }
        });
    });

    // Rotating Bilingual RTL/LTR Typewriter Effect on Hero Headline (preserves Arabic ligatures & zero CLS)
    document.querySelectorAll('[data-typewriter]').forEach((heading) => {
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
        if (reducedMotion.matches) return;

        const titleEl = heading.querySelector('[data-tw-title]');
        const highlightEl = heading.querySelector('[data-tw-highlight]');
        if (!titleEl || !highlightEl) return;

        let parsedPhrases = [];
        try {
            parsedPhrases = JSON.parse(heading.dataset.phrases || '[]');
        } catch {
            parsedPhrases = [];
        }
        if (!Array.isArray(parsedPhrases) || !parsedPhrases.length) return;

        const lang = document.documentElement.lang || 'ar';
        const splitGraphemes = (text) => {
            if (typeof Intl !== 'undefined' && Intl.Segmenter) {
                const segmenter = new Intl.Segmenter(lang, { granularity: 'grapheme' });
                return Array.from(segmenter.segment(text), (s) => s.segment);
            }
            return Array.from(text);
        };

        const phrases = parsedPhrases
            .map((item) => {
                const rawTitle = String(item?.title || '').trim();
                const rawHighlight = String(item?.highlight || '').trim();
                const fullTitle = rawHighlight ? `${rawTitle} ` : rawTitle;
                const titleChars = splitGraphemes(fullTitle);
                const highlightChars = splitGraphemes(rawHighlight);
                return {
                    titleChars,
                    highlightChars,
                    total: titleChars.length + highlightChars.length,
                };
            })
            .filter((item) => item.total > 0);

        if (!phrases.length) return;

        heading.classList.add('is-typing');

        let phraseIndex = 0;
        let charIndex = 0;
        let deleting = false;
        let timer = null;

        const renderStep = () => {
            const current = phrases[phraseIndex];
            const titleCount = Math.min(charIndex, current.titleChars.length);
            const highlightCount = Math.max(0, charIndex - current.titleChars.length);
            titleEl.textContent = current.titleChars.slice(0, titleCount).join('');
            highlightEl.textContent = current.highlightChars.slice(0, highlightCount).join('');
        };

        const tick = () => {
            if (document.hidden) {
                timer = window.setTimeout(tick, 400);
                return;
            }

            const current = phrases[phraseIndex];

            if (!deleting) {
                charIndex += 1;
                renderStep();
                if (charIndex >= current.total) {
                    deleting = true;
                    timer = window.setTimeout(tick, 3000);
                    return;
                }
                timer = window.setTimeout(tick, 52);
            } else {
                charIndex -= 1;
                renderStep();
                if (charIndex <= 0) {
                    deleting = false;
                    phraseIndex = (phraseIndex + 1) % phrases.length;
                    timer = window.setTimeout(tick, 320);
                    return;
                }
                timer = window.setTimeout(tick, 26);
            }
        };

        renderStep();
        timer = window.setTimeout(tick, 200);

        reducedMotion.addEventListener('change', (e) => {
            if (e.matches && timer) {
                window.clearTimeout(timer);
                heading.classList.remove('is-typing');
            }
        });
    });

    const dynamicLogos = document.querySelectorAll('img[data-logo-men-light]');
    const appFavicon = document.getElementById('app-favicon');
    const syncLogos = () => {
        const brand = document.documentElement.dataset.brand === 'women' ? 'women' : 'men';
        const theme = document.documentElement.dataset.theme === 'dark' ? 'dark' : 'light';
        const key = `logo${brand === 'women' ? 'Women' : 'Men'}${theme === 'dark' ? 'Dark' : 'Light'}`;
        dynamicLogos.forEach((img) => {
            const targetSrc = img.dataset[key];
            if (targetSrc && img.getAttribute('src') !== targetSrc) {
                img.setAttribute('src', targetSrc);
            }
        });
        if (appFavicon) {
            const iconHref = brand === 'women' ? appFavicon.dataset.womenIcon : appFavicon.dataset.menIcon;
            if (iconHref && appFavicon.getAttribute('href') !== iconHref) {
                appFavicon.setAttribute('href', iconHref);
            }
        }
    };

    // Theme Mode toggle (light / dark OLED)
    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        const syncLabel = () => {
            const isDark = document.documentElement.dataset.theme === 'dark';
            button.setAttribute('aria-label', isDark ? 'تفعيل الوضع النهاري' : 'تفعيل الوضع الليلي');
        };
        syncLabel();
        button.addEventListener('click', () => {
            const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
            document.documentElement.dataset.theme = next;
            try {
                localStorage.setItem('wasla-theme', next);
            } catch {
                // Ignore storage errors in private mode.
            }
            syncLabel();
            syncLogos();
        });
    });

    // Brand Style switcher (men / women) + sync app screenshots & logo
    const brandButtons = document.querySelectorAll('[data-brand-toggle]');
    const themedScreens = document.querySelectorAll('img[data-men-src][data-women-src]');
    const syncBrand = (brand) => {
        document.documentElement.dataset.brand = brand;
        const themeMeta = document.querySelector('meta[name="theme-color"]');
        if (themeMeta) {
            themeMeta.setAttribute('content', brand === 'women' ? '#F06292' : '#3B82F6');
        }
        brandButtons.forEach((btn) => {
            const active = btn.dataset.brandToggle === brand;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-pressed', String(active));
        });
        themedScreens.forEach((img) => {
            const targetSrc = brand === 'women' ? img.dataset.womenSrc : img.dataset.menSrc;
            if (targetSrc && img.getAttribute('src') !== targetSrc) {
                img.setAttribute('src', targetSrc);
            }
        });
        syncLogos();
    };
    syncBrand(document.documentElement.dataset.brand === 'women' ? 'women' : 'men');
    brandButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const next = button.dataset.brandToggle === 'women' ? 'women' : 'men';
            syncBrand(next);
            try {
                localStorage.setItem('wasla-brand', next);
            } catch {
                // Ignore storage errors in private mode.
            }
        });
    });

    // Sync AppBar background with the section currently underneath it (landing pages only)
    const appbar = document.querySelector('.appbar:not(.admin-appbar)');
    if (appbar) {
        const sections = Array.from(document.querySelectorAll('main > section'));
        const syncAppbarSurface = () => {
            const barHeight = appbar.offsetHeight || 64;
            appbar.classList.toggle('is-scrolled', window.scrollY > 4);
            let activeSurface = 'bg';
            for (const section of sections) {
                const rect = section.getBoundingClientRect();
                if (rect.top <= barHeight && rect.bottom > barHeight) {
                    activeSurface = section.classList.contains('ds-section--subtle') ? 'subtle' : 'bg';
                    break;
                }
            }
            appbar.dataset.surface = activeSurface;
        };
        syncAppbarSurface();
        window.addEventListener('scroll', syncAppbarSurface, { passive: true });
        window.addEventListener('resize', syncAppbarSurface, { passive: true });
    }

    // Mobile navigation toggle
    const menuToggle = document.querySelector('[data-menu-toggle]');
    const mobileMenu = document.getElementById('mobile-menu');
    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', () => {
            const expanded = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-expanded', String(!expanded));
            mobileMenu.hidden = expanded;
        });
        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                menuToggle.setAttribute('aria-expanded', 'false');
                mobileMenu.hidden = true;
            });
        });
    }

    // Snackbar notifications (e.g. unavailable download links)
    const snackbar = document.querySelector('[data-snackbar]');
    const snackbarText = snackbar?.querySelector('[data-snackbar-text]');
    const snackbarClose = snackbar?.querySelector('[data-snackbar-close]');
    if (snackbar && snackbarText) {
        let hideTimer = null;
        let finishTimer = null;

        const hideSnackbar = () => {
            window.clearTimeout(hideTimer);
            window.clearTimeout(finishTimer);
            snackbar.classList.remove('is-visible');
            finishTimer = window.setTimeout(() => {
                snackbar.hidden = true;
            }, 220);
        };

        const showSnackbar = (message) => {
            if (!message) {
                return;
            }
            window.clearTimeout(hideTimer);
            window.clearTimeout(finishTimer);
            snackbarText.textContent = message;
            snackbar.hidden = false;
            snackbar.classList.remove('is-bump');
            window.requestAnimationFrame(() => {
                snackbar.classList.add('is-visible');
                void snackbar.offsetWidth;
                snackbar.classList.add('is-bump');
            });
            hideTimer = window.setTimeout(hideSnackbar, 4000);
        };

        document.querySelectorAll('[data-snackbar-trigger]').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                showSnackbar(trigger.dataset.snackbarMessage || '');
            });
        });

        if (snackbarClose) {
            snackbarClose.addEventListener('click', hideSnackbar);
        }

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !snackbar.hidden) {
                hideSnackbar();
            }
        });
    }

    // Prevent double submit on forms
    document.querySelectorAll('[data-submit-form]').forEach((form) => {
        form.addEventListener('submit', () => {
            const submitButton = form.querySelector('[data-submit-button]');
            if (submitButton) {
                submitButton.disabled = true;
            }
        });
    });

    // Dashboard traffic chart / daily table switcher
    document.querySelectorAll('[data-traffic-card]').forEach((card) => {
        const tabs = card.querySelectorAll('[data-traffic-tab]');
        const panes = card.querySelectorAll('[data-traffic-pane]');
        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const target = tab.dataset.trafficTab;
                tabs.forEach((btn) => {
                    const active = btn.dataset.trafficTab === target;
                    btn.classList.toggle('is-active', active);
                    btn.setAttribute('aria-selected', String(active));
                });
                panes.forEach((pane) => {
                    pane.hidden = pane.dataset.trafficPane !== target;
                });
            });
        });
    });

    // Live Supabase statistics panel (Card Grid)
    const supabasePanel = document.querySelector('[data-supabase-panel]');
    if (supabasePanel) {
        const endpoint = supabasePanel.dataset.endpoint;
        const statusEl = supabasePanel.querySelector('[data-supabase-status]');
        const messageEl = supabasePanel.querySelector('[data-supabase-message]');
        const cardsEl = supabasePanel.querySelector('[data-supabase-cards]');
        const checkedEl = supabasePanel.querySelector('[data-supabase-checked]');
        const daysInput = supabasePanel.querySelector('[data-supabase-days]');
        const dayButtons = supabasePanel.querySelectorAll('[data-supabase-days-btn]');
        const searchInput = supabasePanel.querySelector('[data-table-search]');
        const refreshButton = document.querySelector('[data-supabase-refresh]');
        const isEn = document.documentElement.lang === 'en';
        let currentTables = [];

        const tableCatalog = {
            profiles: { ar: 'المستخدمون', en: 'Users & Profiles', arDesc: 'حسابات العملاء والتجار والإدارة', enDesc: 'Customer, shop & admin accounts', icon: 'users', order: 1 },
            shops: { ar: 'المتاجر', en: 'Shops', arDesc: 'المتاجر المسجلة في التطبيق', enDesc: 'Registered fashion shops', icon: 'shop', order: 2 },
            products: { ar: 'المنتجات', en: 'Products', arDesc: 'الأزياء والقطع المعروضة للبيع', enDesc: 'Listed fashion products', icon: 'bag', order: 3 },
            orders: { ar: 'الطلبات', en: 'Orders', arDesc: 'طلبات الشراء من المتاجر', enDesc: 'Customer purchase orders', icon: 'bag', order: 4 },
            order_items: { ar: 'عناصر الطلبات', en: 'Order Items', arDesc: 'تفاصيل القطع داخل كل طلب', enDesc: 'Items inside placed orders', icon: 'bag', order: 5 },
            cart_items: { ar: 'سلة التسوق', en: 'Cart Items', arDesc: 'القطع المضافة في سلال المستخدمين', enDesc: 'Items currently in user carts', icon: 'bag', order: 6 },
            vidu_tryon_tasks: { ar: 'مهام التجربة الافتراضية', en: 'Virtual Try-On Tasks', arDesc: 'عمليات تجربة الملابس بالذكاء الاصطناعي', enDesc: 'AI virtual try-on jobs', icon: 'tryon', order: 7 },
            tryon_daily_usage: { ar: 'الاستخدام اليومي للتجربة', en: 'Daily Try-On Usage', arDesc: 'عداد استخدام التجربة الافتراضية يوميًا', enDesc: 'Daily try-on usage counters', icon: 'tryon', order: 8 },
            user_body_measurements: { ar: 'مقاسات المستخدمين', en: 'Body Measurements', arDesc: 'قياسات الجسم المحفوظة للتجربة', enDesc: 'Saved user body sizes', icon: 'tryon', order: 9 },
            favorites: { ar: 'المفضلة', en: 'Favorites', arDesc: 'المنتجات المحفوظة لدى المستخدمين', enDesc: 'Saved wishlist products', icon: 'heart', order: 10 },
            comparison_items: { ar: 'المقارنات', en: 'Comparisons', arDesc: 'القطع المختارة للمقارنة بينها', enDesc: 'Products saved to compare', icon: 'compare', order: 11 },
            product_reviews: { ar: 'تقييمات المنتجات', en: 'Product Reviews', arDesc: 'آراء وتقييمات المشترين', enDesc: 'Buyer ratings & reviews', icon: 'star', order: 12 },
            categories: { ar: 'التصنيفات', en: 'Categories', arDesc: 'أقسام وتصنيفات الأزياء', enDesc: 'App fashion categories', icon: 'grid', order: 13 },
            product_variants: { ar: 'خيارات المنتجات', en: 'Product Variants', arDesc: 'المقاسات والألوان المتاحة للمنتجات', enDesc: 'Available sizes & colors', icon: 'bag', order: 14 },
            product_images: { ar: 'صور المنتجات', en: 'Product Images', arDesc: 'صور العرض المرفقة بكل منتج', enDesc: 'Product gallery photos', icon: 'image', order: 15 },
            banners: { ar: 'البنرات الإعلانية', en: 'Promo Banners', arDesc: 'لافتات العروض في الشاشة الرئيسية', enDesc: 'Home screen promotional banners', icon: 'image', order: 16 },
            gaza_regions: { ar: 'مناطق التوصيل', en: 'Delivery Regions', arDesc: 'المناطق والمدن المدعومة للتوصيل', enDesc: 'Supported Gaza delivery zones', icon: 'location', order: 17 },
            payment_methods: { ar: 'وسائل الدفع', en: 'Payment Methods', arDesc: 'طرق الدفع المتاحة في التطبيق', enDesc: 'Available checkout methods', icon: 'wallet', order: 18 },
            subscription_plans: { ar: 'باقات الاشتراك', en: 'Subscription Plans', arDesc: 'خطط اشتراك أصحاب المتاجر', enDesc: 'Shop subscription tiers', icon: 'wallet', order: 19 },
            shop_subscriptions: { ar: 'اشتراكات المتاجر', en: 'Shop Subscriptions', arDesc: 'الاشتراكات المفعّلة للمتاجر', enDesc: 'Active shop subscriptions', icon: 'shop', order: 20 },
            shop_settlements: { ar: 'تسويات المتاجر', en: 'Shop Settlements', arDesc: 'كشوف التسويات المالية للمتاجر', enDesc: 'Shop financial settlements', icon: 'wallet', order: 21 },
            shop_payouts: { ar: 'دفعات المتاجر', en: 'Shop Payouts', arDesc: 'التحويلات والمدفوعات لأصحاب المتاجر', enDesc: 'Payouts transferred to shops', icon: 'wallet', order: 22 },
            shop_commission_ledger: { ar: 'سجل العمولات', en: 'Commission Ledger', arDesc: 'عمولات التطبيق المحتسبة من المبيعات', enDesc: 'Platform sales commissions', icon: 'chart', order: 23 },
            shop_product_counters: { ar: 'عدادات منتجات المتاجر', en: 'Shop Product Counters', arDesc: 'إجمالي المنتجات لكل متجر', enDesc: 'Per-shop product totals', icon: 'shop', order: 24 },
            shop_images: { ar: 'صور المتاجر', en: 'Shop Images', arDesc: 'الشعارات وصور واجهات المتاجر', enDesc: 'Shop logos & storefronts', icon: 'image', order: 25 },
            shop_documents: { ar: 'مستندات المتاجر', en: 'Shop Documents', arDesc: 'وثائق التحقق والتسجيل للمتاجر', enDesc: 'Shop verification documents', icon: 'shield', order: 26 },
            notifications: { ar: 'الإشعارات', en: 'Notifications', arDesc: 'التنبيهات المرسلة للمستخدمين', enDesc: 'Sent app notifications', icon: 'messages', order: 27 },
            notification_reads: { ar: 'قراءات الإشعارات', en: 'Notification Reads', arDesc: 'الإشعارات التي تم الاطلاع عليها', enDesc: 'Opened notification records', icon: 'messages', order: 28 },
            user_notification_preferences: { ar: 'تفضيلات الإشعارات', en: 'Notification Preferences', arDesc: 'إعدادات التنبيهات لكل مستخدم', enDesc: 'Per-user alert settings', icon: 'users', order: 29 },
            device_push_tokens: { ar: 'رموز إشعارات الأجهزة', en: 'Push Device Tokens', arDesc: 'أجهزة الهواتف المسجلة للتنبيهات', enDesc: 'Devices registered for push alerts', icon: 'phone', order: 30 },
            pending_email_otps: { ar: 'رموز التحقق (OTP)', en: 'Pending Email OTPs', arDesc: 'أكواد تأكيد البريد المعلقة', enDesc: 'Pending email verification codes', icon: 'lock', order: 31 },
            tryon_settings: { ar: 'إعدادات التجربة الافتراضية', en: 'Try-On Settings', arDesc: 'حدود وضبط خدمة التجربة الافتراضية', enDesc: 'Virtual try-on configuration', icon: 'tryon', order: 32 },
            vidu_api_keys: { ar: 'مفاتيح Vidu AI', en: 'Vidu API Keys', arDesc: 'مفاتيح الربط مع محرك Vidu', enDesc: 'Vidu AI integration keys', icon: 'lock', order: 33 },
            decart_api_keys: { ar: 'مفاتيح Decart AI', en: 'Decart API Keys', arDesc: 'مفاتيح الربط مع محرك Decart', enDesc: 'Decart AI integration keys', icon: 'lock', order: 34 },
            platform_settings: { ar: 'إعدادات التطبيق', en: 'App Settings', arDesc: 'الإعدادات العامة للنظام والتطبيق', enDesc: 'Global app configuration', icon: 'database', order: 35 },
        };

        const iconPaths = {
            users: '<path d="M9.16 10.87c-.1-.01-.22-.01-.33 0a4.42 4.42 0 0 1-4.27-4.43C4.56 3.99 6.54 2 9 2a4.44 4.44 0 0 1 .16 8.87Z"/><path d="M16.41 4a3.5 3.5 0 0 1 .13 7c-.09-.01-.19-.01-.27 0"/><path d="M4.16 14.56c-2.42 1.62-2.42 4.26 0 5.87 2.75 1.84 7.26 1.84 10.01 0 2.42-1.62 2.42-4.26 0-5.87-2.74-1.83-7.25-1.83-10.01 0Z"/><path d="M18.34 20c.72-.15 1.4-.44 1.96-.87 1.56-1.17 1.56-3.1 0-4.27-.55-.42-1.22-.7-1.93-.86"/>',
            shop: '<path d="M3.01 11.22v4.49C3.01 20.2 4.81 22 9.3 22h5.39c4.49 0 6.29-1.8 6.29-6.29v-4.49"/><path d="M12 12c1.83 0 3.18-1.49 3-3.32L14.34 2H9.67L9 8.68C8.82 10.51 10.17 12 12 12Z"/><path d="M18.31 12c2.02 0 3.5-1.64 3.3-3.65l-.28-2.75C20.97 3 19.97 2 17.35 2h-3.05l.7 7.01c.17 1.65 1.66 2.99 3.31 2.99Z"/><path d="M5.64 12c1.65 0 3.14-1.34 3.3-2.99l.22-2.21.48-4.8H6.59C3.97 2 2.97 3 2.61 5.6l-.27 2.75C2.14 10.36 3.62 12 5.64 12Z"/><path d="M12 17c-1.67 0-2.5.83-2.5 2.5V22h5v-2.5c0-1.67-.83-2.5-2.5-2.5Z"/>',
            bag: '<path d="M7.5 7.67V6.7c0-2.25 1.81-4.46 4.06-4.67a4.5 4.5 0 0 1 4.94 4.48v1.38"/><path d="M9 22h6c4.02 0 4.74-1.61 4.95-3.57l.75-6C20.97 9.99 20.27 8 16 8H8c-4.27 0-4.97 1.99-4.7 4.43l.75 6C4.26 20.39 4.98 22 9 22Z"/><path d="M15.495 12h.01"/><path d="M8.495 12h.01"/>',
            image: '<path d="M9 22h6c5 0 7-2 7-7V9c0-5-2-7-7-7H9C4 2 2 4 2 9v6c0 5 2 7 7 7Z"/><path d="M9 10a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z"/><path d="m2.67 18.95 4.93-3.31c.79-.53 1.93-.47 2.64.14l.33.29c.78.67 2.04.67 2.82 0l4.16-3.57c.78-.67 2.04-.67 2.82 0L22 13.9"/>',
            tryon: '<path d="M2 9V7c0-3 2-5 5-5h10c3 0 5 2 5 5v2"/><path d="M2 15v2c0 3 2 5 5 5h10c3 0 5-2 5-5v-2"/><path d="M6.7 9.26 12 12.33l5.26-3.05"/><path d="M12 17.77v-5.45"/><path d="m10.76 6.29-3.2 1.78c-.72.4-1.32 1.41-1.32 2.24v3.39c0 .83.59 1.84 1.32 2.24l3.2 1.78c.68.38 1.8.38 2.49 0l3.2-1.78c.72-.4 1.32-1.41 1.32-2.24v-3.4c0-.83-.59-1.84-1.32-2.24l-3.2-1.78c-.69-.38-1.81-.38-2.49.01Z"/>',
            location: '<path d="M12 13.43a3.12 3.12 0 1 0 0-6.24 3.12 3.12 0 0 0 0 6.24Z"/><path d="M3.62 8.49c1.97-8.66 14.8-8.65 16.76.01 1.15 5.08-2.01 9.38-4.78 12.04a5.19 5.19 0 0 1-7.21 0c-2.76-2.66-5.92-6.97-4.77-12.05Z"/>',
            messages: '<path d="M18.47 16.83 18.86 19.99c.1.83-.79 1.41-1.5.98l-4.19-2.49c-.46 0-.91-.03-1.35-.09.74-.87 1.18-1.97 1.18-3.16 0-2.84-2.46-5.14-5.5-5.14-1.16 0-2.23.33-3.12.91-.03-.25-.04-.5-.04-.76C4.44 5.69 8.36 2 13.18 2c4.82 0 8.74 3.69 8.74 8.24 0 2.7-1.38 5.09-3.45 6.59Z"/><path d="M13 15.23c0 1.19-.44 2.29-1.18 3.16-.99 1.2-2.56 1.97-4.32 1.97l-2.61 1.55c-.44.27-1-.1-.94-.61l.25-1.97C2.86 18.4 2 16.91 2 15.23c0-1.76.94-3.31 2.38-4.23.89-.58 1.96-.91 3.12-.91 3.04 0 5.5 2.3 5.5 5.14Z"/>',
            heart: '<path d="M12.62 20.81c-.34.12-.9.12-1.24 0C8.48 19.82 2 15.69 2 8.69 2 5.6 4.49 3.1 7.56 3.1c1.82 0 3.43.88 4.44 2.24a5.53 5.53 0 0 1 4.44-2.24C19.51 3.1 22 5.6 22 8.69c0 7-6.48 11.13-9.38 12.12Z"/>',
            compare: '<path d="m17.28 10.45 3.72-3.72L17.28 3"/><path d="M3 6.73h18"/><path d="M6.72 13.55 3 17.27 6.72 21"/><path d="M21 17.27H3"/>',
            star: '<path d="m13.73 3.51 1.76 3.52c.24.49.88.96 1.42 1.05l3.19.53c2.04.34 2.52 1.82 1.05 3.28l-2.48 2.48c-.42.42-.65 1.23-.52 1.81l.71 3.07c.56 2.43-.73 3.37-2.88 2.1l-2.99-1.77c-.54-.32-1.43-.32-1.98 0l-2.99 1.77c-2.14 1.27-3.44.32-2.88-2.1l.71-3.07c.13-.58-.1-1.39-.52-1.81L2.85 11.9c-1.46-1.46-.99-2.94 1.05-3.28l3.19-.53c.53-.09 1.17-.56 1.41-1.05l1.76-3.52c.96-1.91 2.52-1.91 3.47 0Z"/>',
            grid: '<path d="M5 10h2c2 0 3-1 3-3V5c0-2-1-3-3-3H5C3 2 2 3 2 5v2c0 2 1 3 3 3Z"/><path d="M17 10h2c2 0 3-1 3-3V5c0-2-1-3-3-3h-2c-2 0-3 1-3 3v2c0 2 1 3 3 3Z"/><path d="M17 22h2c2 0 3-1 3-3v-2c0-2-1-3-3-3h-2c-2 0-3 1-3 3v2c0 2 1 3 3 3Z"/><path d="M5 22h2c2 0 3-1 3-3v-2c0-2-1-3-3-3H5c-2 0-3 1-3 3v2c0 2 1 3 3 3Z"/>',
            wallet: '<path d="M18.04 13.55c-.42.41-.66 1-.6 1.63.09 1.08 1.08 1.87 2.16 1.87h1.9v1.19c0 2.07-1.69 3.76-3.76 3.76H6.26C4.19 22 2.5 20.31 2.5 18.24v-6.73c0-2.07 1.69-3.76 3.76-3.76h11.48c2.07 0 3.76 1.69 3.76 3.76v1.44h-2.02c-.56 0-1.07.22-1.44.6Z"/><path d="M2.5 12.41V7.84c0-1.19.73-2.25 1.84-2.67l7.94-3a1.9 1.9 0 0 1 2.57 1.78v3.8"/><path d="M7 12h7"/>',
            chart: '<path d="M2 22h20"/><path d="M9.75 4v18h4.5V4c0-1.1-.45-2-1.8-2h-.9c-1.35 0-1.8.9-1.8 2Z"/><path d="M3 10v12h4V10c0-1.1-.4-2-1.6-2h-.8C3.4 8 3 8.9 3 10Z"/><path d="M17 15v7h4v-7c0-1.1-.4-2-1.6-2h-.8c-1.2 0-1.6.9-1.6 2Z"/>',
            shield: '<path d="M10.49 2.23 5.5 4.11c-1.15.43-2.09 1.79-2.09 3.01v7.43c0 1.18.78 2.73 1.73 3.44l4.3 3.21c1.41 1.06 3.73 1.06 5.14 0l4.3-3.21c.95-.71 1.73-2.26 1.73-3.44V7.12c0-1.23-.94-2.59-2.09-3.02l-4.99-1.87c-.85-.31-2.21-.31-3.04 0Z"/><path d="m9.05 11.87 1.61 1.61 4.3-4.3"/>',
            phone: '<path d="M20 7v10c0 4-1 5-5 5H9c-4 0-5-1-5-5V7c0-4 1-5 5-5h6c4 0 5 1 5 5Z"/><path d="M14 5.5h-4"/><path d="M12 19.1a1.55 1.55 0 1 0 0-3.1 1.55 1.55 0 0 0 0 3.1Z"/>',
            lock: '<path d="M6 10V8c0-3.31 1-6 6-6s6 2.69 6 6v2"/><path d="M12 18.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/><path d="M17 22H7c-4 0-5-1-5-5v-2c0-4 1-5 5-5h10c4 0 5 1 5 5v2c0 4-1 5-5 5Z"/>',
            database: '<path d="M12 9c4.97 0 9-1.57 9-3.5S16.97 2 12 2 3 3.57 3 5.5 7.03 9 12 9Z"/><path d="M3 5.5v13C3 20.43 7.03 22 12 22s9-1.57 9-3.5v-13"/><path d="M3 12c0 1.93 4.03 3.5 9 3.5s9-1.57 9-3.5"/>',
        };

        const humanize = (name) => String(name)
            .split('_')
            .filter(Boolean)
            .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
            .join(' ');

        const describeTable = (name) => {
            const meta = tableCatalog[name];
            if (meta) {
                return {
                    title: isEn ? meta.en : meta.ar,
                    desc: isEn ? meta.enDesc : meta.arDesc,
                    icon: iconPaths[meta.icon] || iconPaths.database,
                    order: meta.order,
                    searchText: `${name} ${meta.ar} ${meta.en} ${meta.arDesc} ${meta.enDesc}`.toLowerCase(),
                };
            }
            const formatted = humanize(name);
            return {
                title: formatted,
                desc: isEn ? 'Application database table' : 'جدول بيانات في التطبيق',
                icon: iconPaths.database,
                order: 999,
                searchText: `${name} ${formatted}`.toLowerCase(),
            };
        };

        const escapeHtml = (str) => String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');

        const renderCards = () => {
            if (!cardsEl) return;
            const query = (searchInput?.value || '').trim().toLowerCase();
            const days = Number(daysInput?.value || 30);

            const enriched = currentTables
                .map((table) => ({ table, meta: describeTable(table.name) }))
                .sort((a, b) => a.meta.order - b.meta.order || a.table.name.localeCompare(b.table.name));

            const filtered = query
                ? enriched.filter(({ meta }) => meta.searchText.includes(query))
                : enriched;

            if (!filtered.length) {
                cardsEl.innerHTML = `<div class="panel empty-state supabase-empty-card">${isEn ? 'No matching items found.' : 'لا توجد نتائج مطابقة للبحث.'}</div>`;
                return;
            }

            cardsEl.innerHTML = filtered
                .map(({ table, meta }) => {
                    const hasTotal = table.total !== null && table.total !== undefined;
                    const hasRecent = table.recent !== null && table.recent !== undefined;
                    const total = hasTotal ? Number(table.total).toLocaleString('en-US') : '—';
                    const recentText = !hasTotal
                        ? (isEn ? 'Restricted' : 'وصول مقيّد')
                        : hasRecent
                            ? (isEn ? `+${Number(table.recent).toLocaleString('en-US')} in ${days}d` : `+${Number(table.recent).toLocaleString('en-US')} خلال ${days} يومًا`)
                            : (isEn ? 'Total records' : 'إجمالي السجلات');

                    return `
                        <article class="metric-card supabase-metric-card" title="${escapeHtml(table.name)}">
                            <div class="metric-card-top">
                                <div class="supabase-card-heading">
                                    <span class="metric-label supabase-card-title">${escapeHtml(meta.title)}</span>
                                    <span class="supabase-card-desc">${escapeHtml(meta.desc)}</span>
                                </div>
                                <span class="icon-box icon-box--xs">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${meta.icon}</svg>
                                </span>
                            </div>
                            <div class="metric-card-bottom">
                                <strong class="metric-value"><span dir="ltr">${total}</span></strong>
                                <small class="metric-note">${recentText}</small>
                            </div>
                        </article>
                    `;
                })
                .join('');
        };

        const loadStats = async () => {
            if (statusEl) statusEl.textContent = isEn ? 'Checking…' : 'جارٍ الفحص…';
            if (refreshButton) refreshButton.disabled = true;
            try {
                const days = daysInput?.value || '30';
                const res = await fetch(`${endpoint}?days=${encodeURIComponent(days)}`, {
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin',
                });
                const data = await res.json();
                currentTables = Array.isArray(data.tables) ? data.tables : [];

                if (data.status === 'connected') {
                    if (statusEl) statusEl.textContent = isEn ? `Connected · ${currentTables.length} tables` : `متصل · ${currentTables.length} جدول`;
                    if (messageEl) messageEl.textContent = isEn
                        ? `Live counts synced from Supabase (${currentTables.length} tables).`
                        : `إحصائيات مباشرة من قاعدة بيانات Supabase (${currentTables.length} جدولاً).`;
                } else {
                    if (statusEl) statusEl.textContent = data.status === 'restricted'
                        ? (isEn ? 'Restricted' : 'وصول مقيّد')
                        : (isEn ? 'Disconnected' : 'غير متصل');
                    if (messageEl) messageEl.textContent = data.message || (isEn ? 'Unable to load table stats.' : 'تعذّر قراءة البيانات.');
                }

                if (checkedEl && data.checked_at) {
                    const formatted = new Date(data.checked_at).toLocaleString(isEn ? 'en-US' : 'ar');
                    checkedEl.textContent = isEn ? `Last checked: ${formatted}` : `آخر فحص: ${formatted}`;
                }
                renderCards();
            } catch {
                if (statusEl) statusEl.textContent = isEn ? 'Connection error' : 'خطأ في الاتصال';
                if (messageEl) messageEl.textContent = isEn ? 'Unable to fetch Supabase statistics right now.' : 'تعذّر جلب إحصائيات Supabase حاليًا.';
            } finally {
                if (refreshButton) refreshButton.disabled = false;
            }
        };

        dayButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const val = btn.dataset.supabaseDaysBtn;
                if (daysInput) daysInput.value = val;
                dayButtons.forEach((b) => {
                    const active = b.dataset.supabaseDaysBtn === val;
                    b.classList.toggle('selected', active);
                    b.setAttribute('aria-pressed', String(active));
                });
                loadStats();
            });
        });

        refreshButton?.addEventListener('click', loadStats);
        searchInput?.addEventListener('input', renderCards);
        loadStats();
    }
});
