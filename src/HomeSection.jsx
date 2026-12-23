import React, { createContext, useContext } from 'react';

export const SharedHomeSections = createContext([]);

export function SharedSection({ sectionKey, lang }) {
  const section = useContext(SharedHomeSections).find(item => item.section_key === sectionKey);
  return section ? <HomeSection section={section} lang={lang}/> : <section className="tv-section" hidden><header className="tv-section-heading"/></section>;
}

const layouts = {
  'section-1': 'kb-visual-grid',
  'section-2': 'kb-sector-mosaic',
  'section-3': 'kb-principle-list',
  'section-4': 'kb-process-list',
  'section-5': 'kb-flag-row',
  'section-6': 'kb-project-feature',
};

export function HomeSection({ section, lang }) {
  const key = section.section_key;
  const prefix = lang === 'en' ? '' : '/' + lang;
  const image = section.image_url || section.fallback_image;
  const links = {
    'section-0': ['about', {en:'About us',fa:'درباره ما',ru:'О нас'}],
    'section-5': ['about#target-markets', {en:'Target markets',fa:'بازارهای هدف',ru:'Целевые рынки'}],
    'home-cta': ['contact', {en:'Contact us',fa:'تماس با ما',ru:'Связаться с нами'}],
  };
  const link = links[key];
  return <section className={key === 'home-cta' ? 'kb-home-cta kb-home-cta-photo' : 'tv-section'} data-cms-section={'home:' + key}>
    <div className="container">
      <header className="tv-section-heading tv-marginB-50">
        {section.eyebrow && <span className="kb-tag">{section.eyebrow}</span>}
        <h2>{section.heading}</h2>
        {section.body && <p>{section.body}</p>}
      </header>
      {image && <picture>{section.mobile_image_url && <source media="(max-width:700px)" srcSet={section.mobile_image_url}/>}<img src={image} alt="" style={{maxWidth:'100%',maxHeight:320,objectFit:'cover'}}/></picture>}
      <div className={layouts[key] || 'kb-visual-grid'}>{section.items.map(item => {
        const src = item.image_url || item.fallback_image;
        if (key === 'section-5') return <div key={item.id}>{src && <img src={src} alt=""/>}<span>{item.title}</span></div>;
        return <article key={item.id} className={key === 'section-1' ? 'kb-visual-card' : undefined}>
          {src && <img src={src} alt="" loading="lazy"/>}<div>{item.eyebrow && <span>{item.eyebrow}</span>}<h3>{item.title}</h3>{item.body && <p>{item.body}</p>}</div>
        </article>;
      })}</div>
      {link && <a className="kb-text-link" href={prefix+'/'+link[0]}>{link[1][lang]}</a>}
    </div>
  </section>;
}
