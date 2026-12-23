import React, { useContext } from 'react';
import { ManagedPageDataContext } from '../ManagedPage';
import { HomeSection } from '../HomeSection';

export default function Home() {
  const { pageData, lang } = useContext(ManagedPageDataContext);
  return <main className="page-home">
    {pageData && !pageData.heroes.length && <section className="kb-page-hero" style={{backgroundImage:'url("/images/react-pages/home-inline-85248a1e44.jpg")'}}><div className="container"><h1>{pageData.title}</h1>{pageData.intro && <p>{pageData.intro}</p>}</div></section>}
    {pageData?.sections.map(section => <HomeSection key={section.id} section={section} lang={lang}/>)}
  </main>;
}
