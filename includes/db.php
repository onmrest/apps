<?php
/**
 * كارز اوكشن - Database Layer
 * SQLite via PDO with auto-initialization
 */

function getDB(): PDO {
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $dbDir = dirname(__DIR__) . '/data';
    if (!is_dir($dbDir)) mkdir($dbDir, 0755, true);

    $pdo = new PDO('sqlite:' . $dbDir . '/cars_auction.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON; PRAGMA journal_mode = WAL;');

    initDatabase($pdo);
    return $pdo;
}

function initDatabase(PDO $pdo): void {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS cars (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            make TEXT NOT NULL,
            model TEXT NOT NULL,
            year INTEGER NOT NULL,
            price REAL,
            starting_price REAL,
            category TEXT NOT NULL DEFAULT 'all',
            market TEXT NOT NULL DEFAULT 'both',
            mileage INTEGER DEFAULT 0,
            fuel_type TEXT DEFAULT 'بنزين',
            transmission TEXT DEFAULT 'أوتوماتيك',
            color TEXT DEFAULT '',
            description TEXT DEFAULT '',
            image TEXT DEFAULT '',
            badge TEXT DEFAULT '',
            badge_type TEXT DEFAULT 'normal',
            status TEXT DEFAULT 'active',
            featured INTEGER DEFAULT 0,
            sort_order INTEGER DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS reviews (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            country TEXT DEFAULT '',
            rating INTEGER DEFAULT 5,
            text TEXT NOT NULL,
            avatar_initials TEXT DEFAULT '',
            status TEXT DEFAULT 'approved',
            featured INTEGER DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS messages (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            phone TEXT DEFAULT '',
            email TEXT DEFAULT '',
            subject TEXT DEFAULT '',
            message TEXT NOT NULL,
            status TEXT DEFAULT 'new',
            car_id INTEGER DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS bids (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            car_id INTEGER NOT NULL,
            bidder_name TEXT NOT NULL,
            bidder_phone TEXT NOT NULL,
            bidder_email TEXT DEFAULT '',
            bid_amount REAL NOT NULL,
            notes TEXT DEFAULT '',
            status TEXT DEFAULT 'pending',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS settings (
            key TEXT PRIMARY KEY,
            value TEXT DEFAULT '',
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS admin_users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT UNIQUE NOT NULL,
            password TEXT NOT NULL,
            name TEXT DEFAULT 'المدير',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS newsletter (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            email TEXT UNIQUE NOT NULL,
            status TEXT DEFAULT 'active',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
    ");

    seedDefaultData($pdo);
}

function seedDefaultData(PDO $pdo): void {
    // Default settings
    $defaults = [
        'site_name'        => 'كارز اوكشن',
        'site_tagline'     => 'تصدير السيارات من كوريا وأمريكا',
        'phone'            => '+82-10-1234-5678',
        'email'            => 'info@carsauction.com',
        'whatsapp'         => '+821012345678',
        'address'          => 'سيول، كوريا الجنوبية',
        'facebook'         => '#',
        'instagram'        => '#',
        'twitter'          => '#',
        'youtube'          => '#',
        'hero_title'       => 'استيراد وتصدير السيارات بأعلى جودة وأفضل الأسعار',
        'hero_subtitle'    => 'نحن شركة متخصصة في تصدير السيارات المستعملة والجديدة من كوريا الجنوبية والولايات المتحدة الأمريكية بأفضل الأسعار وأعلى معايير الجودة والموثوقية',
        'about_text1'      => 'شركة كارز اوكشن رائدة في مجال تصدير السيارات المستعملة والجديدة من كوريا الجنوبية والولايات المتحدة الأمريكية. نتميز بخبرة واسعة تمتد لأكثر من 10 سنوات في هذا المجال.',
        'about_text2'      => 'نقدم خدمات متكاملة تشمل الفحص الدقيق للسيارات، والتوثيق الكامل، وتسهيل إجراءات الاستيراد والتصدير وصولاً إلى باب عميلنا الكريم.',
        'stats_cars'       => '500',
        'stats_clients'    => '1200',
        'stats_countries'  => '25',
        'stats_experience' => '10',
        'how_step1_title'  => 'اختر السيارة',
        'how_step1_desc'   => 'تصفح مخزوننا الواسع من السيارات الكورية والأمريكية واختر ما يناسبك',
        'how_step2_title'  => 'تواصل معنا',
        'how_step2_desc'   => 'تواصل مع فريقنا المتخصص للحصول على عرض سعر وتفاصيل السيارة',
        'how_step3_title'  => 'إتمام الصفقة',
        'how_step3_desc'   => 'نتولى جميع إجراءات الشراء والتوثيق والشحن نيابةً عنك',
        'how_step4_title'  => 'استلام سيارتك',
        'how_step4_desc'   => 'استلم سيارتك في الوقت المحدد مع ضمان الجودة والأوراق الرسمية',
    ];

    $stmt = $pdo->prepare("INSERT OR IGNORE INTO settings (key, value) VALUES (?, ?)");
    foreach ($defaults as $k => $v) {
        $stmt->execute([$k, $v]);
    }

    // Default admin (password: admin123)
    $adminCount = (int)$pdo->query("SELECT COUNT(*) FROM admin_users")->fetchColumn();
    if ($adminCount === 0) {
        $hash = password_hash('admin123', PASSWORD_BCRYPT);
        $pdo->prepare("INSERT INTO admin_users (username, password, name) VALUES (?, ?, ?)")
            ->execute(['admin', $hash, 'المدير العام']);
    }

    // Sample cars
    $carsCount = (int)$pdo->query("SELECT COUNT(*) FROM cars")->fetchColumn();
    if ($carsCount === 0) {
        $cars = [
            // Korean market - Buy
            ['هيونداي جينيسيس G80', 'هيونداي', 'جينيسيس G80', 2023, 45000, null, 'buy', 'kr', 35000, 'بنزين', 'أوتوماتيك', 'أسود', 'سيارة فاخرة بمواصفات عالية ومحرك قوي يوفر تجربة قيادة استثنائية', '', 'أكثر طلباً', 'normal', 1, 1],
            ['كيا K8 بريميوم', 'كيا', 'K8', 2023, 38000, null, 'buy', 'kr', 28000, 'هجين', 'أوتوماتيك', 'أبيض', 'سيارة أنيقة بتقنيات هجينة متطورة وتصميم فاخر يجمع بين الراحة والكفاءة', '', 'أكثر مبيعاً', 'normal', 1, 2],
            ['هيونداي أيونيق 6', 'هيونداي', 'أيونيق 6', 2024, 52000, null, 'buy', 'kr', 5000, 'كهربائي', 'أوتوماتيك', 'أزرق', 'سيارة كهربائية متطورة بنطاق يتجاوز 500 كم ومواصفات مستقبلية', '', 'جديد', 'normal', 1, 3],
            ['كيا سبورتاج', 'كيا', 'سبورتاج', 2022, 28000, null, 'buy', 'kr', 52000, 'بنزين', 'أوتوماتيك', 'بيج', 'SUV عملي وأنيق يمزج بين التصميم العصري والأداء الموثوق', '', 'متاح للشراء', 'normal', 0, 7],
            ['هيونداي توسان', 'هيونداي', 'توسان', 2022, 26000, null, 'buy', 'kr', 48000, 'بنزين', 'أوتوماتيك', 'رمادي', 'SUV متوسط بتقنيات سلامة متقدمة ومساحة داخلية واسعة', '', 'متاح للشراء', 'normal', 0, 8],
            // Korean market - Bid
            ['سانياونج ريكستون', 'سانياونج', 'ريكستون', 2022, null, 25000, 'bid', 'kr', 45000, 'ديزل', 'أوتوماتيك', 'رمادي', 'SUV قوي ومريح بمحرك ديزل موفر ومساحة داخلية فسيحة', '', 'مزاد مفتوح', 'hot', 1, 4],
            ['كيا EV9', 'كيا', 'EV9', 2024, null, 48000, 'bid', 'kr', 8000, 'كهربائي', 'أوتوماتيك', 'أخضر', 'SUV كهربائي فاخر بسبعة مقاعد ومواصفات استثنائية للعائلات', '', 'مزاد حصري', 'hot', 1, 5],
            ['جينيسيس GV80', 'جينيسيس', 'GV80', 2023, null, 55000, 'bid', 'kr', 20000, 'بنزين', 'أوتوماتيك', 'فضي', 'SUV فاخر بمواصفات المشاهير ونظام صوتي استثنائي', '', 'مزاد VIP', 'hot', 1, 6],
            // US market - Buy
            ['فورد F-150 رابتر', 'فورد', 'F-150', 2023, 65000, null, 'buy', 'us', 20000, 'بنزين', 'أوتوماتيك', 'أحمر', 'بيك أب قوي بمحرك V6 توربو ومواصفات رياضية تجعله الأقوى في فئته', '', 'الأكثر طلباً', 'normal', 1, 9],
            ['شيفرولي تاهو', 'شيفرولي', 'تاهو', 2023, 58000, null, 'buy', 'us', 25000, 'بنزين', 'أوتوماتيك', 'أسود', 'SUV فاخر وواسع يتسع لثمانية أشخاص مع تقنيات ترفيهية متطورة', '', 'متاح للشراء', 'normal', 1, 10],
            ['تسلا موديل 3', 'تسلا', 'موديل 3', 2023, 42000, null, 'buy', 'us', 12000, 'كهربائي', 'أوتوماتيك', 'أبيض', 'سيارة كهربائية ذكية بقيادة شبه ذاتية وتحديثات تلقائية عبر الإنترنت', '', 'الأكثر مبيعاً', 'normal', 1, 11],
            ['جيب رانجلر', 'جيب', 'رانجلر', 2023, 48000, null, 'buy', 'us', 18000, 'بنزين', 'يدوي', 'أخضر زيتوني', 'SUV استكشافي أصيل بقدرات طرق وعرة لا مثيل لها', '', 'متاح للشراء', 'normal', 0, 12],
            // US market - Bid
            ['دودج تشالنجر R/T', 'دودج', 'تشالنجر', 2022, null, 35000, 'bid', 'us', 30000, 'بنزين', 'أوتوماتيك', 'أصفر', 'سبورت قوية بمحرك V8 HEMI بأداء أسطوري وصوت محرك لا يُنسى', '', 'مزاد مفتوح', 'hot', 1, 13],
            ['فورد موستانج GT', 'فورد', 'موستانج', 2022, null, 30000, 'bid', 'us', 28000, 'بنزين', 'أوتوماتيك', 'أزرق', 'أيقونة الكوبيه الأمريكية بمحرك V8 وتصميم رياضي كلاسيكي', '', 'مزاد', 'normal', 1, 14],
            ['شيفرولي كورفيت C8', 'شيفرولي', 'كورفيت', 2023, null, 65000, 'bid', 'us', 8000, 'بنزين', 'أوتوماتيك', 'أحمر', 'سوبركار أمريكية بمحرك وسط وأداء استثنائي يضاهي السوبركارات الأوروبية', '', 'مزاد حصري', 'hot', 1, 15],
        ];

        $stmt = $pdo->prepare("
            INSERT INTO cars (name, make, model, year, price, starting_price, category, market,
                mileage, fuel_type, transmission, color, description, image, badge, badge_type, featured, sort_order)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        foreach ($cars as $c) { $stmt->execute($c); }
    }

    // Sample reviews
    $revCount = (int)$pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn();
    if ($revCount === 0) {
        $reviews = [
            ['أحمد الخالدي', 'الكويت', 5, 'خدمة ممتازة ومهنية عالية. اشتريت سيارة كيا K8 وكانت بحالة ممتازة تماماً كما وصفوا. التواصل كان سهلاً والشحن وصل في الوقت المحدد. أنصح الجميع بالتعامل مع كارز اوكشن.', 'أح', 'approved', 1],
            ['محمد العتيبي', 'السعودية', 5, 'تعاملت معهم لأول مرة وكانت التجربة رائعة. السيارة وصلت بحالة ممتازة وكل الأوراق كانت مرتبة. سأتعامل معهم مجدداً بكل تأكيد.', 'مح', 'approved', 1],
            ['خالد البلوشي', 'الإمارات', 5, 'من أفضل شركات تصدير السيارات التي تعاملت معها. أسعار تنافسية وخدمة عملاء ممتازة. السيارة وصلت قبل الموعد المحدد وبحالة مثالية.', 'خا', 'approved', 1],
            ['فيصل المطيري', 'قطر', 4, 'تجربة جيدة جداً مع كارز اوكشن. اشتريت سيارة هيونداي وكنت راضياً عن الخدمة. فقط تأخر بسيط في الشحن لكن التواصل كان ممتازاً طوال الوقت.', 'في', 'approved', 1],
            ['سلطان الهاجري', 'البحرين', 5, 'شركة موثوقة ومحترفة. اشتريت سيارتين من خلالهم والاثنتان كانتا بحالة ممتازة. الأسعار معقولة جداً مقارنة بالسوق المحلي.', 'سل', 'approved', 1],
            ['عبدالله الرشيدي', 'الأردن', 5, 'خبرة أكثر من رائعة. الشفافية في التعامل والدقة في الوصف جعلتني أثق بهم بشكل كبير. شكراً لفريق كارز اوكشن المتميز.', 'عب', 'approved', 1],
        ];

        $stmt = $pdo->prepare("
            INSERT INTO reviews (name, country, rating, text, avatar_initials, status, featured)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        foreach ($reviews as $r) { $stmt->execute($r); }
    }
}
