import React, { useEffect, useState } from 'react';

export default function TradeList({ type, lang, compact = false }) {
  const [items, setItems] = useState([]);
  useEffect(() => {
    const controller = new AbortController();
    setItems([]);
    fetch('/api/v2/' + type + '?locale=' + lang, {signal:controller.signal})
      .then(response => response.ok ? response.json() : null)
      .then(payload => { if (!controller.signal.aborted) setItems(payload?.data || []); })
      .catch(() => {});
    return () => controller.abort();
  }, [type, lang]);
  if (type === 'activities') return <div className="kb-trade-panels" id="activities">
    {items.map(item => <article key={item.id}>{item.imageUrl && <img src={item.imageUrl} alt=""/>}<div>
      {item.eyebrow && <span>{item.eyebrow}</span>}<h2>{item.title}</h2><p>{item.description || item.summary}</p>
    </div></article>)}
  </div>;
  return compact ? <div className="kb-market-name-grid">{items.map(item => <span key={item.id}>{item.title}</span>)}</div>
    : <div className="kb-market-list">{items.map(item => <div key={item.id} className="kb-market">
      {item.imageUrl && <img src={item.imageUrl} alt=""/>}<strong>{item.title}</strong>
    </div>)}</div>;
}
