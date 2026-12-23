import React,{useLayoutEffect,useRef}from'react';
import{copy}from'./i18n';
import fullTranslations from './full-translations.json';
const common={
 fa:{'Contact Us':'تماس با ما','Prepare an enquiry':'آماده‌سازی درخواست','Start an enquiry':'شروع درخواست','Request a review':'درخواست بررسی','Discuss your requirement':'گفت‌وگو درباره درخواست','Explore activities':'مشاهده فعالیت‌ها','Browse products':'مشاهده محصولات','Read news →':'خواندن خبر ←','Continue reading →':'ادامه مطلب ←','Open article':'بازکردن مقاله','Email Khan Boostan':'ایمیل به خان بوستان','Home':'خانه','03 / SOURCING':'۰۳ / تأمین بین‌المللی','Insights':'دیدگاه‌ها'},
 ru:{'Contact Us':'Контакты','Prepare an enquiry':'Подготовить запрос','Start an enquiry':'Начать запрос','Request a review':'Запросить оценку','Discuss your requirement':'Обсудить запрос','Explore activities':'Направления торговли','Browse products':'Каталог продукции','Read news →':'Читать новость →','Continue reading →':'Продолжить чтение →','Open article':'Открыть статью','Email Khan Boostan':'Написать Khan Boostan','Home':'Главная'}
};
export default function LocalizedMirror({page,lang,Component}){const ref=useRef(null);useLayoutEffect(()=>{const root=ref.current,c=copy[lang][page];if(!root||!c||page==='contact')return;const hero=root.querySelector('.kb-page-hero');if(hero){const tag=hero.querySelector('.kb-tag'),h1=hero.querySelector('h1'),p=hero.querySelector('p');if(tag)tag.textContent=c.tag;if(h1)h1.textContent=c.title;if(p)p.textContent=c.intro}
 const headers=[...root.querySelectorAll('.tv-section-heading')];c.sections.forEach((x,i)=>{const h=headers[i];if(!h)return;const tag=h.querySelector('.kb-tag'),title=h.querySelector('h2'),p=h.querySelector('p');if(tag)tag.textContent=x[0];if(title)title.textContent=x[1];if(p)p.textContent=x[2]});
 root.querySelectorAll('a[href^="/"]').forEach(a=>{const href=a.getAttribute('href');if(!href.startsWith(`/${lang}/`)&&href!==`/${lang}`)a.setAttribute('href',`/${lang}${href}`)});
 root.querySelectorAll('[placeholder],[aria-label],[title]').forEach(el=>['placeholder','aria-label','title'].forEach(attr=>{const v=el.getAttribute(attr)?.trim();if(v&&fullTranslations[lang]?.[v])el.setAttribute(attr,fullTranslations[lang][v])}));
 const walker=document.createTreeWalker(root,NodeFilter.SHOW_TEXT);let n;while(n=walker.nextNode()){const v=n.nodeValue.trim(),translated=common[lang][v]||fullTranslations[lang]?.[v];if(translated&&translated!==v)n.nodeValue=n.nodeValue.replace(v,translated)}
},[page,lang]);return <div ref={ref} className={`localized-mirror mirror-${page}`}><Component/></div>}
