import { useEffect } from 'react';

function write(node, selector, value) {
  const target = node.querySelector(selector);
  if (target) target.textContent = value || '';
}

function fillCard(node, item, href) {
  write(node, 'h2,h3,strong', item.name || item.title);
  write(node, 'p,.accordion-body', item.description || item.summary);
  const image = node.querySelector('img');
  if (image && item.imageUrl) {
    image.src = item.imageUrl;
    image.alt = item.name || item.title || '';
  }
  if (href) {
    const action = node.querySelector('button') || node.querySelector('h2,h3');
    if (action) {
      const link = document.createElement('a');
      link.href = href;
      link.className = action.className;
      link.textContent = action.textContent;
      if (action.matches('h2,h3')) action.replaceChildren(link);
      else action.replaceWith(link);
    }
  }
}

function populate(parent, selector, items, render) {
  if (!parent) return;
  const templates = [...parent.querySelectorAll(':scope > '+selector)];
  if (!templates.length) return;
  const cards = items.map((item, i) => {
    const card = templates[i % templates.length].cloneNode(true);
    render(card,item,i);
    return card;
  });
  templates[0].before(...cards);
  templates.forEach(node => node.remove());
}

function display(root, page, type, items, lang) {
  const prefix = lang === 'en' ? '' : '/'+lang;
  const link = item => prefix+'/'+type+'/'+encodeURIComponent(item.slug);
  if (type === 'products') {
    const parent = root.querySelector('.kb-catalogue-group')?.parentElement;
    const groups = new Map();
    items.forEach(item => {
      const key = item.categorySlug || '';
      if (!groups.has(key)) groups.set(key, []);
      groups.get(key).push(item);
    });
    populate(parent,'.kb-catalogue-group',[...groups],(group,[key,rows]) => {
      group.id='cat-'+key;
      write(group,'.kb-catalogue-title h2',rows[0].categoryName);
      populate(group.querySelector('.kb-product-grid'),'article',rows,(card,item) => {
        fillCard(card,item,link(item));
        write(card,'.kb-product-image span',item.categoryName);
        const fields=card.querySelectorAll('dd');
        [item.origin,item.unit,item.packaging].forEach((v,i)=>{if(fields[i])fields[i].textContent=v||'';});
      });
    });
  } else if (type === 'markets') {
    const compact = page === 'activities';
    populate(root.querySelector(compact?'.kb-market-name-grid':'.kb-market-list'),compact?'span':'.kb-market',items,(card,item,i)=>{
      if (compact) card.textContent=String(i+1).padStart(2,'0')+' — '+item.title;
      else fillCard(card,item);
    });
  } else if (type === 'partners') {
    populate(root.querySelector('.kb-marquee-track'),'span',items.concat(items),(card,item)=>{
      const img=card.querySelector('img');
      if(img){img.src=item.imageUrl || '';img.alt=item.title || '';}
    });
  } else if (type === 'faqs') {
    populate(root.querySelector('#serviceFaq'),'.accordion-item',items,(card,item,i)=>{
      write(card,'button',item.title);write(card,'.accordion-body',item.description || item.summary);
      const panel=card.querySelector('.accordion-collapse'),button=card.querySelector('button');
      panel.id='faq-panel-'+i;button.dataset.bsTarget='#'+panel.id;
      card.querySelector('h3').id='faq-question-'+i;
    });
  } else if (type === 'news' && page === 'news') {
    const lead=root.querySelector('.kb-lead-main');
    if(lead)fillCard(lead,items[0],link(items[0]));
    populate(root.querySelector('.kb-lead-side'),'article',items.slice(1,3),(card,item)=>fillCard(card,item,link(item)));
    populate(root.querySelector('.kb-news-grid'),'article',items.slice(3),(card,item)=>fillCard(card,item,link(item)));
  } else {
    const selector={projects:'.kb-case-study',activities:'.kb-trade-panels > article',services:'.kb-service-editorial > article',news:'.kb-news-layout > article'}[type];
    const first=root.querySelector(selector);
    populate(first?.parentElement,type==='projects'?'.kb-case-study':'article',items,(card,item)=>fillCard(card,item,['news','projects'].includes(type)?link(item):null));
  }
}

export function OriginalCollections({page, lang, contentRef}) {
  useEffect(()=>{
    const controller=new AbortController();
    const types={home:['news','partners'],about:['markets'],activities:['activities','markets'],services:['services','faqs'],projects:['projects'],products:['products'],news:['news']}[page] || [];
    types.forEach(type=>{
      fetch('/api/v2/'+type+'?locale='+lang,{signal:controller.signal})
        .then(r=>r.ok?r.json():null)
        .then(data=>{
          if (!controller.signal.aborted && contentRef.current && data?.data?.length)
            display(contentRef.current,page,type,data.data,lang);
        }).catch(()=>{});
    });
    return ()=>controller.abort();
  },[page,lang,contentRef]);
  return null;
}
