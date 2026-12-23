import React, { createContext, useCallback, useEffect, useRef, useState } from 'react';

import { OriginalCollections } from './OriginalCollections';

export const ManagedPageDataContext = createContext({ pageData: null, lang: 'en' });

const labels = {
  partners: { en: ['Network', 'Partners'], fa: ['شبکه', 'همکاران'], ru: ['Сеть', 'Партнёры'] },
  markets: { en: ['Reach', 'Target markets'], fa: ['دسترسی', 'بازارهای هدف'], ru: ['Охват', 'Целевые рынки'] },
  gallery: { en: ['Media', 'Gallery'], fa: ['رسانه', 'گالری تصاویر'], ru: ['Медиа', 'Галерея'] },
  faqs: { en: ['Help', 'Frequently asked questions'], fa: ['راهنما', 'پرسش‌های متداول'], ru: ['Помощь', 'Частые вопросы'] },
  products: { en: ['New products', 'Available products'], fa: ['محصولات جدید', 'محصولات قابل عرضه'], ru: ['Новые товары', 'Доступные товары'] },
  news: { en: ['Latest', 'News and articles'], fa: ['تازه‌ها', 'اخبار و مقاله‌ها'], ru: ['Последнее', 'Новости и статьи'] },
  projects: { en: ['Portfolio', 'Projects'], fa: ['کارنامه', 'پروژه‌ها'], ru: ['Портфолио', 'Проекты'] },
  services: { en: ['What we do', 'Services'], fa: ['آنچه انجام می‌دهیم', 'خدمات'], ru: ['Что мы делаем', 'Услуги'] },
  activities: { en: ['Trade scope', 'Activities'], fa: ['حوزه تجارت', 'فعالیت‌ها'], ru: ['Сфера торговли', 'Деятельность'] },
  facts: { en: ['At a glance', 'Company facts'], fa: ['در یک نگاه', 'آمار شرکت'], ru: ['Кратко', 'Факты о компании'] },
  testimonials: { en: ['Feedback', 'Testimonials'], fa: ['بازخورد', 'دیدگاه‌ها'], ru: ['Отзывы', 'Отзывы клиентов'] },
  jobs: { en: ['Careers', 'Open positions'], fa: ['فرصت‌ها', 'بست‌های خالی'], ru: ['Карьера', 'Открытые вакансии'] },
  brands: { en: ['Portfolio', 'Brands'], fa: ['مجموعه', 'برندها'], ru: ['Портфолио', 'Бренды'] },
};

function PageMeta({ pageData }) {
  useEffect(() => {
    if (!pageData) return;

    document.title = pageData.seoTitle || pageData.title || 'Khan Boostan';
    let description = document.querySelector('meta[name="description"]');
    if (!description) {
      description = document.createElement('meta');
      description.name = 'description';
      document.head.appendChild(description);
    }
    description.content = pageData.seoDescription || pageData.intro || '';
  }, [pageData]);

  return null;
}

function ManagedHero({ hero }) {
  if (!hero) return null;

  return (
    <section className="kb-page-hero cms-v2-hero" style={hero.desktopImageUrl ? { backgroundImage: `url(${hero.desktopImageUrl})` } : undefined}>
      <div className="container">
        {hero.eyebrow && <span className="kb-tag">{hero.eyebrow}</span>}
        <h1>{hero.title}</h1>
        {hero.description && <p>{hero.description}</p>}
      </div>
    </section>
  );
}

function ManagedSections({ page, pageData, contentRef, sharedSections }) {
  useEffect(() => {
    const root = contentRef.current;
    if (!root || !pageData) return;

    root.querySelectorAll('.tv-section').forEach((element, index) => {
      element.dataset.cmsSection = `${page}:section-${index}`;
    });

    const slots = page === 'about' ? {1:1,2:3,4:2} : page === 'activities' ? {2:2,5:4} : {};
    const shared = Object.entries(slots).flatMap(([slot, source]) => {
      const record = sharedSections.find(section => section.section_key === 'section-'+source);
      return record ? [{...record, section_key:'section-'+slot}] : [];
    });
    if (page === 'home') {
      const sections = new Set(pageData.sections.map(section => section.section_key));
      root.querySelectorAll('.tv-section').forEach((element,index) => {
        if (index < 7) element.hidden = !sections.has('section-'+index);
      });
      const cta = root.querySelector('.kb-home-cta');
      if (cta) { cta.dataset.cmsSection='home:home-cta'; cta.hidden=!sections.has('home-cta'); }
    }
    [...(pageData.sections || []), ...shared].forEach((section) => {
      const element = root.querySelector(`[data-cms-section="${page}:${section.section_key}"]`)
        || (section.section_key.match(/^section-(\d+)$/) ? root.querySelectorAll('.tv-section')[Number(section.section_key.match(/^section-(\d+)$/)[1])] : null);
      if (!element) return;

      const eyebrow = element.querySelector('.kb-tag');
      const heading = element.querySelector('h2');
      const body = element.querySelector('.tv-section-heading p') || element.querySelector('p');
      if (eyebrow && section.eyebrow) eyebrow.textContent = section.eyebrow;
      if (heading && section.heading) heading.textContent = section.heading;
      if (body && section.body) body.textContent = section.body;

      const image = element.querySelector('img');
      const imageUrl = section.image_url || section.fallback_image;
      if (image && imageUrl) image.src = imageUrl;
      if (image && section.mobile_image_url) {
        image.closest('picture')?.querySelectorAll('source').forEach((source) => {
          source.srcset = section.mobile_image_url;
        });
      }

      if (!section.items?.length) {
        if (page === 'home' && Array.isArray(section.items)) {
          const lists = {'section-1': '.kb-visual-grid', 'section-2':'.kb-sector-mosaic','section-3':'.kb-principle-list','section-4':'.kb-process-list','section-5': '.kb-flag-row','section-6':'.kb-project-feature'};
          if (lists[section.section_key]) element.querySelector(lists[section.section_key])?.replaceChildren();
        }
        return;
      }
      let candidates = [...element.querySelectorAll('article')];
      if (candidates.length < 2) candidates = [...element.querySelectorAll('li')].filter((item) => !item.closest('nav'));
      if (candidates.length < 2) {
        candidates = [...element.querySelectorAll('.kb-market,.kb-value-grid>*,.kb-principle-list>*,.kb-guide-strip>*,.kb-flag-row>*')];
      }
      if (!candidates.length) return;

      const parent = candidates[0].parentElement;
      const template = candidates[candidates.length - 1].cloneNode(true);
      while (candidates.length < section.items.length) {
        const clone = template.cloneNode(true);
        parent.appendChild(clone);
        candidates.push(clone);
      }
      while (candidates.length > section.items.length) candidates.pop().remove();

      section.items.forEach((item, index) => {
        const node = candidates[index];
        const tag = node.querySelector('small,span');
        const title = node.querySelector('h3,h2,strong') || (item.target_market_id ? node.querySelector('span') : null);
        const text = node.querySelector('p,blockquote');
        const imageNode = node.querySelector('img');
        const itemImage = item.image_url || item.fallback_image;
        if (tag && item.eyebrow) tag.textContent = item.eyebrow;
        if (title && item.title) title.textContent = item.title;
        if (text && item.body) text.textContent = item.body;
        if (imageNode && itemImage) imageNode.src = itemImage;
      });
    });
  }, [contentRef, page, pageData, sharedSections]);

  return null;
}

function StructuredCollection({ type, lang, onReady }) {
  const [items, setItems] = useState([]);

  useEffect(() => {
    let active = true;
    onReady(type, false);
    fetch(`/api/v2/${type}?locale=${lang}&ts=${Date.now()}`, {
      cache: 'no-store',
      headers: { Accept: 'application/json' },
    })
      .then((response) => (response.ok ? response.json() : null))
      .then((payload) => {
        if (!active) return;
        const nextItems = Array.isArray(payload?.data) ? payload.data : [];
        setItems(nextItems);
        onReady(type, nextItems.length > 0);
      })
      .catch(() => {
        if (active) setItems([]);
      });

    return () => { active = false; };
  }, [lang, onReady, type]);

  if (!items.length) return null;
  const text = labels[type]?.[lang] || labels[type]?.en;

  if (type === 'products') {
    const groups = Object.values(items.reduce((result, item) => {
      const key = item.categorySlug || 'ungrouped';
      (result[key] ??= { name: item.categoryName || '', items: [] }).items.push(item);
      return result;
    }, {}));

    return (
      <section id="catalogue" className="tv-section bg-light kb-managed-products">
        <div className="container">
          <header className="tv-section-heading tv-marginB-50"><span className="kb-tag">{text?.[0]}</span><h2>{text?.[1]}</h2></header>
          {groups.map((group, index) => (
            <div className="kb-product-category-group" key={`${group.name}-${index}`}>
              <h3 className="kb-category-title">{group.name}</h3>
              <div className="kb-news-grid">
                {group.items.map((item) => (
                  <article key={item.id}>
                    {item.imageUrl && <div className="kb-news-thumb"><img src={item.imageUrl} alt={item.name || ''} loading="lazy" /></div>}
                    <div><h3><a href={`${lang === 'en' ? '' : `/${lang}`}/products/${item.slug}`}>{item.name}</a></h3>{item.summary && <p>{item.summary}</p>}</div>
                  </article>
                ))}
              </div>
            </div>
          ))}
        </div>
      </section>
    );
  }

  if (type === 'testimonials') {
    return (
      <section className="tv-section bg-light kb-managed-testimonials">
        <div className="container"><header className="tv-section-heading tv-marginB-50"><span className="kb-tag">{text?.[0]}</span><h2>{text?.[1]}</h2></header>
          <div className="kb-news-grid">{items.map((item) => <article key={item.id}><div><blockquote>{item.quote}</blockquote><h3>{item.name}</h3><p>{[item.role, item.company].filter(Boolean).join(' — ')}</p></div></article>)}</div>
        </div>
      </section>
    );
  }

  if (type === 'brands') {
    return (
      <section className="tv-section bg-light kb-managed-brands">
        <div className="container"><header className="tv-section-heading tv-marginB-50"><span className="kb-tag">{text?.[0]}</span><h2>{text?.[1]}</h2></header>
          <div className="kb-brand-logo-strip">{items.filter((item) => item.imageUrl).map((item) => item.website
            ? <a key={item.id} href={item.website} target="_blank" rel="noopener noreferrer" title={item.title || ''}><img src={item.imageUrl} alt={item.title || ''} loading="lazy" /></a>
            : <span key={item.id}><img src={item.imageUrl} alt={item.title || ''} loading="lazy" /></span>)}</div>
        </div>
      </section>
    );
  }

  return (
    <section id={({projects: 'examples', services: 'services', news: 'latest'})[type]} className={`tv-section bg-light kb-managed-${type}`}>
      <div className="container"><header className="tv-section-heading tv-marginB-50"><span className="kb-tag">{text?.[0]}</span><h2>{text?.[1]}</h2></header>
        <div className="kb-news-grid">{items.map((item) => {
          const title = item.name || item.title || item.label || item.value || item.quote;
          return <article key={item.id}>{item.imageUrl && <div className="kb-news-thumb"><img src={item.imageUrl} alt={title || ''} loading="lazy" /></div>}<div><h3>{item.slug && ['news', 'projects'].includes(type) ? <a href={`${lang === 'en' ? '' : `/${lang}`}/${type}/${item.slug}`}>{title}</a> : title}</h3>{(item.summary || item.description || item.role || item.value) && <p>{item.summary || item.description || item.role || item.value}</p>}{item.gallery?.length > 0 && <div className="cms-card-gallery">{item.gallery.slice(0, 4).map((image) => <img key={image.id} src={image.url} alt={title || ''} loading="lazy" />)}</div>}</div></article>;
        })}</div>
      </div>
    </section>
  );
}

export default function ManagedPage({ page, lang = 'en', children }) {
  const [pageData, setPageData] = useState(null);
  const [loadedCollections, setLoadedCollections] = useState({});
  const contentRef = useRef(null);
  const [sharedSections, setSharedSections] = useState([]);
  useEffect(() => {
    setSharedSections([]);
    if (!['activities', 'about'].includes(page)) return;
    const controller = new AbortController();
    fetch('/api/v2/pages/home?locale=' + lang, { signal: controller.signal })
      .then(response => response.ok ? response.json() : null)
      .then(payload => { if (!controller.signal.aborted) setSharedSections(payload?.data?.sections || []); })
      .catch(() => {});
    return () => controller.abort();
  }, [page, lang]);
  const simpleContact = page === 'contact';
  
  const extras = page === 'home' ? ['facts', 'testimonials'] : page === 'news' ? ['gallery'] : [];
  const onCollectionReady = useCallback((type, hasItems) => {
    setLoadedCollections((current) => current[type] === hasItems ? current : { ...current, [type]: hasItems });
  }, []);

  useEffect(() => {
    let active = true;
    setPageData(null);
    fetch(`/api/v2/pages/${page}?locale=${lang}&ts=${Date.now()}`, { cache: 'no-store' })
      .then((response) => (response.ok ? response.json() : null))
      .then((payload) => { if (active) setPageData(payload?.data || null); })
      .catch(() => { if (active) setPageData(null); });

    return () => { active = false; };
  }, [lang, page]);

  const loadedClasses = Object.entries(loadedCollections)
    .filter(([, hasItems]) => hasItems)
    .map(([type]) => `managed-has-${type}`)
    .join(' ');

  return (
    <ManagedPageDataContext.Provider value={{ pageData, lang }}>
    <>
      <PageMeta pageData={pageData} />
      <div className={loadedClasses}>
        {!simpleContact && <ManagedHero hero={pageData?.heroes?.[0]} />}
        <div ref={contentRef} className={!simpleContact && pageData?.heroes?.length ? 'cms-hide-static-hero' : ''}>
          {!simpleContact && <ManagedSections sharedSections={sharedSections} page={page} pageData={pageData} contentRef={contentRef} />}
          <OriginalCollections key={page+lang} page={page} lang={lang} contentRef={contentRef}/>
          {children}
        </div>
      </div>
      {extras.map((type) => <StructuredCollection key={type} type={type} lang={lang} onReady={onCollectionReady} />)}
    </>
    </ManagedPageDataContext.Provider>
  );
}
