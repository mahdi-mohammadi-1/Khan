<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $pageId = DB::table('cms_pages')->where('key', 'home')->value('id');
        if (! $pageId) {
            return;
        }

        $sections = [
            ['key' => 'section-0', 'en' => ['Company', 'A clear starting point for trade', 'Khan Boostan imports goods into Afghanistan and exports domestic products abroad. Our work follows customer demand and market need.'], 'fa' => ['شرکت', 'آغاز روشن برای تجارت', 'خان بوستان بر اساس نیاز مشتری و بازار، کالا به افغانستان وارد و محصولات داخلی را به بازارهای بیرونی صادر می‌کند.'], 'ru' => ['Компания', 'Понятное начало торговли', 'Khan Boostan импортирует товары в Афганистан и экспортирует местную продукцию за рубеж, исходя из спроса клиентов и рынка.'], 'items' => []],
            ['key' => 'section-1', 'en' => ['Core activities', 'Import, export and international sourcing', 'Each request begins with clear goods, specifications, quantity, origin or destination, and timing.'], 'fa' => ['فعالیت‌های اصلی', 'واردات، صادرات و تأمین بین‌المللی', 'هر درخواست با مشخصات کالا، مقدار، مبدأ یا مقصد و زمان‌بندی روشن آغاز می‌شود.'], 'ru' => ['Основные направления', 'Импорт, экспорт и международные закупки', 'Каждый запрос начинается с уточнения товара, характеристик, объёма, направления и сроков.'], 'items' => [
                [['Import', 'واردات', 'Импорт'], ['Import of goods', 'واردات کالا', 'Импорт товаров'], ['Sourcing goods from foreign markets for traders, companies and projects in Afghanistan.', 'تأمین کالا از بازارهای خارجی برای بازرگانان، شرکت‌ها و پروژه‌ها در افغانستان.', 'Закупка товаров на зарубежных рынках для торговых компаний и проектов в Афганистане.']],
                [['Export', 'صادرات', 'Экспорт'], ['Export of products', 'صادرات محصولات', 'Экспорт продукции'], ['Taking Afghan products to regional and world markets.', 'عرضهٔ محصولات افغانستان در بازارهای منطقه و جهان.', 'Поставка афганской продукции на региональные и мировые рынки.']],
                [['Sourcing', 'تأمین', 'Закупки'], ['International sourcing', 'تأمین بین‌المللی', 'Международные закупки'], ['Identifying, pricing and sourcing specific goods on request.', 'شناسایی، قیمت‌گیری و تأمین کالای مشخص بر اساس درخواست.', 'Поиск, оценка стоимости и закупка конкретных товаров по запросу.']],
            ]],
            ['key' => 'section-2', 'en' => ['Commercial scope', 'Goods across multiple sectors', 'Categories show the type of requests we can review. They do not represent fixed stock or guaranteed availability.'], 'fa' => ['حوزهٔ تجارت', 'کالا در بخش‌های گوناگون', 'این دسته‌ها نمونهٔ درخواست‌هایی هستند که بررسی می‌کنیم و به معنی موجودی ثابت یا دسترس‌پذیری قطعی نیستند.'], 'ru' => ['Торговый охват', 'Товары в разных отраслях', 'Категории показывают тип запросов для рассмотрения и не означают наличие товара на складе.'], 'items' => [
                [['01', '۰۱', '01'], ['Foodstuffs', 'مواد غذایی', 'Продукты питания'], ['Packaged and bulk items', 'کالاهای بسته‌بندی‌شده و عمده', 'Фасованные и оптовые товары']],
                [['02', '۰۲', '02'], ['Construction materials', 'مصالح ساختمانی', 'Строительные материалы'], ['Cement, steel and related materials', 'سمنت، فولاد و مصالح وابسته', 'Цемент, сталь и сопутствующие материалы']],
                [['03', '۰۳', '03'], ['Agricultural products', 'محصولات کشاورزی', 'Сельскохозяйственная продукция'], ['Dried fruit, saffron and pulses', 'میوهٔ خشک، زعفران و حبوبات', 'Сухофрукты, шафран и бобовые']],
                [['04', '۰۴', '04'], ['Consumer goods', 'کالاهای مصرفی', 'Потребительские товары'], ['Household and consumer items', 'لوازم خانه و کالاهای مصرفی', 'Товары для дома и повседневного спроса']],
            ]],
            ['key' => 'section-3', 'en' => ['Working principles', 'Clear communication at every stage', 'Practical principles behind our work with customers and suppliers.'], 'fa' => ['اصول کار', 'ارتباط روشن در همهٔ مراحل', 'اصول عملی همکاری با مشتریان و تأمین‌کنندگان.'], 'ru' => ['Принципы работы', 'Понятное общение на каждом этапе', 'Практические принципы работы с клиентами и поставщиками.'], 'items' => [
                [['01', '۰۱', '01'], ['Clear communication', 'ارتباط روشن', 'Понятное общение'], ['Terms, responsibilities and steps are made clear before work begins.', 'پیش از آغاز کار، شرایط، مسئولیت‌ها و مراحل روشن می‌شوند.', 'Условия, обязанности и этапы согласуются до начала работы.']],
                [['02', '۰۲', '02'], ['Responding to real need', 'پاسخ به نیاز واقعی', 'Учет реальных потребностей'], ['Goods are chosen based on customer demand and market need.', 'انتخاب کالا بر اساس تقاضای مشتری و نیاز بازار انجام می‌شود.', 'Товары подбираются с учетом спроса клиентов и потребностей рынка.']],
                [['03', '۰۳', '03'], ['Honouring agreements', 'پایبندی به توافق', 'Соблюдение договоренностей'], ['Work proceeds according to what was agreed and recorded.', 'کار مطابق توافق‌های ثبت‌شده پیش می‌رود.', 'Работа ведется в соответствии с зафиксированными договоренностями.']],
            ]],
            ['key' => 'section-4', 'en' => ['How it works', 'From the initial requirement to delivery follow-up', 'The scope and responsibilities are reviewed and agreed for each engagement.'], 'fa' => ['روند کار', 'از درخواست اولیه تا پیگیری تحویل', 'دامنهٔ کار و مسئولیت‌ها برای هر همکاری بررسی و توافق می‌شود.'], 'ru' => ['Как проходит работа', 'От запроса до контроля доставки', 'Объем работ и ответственность согласуются для каждого заказа.'], 'items' => [
                [['01', '۰۱', '01'], ['Share your requirements', 'نیاز خود را بیان کنید', 'Опишите требования'], ['Confirm what you need, the specifications and the quantity.', 'کالا، مشخصات و مقدار موردنیاز را مشخص کنید.', 'Уточните товар, характеристики и количество.']],
                [['02', '۰۲', '02'], ['Review and source', 'بررسی و تأمین', 'Проверка и закупка'], ['Compare suitable suppliers and agree on price and terms.', 'تأمین‌کنندگان مناسب بررسی و دربارهٔ قیمت و شرایط توافق می‌شود.', 'Подходящие поставщики сравниваются, согласуются цена и условия.']],
                [['03', '۰۳', '03'], ['Prepare the shipment', 'آماده‌سازی محموله', 'Подготовка груза'], ['Check quality and packaging, and complete the required documents.', 'کیفیت و بسته‌بندی بررسی و اسناد لازم تکمیل می‌شود.', 'Проверяются качество и упаковка, готовятся необходимые документы.']],
                [['04', '۰۴', '04'], ['Transport and delivery', 'حمل و تحویل', 'Транспортировка и доставка'], ['Track the shipment through delivery and share updates.', 'محموله تا زمان تحویل پیگیری و وضعیت آن اطلاع‌رسانی می‌شود.', 'Груз отслеживается до доставки, клиент получает обновления.']],
            ]],
            ['key' => 'section-5', 'en' => ['Markets', 'Trade routes are reviewed—not assumed', 'Routes are evaluated using cargo details, origin, handover point and timing.'], 'fa' => ['بازارها', 'مسیرهای تجاری بررسی می‌شوند', 'مسیر بر اساس مشخصات بار، مبدأ، محل تحویل و زمان‌بندی ارزیابی می‌شود.'], 'ru' => ['Рынки', 'Торговые маршруты оцениваются', 'Маршрут оценивается с учетом груза, отправления, точки передачи и сроков.'], 'items' => [
                [['', '', ''], ['Afghanistan', 'افغانستان', 'Афганистан'], ['', '', '']], [['', '', ''], ['United Arab Emirates', 'امارات متحدهٔ عربی', 'Объединенные Арабские Эмираты'], ['', '', '']], [['', '', ''], ['Türkiye', 'ترکیه', 'Турция'], ['', '', '']], [['', '', ''], ['China', 'چین', 'Китай'], ['', '', '']], [['', '', ''], ['Uzbekistan', 'ازبکستان', 'Узбекистан'], ['', '', '']], [['', '', ''], ['Pakistan', 'پاکستان', 'Пакистан'], ['', '', '']], [['', '', ''], ['India', 'هند', 'Индия'], ['', '', '']],
            ]],
            ['key' => 'section-6', 'en' => ['Before a request', 'How trade requirements can be organized', 'A clear request helps us review sourcing, pricing and delivery options.'], 'fa' => ['پیش از درخواست', 'چگونه نیاز تجاری را مشخص کنید', 'درخواست روشن به بررسی گزینه‌های تأمین، قیمت و تحویل کمک می‌کند.'], 'ru' => ['Перед запросом', 'Как подготовить торговый запрос', 'Четкий запрос помогает оценить закупку, стоимость и доставку.'], 'items' => [
                [['01', '۰۱', '01'], ['Goods and specifications', 'کالا و مشخصات', 'Товар и характеристики'], ['Name, quality, size and any required standards.', 'نام، کیفیت، اندازه و معیارهای موردنیاز.', 'Название, качество, размер и необходимые стандарты.']],
                [['02', '۰۲', '02'], ['Quantity and timing', 'مقدار و زمان', 'Количество и сроки'], ['Expected quantity and target delivery date.', 'مقدار موردنیاز و زمان هدف برای تحویل.', 'Необходимое количество и желаемая дата доставки.']],
                [['03', '۰۳', '03'], ['Origin and destination', 'مبدأ و مقصد', 'Отправление и назначение'], ['Preferred origin, destination and handover point.', 'مبدأ، مقصد و محل تحویل ترجیحی.', 'Предпочтительные отправление, назначение и пункт передачи.']],
            ]],
        ];

        foreach ($sections as $sortOrder => $section) {
            $id = DB::table('cms_page_sections')->where('page_id', $pageId)->where('section_key', $section['key'])->value('id');
            if ($id) {
                continue;
            }
            if (! $id) {
                $id = DB::table('cms_page_sections')->insertGetId([
                    'page_id' => $pageId, 'section_key' => $section['key'], 'sort_order' => $sortOrder,
                    'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
                ]);
            }
            foreach (['en', 'fa', 'ru'] as $locale) {
                DB::table('cms_page_section_translations')->updateOrInsert(
                    ['section_id' => $id, 'locale' => $locale],
                    ['eyebrow' => $section[$locale][0], 'heading' => $section[$locale][1], 'body' => $section[$locale][2]],
                );
            }
            foreach ($section['items'] as $index => $item) {
                $itemId = DB::table('cms_page_section_items')->where('section_id', $id)->where('sort_order', $index)->value('id');
                if (! $itemId) {
                    $itemId = DB::table('cms_page_section_items')->insertGetId([
                        'section_id' => $id, 'status' => 'published', 'sort_order' => $index,
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
                foreach (['en', 'fa', 'ru'] as $localeIndex => $locale) {
                    DB::table('cms_page_section_item_translations')->updateOrInsert(
                        ['item_id' => $itemId, 'locale' => $locale],
                        ['eyebrow' => $item[0][$localeIndex] ?: null, 'title' => $item[1][$localeIndex], 'body' => $item[2][$localeIndex] ?: null],
                    );
                }
            }
        }
    }

    public function down(): void
    {
        // Keep editable homepage content when rolling back application code.
    }
};
